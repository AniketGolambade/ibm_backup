<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package stepOne 
  */
class addContactIntoIbmController
{
        public $aLayout = array('createupdatelists' => false,'createjobandjobthreads' => false,'createexport' => false,'exportstatus' => false,'downloadcontactexport' => false,'csvtodatabase' => false,'updateintoongage' => false,'addconatactintoibm' => false,'retryactivecontacts'=>false,'retryfailedjobs'=>false, 'retryfailedleads'=> false);
        public $aLoginRequired = array('createupdatelists' => false,'createjobandjobthreads' => false,'createexport' => false,'exportstatus' => false,'downloadcontactexport' => false,'csvtodatabase' => false,'updateintoongage' => false,'addconatactintoibm' => false,'retryactivecontacts'=>false,'retryfailedjobs'=>false,'retryfailedleads'=> false);
        private $dbConfig=[];

        public function __construct() 
        {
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
                $oListId = array('*');
                $sCondition = '          activated = 1
                                AND
                                        deleted = 0';

                $oLists = new lists($this->dbConfig);
                $aListQuery = $oLists->getLists($oListId, $sCondition);

                foreach($aListQuery as $aLists)
                {
                        $aCurrentLists[] = $aLists['list_id'];
                }

                $oOngage = new ongage(
                        array(
                           'username' => getConfig('username'),
                           'password' => getConfig('password'),
                           'account_code' => getConfig('account_code')
                        )
                );
                $responseRaw = $oOngage->GetLists('/lists');
                $responseRaw = json_decode($responseRaw,true);
                
                foreach($responseRaw['payload'] as $aLists)
                {
                        $aOngageLists[] = $aLists['id'];
                }
                $aInsertLists = array_diff($aOngageLists,$aCurrentLists);
                $aDeletedLists = array_diff($aCurrentLists,$aOngageLists);
                if(!empty($aInsertLists))
                {
                        foreach($aInsertLists as $aLists)
                        {
                                $aInsertValues = [];
                                $aInsertFields = array('list_id');
                                $aInsertValues[] = array($aLists);
                                $oLists->insertUpdateLists($aInsertFields, $aInsertValues);
                        }
                }
                if(!empty($aDeletedLists))
                {
                        foreach($aDeletedLists as $aLists)
                        {
                                $aUpdatedValues = [];
                                $aUpdatedFields = array(
                                        'list_id',
                                        'activated',
                                        'deleted'
                                );
                                $aUpdatedValues[] = array(
                                                $aLists,
                                                '0',
                                                '1'
                                );
                                $oLists->insertUpdateLists($aUpdatedFields,$aUpdatedValues);
                        }
                } 
        }
        public function callCreateJobAndJobthreads() 
        {
                try{
                        $oJobs = new job($this->dbConfig);
                        $oJobThreads = new jobThread($this->dbConfig);
                        $sQuery = "SELECT date(created_at) AS created_at FROM `jobs` ORDER BY `id` DESC LIMIT 1";
                        $nGetLastDataPollingDate = $oJobs->executeQuery($sQuery);
                        $nGetLastDataPollingDate = $oJobs->getData($nGetLastDataPollingDate);
                        $nLastPollingDate = $nGetLastDataPollingDate[0]['created_at']??'0000-00-00';

                        $aFields = array('count(*) AS count');
                        $sCondition = "  activated = 1 
                                AND
                                        deleted = 0
                                AND
                                        status = 1001
                                AND
                                        date(created_at) = '".$nLastPollingDate."'";
                        
                        $aJobQuery = $oJobs->getJobs($aFields, $sCondition);

                        if($aJobQuery[0]['count']==0)
                        {
                                $aFields = array('*');
                                $sCondition = ' activated = 1
                                        AND
                                                deleted = 0
                                        AND
                                                ongage_active_segment_id IS NOT NULL';
                                $oOngageList = new ongageList($this->dbConfig);
                                $aOnagageListRecords = $oOngageList->getLists($aFields, $sCondition);

                                if(count($aOnagageListRecords)>0) {
                                        $aJobValues = [];
                                        $aJobThreadValues = [];
                                        $aJobFields = array('id_list','type');
                                        $aJobThreadFields = ['id_list','id_jobs','type'];

                                        foreach($aOnagageListRecords as $record)
                                        {
                                                
                                                $aLists = $record['list_id'];
                                                $aJobValues[0] = array($aLists,'add_contact') ;
                                                $nLastInsterJobId = $oJobs->insertUpdateJobs($aJobFields,$aJobValues);  
                                                
                                                $aJobThreadValues[0] = array($aLists,$nLastInsterJobId,'add_contact');
                                                $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
                                        }
                                }
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/ibm_log/database_sql_error_addcotactintoibm.txt', 'There is issue in database or in function createjobjobthread '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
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
                                                $sFilename = 'IBM-ACTIVE-'.$nSegmentId.'-'.time();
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
                        file_put_contents($path.'/ibm_log/database_sql_error_addcotactintoibm.txt', 'There is issue in database or in function createexport '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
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
                        $oJobs = new job($this->dbConfig);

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
                        file_put_contents($path.'/ibm_log/database_sql_error_addcotactintoibm.txt', 'There is issue in database or in function exportstatus '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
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
                        file_put_contents($path.'/ibm_log/database_sql_error_addcotactintoibm.txt', 'There is issue in database or in function downloadexport '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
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
                        file_put_contents($path.'/ibm_log/database_sql_error_addcotactintoibm.txt', 'There is issue in database or in function csvtodatabase '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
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
                        $oJobs = new job($this->dbConfig);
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
                                //Update job status
                                $aJobValues = [];
                                $aJobFields = array('id','status');
                                $aJobValues[] = [
                                        $aJobAndJobThread[0]['id_jobs'],
                                        '1003'
                                ];
                                $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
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
                                                        array_push($data, "IBM");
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
                        file_put_contents($path.'/ibm_log/database_sql_error_addcotactintoibm.txt', 'There is issue in database or in function updateintoongage '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        /**
         *  add contacts from IBM
         */
        public function callAddConatactIntoIbm()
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
                                        job_threads.status = 2030
                                LIMIT 1"; 
                        $oJobThreads = new jobThread($this->dbConfig);
                        $aJobAndJobThread = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);
                        $aJobThreadPayload = json_decode($aJobAndJobThread[0]['payload'],TRUE);

                        $sFilename = $aJobThreadPayload['name'];
                        if(file_exists(getconfig('rootDir').'/uploads/Contacts/'.$sFilename))
                        {
                                unlink(getconfig('rootDir').'/uploads/Contacts/'.$sFilename);
                        }

                        if(!empty($aJobAndJobThread[0]['id'])) 
                        {
                                //Get active data
                                $oActiveContacts = new activeContact($this->dbConfig);

                                $aFields = array('active_contacts.*','lists.ibm_list_id');
                                $sCondition = ' processed = 0 
                                                AND
                                                id_job_threads = '.$aJobAndJobThread[0]['id'].'
                                                LIMIT 
                                                '.getconfig('quotaForIbm'); 
                        
                                $aActiveData = $oActiveContacts->getActiveContacts($aFields,$sCondition);
                                
                                if(count($aActiveData) < getconfig('quotaForIbm')) 
                                {
                                        //Initialize job object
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

                                //call api for add contacts into ibm
                                $oIbm = new ibm();
                                $aRequestForDeleteContact = [];
                                $aRequestContactIds = [];
                                foreach($aActiveData as $key => $contactsData) 
                                {
                                        $aRequestForDeleteContact['list_ids'] = array($contactsData['ibm_list_id']);
                                        $aRequestForDeleteContact['contacts'][] = ["hash" => $contactsData['email_md5']];
                                        $aRequestContactIds[] = $contactsData['id'];         
                                } 
                        
                                $jIbmResponseData = $oIbm->AddIntoIbm($aRequestForDeleteContact);
                                $aIbmResponse = json_decode($jIbmResponseData,TRUE);

                                //store log if ibm request failed 
                                if($aIbmResponse['message'] != 'OK')
                                {
                                        // $sFileName = getConfig('rootDir').'/ibm_log/addcontact_log-'.date("j-n-Y").'.log';
                                        // file_put_contents($sFileName,PHP_EOL.date('m/d/y H:i:s').'->'.$contactsData['ibm_list_id'].'->'.$contactsData['email'].'->'.json_encode($aIbmResponse), FILE_APPEND | LOCK_EX);

                                        $nProcessed = 2;//if contact not add into ibm
                                        $oActiveContacts->updateMultipleContacts($aRequestContactIds,$nProcessed);
                                }
                                else
                                {
                                //Update status with processed = 1 into active_contacts table
                                $nProcessed = 1;
                                $oActiveContacts->updateMultipleContacts($aRequestContactIds,$nProcessed);
                                }
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/ibm_log/database_sql_error_addcotactintoibm.txt', 'There is issue in database or in function addcontactintoibm '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }

        public function callRetryFailedLeads(){
                try{
                        $oActiveContacts = new activeContact($this->dbConfig);
                        $aFields = array('active_contacts.*','lists.ibm_list_id');
                        $sCondition = '         processed = 2 
                                        AND 
                                                retry < 3
                                        AND
                                                date(created_at) >= "2023-12-01"
                                        LIMIT 50'; 
                        $aActiveData = $oActiveContacts->getActiveContacts($aFields,$sCondition);
                        if(!empty($aActiveData)){
                                //call api for add contacts into ibm
                                $oIbm = new ibm();
                                $aRequestForDeleteContact = [];
                                $aRequestContactIds = [];
                                foreach($aActiveData as $key => $contactsData) 
                                {
                                        $aRequestForDeleteContact['list_ids'] = array($contactsData['ibm_list_id']);
                                        $aRequestForDeleteContact['contacts'][] = ["hash" => $contactsData['email_md5']];
                                        $aRequestContactIds[] = $contactsData['id'];         
                                } 
                        
                                $jIbmResponseData = $oIbm->AddIntoIbm($aRequestForDeleteContact);
                                $aIbmResponse = json_decode($jIbmResponseData,TRUE);

                                //store log if ibm request failed 
                                if($aIbmResponse['message'] != 'OK')
                                {
                                        // $sFileName = getConfig('rootDir').'/ibm_log/retry_log-'.date("j-n-Y").'.log';
                                        // file_put_contents($sFileName,PHP_EOL.date('m/d/y H:i:s').'->'.$contactsData['ibm_list_id'].'->'.$contactsData['email'].'->'.json_encode($aIbmResponse), FILE_APPEND | LOCK_EX);

                                        $retryvalue = "retry = retry+1";
                                        $oActiveContacts->updateContacts('active_contacts', $retryvalue, $aRequestContactIds);
                                }
                                else
                                {
                                        //Update status with processed = 1 into active_contacts table
                                        $nProcessed = 1;
                                        $oActiveContacts->updateMultipleContacts($aRequestContactIds,$nProcessed);
                                }
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/ibm_log/database_sql_error_addcotactintoibm.txt', 'There is issue in database or in function retryFailedLeads '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }

        public function callRetryActiveContacts(){
                try{
                        $oActiveContacts = new activeContact($this->dbConfig);
                        $aFields = array('active_contacts.*','lists.ibm_list_id');
                        $sCondition = ' processed = 2
                                        LIMIT 
                                        '.getconfig('quotaForIbm'); 
                
                        $aActiveData = $oActiveContacts->getActiveContacts($aFields,$sCondition);

                        if(!empty($aActiveData)){
                                $oIbm = new ibm();
                                $aRequestForDeleteContact = [];
                                $aRequestContactIds = [];
                                foreach($aActiveData as $key => $contactsData) 
                                {
                                        $aRequestForDeleteContact['list_ids'] = array($contactsData['ibm_list_id']);
                                        $aRequestForDeleteContact['contacts'][] = ["hash" => $contactsData['email_md5']];
                                        $aRequestContactIds[] = $contactsData['id'];         
                                } 
                        
                                $jIbmResponseData = $oIbm->AddIntoIbm($aRequestForDeleteContact);
                                $aIbmResponse = json_decode($jIbmResponseData,TRUE);

                                //store log if ibm request failed 
                                if($aIbmResponse['message'] != 'OK')
                                {
                                        $path=getConfig('rootDir');
                                        file_put_contents($path.'/ibm_log/addcontact_retry_log.txt', date("Y-m-d H:i:s").' -> '.$contactsData['ibm_list_id'].' -> '.$contactsData['email'].' -> '.json_encode($aIbmResponse). PHP_EOL, FILE_APPEND);

                                        $nProcessed = 4;
                                        $oActiveContacts->updateMultipleContacts($aRequestContactIds,$nProcessed);
                                }
                                else
                                {
                                //Update status with processed = 1 into active_contacts table
                                $nProcessed = 3;
                                $oActiveContacts->updateMultipleContacts($aRequestContactIds,$nProcessed);
                                }
                        }
                } catch (\Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/ibm_log/database_sql_error_addcotactintoibm.txt', 'There is issue in database or in function retryactivecontacts '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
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
                        file_put_contents($path.'/ibm_log/database_sql_error_addcotactintoibm.txt', 'There is issue in database or in function retryfailedjobs '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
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