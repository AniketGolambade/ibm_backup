<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package stepOne 
  */
  class campaignsController
  {
        public $aLayout = array('index'=>'main','add'=>'main','delete'=>false,'changestatus'=>false,'edit'=>'main');
        public $aLoginRequired = array('index'=>true,'delete'=>true,'changestatus'=>true,'add'=>true,'edit'=>true);
        
        public function __construct() 
        {
            global $sAction;
            global $oUser;
            //Login Is Required
                if ($this->aLoginRequired[$sAction]) 
                {                
                        if (!$oUser->isLoggedin()) {
                                redirect(getConfig('siteUrl') . '/users/login');
                        }
                }

        }
        public function callIndex()
        {
                global $oSession;
                $sTableName = 'campaigns';
                $sTableName2 = 'contacts';
                $aFields = array('id_campaign'.','.'title'.','.'file'.','.'ongage_list_id'.','.'quota'.','.'activated'.','.'deleted'.','.'priority'.','.'status');
                $condition = 'deleted = 0';
            
                $oCampaigns = new campaigns();
                $aCampaignsQuery = $oCampaigns->getCampaigns($sTableName,$sTableName2,  $aFields, $condition);
                require("index.tpl.php");
        }
        public function callAdd()
        {
                global $oSession;
                require("add.tpl.php");   
                
                if (isset($_POST['submit'])) 
                {      
                        $currentDirectory = getcwd();
                        $uploadDirectory = "/uploads/";
                        $errors = []; // Store errors here
                        $fileExtensionsAllowed = ['jpeg','jpg','png','txt','csv']; // These will be the only file extensions allowed 
                        $fileName =str_replace(" ", "_", $_FILES['the_file']['name']);
                        $fileTmpName  = $_FILES['the_file']['tmp_name'];
                        $uploadPath = $currentDirectory . $uploadDirectory . basename($fileName); 
                        if (empty($errors))
                        {
                                $didUpload = move_uploaded_file($fileTmpName, $uploadPath);
                        }
                        
                        $oCampaignName = $_POST['campaign_name'];
                        $oListName = $_POST['list_name'];
                        $oMessageid = isset($_POST['message_id']) && !empty($_POST['message_id']) ? $_POST['message_id'] : 0;
                        $oConnectionid = isset($_POST['connection_id']) && !empty($_POST['connection_id']) ? $_POST['connection_id'] : 0;
                        $oVendorid = isset($_POST['vid']) && !empty($_POST['vid']) ? $_POST['vid'] : 0;
                        $oQuota = $_POST['quota'];
                        $iTableName = 'campaigns';
                        $insertDetail = array('title'=>$oCampaignName, 'ongage_list_id' => $oListName, 'quota' => $oQuota, 'message_id' => $oMessageid, 'connection_id' => $oConnectionid,'vid' => $oVendorid);
                        $oCampaigns = new campaigns();

                        $iQueryData = $oCampaigns->insertAndGetLastId($iTableName,$insertDetail);
                        $iTableName = 'campaign_media';
                        $insertDetail = array( 'id_campaign' => $iQueryData , 'file' => $fileName);
                        $iQueryValue = $oCampaigns->insert($iTableName,$insertDetail);
                        
                        $sMessage = "Campaign Created Successfully ";
                        $oSession->setSession('sDisplayMessage', $sMessage);
                        
                        redirect(getConfig('siteUrl') . '/');
                }
        }
        public function callDelete()
        {
                global $oSession;
                $nCampaignId = $_GET['id_campaign']; 
                $uaction = 'deleted = 1';
                $uTableName = 'campaigns';
                $condition = 'id_campaign ='.$nCampaignId;
                $oCampaigns = new campaigns();
                $oUpdateaction = $oCampaigns->update($uaction ,$uTableName,$condition); 

                $sMessage = "Campaign Deleted Successfully ";
                $oSession->setSession('sDisplayMessage', $sMessage);
                redirect(getConfig('siteUrl') . '/');      
        }
        public function callChangeStatus()
        {
                 global $oSession;
                 $nCampaignId = $_GET['id_campaign']; 
                 $uStatus = $_GET['activity'];
                 $uaction = 'activated = '.$uStatus;
                 $uTableName = 'campaigns';
                 $condition = 'id_campaign ='.$nCampaignId;
                 $oCampaigns = new campaigns();
                 $oUpdateaction = $oCampaigns->update($uaction ,$uTableName,$condition);

                 if($uStatus == 1)
                 {
                        $sMessage = "Campaign Activated Successfully ";
                 }
                 else
                 {
                        $sMessage = "Campaign Pause Successfully ";
                 }
                 $oSession->setSession('sDisplayMessage', $sMessage);
                 
                 redirect(getConfig('siteUrl') . '/');
        }
        public function calledit()
        {
                
                global $oSession;
                $sTableName = 'campaigns';
                $aFields = array('*');
                $condition = 'id_campaign = '.$_GET['id_campaign'].' ';
                $oCampaigns = new campaigns();
                $aCampaignsQuery = $oCampaigns->select($sTableName,  $aFields, $condition);
               
                require("edit.tpl.php");

                if (isset($_POST['update'])) 
                {      
                        $currentDirectory = getcwd();
                        $uploadDirectory = "/uploads/";
                        $errors = []; // Store errors here
                        $fileExtensionsAllowed = ['jpeg','jpg','png','txt','csv']; // These will be the only file extensions allowed 
                        $fileName =str_replace(" ", "_", $_FILES['the_file']['name']);
                        $fileTmpName  = $_FILES['the_file']['tmp_name'];
                        $uploadPath = $currentDirectory . $uploadDirectory . basename($fileName); 
                        if (empty($errors)) 
                        {
                                $didUpload = move_uploaded_file($fileTmpName, $uploadPath);
                        }
                        
                        $CampaignId = $_GET['id_campaign'];
                        $CampaignTitle = $_POST['campaign_name'];
                        $CampaignQuota = $_POST['quota'];
                        $CampaignMessageId = isset($_POST['message_id']) && !empty($_POST['message_id']) ? $_POST['message_id'] : 0;
                        $CampaignConnectionId = isset($_POST['connection_id']) && !empty($_POST['connection_id']) ? $_POST['connection_id'] : 0;
                        $CampaignVendorId = isset($_POST['vid']) && !empty($_POST['vid']) ? $_POST['vid'] : 0;
                        $uStatus = "title = '".$CampaignTitle."' , quota = '".$CampaignQuota."', message_id= '".$CampaignMessageId."', connection_id = '".$CampaignConnectionId."',vid= '".$CampaignVendorId."'";
                        $uTableName = 'campaigns';
                        $condition = "id_campaign = '".$CampaignId."'";
                        $oCampaigns = new campaigns();
                        $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);

                        if($aCampaignsQuery[0]['status'] == 'completed')
                        {
                                $uStatus = 'status = "pending"';      
                                $uTableName = 'campaigns';
                                $condition = '          id_campaign ='.$aCampaignsQuery[0]['id_campaign'].' 
                                                AND 
                                                        deleted = 0 
                                                LIMIT 1';
                                
                                $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
                        }

                        if(isset($fileName) && !empty($fileName)){
                                $iTableName = 'campaign_media';

                                $insertDetail = array('id_campaign'=>$CampaignId, 'file' => $fileName);
                                $iQueryData = $oCampaigns->insert($iTableName,$insertDetail);
                        }
                        
                        $sMessage = "Campaign Updated Successfully ";
                        $oSession->setSession('sDisplayMessage', $sMessage);

                        redirect(getConfig('siteUrl') . '/');
                }
                
        }
  }
  