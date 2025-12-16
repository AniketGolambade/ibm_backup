<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package stepOne 
  */
class unsubscribeContactController
{
        public $aLayout = array("index"=>false,'createjobandjobthreads' => false,'createexport' => false,'exportstatus' => false,'downloadcontactexport' => false,'csvtodatabase' => false,'removecontactsfromibm' => false);
        public $aLoginRequired = array("index"=>false,'createjobandjobthreads' => false,'createexport' => false,'exportstatus' => false,'downloadcontactexport' => false,'csvtodatabase' => false,'removecontactsfromibm' => false);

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

        /**
         * Create job and jobthreds at every 24 hours
         */
        public function callCreateJobAndJobthreads() {
      
                //Get lists where activated =1 and deleted = 0
                $aFields = array('*');
                $sCondition = ' activated = 1
                                AND
                                deleted = 0
                                And
                                ongage_inactive_segment_id IS NOT NULL';
                //Initialize ongageList object
                $oOngageList = new ongageList(
                        array(
                                'dbHost' => getConfig('dbHost'),
                                'dbUser' => getConfig('dbUser'),
                                'dbPassword' => getConfig('dbPassword'),
                                'dbName' => getConfig('dbName')
                                )
                );
                $aOnagageListRecords = $oOngageList->getLists($aFields, $sCondition);
                sleep(60);
                if(count($aOnagageListRecords)>0) 
                {
                        //Initialize job object
                        $oJobs = new job([
                                'dbHost' => getConfig('dbHost'),
                                'dbUser' => getConfig('dbUser'),
                                'dbPassword' => getConfig('dbPassword'),
                                'dbName' => getConfig('dbName')
                        ]);

                        //Initialize jobthread object
                        $oJobThreads = new jobThread([
                                        'dbHost' => getConfig('dbHost'),
                                        'dbUser' => getConfig('dbUser'), 
                                        'dbPassword' => getConfig('dbPassword'),
                                        'dbName' => getConfig('dbName')
                                        
                        ]);
                        foreach($aOnagageListRecords as $record)
                        {
                                
                                //insert job data
                                $aJobValues = [];
                                $aLists = $record['list_id'];
                                $aJobFields = array('id_list','type');
                                $aJobValues[] = array($aLists,'remove_contact') ;
                                $nLastInsterJobId = $oJobs->insertUpdateJobs($aJobFields,$aJobValues);  
                                
                                //insert job threds using last created job id
                                $aJobThreadValues = [];
                                $aJobThreadFields = ['id_list','id_jobs','type'];
                                $aJobThreadValues[] = [$aLists,$nLastInsterJobId,'remove_contact'];
                                $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
                 
                        }
                }
        } 

        /**
         * Create contact export which is unsubscribe
         */
        public function callCreateExport() {

                //Get records where jobs.activated =1 and jobs.deleted = 0,jobs.status = 1001,job_threads.status = 2010
                $aFields = array('jobs.*','job_threads.*');
                $sCondition = "  jobs.activated = 1 
                        AND
                                jobs.deleted = 0
                        AND
                                jobs.status = 1001
                        AND
                                jobs.type = 'remove_contact'
                        AND
                                job_threads.type = 'remove_contact'
                        AND
                                job_threads.status = 2010";
                
                //Initialize jobthread object
                $oJobThreads = new jobThread(
                        array(
                                'dbHost' => getConfig('dbHost'),
                                'dbUser' => getConfig('dbUser'),
                                'dbPassword' => getConfig('dbPassword'),
                                'dbName' => getConfig('dbName')
                                )
                );
                $aJobAndJobThreadRecords = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);
           
                //check concurrencyForContact count is greater then count of job and job thread records
                if(getConfig('concurrencyForContact') >= count($aJobAndJobThreadRecords))
                {       
                        //Get records which match jobs.activated = 1, jobs.deleted = 0,jobs.status = 1001,job_threads.status = 2001
                        $aFields = array('jobs.*','job_threads.*');
                        $sCondition = "  jobs.activated = 1 
                                AND
                                        jobs.deleted = 0
                                AND
                                        jobs.status = 1001
                                AND
                                        jobs.type = 'remove_contact'
                                AND
                                        job_threads.type = 'remove_contact'
                                AND
                                        job_threads.status = 2001
                                LIMIT 1";
                        
                        $aJobAndJobThreadData = $oJobThreads->getJobAndJobThreads($aFields, $sCondition);
                        if(!empty($aJobAndJobThreadData)){

                                //Update job thread status with 2005
                                $aJobThreadValues = [];
                                $aJobThreadFields = array(
                                                        'id',
                                                        'id_jobs',
                                                        'status'
                                                        );
                                $aJobThreadValues[] = array(
                                                        $aJobAndJobThreadData[0]['id'],
                                                        $aJobAndJobThreadData[0]['id_jobs'],
                                                        '2005'
                                                        );
                                $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues);
                        
                                //call export contact api call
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
                                if(!empty($aListData[0]['ongage_inactive_segment_id']))
                                {
                                        $nSegmentId = $aListData[0]['ongage_inactive_segment_id'];
                                        $sFilename = 'IBM-UNSUBSCRIBE-'.$nSegmentId.'-'.time();
                                        $request = array(
                                                "name" => $sFilename,
                                                "file_format" => "csv",
                                                "segment_id" => array($nSegmentId),
                                                "fields_selected" => array("email"),
                                                "status" => array("unjoin-member")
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

                                        $aJobThreadValues = [];
                                        $aJobThreadFields = [
                                                                'id',
                                                                'id_jobs',
                                                                'status',
                                                                'process_only_after',
                                                                'payload'
                                        ];
                                        $aJobThreadValues[] = [
                                                                $aJobAndJobThreadData[0]['id'],
                                                                $aJobAndJobThreadData[0]['id_jobs'],
                                                                '2010',
                                                                $responseRaw['payload']['created'],
                                                                json_encode($responseRaw['payload'])
                                        ];
                                        $oJobThreads->insertUpdateJobThreads($aJobThreadFields,$aJobThreadValues); 
                                       
                                }
                        }
                }
        }

        public function callExportStatus(){
                
                $sPresentDate = date("Y-m-d H:i:s", strtotime("now"));
                $sPresentTime = strtotime($sPresentDate);
                $aFields = array('jobs.*','job_threads.*');
                $sCondition = "  jobs.activated = 1 
                        AND
                                jobs.deleted = 0
                        AND
                                jobs.status = 1001
                        AND
                                jobs.type = 'remove_contact'
                        AND
                                job_threads.status = 2010
                        AND
                                job_threads.type = 'remove_contact'      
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
                if(!empty($aJobAndJobThread[0]['payload']))
                {
                       
                        $oJsonData =json_decode($aJobAndJobThread[0]['payload'],true);
                        $oReportId = $oJsonData['id'];
                      
                        $oOngage = new ongage(
                                array(
                                   'username' => getConfig('username'),
                                   'password' => getConfig('password'),
                                   'account_code' => getConfig('account_code')
                                )
                        );
                        $responseRaw = $oOngage->contactExportStatus($oReportId);
                        $responseRaw = json_decode($responseRaw,true);
                   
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
                                //Add attempts with one increment.
                                $sCondition =  "update jobs set attempts=attempts+1 where id={$aJobAndJobThread[0]['id_jobs']}";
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

        /**
         *Download unsubscribe contact
         *  
        */ 
        public function callDownloadContactExport()
        {
                $aFields = array('jobs.*','job_threads.*');
                $sCondition = "  jobs.activated = 1 
                        AND
                                jobs.deleted = 0
                        AND
                                jobs.status = 1001
                        AND
                                jobs.type = 'remove_contact'
                        AND
                                job_threads.type = 'remove_contact'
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
                        $nExportId = $oJsonData['id'];
                        $sFilename = date('s').'_'.$nExportId;
                        $oOngage = new ongage(
                                array(
                                   'username' => getConfig('username'),
                                   'password' => getConfig('password'),
                                   'account_code' => getConfig('account_code')
                                )
                        );
                        $download = $oOngage->downloadExport($nExportId,$sFilename);
                        
                        //unzip process
                        $zip = new ZipArchive;
                        $res = $zip->open(getconfig('rootDir').'/uploads/Contacts/'.$sFilename.'.zip');
                        if ($res === TRUE) {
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

        /**
         * CSV To Database
         */
        public function callCsvToDatabase(){
          
                $aFields = array('jobs.status','job_threads.*');
                $sCondition = "  jobs.activated = 1 
                        AND
                                jobs.deleted = 0
                        AND
                                jobs.status = 1001
                        AND
                                jobs.type = 'remove_contact'
                        AND        
                                job_threads.type = 'remove_contact'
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

                if(!empty($aJobAndJobThread[0]['payload']))
                {

                        $aJsonData = json_decode($aJobAndJobThread[0]['payload'],true);
                        $explod = explode('.',$aJsonData['filename'],-1);
                        $impload = implode('.',$explod);
                        $sFilename = $impload.'.csv';
                        
                        //upload csv into database
                        $sTableName = 'unsubscribed_contacts';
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
                        
                        //unlink csv file
                        if(file_exists(getconfig('rootDir').'/uploads/Contacts/'.$sFilename)){
                                unlink(getconfig('rootDir').'/uploads/Contacts/'.$sFilename);
                        }
                } 
        }

        /**
         * Remove unsbscribe contacts from IBM
         */
        public function callRemoveContactsFromIbm(){
                
                $sTableName = 'job_threads';
                $aFields = array('*');
                $sCondition = " jobs.activated = 1
                        AND
                                jobs.deleted = 0
                        AND
                                jobs.status = 1001
                        AND
                                jobs.type = 'remove_contact'
                        AND        
                                job_threads.type = 'remove_contact'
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
            
                $sTableName = 'unsubscribed_contacts';
                $aFields = array('email');
                $sCondition ='  id_job_threads ='.$aJobAndJobThread[0]['id'].'
                        AND
                                processed = 0
                        LIMIT 1';
                $aContactQuery = $oJobThreads->select($sTableName,$aFields,$sCondition);

                if(count($aContactQuery) == 0)
                {
                        $oJobs = new job([
                                'dbHost' => getConfig('dbHost'),
                                'dbUser' => getConfig('dbUser'),
                                'dbPassword' => getConfig('dbPassword'),
                                'dbName' => getConfig('dbName')
                        ]);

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
                        if(!empty($aJobAndJobThread[0]['id'])) 
                        {
                                //Get unsubscribed data
                                $oUnsubscribed = new unsubscribed(
                                        array(
                                                'dbHost' => getConfig('dbHost'),
                                                'dbUser' => getConfig('dbUser'),
                                                'dbPassword' => getConfig('dbPassword'),
                                                'dbName' => getConfig('dbName')
                                        )
                                );

                                $aFields = array('unsubscribed_contacts.*','lists.ibm_list_id');
                                $sCondition = '         processed = 0 
                                                AND
                                                        id_job_threads = '.$aJobAndJobThread[0]['id'].'
                                                LIMIT 
                                                        '.getconfig('quotaForIbm'); 
                        
                                $aUnsubscribedData = $oUnsubscribed->getUnsubscribedContacts($aFields,$sCondition);
                                
                                if(count($aUnsubscribedData) < getconfig('quotaForIbm')) 
                                {
                                        //Initialize job object
                                        $oJobs = new job([
                                                'dbHost' => getConfig('dbHost'),
                                                'dbUser' => getConfig('dbUser'),
                                                'dbPassword' => getConfig('dbPassword'),
                                                'dbName' => getConfig('dbName')
                                        ]);

                                        //Update job status
                                        $aJobValues = [];
                                        $aJobFields = array('id','status');
                                        $aJobValues[] = [
                                                $aJobAndJobThread[0]['id_jobs'],
                                                '1005'
                                        ];
                                        $oJobs->insertUpdateJobs($aJobFields,$aJobValues);
                                }

                                //call api for removing contacts from ibm
                                $oIbm = new ibm();
                                $aRequestForDeleteContact = [];
                                $aRequestContactIds = [];
                                foreach($aUnsubscribedData as $key => $contactsData) 
                                {
                                        //Api call for IBM
                                        $aRequestForDeleteContact['list_ids'] = array($contactsData['ibm_list_id']);
                                        $aRequestForDeleteContact['contacts'][] = ["email" => $contactsData['email']];
                                        $aRequestContactIds[] = $contactsData['id'];
                                }

                                // $jIbmResponseData = $oIbm->DeleteContactsFromIBM($aRequestForDeleteContact);
                                // $aIbmResponse = json_decode($jIbmResponseData,TRUE);
                                // //store log if ibm request failed 
                                // if($aIbmResponse['message'] != 'OK')
                                // {
                                //         $sFileName = getConfig('rootDir').'/uploads/unsub_log-'.date("j-n-Y").'.log';
                                //         file_put_contents($sFileName,PHP_EOL.date('m/d/y H:i:s').'->'.$contactsData['ibm_list_id'].'->'.$contactsData['email'].'->'.json_encode($aIbmResponse), FILE_APPEND | LOCK_EX);

                                //         $nProcessed = 2;//if contact not delete from ibm
                                //         $oUnsubscribed->updateMultipleContacts($aRequestContactIds,$nProcessed);
                                // }
                                // else
                                // {
                                // //Update status with processed = 1 into unsubscribed_contacts table
                                // $nProcessed = 1;
                                // $oUnsubscribed->updateMultipleContacts($aRequestContactIds,$nProcessed);
                                // }
                        }
                }
        }
}