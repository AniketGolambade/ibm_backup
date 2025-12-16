<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package stepOne 
  */
class addContactIntoSitemanaController
{
        public $aLayout = array('createupdatelists' => false,'createjobandjobthreads' => false,'createexport' => false,'exportstatus' => false,'downloadcontactexport' => false,'csvtodatabase' => false,'updateintoongage' => false,'addcontactintositemana' => false,'retryfailedjobs'=>false, 'limitreachaddcontactintositemana'=>false, 'leadalert'=> false);
        public $aLoginRequired = array('createupdatelists' => false,'createjobandjobthreads' => false,'createexport' => false,'exportstatus' => false,'downloadcontactexport' => false,'csvtodatabase' => false,'updateintoongage' => false,'addcontactintositemana' => false,'retryfailedjobs'=>false, 'limitreachaddcontactintositemana'=>false, 'leadalert'=> false);
        private $dbConfig=[];

        public function __construct() 
        {
                date_default_timezone_set('America/New_York'); // Set timezone to Eastern Time (EDT)
                global $sAction;
                global $oUser;
                global $oSession;
                if ($this->aLoginRequired[$sAction]) 
                {
                    if (!$oUser->isLoggedin()) 
                    {
                        redirect(getConfig('siteUrl') . '/' . getConfig('loginModule') . '/' . getConfig('loginAction'));
                    }
                }
                $this->dbConfig=array(
                        'dbHost' => getConfig('dbHost'),
                        'dbUser' => getConfig('dbUser'),
                        'dbPassword' => getConfig('dbPassword'),
                        'dbName' => getConfig('dbName')
                );
        }
        public function callCreateUpdateLists()
        {
                try{
                        // Define initial conditions for existing lists
                        $oListId = array('*');
                        $sCondition = 'activated = 1 AND deleted = 0';

                        // Instantiate Lists object and retrieve existing lists from the database
                        $oLists = new lists($this->dbConfig);
                        $aListQuery = $oLists->getLists($oListId, $sCondition);

                        // Check if there are existing lists
                        if (!empty($aListQuery)) {
                                // Initialize arrays for existing and Ongage lists
                                $aCurrentLists = [];
                                $aOngageLists = [];
                                $sListName = [];

                                // Populate array with existing lists
                                foreach ($aListQuery as $aLists) {
                                        $aCurrentLists[] = $aLists['list_id'];
                                }

                                try{
                                        // Instantiate Ongage object and retrieve lists from Ongage API
                                        $oOngage = new ongage(
                                                array(
                                                        'username' => getConfig('username'),
                                                        'password' => getConfig('password'),
                                                        'account_code' => getConfig('account_code')
                                                )
                                        );
                                        $responseRaw = $oOngage->GetLists('/lists');
                                        $responseRaw = json_decode($responseRaw, true);
                                } catch (\Exception $e) {
                                        $path=getConfig('rootDir');
                                        file_put_contents($path.'/sitemana_logs/database_sql_error_addcotactintositemana.txt', 'There is issue in fetch lists from ongage api '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                                }

                                // Populate arrays with Ongage lists
                                foreach ($responseRaw['payload'] as $aLists) {
                                        $aOngageLists[] = $aLists['id'];
                                        $sListName[$aLists['id']] = $aLists['name'];
                                }

                                // Identify lists to insert and delete
                                $aInsertLists = array_diff($aOngageLists, $aCurrentLists);
                                $aDeletedLists = array_diff($aCurrentLists, $aOngageLists);
                                $currentDate = date('Y-m-d');
                                $oSendMail = new faultTolerance($this->dbConfig);

                                // Insert new lists
                                if (!empty($aInsertLists)) {
                                        $aInsertValues = [];
                                        $aInsertFields = array(
                                                'list_id',
                                                'list_name',
                                                'activated',
                                                'deleted'
                                        );

                                        $oListId = array('*');
                                        foreach ($aInsertLists as $aLists) {
                                                $aInsertValues[0] = array($aLists, $sListName[$aLists],0,0);
                                                $oLists->insertUpdateLists($aInsertFields, $aInsertValues);

                                                $sCondition = 'activated = 0 AND deleted = 0 AND list_id="'.$aLists.'"';
                                                $aListQuery = $oLists->getLists($oListId, $sCondition);

                                                if(empty($aListQuery)){
                                                        //Notify developers and client
                                                        $oSendMail->notifyDevelopersOnAddLists(
                                                                $aLists,
                                                                $sListName[$aLists]
                                                        );
                                                }
                                        }
                                }

                                // Update database for deleted lists
                                if (!empty($aDeletedLists)) {
                                        $aUpdatedValues = [];
                                        $aUpdatedFields = array(
                                                'list_id',
                                                'deleted',
                                                'deleted_at'
                                        );
                                        foreach ($aDeletedLists as $aLists) {
                                                $aUpdatedValues[0] = array(
                                                        $aLists,
                                                        '1',
                                                        $currentDate
                                                );
                                                $oLists->insertUpdateLists($aUpdatedFields, $aUpdatedValues);

                                                $oSendMail->notifyDevelopersOnDeleteLists(
                                                        $aLists,
                                                        $sListName[$aLists]
                                                );
                                        }
                                }
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/sitemana_logs/database_sql_error_addcotactintositemana.txt', 'There is issue in database or in function createupdatelists '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        public function callCreateJobAndJobthreads() 
        {
                try{
                        $aFields = array('*');
                        $sCondition = ' activated = 1
                                AND
                                        deleted = 0
                                AND
                                        ongage_active_segment_id IS NOT NULL';
                        $oOngageList = new ongageList($this->dbConfig);
                        $aOnagageListRecords = $oOngageList->getLists($aFields, $sCondition);

                        if(count($aOnagageListRecords)>0) {
                                $oJobs = new job($this->dbConfig);
                                $oJobThreads = new jobThread($this->dbConfig);
                                foreach($aOnagageListRecords as $record)
                                {
                                        $aJobValues = [];
                                        $aLists = $record['list_id'];
                                        $aJobFields = array('id_list','type');
                                        $aJobValues[0] = array($aLists,'add_contact') ;
                                        $nLastInsterJobId = $oJobs->insertUpdateJobs($aJobFields,$aJobValues);  
                                        
                                        $aJobThreadValues = [];
                                        $aJobThreadFields = ['id_list','id_jobs','type'];
                                        $aJobThreadValues[0] = [$aLists,$nLastInsterJobId,'add_contact'];
                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
                        
                                }
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/sitemana_logs/database_sql_error_addcotactintositemana.txt', 'There is issue in database or in function createjobjobthread '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        } 
        public function callCreateExport() 
        {
                try {
                        $aFields = array('jobs.*','job_threads.*');
                        $sCondition = "  jobs.activated = 1 
                                AND
                                        jobs.deleted = 0
                                AND
                                        jobs.status = 1001
                                AND
                                        jobs.type = 'add_contact'
                                AND
                                        job_threads.type = 'add_contact'
                                AND
                                        job_threads.status = 2010";
                        
                        $oJobThreads = new jobThread($this->dbConfig);
                        $aJobAndJobThreadRecords = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);

                        if (getConfig('concurrencyForContact') >= count($aJobAndJobThreadRecords)) {       
                                $aFields = array('jobs.*','job_threads.*');
                                $sCondition = "  jobs.activated = 1 
                                        AND
                                                jobs.deleted = 0
                                        AND
                                                jobs.status = 1001
                                        AND
                                                jobs.type = 'add_contact'
                                        AND
                                                job_threads.type = 'add_contact'
                                        AND
                                                job_threads.status = 2001
                                        LIMIT 1";
                                
                                $aJobAndJobThreadData = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);
                                
                                if (!empty($aJobAndJobThreadData)) {
                                        $aJobThreadValues = [];
                                        $aJobThreadFields = ['id','id_jobs','status'];
                                        $aJobThreadValues[] = array(
                                                                $aJobAndJobThreadData[0]['id'],
                                                                $aJobAndJobThreadData[0]['id_jobs'],
                                                                '2005'
                                                                );
                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
                                
                                        $nListId = $aJobAndJobThreadData[0]['id_list'];
                                        $aFields = array('*');
                                        $sCondition = 'list_id ='.$nListId;
                                        $oLists = new ongageList($this->dbConfig);
                                        $aListData = $oLists->getLists($aFields, $sCondition);

                                        if(!empty($aListData[0]['ongage_active_segment_id']))
                                        {
                                                $apiCallSuccess = false;
                                                try {
                                                $nSegmentId = $aListData[0]['ongage_active_segment_id'];
                                                $sFilename = 'Sitemana-'.$nSegmentId.'-'.time();
                                                $request = array(
                                                                "name" => $sFilename,
                                                                "file_format" => "csv",
                                                                "segment_id" => array($nSegmentId),
                                                                "fields_selected" => array("email"),
                                                                "status" => array("active")
                                                        );

                                                $oOngage = new ongage(
                                                        array(
                                                                'username' => getConfig('username'),
                                                                'password' => getConfig('password'),
                                                                'account_code' => getConfig('account_code')
                                                        )
                                                );
                                                $responseRaw = $oOngage->CreateExport($nListId,$request);
                                                $responseRaw = json_decode($responseRaw,true);

                                                $apiCallSuccess = true;
                                                }catch (\Exception $e) {
                                                        $aJobThreadValues = [];
                                                        $aJobThreadFields = ['id','id_jobs','status','last_status'];
                                                        $aJobThreadValues[] = array(
                                                                                $aJobAndJobThreadData[0]['id'],
                                                                                $aJobAndJobThreadData[0]['id_jobs'],
                                                                                '9001',
                                                                                '2005'
                                                                                );
                                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);

                                                        $oJobs = new job($this->dbConfig);

                                                        $aJobValues = [];
                                                        $aJobFields = ['id','status'];
                                                        $aJobValues[] = array(
                                                                                $aJobAndJobThreadData[0]['id'],
                                                                                '9001'
                                                                                );
                                                        $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
                                                }
                                        }
                                        if ($apiCallSuccess){
                                                $aJobThreadValues = [];
                                                $aJobThreadFields = ['id','id_jobs','status','process_only_after','payload'];
                                                $aJobThreadValues[] = array(
                                                                                $aJobAndJobThreadData[0]['id'],
                                                                                $aJobAndJobThreadData[0]['id_jobs'],
                                                                                '2010',
                                                                                $responseRaw['payload']['created'],
                                                                                json_encode($responseRaw['payload'])
                                                                        );
                                                $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
                                        }
                                }
                        
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/sitemana_logs/database_sql_error_addcotactintositemana.txt', 'There is issue in database or in function createexport '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        public function callExportStatus()
        {
                try {
                        $aFields = array('jobs.*','job_threads.*');
                        $sCondition = "  jobs.activated = 1 
                                AND
                                        jobs.deleted = 0
                                AND
                                        jobs.status = 1001
                                AND
                                        jobs.type = 'add_contact'
                                AND
                                        job_threads.status = 2010
                                AND
                                        job_threads.type = 'add_contact'       
                                ORDER BY
                                        job_threads.process_only_after
                                LIMIT 1";
                        $oJobThreads = new jobThread($this->dbConfig);
                        $aJobAndJobThread = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);
                        if(!empty($aJobAndJobThread[0]['payload'])){
                        
                                $oJsonData =json_decode($aJobAndJobThread[0]['payload'],true);
                                $oReportId = $oJsonData['id'];
                        
                                $apiCallSuccess = false;
                                try {
                                        $oOngage = new ongage(
                                                array(
                                                'username' => getConfig('username'),
                                                'password' => getConfig('password'),
                                                'account_code' => getConfig('account_code')
                                                )
                                        );
                                        $responseRaw = $oOngage->contactExportStatus($oReportId);
                                        $responseRaw = json_decode($responseRaw,true);
                                        $apiCallSuccess = true;
                                }
                                catch (\Exception $e) {
                                        $aJobThreadValues = [];
                                        $aJobThreadFields = ['id','id_jobs','status','last_status'];
                                        $aJobThreadValues[] = array(
                                                                $aJobAndJobThread[0]['id'],
                                                                $aJobAndJobThread[0]['id_jobs'],
                                                                '9001',
                                                                '2010'
                                                                );
                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);

                                        $oJobs = new job($this->dbConfig);

                                        $aJobValues = [];
                                        $aJobFields = ['id','status'];
                                        $aJobValues[] = array(
                                                                $aJobAndJobThread[0]['id'],
                                                                '9001'
                                                                );
                                        $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
                                }
                        
                                if($apiCallSuccess)
                                {
                                        if($responseRaw['payload']['status_desc'] == 'Completed')
                                        {
                                                $aJobThreadValues = [];
                                                $aJobThreadFields = array(
                                                                        'id',
                                                                        'id_jobs',
                                                                        'status',
                                                                        'payload'
                                                                        );
                                                $aJobThreadValues[] = array(
                                                                        $aJobAndJobThread[0]['id'],
                                                                        $aJobAndJobThread[0]['id_jobs'],
                                                                        '2015',
                                                                        json_encode($responseRaw['payload'])
                                                                        );
                                                                
                                                $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
                                        }  
                                        else
                                        {
                                                $oJobs = new job($this->dbConfig);
                                                $aFields = array('*');
                                                $sCondition = "  id=".$aJobAndJobThread[0]['id_jobs'];
                                                $aJobQuery = $oJobs->getJobs($aFields, $sCondition);

                                                if($aJobQuery[0]['attempts'] >= 3){
                                                        $oSendMail = new faultTolerance($this->dbConfig);
                                                        $oSendMail->notifyDevelopersOnFailure(
                                                            $aJobAndJobThread[0]['id_jobs'],
                                                            2010,
                                                            $aJobAndJobThread[0]['type']
                                                        );
                                                        $this->updateJobAndJobThreadStatus($aJobAndJobThread[0]['id_jobs'], '9005', '9005');
                                                        return; // exit the function
                                                }
                                                //Add attempts with one increment.
                                                $sCondition =  "update jobs set attempts=attempts+1 where id=".$aJobAndJobThread[0]['id_jobs'];
                                                $oJobs->executeQuery($sCondition);
                                        
                                                //add 20 mins to created time therfore can't handle this request before 20 min. 
                                                $oTime = $oJsonData['created'];
                                                $sTimeDelay = $oTime + getconfig('doNotSendOngageRequestFor');
                                                $aJobThreadValues = [];
                                                $aJobThreadFields = array(
                                                                        'id',        
                                                                        'id_jobs',
                                                                        'process_only_after'
                                                                        );
                                                $aJobThreadValues[] = array(
                                                                        $aJobAndJobThread[0]['id'],
                                                                        $aJobAndJobThread[0]['id_jobs'],
                                                                        $sTimeDelay
                                                                        );
                                                $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
                                        }  
                                }
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/sitemana_logs/database_sql_error_addcotactintositemana.txt', 'There is issue in database or in function exportstatus '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }

        /**
         *Download Active contact
         *  
        */ 
        public function callDownloadContactExport()
        {
                try{
                        $aFields = array('jobs.*','job_threads.*');
                        $sCondition = "  jobs.activated = 1 
                                AND
                                        jobs.deleted = 0
                                AND
                                        jobs.status = 1001
                                AND
                                        jobs.type = 'add_contact'
                                AND
                                        job_threads.type = 'add_contact'
                                AND
                                        job_threads.status = 2015
                                LIMIT 1";
                        
                        $oJobThreads = new jobThread($this->dbConfig);
                        $aJobAndJobThread = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);
                        if(!empty($aJobAndJobThread[0]['payload']))
                        {
                                $oJsonData = json_decode($aJobAndJobThread[0]['payload'],true);
                                $nExportId = $oJsonData['id'];
                                $sFilename = date('s').'_'.$nExportId;
                                $apiCallSuccess = false;
                                try{
                                        $oOngage = new ongage(
                                                array(
                                                'username' => getConfig('username'),
                                                'password' => getConfig('password'),
                                                'account_code' => getConfig('account_code')
                                                )
                                        );
                                        $oOngage->downloadExport($nExportId,$sFilename);
                                        $apiCallSuccess = true;
                                } 
                                catch (\Exception $e) {
                                        $aJobThreadValues = [];
                                        $aJobThreadFields = ['id','id_jobs','status','last_status'];
                                        $aJobThreadValues[] = array(
                                                                $aJobAndJobThread[0]['id'],
                                                                $aJobAndJobThread[0]['id_jobs'],
                                                                '9001',
                                                                '2015'
                                                                );
                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);

                                        $oJobs = new job($this->dbConfig);

                                        $aJobValues = [];
                                        $aJobFields = ['id','status'];
                                        $aJobValues[] = array(
                                                                $aJobAndJobThread[0]['id'],
                                                                '9001'
                                                                );
                                        $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
                                }
                                
                                if($apiCallSuccess){
                                        //unzip process
                                        $zip = new ZipArchive;
                                        $res = $zip->open(getconfig('rootDir').'/uploads/Contacts/'.$sFilename.'.zip');
                                        if ($res === TRUE) 
                                        {
                                                $zip->extractTo(getconfig('rootDir').'/uploads/Contacts/');
                                                $zip->close();
                                                unlink(getconfig('rootDir').'/uploads/Contacts/'.$sFilename.'.zip');
                                        }

                                        $aJobThreadValues = [];
                                        $aJobThreadFields = array(
                                                                'id',
                                                                'id_jobs',
                                                                'status'
                                                                );
                                        $aJobThreadValues[] = array(
                                                                $aJobAndJobThread[0]['id'],
                                                                $aJobAndJobThread[0]['id_jobs'],
                                                                '2020'
                                                                );
                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);   
                                }
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/sitemana_logs/database_sql_error_addcotactintositemana.txt', 'There is issue in database or in function downloadexport '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        /**
         * CSV To Database
         */
        public function callCsvToDatabase(){
                try{
                        $aFields = array('jobs.status','job_threads.*');
                        $sCondition = "  jobs.activated = 1 
                                AND
                                        jobs.deleted = 0
                                AND
                                        jobs.status = 1001
                                AND
                                        jobs.type = 'add_contact'
                                AND        
                                        job_threads.type = 'add_contact'
                                AND
                                        job_threads.status = 2020
                                LIMIT 1"; 
                        $oJobThreads = new jobThread($this->dbConfig);
                        $aJobAndJobThread = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);

                        if(!empty($aJobAndJobThread[0]['payload']))
                        {

                                $aJsonData = json_decode($aJobAndJobThread[0]['payload'],true);
                                $explod = explode('.',$aJsonData['filename'],-1);
                                $impload = implode('.',$explod);
                                $sFilename = $impload.'.csv';
                                
                                //upload csv into database
                                $sTableName = 'active_contacts';
                                $sIdJobThread = $aJobAndJobThread[0]['id'];
                                $nListId = $aJobAndJobThread[0]['id_list'];
                                $sPath = getconfig('rootDir').'/uploads/Contacts/'.$sFilename;
                                $oJobThreads->csvToDatabase($sPath,$sTableName, $sIdJobThread,$nListId);
                        
                                //update job thread status
                                $aJobThreadValues = [];
                                $aJobThreadFields = array(
                                                        'id',
                                                        'id_jobs',
                                                        'status',
                                                        );
                                $aJobThreadValues[] = array(
                                                        $aJobAndJobThread[0]['id'],
                                                        $aJobAndJobThread[0]['id_jobs'],
                                                        '2025',
                                                        );
                                $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
                        } 
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/sitemana_logs/database_sql_error_addcotactintositemana.txt', 'There is issue in database or in function csvtodatabase '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }

        public function callUpdateIntoOngage()
        {
                try{
                        $aFields = array('jobs.status','job_threads.*');
                        $sCondition = " jobs.activated = 1
                                AND
                                        jobs.deleted = 0
                                AND
                                        jobs.status = 1001
                                AND
                                        jobs.type = 'add_contact'
                                AND        
                                        job_threads.type = 'add_contact'
                                AND
                                        job_threads.status = 2025
                                LIMIT 1"; 
                        $oJobThreads = new jobThread($this->dbConfig);
                        $aJobAndJobThread = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);

                        $sTableName = 'active_contacts';
                        $aFields = array('email');
                        $sCondition ='  id_job_threads ='.$aJobAndJobThread[0]['id'].'
                                AND
                                        processed = 0
                                LIMIT 1';
                        $aContactQuery = $oJobThreads->select($sTableName,$aFields,$sCondition);

                        if(count($aContactQuery) == 0)
                        {
                                $oJobs = new job($this->dbConfig);

                                //Update job status
                                $aJobValues = [];
                                $aJobFields = array('id','status');
                                $aJobValues[] = [
                                        $aJobAndJobThread[0]['id_jobs'],
                                        '1005'
                                ];
                                $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
                                $aJobThreadValues = [];
                                $aJobThreadFields = array(
                                                        'id',
                                                        'id_jobs',
                                                        'status',
                                                        'payload'
                                                        );
                                $aJobThreadValues[] = [
                                        $aJobAndJobThread[0]['id'],
                                        $aJobAndJobThread[0]['id_jobs'],
                                        '2030'
                                ];
                                                        
                                $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
                        }
                        else
                        {
                                if(!empty($aJobAndJobThread[0]['payload']))
                                {
                                        $aJsonData = json_decode($aJobAndJobThread[0]['payload'],true);
                                        $explod = explode('.',$aJsonData['filename'],-1);
                                        $impload = implode('.',$explod);
                                        $sFilename = $impload.'.csv';

                                        $file_handle = fopen(getconfig('rootDir').'/uploads/Contacts/'.$sFilename, 'r+');
                                        $csvData = array();
                                        $row = 0;

                                        while (($data = fgetcsv($file_handle, 1000, ",")) !== FALSE) 
                                        {
                                                if ($row == 0) 
                                                {
                                                        $row++;
                                                        array_push($data, "sitemana");
                                                        $csvData[] = $data;
                                                } 
                                                else 
                                                {
                                                        array_push($data, "1");
                                                        $csvData[] = $data;
                                                }
                                        }
                                        fclose($file_handle);

                                        $file_handle = fopen(getconfig('rootDir').'/uploads/Contacts/'.$sFilename, 'w+');
                                        foreach($csvData as $line) {
                                                fputcsv($file_handle, $line);
                                        }
                                        fclose($file_handle);
                                        $apiCallSuccess = false;

                                        try{
                                                $oListId = $aJobAndJobThread[0]['id_list'];  
                                                $request = array(
                                                        "file_url"=>getconfig('siteUrl').'/mark_lop_cross_pollination/uploads/Contacts/'.$sFilename,
                                                        "csv_delimiter"=> ",",
                                                        "import_type" => "Default",
                                                        "import_action" => "add",
                                                        "overwrite"=> true
                                                );
                                                $oOngage = new ongage(
                                                        array(
                                                        'username' => getConfig('username'),
                                                        'password' => getConfig('password'),
                                                        'account_code' => getConfig('account_code')
                                                        )
                                                );
                                                $responseRaw =  $oOngage->CURLMethod('post', '/import', $oListId, $request);
                                                $responseRaw = json_decode($responseRaw,true);
                                                $apiCallSuccess = true;
                                        }
                                        catch (\Exception $e) {
                                                $aJobThreadValues = [];
                                                $aJobThreadFields = ['id','id_jobs','status','last_status'];
                                                $aJobThreadValues[] = array(
                                                                        $aJobAndJobThread[0]['id'],
                                                                        $aJobAndJobThread[0]['id_jobs'],
                                                                        '9001',
                                                                        '2025'
                                                                        );
                                                $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
        
                                                $oJobs = new job($this->dbConfig);
        
                                                $aJobValues = [];
                                                $aJobFields = ['id','status'];
                                                $aJobValues[] = array(
                                                                        $aJobAndJobThread[0]['id'],
                                                                        '9001'
                                                                        );
                                                $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
                                        }
                                        
                                        if($apiCallSuccess)
                                        {
                                                $aJobThreadValues = [];
                                                $aJobThreadFields = array(
                                                                        'id',
                                                                        'id_jobs',
                                                                        'status',
                                                                        'payload'
                                                                        );
                                                $aJobThreadValues[] = array(
                                                                        $aJobAndJobThread[0]['id'],
                                                                        $aJobAndJobThread[0]['id_jobs'],
                                                                        '2030',
                                                                        json_encode($responseRaw['payload'])
                                                                        );
                                                                        
                                                $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
                                                
                                        }
                                }
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/sitemana_logs/database_sql_error_addcotactintositemana.txt', 'There is issue in database or in function updateintoongage '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        public function callAddContactIntoSitemana(){
                try{
                        $aFields = array('jobs.status','job_threads.*');
                        $sCondition = " jobs.activated = 1
                                AND
                                        jobs.deleted = 0
                                AND
                                        jobs.status = 1001
                                AND
                                        jobs.type = 'add_contact'
                                AND        
                                        job_threads.type = 'add_contact'
                                AND
                                        job_threads.status = 2030
                                LIMIT 1"; 
                        $oJobThreads = new jobThread($this->dbConfig);
                        $aJobAndJobThread = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);
                        if(!empty($aJobAndJobThread)){
                                $oActiveContacts = new activeContact($this->dbConfig);
                                $aFields = array('DISTINCT(email),id');
                                $sCondition = 'id_list ='. $aJobAndJobThread[0]['id_list'] .' AND processed = 0
                                                LIMIT 250';
                        
                                $aActiveData = $oActiveContacts->getActiveContacts($aFields,$sCondition);

                                if(!empty($aActiveData)){
                                        $oSitemana = new sitemana($this->dbConfig);
                                        $aRequestForAddContact = [];
                                        $aRequestContactIds = [];
                                        $aRequestForAddContact['campaignId'] = "657c6138456e5818b27f354d";
                                        $aRequestForAddContact['emails'] = [];
                                        foreach($aActiveData as $key => $contactsData) 
                                        {
                                                $aRequestForAddContact['emails'][] = $contactsData['email'];
                                                $aRequestContactIds[] = $contactsData['id'];       
                                        } 
                                
                                        $jSitemanaResponse = $oSitemana->AddIntoSitemana($aRequestForAddContact);
                                        $aSitemanaResponse = json_decode($jSitemanaResponse,TRUE);
                
                                        if(empty($aSitemanaResponse)){
                                                $nProcessed = 1;
                                                $oActiveContacts->updateMultipleContacts($aRequestContactIds,$nProcessed);
                                        }else{
                                                $path=getConfig('rootDir');
                                                file_put_contents($path.'/sitemana_logs/failed_sitemana_contacts.txt', 'Api call for add contact into sitemana failed for : '. json_encode($aRequestForAddContact['emails']) . ' reason is : '.json_encode($aSitemanaResponse).date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                                                $nProcessed = 2;
                                                $oActiveContacts->updateMultipleContacts($aRequestContactIds,$nProcessed);
                                        }
                                }
                                if($aActiveData < 250 || empty($aActiveData))
                                {
                                        $oJobs = new job($this->dbConfig);

                                        //Update job status
                                        $aJobValues = [];
                                        $aJobFields = array('id','status');
                                        $aJobValues[] = [
                                                $aJobAndJobThread[0]['id_jobs'],
                                                '1005'
                                        ];
                                        $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
                                }
                        }
                        
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/sitemana_logs/database_sql_error_addcotactintositemana.txt', 'There is issue in database or in function createcsvforsitemana '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }

        public function callLimitReachAddContactIntoSitemana(){
                try{
                        $sTableName = 'limit_after_leads';
                        $sFields = array('id','email','created_at','processed','retry');
                        $sCondition = 'processed = 0 AND retry < 3 LIMIT 250';
                        
                        $oSitemana = new sitemana($this->dbConfig);
                        // Fetch the updated list data
                        $aLimitReachContacts = $oSitemana->getSelect($sTableName, $sFields, $sCondition, "ARRAY");
                        if(!empty($aLimitReachContacts)){
                                $oSitemana = new sitemana($this->dbConfig);
                                $aRequestForAddContact = [];
                                $aRequestContactIds = [];
                                $aRequestForAddContact['campaignId'] = "657c6138456e5818b27f354d";
                                $aRequestForAddContact['emails'] = [];
                                foreach($aLimitReachContacts as $key => $contactsData) 
                                {
                                        $aRequestForAddContact['emails'][] = $contactsData['email'];
                                        $aRequestContactIds[] = $contactsData['id'];       
                                } 
                                $jSitemanaResponse = $oSitemana->AddIntoSitemana($aRequestForAddContact);
                                $aSitemanaResponse = json_decode($jSitemanaResponse,TRUE);

                                if(empty($aSitemanaResponse)){
                                        $nProcessed = 1;
                                        $sTableName = 'limit_after_leads';
                                        $sCritearia = "id IN (". implode(',',$aRequestContactIds).")";
                                        $sUpdateData = 'processed = '.$nProcessed.', retry = retry+1';
                                        $oSitemana->update($sUpdateData,$sTableName,$sCritearia);
                                }else{
                                        $path=getConfig('rootDir');
                                        file_put_contents($path.'/sitemana_logs/failed_sitemana_after_leadcontacts.txt', 'Api call for add after leads contact into sitemana failed for : '. json_encode($aRequestForAddContact['emails']) . ' reason is : '.json_encode($aSitemanaResponse).date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                                        session_start();
                                        $_SESSION['apifail']++;
                                        // Check if the count is less than 10
                                        if ($_SESSION['count'] > 10) {
                                                $oSendMail = new faultTolerance($this->dbConfig);
                                                $oSendMail->notifyDevelopersOnFailure(". implode(',',$aRequestContactIds).", '0', 'after_leadcontacts');
                                        }
                                }
                                // End the session
                                session_write_close();
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/sitemana_logs/database_sql_error_addcotactintositemana.txt', 'There is issue in database or in function createcsvforsitemana '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        public function callRetryFailedJobs() {
                try{
                        $aFields = array('jobs.*', 'job_threads.*');
                        $sCondition = " jobs.status = 9001
                                AND
                                job_threads.status = 9001
                                LIMIT 1"; 

                        $oJobThreads = new jobThread($this->dbConfig);
                        $aJobAndJobThread = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);
                        if(!empty($aJobAndJobThread)){
                                $nJobId = $aJobAndJobThread[0]['id_jobs'];
                                $sType = $aJobAndJobThread[0]['type'];

                                $oSendMail = new faultTolerance($this->dbConfig);
                                if ($aJobAndJobThread[0]['retry'] >= 3) {
                                $oSendMail->notifyDevelopersOnFailure(
                                        $aJobAndJobThread[0]['id_jobs'],
                                        $aJobAndJobThread[0]['last_status'],
                                        $aJobAndJobThread[0]['type']
                                );
                                $this->updateJobAndJobThreadStatus($nJobId, '9005', '9005');
                                return; // exit the function
                                }
                        
                                switch ($sType) {
                                case 'add_contact':
                                        if ($aJobAndJobThread[0]['last_status'] == '2005') {
                                                $this->updateJobAndJobThreadStatus($nJobId, '2001', '1001');
                                        } elseif ($aJobAndJobThread[0]['last_status'] == '2010') {
                                                $this->updateJobAndJobThreadStatus($nJobId, '2010', '1001');
                                        } elseif ($aJobAndJobThread[0]['last_status'] == '2015'){
                                                $this->updateJobAndJobThreadStatus($nJobId, '2015', '1001');
                                        } elseif ($aJobAndJobThread[0]['last_status'] == '2025'){
                                                $this->updateJobAndJobThreadStatus($nJobId, '2025', '1001');
                                        }
                                        break;
                                case 'ibm_reengage':
                                        if ($aJobAndJobThread[0]['last_status'] == '2005') {
                                                $this->updateJobAndJobThreadStatus($nJobId, '2001', '1001');
                                        } elseif ($aJobAndJobThread[0]['last_status'] == '2010') {
                                                $this->updateJobAndJobThreadStatus($nJobId, '2010', '1001');
                                        } elseif ($aJobAndJobThread[0]['last_status'] == '2015'){
                                                $this->updateJobAndJobThreadStatus($nJobId, '2015', '1001');
                                        } elseif ($aJobAndJobThread[0]['last_status'] == '2025'){
                                                $this->updateJobAndJobThreadStatus($nJobId, '2025', '1001');
                                        }
                                        break;
                                // Add more cases for other types if needed
                                default:
                                        $oSendMail->notifyDevelopersOnFailure($nJobId, $aJobAndJobThread[0]['last_status'], $sType);
                                        break;
                                }
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/sitemana_logs/database_sql_error_addcotactintositemana.txt', 'There is issue in database or in function retryfailedjobs '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }

        public function callLeadalert(){
                try{
                       
                        $sTableName = 'sitemana_leads';
                        $sFields = array('COUNT(*) as count');
                        $sCondition = 'Date(created) >= "'.date('Y-m-d').'"';
                        
                        $oSitemana = new sitemana($this->dbConfig);
                        // get last 24 hurs leads count
                        $sLeadcount = $oSitemana->getSelect($sTableName, $sFields, $sCondition, "ROW");
                        if($sLeadcount['count'] == 0)
                        {
                                $oSendMail = new faultTolerance($this->dbConfig);
                                $oSendMail->notifyLeadsCount();
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/sitemana_logs/database_sql_error_addcotactintositemana.txt', 'There is issue in database or in function leadalert '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }

        private function updateJobAndJobThreadStatus($jobId, $jobThreadStatus, $jobStatus) {
                $oJobThreads = new jobThread($this->dbConfig);
            
                $aJobThreadValues = [];
                $aJobThreadFields = array('id', 'status');
                $aJobThreadValues[] = [$jobId, $jobThreadStatus];
                $oJobThreads->insertUpdateJobThreads($aJobThreadFields, $aJobThreadValues);
            
                $oJobs = new job($this->dbConfig);
            
                $aJobValues = [];
                $aJobFields = array('id', 'status', 'retry');
                $aJobValues[] = [$jobId, $jobStatus, 'retry+1'];
                $oJobs->insertUpdateJobs($aJobFields, $aJobValues);
        }
            
}