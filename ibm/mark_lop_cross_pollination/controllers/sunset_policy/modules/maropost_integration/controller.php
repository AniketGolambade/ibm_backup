<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package stepOne 
  */
class maropost_integrationController
{
        public $aLayout = array('updatelists'=>'','createsegment'=>'','createjob'=>'','createexport'=>'','exportstatus'=>'','downloadexport'=>'','csvtodatabase'=>'','senddatatomaropost'=>'');
        public $aLoginRequired = array('updatelists'=>false,'createsegment'=>false,'createjob'=>false,'createexport'=>false,'exportstatus'=>false,'downloadexport'=>false,'csvtodatabase'=>false,'senddatatomaropost'=>false);

        public function __construct() 
        {
                global $sAction;
                global $oUser;

        }
        public function callUpdateLists()
        {
                $sTableName = 'ongage_lists';
                $oListId = array('*');
                $condition = '          activated = 1
                                AND
                                        deleted = 0';
                $oCampaigns = new campaigns();
                $aListQuery = $oCampaigns->select($sTableName, $oListId, $condition);
                
                for($aDatabaseLists=0;$aDatabaseLists< count($aListQuery);$aDatabaseLists++)
                {
                        $aCurrentListId[] = $aListQuery[$aDatabaseLists]['ongage_list_id'];
                }
        
                $oOngage = new ongage();
                $responseRaw = $oOngage->GetListId('/lists/?type=sending');
                $responseRaw = json_decode($responseRaw,true);

                for($aOngageLists=0;$aOngageLists< count($responseRaw['payload']);$aOngageLists++)
                {
                        $oLists[] = $responseRaw['payload'][$aOngageLists];
                }
                for($aUpdatedLists=0;$aUpdatedLists< count($oLists);$aUpdatedLists++)
                {
                        $aUpdatedListId[] = $oLists[$aUpdatedLists]['id'];
                }
                
                $aNewListId = array_diff($aUpdatedListId,$aCurrentListId);
                $aDeletedListId = array_diff($aCurrentListId,$aUpdatedListId);
                
                if($aNewListId != 0)
                {
                        for($i=0; $i < count($aNewListId);$i++)
                        {
                                $uTableName = 'ongage_lists';
                                $aInsertListsDetail = array(
                                        'ongage_list_id' => $aNewListId[$i]
                                );
                                $oUpdateJobThreadStatus = $oCampaigns->insert($uTableName,$aInsertListsDetail);
                        }
                        
                }
                if($aDeletedListId != 0)
                {
                        foreach($aDeletedListId as $value)
                        {
                        $aStatus = 'activated = 0,deleted = 1'; 
                        $sTableName = 'ongage_lists';
                        $condition = 'ongage_list_id IN ('. implode(',',$aDeletedListId).')';
                        $oUpdateListStatus = $oCampaigns->update($aStatus ,$sTableName, $condition);
                        }
                } 
         }
        public function callCreateSegment()
        {
                $sTableName = 'ongage_lists';
                $aFields = array('*');
                $condition = '          activated = 1
                                AND
                                        deleted = 0
                                AND
                                        ongage_segment_id = 0
                                LIMIT 1';
                
                $oCampaigns = new campaigns();
                $aListQuery = $oCampaigns->select($sTableName,  $aFields, $condition);
                
                if($aListQuery[0]['ongage_segment_id'] == 0)
                {
                        $oListId = $aListQuery[0]['ongage_list_id'];
                        $request = array(
                                "name"=>"90 Days Reengagement Maropost/InboxMailers",
                                "type"=>"Active",
                                "criteria"=>array(
                                        array(
                                                "type"=>"behavioral",
                                                "position"=>1,
                                                "field_name"=>"opened",
                                                "operator"=>"=",
                                                "operand"=>[
                                                        "time_range"=>array(
                                                                "operator"=> "in_the_last",
                                                                "in_last"=> 91,
                                                                "in_last_unit"=> "day",
                                                                "to"=> 1,
                                                                "to_unit"=> "month"
                                                        ),
                                                ],
                                                "condition"=>"and",
                                        ),
                                        array(
                                                "type"=>"behavioral",
                                                "position"=>1,
                                                "field_name"=>"opened",
                                                "operator"=>"!=",
                                                "operand"=>[
                                                        "time_range"=>array(
                                                                "operator"=> "in_the_last",
                                                                "in_last"=> 89,
                                                                "in_last_unit"=> "day",
                                                                "to"=> 1,
                                                                "to_unit"=> "month"
                                                        ),
                                                ],
                                        "condition"=>"and",
                                        ),
                                ),
                        );  
                        $oOngage = new ongage();
                        $responseRaw = $oOngage->CreateSegment('/segments',$oListId,$request);
                        $responseRaw = json_decode($responseRaw,true);
                
                        $uSegmentId = 'ongage_segment_id ='.$responseRaw['payload']['id'];
                        $uTableName = 'ongage_lists';
                        $condition = 'id = '.$aListQuery[0]['id'];
                        $oUpdateJobStatus = $oCampaigns->update($uSegmentId ,$uTableName,$condition);
                }
        }
        public function callCreateJob()
        {
                $sTableName = 'ongage_lists';
                $aFields = array('*');
                $condition = '  activated = 1
                                AND
                                deleted = 0
                                AND
                                ongage_segment_id != 0';
                
                $oCampaigns = new campaigns();
                $aListQuery = $oCampaigns->select($sTableName,  $aFields, $condition);

                for($lists=0;$lists< count($aListQuery);$lists++)
                        {
                        $aListId = $aListQuery[$lists]['ongage_list_id'];
                        $aTableName1 = 'ongage_jobs';
                        $aTableName2 = 'ongage_job_threads';
                        $aJobDetail = array('id_list' => $aListId);
                        $aJobThreadDetail = array(
                                'id_list' => $aListId,
                                'payload' => 0
                        );
                        $aInserIntoOngageJobs = $oCampaigns->insert($aTableName1,$aJobDetail);
                        $aInserIntoOngageJobThread = $oCampaigns->insert($aTableName2,$aJobThreadDetail);
                        }
        }
        public function callCreateExport()
        {
                $aFields = array('ongage_jobs.status','ongage_job_threads.status');
                $condition = '  ongage_jobs.activated = 1 
                        AND
                                ongage_jobs.deleted = 0
                        AND
                                ongage_jobs.status = 1001
                        AND
                                ongage_job_threads.status = 2010';
                $oCampaigns = new campaigns();
                $aListQuery = $oCampaigns->getjobs($aFields, $condition);
        
                if(getconfig('concurrencyForCreateExport') >= count($aListQuery))
                {       
                        $aFields = array('ongage_jobs.*','ongage_job_threads.*');
                        $condition = '  ongage_jobs.activated = 1 
                                AND
                                        ongage_jobs.deleted = 0
                                AND
                                        ongage_jobs.status = 1001
                                AND
                                        ongage_job_threads.status = 2001
                                LIMIT 1';
                        $oCampaigns = new campaigns();
                        $aJobQuery = $oCampaigns->getjobs($aFields, $condition);

                        $uStatus = 'status = 2005';
                        $uTableName = 'ongage_job_threads';
                        $condition = '  id_list = '.$aJobQuery[0]['id_list'].'
                                AND
                                        status != 2030
                                        ';
                        $oUpdateJobStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);

                        $oListId = $aJobQuery[0]['id_list'];
                        $sTableName = 'ongage_lists';
                        $aFields = array('*');
                        $condition = 'ongage_list_id ='.$aJobQuery[0]['id_list'];
                        $oCampaigns = new campaigns();
                        $aListQuery = $oCampaigns->select($sTableName,  $aFields, $condition);
                        $oSegmentId = $aListQuery[0]['ongage_segment_id'];
                        $oFilename = $oSegmentId;
                        $request = array(
                                "name" => $oFilename,
                                "file_format" => "csv",
                                "segment_id" => array($oSegmentId),
                                "fields_selected" => array("email"),
                                "status" => array("active")
                        );

                        $oOngage = new ongage();
                        $responseRaw = $oOngage->CreateExport($oListId,$request);
                        $responseRaw = json_decode($responseRaw,true);

                        $aPayload = json_encode($responseRaw['payload']);
                        $uStatus = "status = 2010,process_only_after ='".$responseRaw['payload']['created']."',payload = '".$aPayload."'";
                        $uTableName = 'ongage_job_threads';
                        $condition = '  id_list = '.$aJobQuery[0]['id_list'].'
                                AND
                                        status != 2030
                                        ';
                        $oUpdateJobStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
                }           
        }
        public function callExportStatus()
        {
                $oPresentDate = date("Y-m-d H:i:s", strtotime("now"));
                $oPresentTime = strtotime($oPresentDate);

                $aFields = array('ongage_jobs.status','ongage_job_threads.*');
                $condition = '  ongage_jobs.activated = 1 
                        AND
                                ongage_jobs.deleted = 0
                        AND
                                ongage_jobs.status = 1001
                        AND
                                ongage_job_threads.status = 2010
                        AND
                                ongage_job_threads.process_only_after <= '.$oPresentTime.'
                        ORDER BY
                                ongage_job_threads.process_only_after
                        LIMIT 1';
                $oCampaigns = new campaigns();
                $aListQuery = $oCampaigns->getjobs($aFields, $condition);
                $oJsonData =json_decode($aListQuery[0]['payload'],true);

                $oExportId = $oJsonData['id'];
                $oOngage = new ongage();
                $responseRaw = $oOngage->ExportStatus($oExportId);
                $responseRaw = json_decode($responseRaw,true);
                
                if($responseRaw['payload']['status_desc'] == 'Completed')
                {
                        $aPayload = json_encode($responseRaw['payload']);
                        $uStatus = "status = 2015,payload = '".$aPayload."'";
                        $uTableName = 'ongage_job_threads';
                        $condition = '  id_list = '.$aListQuery[0]['id_list'].'
                                AND
                                        status != 2030
                                        ';
                        $oUpdateJobStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
                }  
                else
                {
                        $uAttempts = 'attempts = attempts+1';
                        $uTableName = 'ongage_jobs';
                        $condition = '  id_list = '.$aListQuery[0]['id_list'].'
                                AND
                                        status != 1005
                                        ';
                        $oUpdateJobStatus = $oCampaigns->update($uAttempts ,$uTableName,$condition);

                        $oTime = $oJsonData['created'];
                        $oTimeDelay = $oTime + getconfig('doNotSendOngageRequestFor');              
                        $uTime = 'process_only_after ='.$oTimeDelay;
                        $uTableName = 'ongage_job_threads';
                        $condition = '  id_list = '.$aListQuery[0]['id_list'].'
                                AND
                                        status != 2030
                                        ';
                        $oUpdateJobStatus = $oCampaigns->update($uTime ,$uTableName,$condition);
                }
                
        }
        public function callDownloadExport()
        {
                $aFields = array('ongage_jobs.status','ongage_job_threads.*');
                $condition = '  ongage_jobs.activated = 1 
                        AND
                                ongage_jobs.deleted = 0
                        AND
                                ongage_jobs.status = 1001
                        AND
                                ongage_job_threads.status = 2015
                        LIMIT 1';
                $oCampaigns = new campaigns();
                $aListQuery = $oCampaigns->getjobs($aFields, $condition);
                $oJsonData = json_decode($aListQuery[0]['payload'],true);

                $oExportId = $oJsonData['id'];
                $oFilename = date('s').'_'.$oExportId;
                $oOngage = new ongage();
                $download = $oOngage->download_export($oExportId,$oFilename);

                $zip = new ZipArchive;
                $res = $zip->open(getconfig('rootDir').'/uploads/OngageCsvFiles/'.$oFilename.'.zip');
                if ($res === TRUE) {
                $zip->extractTo(getconfig('rootDir').'/uploads/OngageCsvFiles/');
                $zip->close();
                }
                unlink(getconfig('rootDir').'/uploads/OngageCsvFiles/'.$oFilename.'.zip');

                $uStatus = 'status = 2020';
                $uTableName = 'ongage_job_threads';
                $condition = '  id_list = '.$aListQuery[0]['id_list'].'
                                AND
                                        status != 2030
                                        ';
                $oUpdateJobStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
        }
        public function callCsvToDatabase()
        {
                $aFields = array('ongage_jobs.status','ongage_job_threads.*');
                $condition = '  ongage_jobs.activated = 1 
                        AND
                                ongage_jobs.deleted = 0
                        AND
                                ongage_jobs.status = 1001
                        AND
                                ongage_job_threads.status = 2020
                        LIMIT 1';
                $oCampaigns = new campaigns();
                $aListQuery = $oCampaigns->getjobs($aFields, $condition);
                $oJsonData = json_decode($aListQuery[0]['payload'],true);

                $explod = explode('.',$oJsonData['filename'],-1);
                $impload = implode('.',$explod);
                $oFilename = $impload.'.csv';
                $sTableName = 'contacts';
                $sIdJobThread = $aListQuery[0]['id_job_threads'];
                $sPath = getconfig('rootDir').'/uploads/OngageCsvFiles/'.$oFilename;
                $senddatatomaropost = $oCampaigns->csvtodatabase($sPath,$sTableName, $sIdJobThread);

                $uStatus = 'status = 2025';
                $uTableName = 'ongage_job_threads';
                $condition = '  id_list = '.$aListQuery[0]['id_list'].'
                        AND
                                status != 2030
                                ';
                $oUpdateJobStatus = $oCampaigns->update($uStatus ,$uTableName,$condition); 
        }
        public function callSendDataToMaropost()
        {
                $sTableName = 'ongage_job_threads';
                $oFields = array('*');
                $condition = 'status = 2025';
                $oCampaigns = new campaigns();
                $aJobThreadQuery = $oCampaigns->select($sTableName, $oFields, $condition);
        
                $sTableName = 'contacts';
                $oFields = array('*');
                $condition = '          processed = 0 
                                AND
                                        id_job_threads ='.$aJobThreadQuery[0]['id_job_threads'].'
                                LIMIT 
                                        '.getconfig('quotaForMaropost');
                $aListQuery = $oCampaigns->select($sTableName, $oFields, $condition);
                
                if(count($aListQuery)<getconfig('quotaForMaropost'))
                {
                        $uStatus = 'status = 1005';
                        $uTableName = 'ongage_jobs';
                        $condition = '  id_list = '.$aJobThreadQuery[0]['id_list'].'
                                AND
                                        status != 1005
                                        ';
                        $oUpdateJobStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);

                        $uStatus = 'status = 2030';
                        $uTableName = 'ongage_job_threads';
                        $condition = '  id_list = '.$aJobThreadQuery[0]['id_list'].'
                                AND
                                        status != 2030
                                        ';
                        $oUpdateJobStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
                }
                for($contacts=0;$contacts < count($aListQuery);$contacts++)
                {
                $request = array(
                                "contact" => array(
                                        "email" => $aListQuery[$contacts]['email'],
                                        "subscribe" => true,
                                        "remove_from_dnm" => true
                                        ),
                                );
                        
                $oOngage = new ongage();
                $senddatatomaropost = $oOngage->datatomaropost('post',getconfig('maroPostAccountId'),getconfig('maroPostListId'),$request);
                $senddatatomaropost = json_decode($senddatatomaropost,true);
        
                $uStatus = 'processed = 1';
                $uTableName = 'contacts';
                $condition = '  id_contact = '.$aListQuery[$contacts]['id_contact'].'
                        AND
                                processed != 1
                                ';
                $oUpdateJobStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
                }                
        }
}