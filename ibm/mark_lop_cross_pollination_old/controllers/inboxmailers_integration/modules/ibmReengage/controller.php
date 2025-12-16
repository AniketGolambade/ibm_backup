<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package stepOne 
  */
class ibmReengageController
{
        public $aLayout = array('createjobandjobthreads' => false,'createcontactactivity' => false, 'contactactivitystatus' => false, 'downloadcontactactivity' => false, 'createreengagecsv'=>false, 'updateintoongage'=>false);
        public $aLoginRequired = array('createjobandjobthreads' => false,'createcontactactivity' => false, 'contactactivitystatus' => false, 'downloadcontactactivity' => false, 'createreengagecsv'=>false, 'updateintoongage'=>false);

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
        }
        public function callCreateJobAndJobthreads() 
        {
                try{
                        $aFields = array('*');
                        $sCondition = ' activated = 1
                                AND
                                        deleted = 0
                                AND
                                        ongage_reengage_segment_id IS NOT NULL';
                        $oOngageList = new ongageList(
                                array(
                                'dbHost' => getConfig('dbHost'),
                                'dbUser' => getConfig('dbUser'),
                                'dbPassword' => getConfig('dbPassword'),
                                'dbName' => getConfig('dbName')
                                )
                        );
                        $aListData = $oOngageList->getLists($aFields, $sCondition);

                        if(!empty($aListData)) {
                                $oJobs = new job(
                                        array(
                                                'dbHost' => getConfig('dbHost'),
                                                'dbUser' => getConfig('dbUser'),
                                                'dbPassword' => getConfig('dbPassword'),
                                                'dbName' => getConfig('dbName')
                                        )
                                );
                                $oJobThreads = new jobThread(
                                        array(
                                                'dbHost' => getConfig('dbHost'),
                                                'dbUser' => getConfig('dbUser'), 
                                                'dbPassword' => getConfig('dbPassword'),
                                                'dbName' => getConfig('dbName')
                                        )    
                                );
                                foreach($aListData as $record)
                                {
                                        $aJobValues = [];
                                        $aLists = $record['list_id'];
                                        $aJobFields = array('id_list','type');
                                        $aJobValues[0] = array($aLists,'ibm_reengage') ;
                                        $nLastInsterJobId = $oJobs->insertUpdateJobs($aJobFields,$aJobValues);  
                                        
                                        $aJobThreadValues = [];
                                        $aJobThreadFields = ['id_list','id_jobs','type'];
                                        $aJobThreadValues[0] = [$aLists,$nLastInsterJobId,'ibm_reengage'];
                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
                        
                                }
                        }
                } catch (Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/database_sql_error_ibmreengage.txt', 'There is issue in database or in function createjobandjobthread '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        public function callCreateContactActivity()
        {
                try{
                        $aFields = array('jobs.*','job_threads.*');
                        $sCondition = "  jobs.status = 1001
                                AND
                                        jobs.type = 'ibm_reengage'
                                AND
                                        job_threads.type = 'ibm_reengage'
                                AND
                                        job_threads.status = 2010";
                        
                        $oJobThreads = new jobThread(
                                array(
                                        'dbHost' => getConfig('dbHost'),
                                        'dbUser' => getConfig('dbUser'),
                                        'dbPassword' => getConfig('dbPassword'),
                                        'dbName' => getConfig('dbName')
                                )
                        );
                        $aJobAndJobThreadRecords = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);

                        if(getConfig('concurrencyForContact') >= count($aJobAndJobThreadRecords))
                        {       
                                $aFields = array('jobs.*','job_threads.*');
                                $sCondition = "  jobs.status = 1001
                                        AND
                                                jobs.type = 'ibm_reengage'
                                        AND
                                                job_threads.type = 'ibm_reengage'
                                        AND
                                                job_threads.status = 2001
                                        LIMIT 1";
                                
                                $aJobAndJobThreadData = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);

                                if(!empty($aJobAndJobThreadData))
                                {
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
                                        $oLists = new ongageList(
                                                array(
                                                        'dbHost' => getConfig('dbHost'),
                                                        'dbUser' => getConfig('dbUser'),
                                                        'dbPassword' => getConfig('dbPassword'),
                                                        'dbName' => getConfig('dbName')
                                                        )
                                        );
                                        $aListData = $oLists->getLists($aFields, $sCondition);
                                        $sDataPollingDate = $aListData[0]['reengage_polling_date'];
                                        $sInterval = new DateInterval('P15D'); 
                                        $sPreviousDate = date_create($sDataPollingDate)->sub($sInterval)->format('Y-m-d'); 

                                        if(!empty($aListData[0]['ongage_reengage_segment_id']))
                                        {
                                                $apiCallSuccess = false;
                                                try {
                                                        $nFromDate = strtotime($sPreviousDate . ' 00:00:00');
                                                        $nToDate = strtotime($sDataPollingDate . ' 23:59:59');
                                                        $request = array(
                                                        "title"=>'Contact activity from '.$nFromDate.' to '.$nToDate.' for '.$aListData[0]['ongage_reengage_segment_id'], 
                                                        "include_behavior"=>true,
                                                        "filters"=>array(
                                                        "criteria" => array(
                                                                array(
                                                                "field_name"=>"segment",
                                                                "type"=>"segment",
                                                                "operator"=>"=",
                                                                "operand"=>array(
                                                                        $aListData[0]['ongage_reengage_segment_id']     
                                                                ),
                                                                "case_sensitive"=>0,
                                                                "condition"=>"and"
                                                                )
                                                        ),
                                                        "user_type"=>"all",
                                                        "from_date"=>$nFromDate,   
                                                        "to_date"=>$nToDate
                                                        ),
                                                        "combined_as_and"=>true,
                                                        "selected_fields"=>array(
                                                        "email",
                                                        "clicks"
                                                        )
                                                        );

                                                        $oOngage = new ongage(
                                                                array(
                                                                        'username' => getConfig('username'),
                                                                        'password' => getConfig('password'),
                                                                        'account_code' => getConfig('account_code')
                                                                )
                                                        );
                                                        $responseRaw = $oOngage->CreateContactActivity($nListId,$request);
                                                        $responseRaw = json_decode($responseRaw,true);
                                                        $apiCallSuccess = true;
                                                }catch (Exception $e) {
                                                        $aJobThreadValues = [];
                                                        $aJobThreadFields = ['id','id_jobs','status','last_status'];
                                                        $aJobThreadValues[] = array(
                                                                                $aJobAndJobThreadData[0]['id'],
                                                                                $aJobAndJobThreadData[0]['id_jobs'],
                                                                                '9001',
                                                                                '2005'
                                                                                );
                                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);

                                                        $oJobs = new job(
                                                                array(
                                                                        'dbHost' => getConfig('dbHost'),
                                                                        'dbUser' => getConfig('dbUser'),
                                                                        'dbPassword' => getConfig('dbPassword'),
                                                                        'dbName' => getConfig('dbName')
                                                                )
                                                        );

                                                        $aJobValues = [];
                                                        $aJobFields = ['id','status'];
                                                        $aJobValues[] = array(
                                                                                $aJobAndJobThreadData[0]['id'],
                                                                                '9001'
                                                                                );
                                                        $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
                                                }

                                                if($apiCallSuccess){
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
                        }
                } catch (Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/database_sql_error_ibmreengage.txt', 'There is issue in database or in function createcontactactivity '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        public function callContactActivityStatus() 
        {
                try{
                        $aFields = array('jobs.*','job_threads.*');
                        $sCondition = " jobs.status = 1001
                                AND
                                        jobs.type = 'ibm_reengage'
                                AND
                                        job_threads.status = 2010
                                AND
                                        job_threads.type = 'ibm_reengage'       
                                ORDER BY
                                        job_threads.process_only_after
                                LIMIT 1";
                        $oJobThreads = new jobThread(
                                array(
                                        'dbHost' => getConfig('dbHost'),
                                        'dbUser' => getConfig('dbUser'),
                                        'dbPassword' => getConfig('dbPassword'),
                                        'dbName' => getConfig('dbName')
                                )
                        );
                        $aJobAndJobThread = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);
                        
                        if(!empty($aJobAndJobThread[0]['payload'])){
                                $oJsonData =json_decode($aJobAndJobThread[0]['payload'],true);
                                $oReportId = $oJsonData['id'];
                                $apiCallSuccess = false;
                                try{
                                        $oOngage = new ongage(
                                                array(
                                                'username' => getConfig('username'),
                                                'password' => getConfig('password'),
                                                'account_code' => getConfig('account_code')
                                                )
                                        );
                                        $responseRaw = $oOngage->contactActivityStatus($oReportId);
                                        $responseRaw = json_decode($responseRaw,true);
                                        $apiCallSuccess = true;
                                }      
                                catch (Exception $e) {
                                        $aJobThreadValues = [];
                                        $aJobThreadFields = ['id','id_jobs','status','last_status'];
                                        $aJobThreadValues[] = array(
                                                                $aJobAndJobThread[0]['id'],
                                                                $aJobAndJobThread[0]['id_jobs'],
                                                                '9001',
                                                                '2010'
                                                                );
                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);

                                        $oJobs = new job(
                                                array(
                                                        'dbHost' => getConfig('dbHost'),
                                                        'dbUser' => getConfig('dbUser'),
                                                        'dbPassword' => getConfig('dbPassword'),
                                                        'dbName' => getConfig('dbName')
                                                )
                                        );

                                        $aJobValues = [];
                                        $aJobFields = ['id','status'];
                                        $aJobValues[] = array(
                                                                $aJobAndJobThread[0]['id'],
                                                                '9001'
                                                                );
                                        $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
                                } 
                        
                                if($apiCallSuccess){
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
                                                $oJobs = new job(
                                                        array(
                                                                'dbHost' => getConfig('dbHost'),
                                                                'dbUser' => getConfig('dbUser'),
                                                                'dbPassword' => getConfig('dbPassword'),
                                                                'dbName' => getConfig('dbName')
                                                                )
                                                );

                                                $aFields = array('*');
                                                $sCondition = "  id=".$aJobAndJobThread[0]['id_jobs'];
                                                $aJobQuery = $oJobs->getJobs($aFields, $sCondition);

                                                if($aJobQuery[0]['attempts'] >= 3){
                                                        $oSendMail = new faultTolerance(
                                                                array(
                                                                        'dbHost' => getConfig('dbHost'),
                                                                        'dbUser' => getConfig('dbUser'),
                                                                        'dbPassword' => getConfig('dbPassword'),
                                                                        'dbName' => getConfig('dbName')
                                                                        )
                                                        );
                                                        $oSendMail->notifyDevelopersOnFailure(
                                                            $aJobAndJobThread[0]['id_jobs'],
                                                            2010,
                                                            $aJobAndJobThread[0]['type']
                                                        );
                                                        //update the status of this thread to failed.
                                                        $aJobThreadValues = [];
                                                        $aJobThreadFields = array(
                                                                                'id',        
                                                                                'id_jobs',
                                                                                'status'
                                                                                );
                                                        $aJobThreadValues[] = array(
                                                                                $aJobAndJobThread[0]['id'],
                                                                                $aJobAndJobThread[0]['id_jobs'],
                                                                                '9005'
                                                                                );
                                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);

                                                        $aJobValues = [];
                                                        $aJobFields = array(
                                                                                'id',
                                                                                'status'
                                                                                );
                                                        $aJobValues[] = array(
                                                                                $aJobAndJobThread[0]['id_jobs'],
                                                                                '9005'
                                                                                );
                                                        $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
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
                } catch (Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/database_sql_error_ibmreengage.txt', 'There is issue in database or in function checkcontactactivitystatus '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        public function callDownloadContactActivity()
        {
                try{
                        $aFields = array('jobs.*','job_threads.*');
                        $sCondition = "  jobs.status = 1001
                                AND
                                        jobs.type = 'ibm_reengage'
                                AND
                                        job_threads.type = 'ibm_reengage'
                                AND
                                        job_threads.status = 2015
                                LIMIT 1";
                        
                        $oJobThreads = new jobThread(
                                array(
                                        'dbHost' => getConfig('dbHost'),
                                        'dbUser' => getConfig('dbUser'),
                                        'dbPassword' => getConfig('dbPassword'),
                                        'dbName' => getConfig('dbName')
                                        )
                        );
                        $aJobAndJobThread = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);
                        if(!empty($aJobAndJobThread[0]['payload']))
                        {
                                $oJsonData = json_decode($aJobAndJobThread[0]['payload'],true);
                                $nContactActivityId = $oJsonData['id'];
                                $sFilename = date('s').'_'.$nContactActivityId;
                                $apiCallSuccess = false;
                                try{
                                        $oOngage = new ongage(
                                                array(
                                                'username' => getConfig('username'),
                                                'password' => getConfig('password'),
                                                'account_code' => getConfig('account_code')
                                                )
                                        );
                                        $oOngage->downloadContactActivity($nContactActivityId,$sFilename);
                                        $apiCallSuccess = true;
                                }catch (Exception $e) {
                                                $aJobThreadValues = [];
                                                $aJobThreadFields = ['id','id_jobs','status','last_status'];
                                                $aJobThreadValues[] = array(
                                                                        $aJobAndJobThread[0]['id'],
                                                                        $aJobAndJobThread[0]['id_jobs'],
                                                                        '9001',
                                                                        '2015'
                                                                        );
                                                $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
        
                                                $oJobs = new job(
                                                        array(
                                                                'dbHost' => getConfig('dbHost'),
                                                                'dbUser' => getConfig('dbUser'),
                                                                'dbPassword' => getConfig('dbPassword'),
                                                                'dbName' => getConfig('dbName')
                                                        )
                                                );
        
                                                $aJobValues = [];
                                                $aJobFields = ['id','status'];
                                                $aJobValues[] = array(
                                                                        $aJobAndJobThread[0]['id'],
                                                                        '9001'
                                                                        );
                                                $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
                                }
                                if($apiCallSuccess){
                                        $aJobThreadValues = [];
                                        $aJobThreadFields = array(
                                                                'id',
                                                                'id_jobs',
                                                                'file_name',
                                                                'status'
                                                                );
                                        $aJobThreadValues[] = array(
                                                                $aJobAndJobThread[0]['id'],
                                                                $aJobAndJobThread[0]['id_jobs'],
                                                                $sFilename,
                                                                '2020'
                                                                );
                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues); 
                                }  
                        }
                } catch (Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/database_sql_error_ibmreengage.txt', 'There is issue in database or in function downloadexport '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        public function callCreateReengageCsv(){
                try{
                        $aFields = array('jobs.*','job_threads.*');
                        $sCondition = " jobs.status = 1001
                                AND
                                        jobs.type = 'ibm_reengage'
                                AND        
                                        job_threads.type = 'ibm_reengage'
                                AND
                                        job_threads.status = 2020
                                LIMIT 1"; 
                        $oJobThreads = new jobThread(
                                array(
                                        'dbHost' => getConfig('dbHost'),
                                        'dbUser' => getConfig('dbUser'),
                                        'dbPassword' => getConfig('dbPassword'),
                                        'dbName' => getConfig('dbName')
                                )
                        );
                        $aJobAndJobThread = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);

                        if(!empty($aJobAndJobThread))
                        {
                                $inputFilePath = getconfig('rootDir').'/uploads/Contacts/'.$aJobAndJobThread[0]['file_name'].'.csv';
                                $outputFilePath = getconfig('rootDir').'/uploads/ReengageCsv/'.$aJobAndJobThread[0]['file_name'].'.csv';

                                //Update csv for ongage
                                $inputFile = fopen($inputFilePath, 'r');
                                $outputFile = fopen($outputFilePath, 'w');
                                $header = fgetcsv($inputFile);
                                $emailColumnIndex = array_search('email', $header);
                                $newHeader = ['email', 'vendor_id'];
                                fputcsv($outputFile, $newHeader);

                                while (($row = fgetcsv($inputFile)) !== false) {
                                        $email = $row[$emailColumnIndex];
                                        $newRow = [$email, 'CLIB'];
                                        fputcsv($outputFile, $newRow);
                                }
                                fclose($inputFile);
                                fclose($outputFile);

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
                } catch (Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/database_sql_error_ibmreengage.txt', 'There is issue in database or in function createreengagecsv '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        public function callUpdateIntoOngage(){
                try{
                        $aFields = array('jobs.*','job_threads.*');
                        $sCondition = " jobs.status = 1001
                                AND
                                        jobs.type = 'ibm_reengage'
                                AND        
                                        job_threads.type = 'ibm_reengage'
                                AND
                                        job_threads.status = 2025
                                LIMIT 1"; 
                        $oJobThreads = new jobThread(
                                array(
                                        'dbHost' => getConfig('dbHost'),
                                        'dbUser' => getConfig('dbUser'),
                                        'dbPassword' => getConfig('dbPassword'),
                                        'dbName' => getConfig('dbName')
                                )
                        );
                        $aJobAndJobThread = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);

                        if(!empty($aJobAndJobThread))
                        {
                                $request = array(
                                        "file_url"=>getconfig('siteUrl').'/mark_lop_cross_pollination/uploads/ReengageCsv/'.$aJobAndJobThread[0]['file_name'].'.csv',
                                        "csv_delimiter"=> ",",
                                        "import_type" => "Default",
                                        "import_action" => "add",
                                        "overwrite"=> true
                                );
                                $apiCallSuccess = false;
                                try{
                                        $oOngage = new ongage(
                                                array(
                                                'username' => getConfig('username'),
                                                'password' => getConfig('password'),
                                                'account_code' => getConfig('account_code')
                                                )
                                        );
                                        $responseRaw =  $oOngage->CURLMethod('post', '/import', $aJobAndJobThread[0]['id_list'], $request);
                                        $responseRaw = json_decode($responseRaw,true);
                                        $apiCallSuccess = true;
                                }catch (Exception $e) {
                                        $aJobThreadValues = [];
                                        $aJobThreadFields = ['id','id_jobs','status','last_status'];
                                        $aJobThreadValues[] = array(
                                                                $aJobAndJobThread[0]['id'],
                                                                $aJobAndJobThread[0]['id_jobs'],
                                                                '9001',
                                                                '2025'
                                                                );
                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);

                                        $oJobs = new job(
                                                array(
                                                        'dbHost' => getConfig('dbHost'),
                                                        'dbUser' => getConfig('dbUser'),
                                                        'dbPassword' => getConfig('dbPassword'),
                                                        'dbName' => getConfig('dbName')
                                                )
                                        );

                                        $aJobValues = [];
                                        $aJobFields = ['id','status'];
                                        $aJobValues[] = array(
                                                                $aJobAndJobThread[0]['id'],
                                                                '9001'
                                                                );
                                        $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
                                }

                                if($apiCallSuccess){
                                        $oLists = new lists([
                                                'dbHost' => getConfig('dbHost'),
                                                'dbUser' => getConfig('dbUser'),
                                                'dbPassword' => getConfig('dbPassword'),
                                                'dbName' => getConfig('dbName')
                                        ]);

                                        $sCurrentDate = date('Y-m-d');
                                        $aListsValues = [];
                                        $aListFields = array(
                                                                'list_id',
                                                                'reengage_polling_date'
                                                                );
                                        $aListsValues[] = array(
                                                                $aJobAndJobThread[0]['id_list'],
                                                                $sCurrentDate
                                                                );
                                        $oLists->insertUpdateLists($aListFields,$aListsValues);
                                        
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

                                        $oJobs = new job([
                                                'dbHost' => getConfig('dbHost'),
                                                'dbUser' => getConfig('dbUser'),
                                                'dbPassword' => getConfig('dbPassword'),
                                                'dbName' => getConfig('dbName')
                                        ]);

                                        $aJobValues = [];
                                        $aJobFields = array('id','status');
                                        $aJobValues[] = [
                                                $aJobAndJobThread[0]['id_jobs'],
                                                '1005'
                                        ];
                                        $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
                                }
                        } 
                }catch (Exception $e) {
                        $path=getConfig('rootDir');
                        file_put_contents($path.'/database_sql_error_ibmreengage.txt', 'There is issue in database or in function updateintoongage '. $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        } 
}