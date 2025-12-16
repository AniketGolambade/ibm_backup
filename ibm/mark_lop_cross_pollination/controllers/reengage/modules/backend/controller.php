<?php
ini_set("auto_detect_line_endings", true);
ini_set('memory_limit', '-1');
 /**
  * StepIn Solutions venture
  * 
  *
  * @package stepOne 
  */
  class backendController
  {
  	public $aLayout = array('index'=>'','csvtodatabase'=>'','applyquotatoongage'=>'','updatecampaignprocess'=>'','updatefirstname'=>'','sendwelcomemail'=>'');
        public $aLoginRequired = array('index'=>false);
        
        public function __construct() 
        {
            global $sAction;
            global $oUser;
 
        }

        public function callIndex()
	{
                require("index.tpl.php");
	}
        public function callCsvToDatabase()
	{
                $sTableName = 'campaigns';
                $aFields = array('campaigns.id_campaign','campaigns.status','campaign_media.file','campaign_media.id as cm_id');
                $sCondition = " campaigns.deleted = 0
                              AND
                                campaign_media.imported = 0
                              AND
                                campaigns.activated = 1
                              LIMIT 1 ";

                $oCampaigns = new campaigns();
                $aCampaignsQuery = $oCampaigns->get($aFields, $sCondition);

                $oFilename = $aCampaignsQuery[0]['file'];
                if (($open = fopen(getconfig('rootDir').'/web/reengage/uploads/'.$oFilename,'r')) !== FALSE)
                {
                        while (($data = fgetcsv($open)) !== FALSE)
                        {		
                                $array[] = $data;
                        }
                        fclose($open);
                
                }
                for($i= 1;$i<count($array); $i++)
                {       
                        // var_dump($aFileResult);
                        // exit;
                        $sfirstName = isset($array[$i][1]) ? $array[$i][1] : ' ';
                        $aTableName = "contacts";
                        $aInsertDetail = array(
                                'email' => $array[$i][0],
                                'first_name'=>$sfirstName,
                                'id_campaign' => $aCampaignsQuery[0]['id_campaign']
                        );

                        $aInsertEmail = $oCampaigns->insert($aTableName,$aInsertDetail);
                }
                $uStatus = 'imported = 1';
                $uTableName = 'campaign_media';
                $condition = 'id = '.$aCampaignsQuery[0]['cm_id'];
                $oUpdateImportedField = $oCampaigns->update($uStatus ,$uTableName,$condition);

                if(isset($aCampaignsQuery[0]['status']) && !empty($aCampaignsQuery[0]['status']) && $aCampaignsQuery[0]['status'] == 'pending'){
                        $uStatus = 'status = "imported"';
                        $uTableName = 'campaigns';
                        $condition = 'id_campaign ='.$aCampaignsQuery[0]['id_campaign'];
                        $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
                }
               
        }
        public function callApplyQuotaToOngage()
	{
                $sTableName = 'campaigns';
                $aFields = array('campaigns.*,campaign_media.file as cm_file');
                $sCondition = " campaigns.deleted = 0
                              AND
                                campaigns.activated = 1
                              AND
                                campaigns.priority = 0
                              AND
                                (
                                        campaigns.status = 'imported' 
                                        OR 
                                        campaigns.status = 'Inprocess'   
                                )
                              LIMIT 1 ";

                $oCampaigns = new campaigns();
                $aCampaignsQuery = $oCampaigns->get($aFields, $sCondition);
                
                if(count($aCampaignsQuery))
                {
                $uStatus = 'status = "inprogress_pending_import" , priority = 1';
                $uTableName = 'campaigns';
                $condition = '          id_campaign ='.$aCampaignsQuery[0]['id_campaign'].' 
                                AND 
                                        priority = 0 
                                LIMIT 1';
                
                $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
                
                $sTableName = 'contacts';
                $aFields = array('*');
                $condition = '          id_campaign ='.$aCampaignsQuery[0]['id_campaign'].' 
                                AND 
                                        processed = 0 
                                ORDER BY 
                                        RAND() 
                                LIMIT 
                                        '.$aCampaignsQuery[0]['quota'];

                $aGetEmailQuery = $oCampaigns->select($sTableName,  $aFields, $condition);
                $oSunsetpolicy = date('m/d/Y H:i:s');
                // $oOpensignalengagement = date('m/d/Y H:i:s');
                $oOgUpdater = "yes";

                $delimiter = ",";
                $filename = date('Y_m_d').'_'.$aCampaignsQuery[0]['cm_file'];
                $file = fopen(getconfig('rootDir').'/web/reengage/newcsv/'.$filename, 'w+');
                
                $csvFields = array('email','first_name','vendor_id','sunset_policy_date','og_updater'); 
                // $csvFields = array('email','first_name','vendor_id','sunset_policy_date','open_signal_engagement_date','og_updater'); 
                fputcsv($file, $csvFields, $delimiter);

                for($i=0 ; $i<count($aGetEmailQuery); $i++)
                { 
                        $sfirstName = isset($aGetEmailQuery[$i]['first_name']) ? $aGetEmailQuery[$i]['first_name'] : '';
                        $svid = isset($aCampaignsQuery[0]['vid']) ? $aCampaignsQuery[0]['vid'] : '';
                        $lineData = array($aGetEmailQuery[$i]['email'],$sfirstName,$svid,$oSunsetpolicy,$oOgUpdater);
                        // $lineData = array($aGetEmailQuery[$i]['email'],$sfirstName,$svid,$oSunsetpolicy,$oOpensignalengagement,$oOgUpdater);
                        fputcsv($file, $lineData, $delimiter);
                }   

                fclose($file);

                $oListId = $aCampaignsQuery[0]['ongage_list_id'];  
                $request = array(
                        "file_url"=>getConfig('siteUrl')."/newcsv/".$filename,
                        "csv_delimiter"=> ",",
                        "import_type" => "Default",
                        "import_action" => "add",
                        "overwrite"=> true
                );


                $ongage = new ongage;
                $responseRaw =  $ongage->CURLMethod('post', '/import', $oListId, $request);
                $responseRaw = json_decode($responseRaw);    
                $sTableName = 'campaigns';
                $sCritearia = " id_campaign ='".$aCampaignsQuery[0]['id_campaign']."'";
                $sOngageImportId = 'ongage_import_id = '.$responseRaw->payload->id.' ';
                
                $oCampaigns->update($sOngageImportId,$sTableName,$sCritearia);
                
                $oOpenNewCsv = fopen(getconfig('rootDir').'/web/reengage/newcsv/'.$filename,'r');
                while(($oGetFileData = fgetcsv($oOpenNewCsv))!== FALSE)
                {
                        $aGetEmail[] = "'".$oGetFileData[0]."'";

                }
                fclose($oOpenNewCsv);

                $uStatus = "`processed` = '1'";
                $uTableName = '`contacts`';
                $condition = "          `email` IN (".implode(',' ,$aGetEmail).")
                                AND
                                        id_campaign ='".$aCampaignsQuery[0]['id_campaign']."'";

                $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
        }      
                
                
                

                // $oDeleteFile = getconfig('rootDir').'/web/reengage/newcsv/'.$filename ;
                // unlink($oDeleteFile);

                /*$sTableName = 'contacts';
                $aFields = array('*');
                $condition = "          id_campaign =".$aCampaignsQuery[0]['id_campaign']." 
                                AND 
                                        processed = 0 ";
                $oSelectEmail = $oCampaigns->select($sTableName,  $aFields, $condition);
                $oEmailCount = count($oSelectEmail);

                if($oEmailCount == 0)
                {
                        $uStatus = 'status = "completed"';
                        $uTableName = 'campaigns';
                        $condition = 'id_campaign ='.$aCampaignsQuery[0]['id_campaign'];
                        $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
                }*/
         }
        public function callUpdateCampaignProcess()
        {
                $oCampaigns = new campaigns();
                $uStatus = 'priority = 0';
                $uTableName = 'campaigns';
                $condition = 'priority = 1';
                $oUpdateStatus = $oCampaigns->update($uStatus,$uTableName,$condition);   
        }
        public function callUpdateFirstName()
        {
             $argv = $_SERVER['argv'];
             $aCampaignID = array(
                                 '31' => 'PE_Campaign_ID_31.csv',
                                 '32' => 'PH_Campaign_ID_32.csv',
                                 '33' => 'RWR_Campaign_ID_33.csv',
                                 '34' => 'SON_Campaign_ID_34.csv',
                                 '35' => 'tot_campaigns_id_35.csv',
                                 '39' => 'mdp_campaigns_id_39.csv',
                                 '42' => 'alr_campaigns_id_42.csv',
                                 '43' => 'cz_campaigns_id_43.csv',
                                 '44' => 'fnm_campaigns_id_44.csv',
                                 '45' => 'fpp_campaigns_id_45.csv',
                                 '47' => 'lp_campaigns_id_47.csv',
                                 '49' => 'pvn_campaigns_id_49.csv',
                                 '51' => 'unw_campaigns_id_51.csv',
                                 '54' => 'wtp_campaigns_id_54.csv',
                                 '59' => 'bw_campaigns_id_59.csv',
                                 '63' => 'wa_campaigns_id_63.csv',
                                 '67' => 'll_campaigns_id_67.csv'             
             );

             if(($sReadFile = fopen(getconfig('rootDir').'/web/reengage/ongagefile/'.$aCampaignID[$argv[3]],'r')) !== FALSE)
             {
                 while (($aResponse = fgetcsv($sReadFile)) !== FALSE)
                 {		
                     $aContacts[] = $aResponse;
                 }
                 fclose($sReadFile);
             }
             for($i=1; $i<count($aContacts); $i++)
             {
                 $sEmail = $aContacts[$i][0];
                 $sFirstName = $aContacts[$i][1];
             
                 $uStatus = "first_name = '".$sFirstName."'";
                 $uTableName = 'contacts';
                 $condition = "email = '".$sEmail."' AND id_campaign = ".$argv[3];
                 $oCampaigns = new campaigns();
                 $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
             
             }
        }

        public function callSendWelcomEmail(){
                
                $sTableName = 'campaigns';
                $aFields = array('*');
                $condition = '  activated = 1 
                              AND
                                deleted = 0 
                              AND  
                                status = "inprogress_pending_import" 
                                LIMIT 1';
            
                $oCampaigns = new campaigns();
                $aCampaignsQuery = $oCampaigns->select($sTableName,  $aFields, $condition);

                $aListConfig = getConfig('ongageLists')[$aCampaignsQuery[0]['ongage_list_id']]; 
                $sSegmentId = $aListConfig['segment_id']; 

                $uStatus = 'status = "inprogress_waiting_for_import"';
                $uTableName = 'campaigns';
                $condition = '          id_campaign ='.$aCampaignsQuery[0]['id_campaign'].' 
                                LIMIT 1';
                $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
            
                $aPostArrayData = '';
                $nOngageImportID = $aCampaignsQuery[0]['ongage_import_id'];
                $nOngageListID = $aCampaignsQuery[0]['ongage_list_id'];
                $nMessageId = $aCampaignsQuery[0]['message_id'];
                $nConnectionId = $aCampaignsQuery[0]['connection_id'];
                if(isset($nMessageId) && !empty($nMessageId) && isset($nConnectionId) && !empty($nConnectionId))
                {  
                        while(1)
                        {
                        $ongage = new ongage;
                        $getOngageResponse = $ongage->CURLMethod('get' , '/import/'.$nOngageImportID , $nOngageListID ,$aPostArrayData );
                        $aOngageResponseStatus = json_decode($getOngageResponse, true);
                        if($aOngageResponseStatus['payload']['status'] == 40003 || $aOngageResponseStatus['payload']['status'] == 40004)
                        {
                                echo "import file completed";
                                break;
                        }
                        else if($aOngageResponseStatus['payload']['status'] >= 90000)
                        {
                                echo "import file has error";
                                break;
                        }
                        sleep(10);
                        }

                        $request = array (
                                        'criteria' => array (
                                                                0 => array (
                                                                                'condition' => 'and',
                                                                                'field_name' => 'ocx_import_id',
                                                                                'type' => 'numeric',
                                                                                'position' => 0,
                                                                                'operator' => '=',
                                                                                'operand' => 
                                                                                array (
                                                                                        0 => $nOngageImportID,
                                                                                ),
                                                                ),
                                                ),
                        );
                        
                        $ongage = new ongage;
                        $responseRaw =  $ongage->CURLMethod('put', '/segments/'.$sSegmentId, $nOngageListID, $request);
                        $responseRaw = json_decode($responseRaw);

                        $aRequest = array(
                                "name" => "'".getConfig('ongage_welcome_email_name')."'",
                                "email_message"=> $nMessageId,
                                "segments"=> array(
                                                $sSegmentId
                                        ),
                                "distribution" => array(
                                                        0 => array(
                                                                "esp_connection_id"=> $nConnectionId,
                                                                "percent"=> 100  
                                                        ),
                                                ),
                                "schedule_date"=> time()+3600
                        );
                        $campiagnCreate =  $ongage->CURLMethod('post', '/mailings', $nOngageListID, $aRequest);
                        $aCampiagnCreateStatus = json_decode($campiagnCreate);
                }
                $sTableName = 'contacts';
                $aFields = array('*');
                $condition = "          id_campaign =".$aCampaignsQuery[0]['id_campaign']." 
                                AND 
                                        processed = 0 ";
                $oSelectEmail = $oCampaigns->select($sTableName,  $aFields, $condition);
                $oEmailCount = count($oSelectEmail);

                if($oEmailCount == 0)
                {
                        $uStatus = 'status = "completed"';
                        $uTableName = 'campaigns';
                        $condition = 'id_campaign ='.$aCampaignsQuery[0]['id_campaign'];
                        $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
                }
                else{
                        $uStatus = 'status = "inprocess"';
                        $uTableName = 'campaigns';
                        $condition = 'id_campaign ='.$aCampaignsQuery[0]['id_campaign'];
                        $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
                }
        }
  }