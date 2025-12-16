<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package stepOne 
  */
class homeController
{
        public $aLayout = array("index"=>false,"getsignal" => false,"processsignal" => false,"sendwelcomeemail"=>"","deletecontactfromibm"=>"", "resetdailylimit" => false, "resetdailycounter" => false, "reportdaliycapcounter" => false);
        public $aLoginRequired = array("index"=>false,"getsignal" => false,"processsignal" => false,"sendwelcomeemail"=>false,"deletecontactfromibm"=>false, "resetdailylimit" => false, "resetdailycounter" => false, "reportdaliycapcounter" => false);
        private $dbConfig=[];

        public function __construct() {
                date_default_timezone_set('America/New_York'); // Set timezone to Eastern Time (EDT)
                global $sAction;
                global $oUser;
                global $oSession;
                if ($this->aLoginRequired[$sAction]) {
                    if (!$oUser->isLoggedin()) {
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

        public function callGetSignal(){
                $body = file_get_contents("php://input");
                $path=getConfig('rootDir');
                file_put_contents($path . '/ibm_logs/ibm_sent_leads/ibm_' . date('Y-m-d') . '.txt', 'ibm received body : ' . $body . ' ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                $InboxmailersResponse = json_decode($body, true);
                if(!empty($InboxmailersResponse['email'])){
                        $descriptorspec = [
                                0 => ["pipe", "r"],  // stdin
                                1 => ["pipe", "w"],  // stdout
                                2 => ["pipe", "w"],  // stderr
                        ];
                
                        $process = proc_open("php -f  /home/inboxmailers/public_html/mark_lop_cross_pollination/cli/inboxmailers_integration/index.php home processsignal {$body}", $descriptorspec, $pipes);
                        
                        if (is_resource($process)) { 
                                fclose($pipes[0]);
                                fclose($pipes[1]);
                                fclose($pipes[2]);
                        }    
    
                }
                $jayParsedAry = [
                "Response" => [
                        "responseCode" => 200,
                        "success" => 1
                        ] 
                ];
                echo json_encode($jayParsedAry);
        }

        public function callProcessSignal(){
            global $argv;
                
                $email = explode(':',$argv['3']);
                $list_id = explode(':',$argv['4']);
                $ibm_list_id = explode(':',$argv['5']);

                $sEmail = $email[1]; 

                $sListId = $list_id[1];
                $sIbmListId = $ibm_list_id[1]; 
                //1151 is lop_master ibm's list_id
                if(!empty($sEmail)  && $sIbmListId=="1781") {
                        $path=getConfig('rootDir');
                    // file_put_contents($path . '/ibm_logs/start' . date('Y-m-d') . '.txt', 'start1 :  ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                        $oIbm = new ibm();
                        $oCampaigns = new campaigns();
                        $aGetPlainEmail = $oIbm->getActiveContactListByEmailMd5($sEmail);
                                if(!empty($aGetPlainEmail)){
                                        ## start single sigle ibm start code 
                                        $aDbconfig=[
                                                'dbHost' => getConfig('dbHost'),
                                                'dbUser' => getConfig('dbUser'),
                                                'dbPassword' => getConfig('dbPassword'),
                                                'dbName' => getConfig('dbName')
                                        ];
                                        $aTablename = 'leads';
                                        // $aInsertDetails = array(
                                        //         'email' => $sEmail,
                                        //         'ongage_list_id' =>0,
                                        //         'ongage_contact_response' => 0,
                                        //         'ongage_welcomeemail_response' => 0
                                        // );
                                        
                                        
                                        // $aInsertDetails = $oCampaigns->insertAndGetLastId($aTablename,$aInsertDetails);   
                                        $oOngage = new ongage([
                                                'username' => getConfig('username'),
                                                'password' => getConfig('password'),
                                                'account_code' => getConfig('account_code')
                                        ]);
                                        ## get contact form all list 
                                        // api/contacts/cross_account?email=example@example.com
                                        $uResult = $oOngage->searchAcross($aGetPlainEmail['email']);
                                        $aOnageContactResponse=[];
                                        $aMailRespo=['payload'=>[]];
                                        $sListids='';
                                        $sWelcomeEmailListId = '';
                                        if($uResult['metadata']['total']>0){
                                                $aListData=$uResult['payload'];
                                                $aListData=$this->filterArrayBy($aListData,'list_type','sending');
                                                $path=getConfig('rootDir');
                                                // file_put_contents($path.'/ibm_log/sending_list.txt','For email '.$sEmail.' sending list_ids '.json_encode($aListData).' '.date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                                                $aKays=array_keys($aListData);
                                                $sListids=implode(',',$aKays);
                                                $oList= new lists($aDbconfig);
                                                $sCondition=" activated=1  AND  deleted = 0 AND daily_limit_reached = 0 AND list_id IN ($sListids) ";
                                                $aFinalLists=$oList->getLists(['*'],$sCondition);
                                                
                                                $aFinalListsArr = array();
                                                $aLimitReach = array();
                                                // Collect list_id values
                                                // $listIds = array_column($aFinalLists, 'list_id');
                                            // file_put_contents($path . '/ibm_logs/start' . date('Y-m-d') . '.txt', 'start2 :  '.$sListids.' ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                                                // Fetch per list daily cap counts for all list_ids in a single query
                                        
                                
                                                // Iterate over the lists
                                                foreach ($aFinalLists as $list) {
                                                //     $aGetPerListDailyCapCount = $oIbm->getPerListDailyCapCount($list['list_id'], Date("Y-m-d"));
                                                    if($list['daily_cap_counter'] < $list['daily_cap'])
                                                    {
                                                            array_push($aFinalListsArr,$list);
                                                    }else{
                                                            // list limit exceeded
                                                            array_push($aLimitReach,$list['list_id']);
                                                    }
                                                }
        
                                            // file_put_contents($path . '/ibm_logs/start' . date('Y-m-d') . '.txt', 'start3 :  ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                                                $aListIds = array();
                                                if(count($aFinalListsArr) > 0){                                                
                                                        if(count($aFinalListsArr)>2){
                                                                $randomKeys = array_rand($aFinalListsArr, 2);
                                                                // Create an array to store the selected elements
                                                                $selectedItems = [];
                                                                // Populate the selected items array with the randomly selected elements
                                                                foreach ($randomKeys as $key) {
                                                                        $selectedItems[] = $aFinalListsArr[$key];
                                                                }
                                                                $aFinalListsArr=$selectedItems;
                                                        }
                                                
                                                        $oPresentDate = date('m/d/y H:i:s');
                                                        foreach ($aFinalListsArr as $aContactDetails) {
                                                                        
                                                                $aInsertContact = array(
                                                                        "email" => $aGetPlainEmail['email'],
                                                                        "overwrite"=> true,
                                                                        "fields"=> array(
                                                                                "sunset_policy_date"=> $oPresentDate,
                                                                                // "open_signal_engagement_date"=> $oPresentDate,
                                                                                "vendor_id"=> "IBM",
                                                                                "IBM" => 4
                                                                        )
                                                                );
                                                                $aOnageContactResponse[$aContactDetails['list_id']]=  $oOngage->createUpdateContact($aInsertContact,$aContactDetails['list_id'],$aListData[$aContactDetails['list_id']]['status']);
                                                                $aListIds[] = $aContactDetails['list_id'];
                                                        }
                                                        // Convert array to comma-separated string
                                                        $listIdsString = implode(', ', $aListIds);
                                                        $sQueryCounterUpdate = "UPDATE `lists` SET `daily_cap_counter` = `daily_cap_counter` + 1 WHERE `list_id` IN ($listIdsString);";
                                                        $oList->executeQuery($sQueryCounterUpdate);
                                                    // file_put_contents($path . '/ibm_logs/start' . date('Y-m-d') . '.txt', 'start4 :  ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                                                        ## send welcome mail using random list 
                                                        $nRandomList = $aFinalListsArr[array_rand($aFinalListsArr)];
                                                        $sWelcomeEmailListId = $nRandomList['list_id'];
                                                        $sCommaSeparatedLists = implode(',', $aListIds);
                                                        if (!in_array($sWelcomeEmailListId, [141006, 141007, 167263, 180651]))
                                                        {
                                                                // $aMailRespo=$this->callSendWelcomeEmail($nRandomList,$aGetPlainEmail['email']);
                                                                $aInsertDetails = array(
                                                                        'email' => $aGetPlainEmail['email'],
                                                                        'processed' => '1',
                                                                        'ongage_list_id' => $sCommaSeparatedLists,
                                                                        'ongage_contact_response' => json_encode($aOnageContactResponse),
                                                                        // 'ongage_welcomeemail_response' => json_encode($aMailRespo['payload']),
                                                                        'ongage_welcomeemail_response' => '',
                                                                        'welcome_email_list_id' => $sWelcomeEmailListId
                                                                );
                                                        }
                                                        else
                                                        {
                                                                $aInsertDetails = array(
                                                                        'email' => $aGetPlainEmail['email'],
                                                                        'processed' => '1',
                                                                        'ongage_list_id' => $sCommaSeparatedLists,
                                                                        'ongage_contact_response' => json_encode($aOnageContactResponse),
                                                                        'ongage_welcomeemail_response' => '',
                                                                        'welcome_email_list_id' => $sWelcomeEmailListId
                                                                );
                                                        }
                                                        
                                                        
                                                        $aInsertDetails = $oCampaigns->insertAndGetLastId($aTablename,$aInsertDetails);
        
                                                        ## Add suppression list
                                                        $aSuppresstionList = ['list_id' => $nRandomList['suppression_id'],'action' => 'add '];
                                                        $aSuppresstionList['emails'] = array($sEmail); 
                                                        $oOngage->CURLMethod('put','/suppression', $nRandomList['suppression_id'],$aSuppresstionList);
        
                                                        ## Delete conatct from IBM
                                                        // $aRequestContactIds = [];
                                                        // $aRequestForDeleteContact['list_ids'] = array($sIbmListId);
                                                        // $aRequestForDeleteContact['contacts'][] = ["hash" => $sEmail];
                                                        
                                                        // $jIbmResponseData = $oIbm->DeleteContactsFromIBM($aRequestForDeleteContact);
                                                        // $aIbmResponse = json_decode($jIbmResponseData,TRUE);
                                                        // if($aIbmResponse['message'] != 'OK') {
                                                        //         $sFileName = getConfig('rootDir').'/ibm_logs/leads_notdatele_log-'.date("j-n-Y").'.log';
                                                        //         file_put_contents($sFileName,PHP_EOL.date('m/d/y H:i:s').'->'.$sIbmListId.'->'.$sEmail.'->'.json_encode($aIbmResponse), FILE_APPEND | LOCK_EX);
                                                        // }
                                                    // file_put_contents($path . '/ibm_logs/start' . date('Y-m-d') . '.txt', 'start5 :  ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                                                }else{
                                                        $oCampaigns->insertAndDuplicateValue("limit_after_leads",array('email' => $aGetPlainEmail['email']));
                                                        //  when not active list found 
                                                }
                                                if (!empty($aLimitReach)) {
                                                        $uStatus = "daily_limit_reached = 1";
                                                        $uTableName = 'lists';
                                                        $condition = "  list_id IN (". implode(',',$aLimitReach). ")";
                                                        $oCampaigns->update($uStatus ,$uTableName,$condition);
                                                }
                                        }else{
                                                $oCampaigns->insertAndDuplicateValue("limit_after_leads",array('email' => $aGetPlainEmail['email']));
                                        }
                                } else {
                                        $path = getConfig('rootDir');
                                        file_put_contents($path . '/ibm_logs/ibm_not_match' . date('Y-m-d') . '.txt', ' hash : ' . $sEmail . ' ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                                }
                        
                        // $uStatus = "processed = 1,ongage_list_id='".$sListids."',ongage_welcomeemail_response ='".json_encode($aMailRespo['payload'])."',ongage_contact_response='".json_encode($aOnageContactResponse)."',welcome_email_list_id='".$sWelcomeEmailListId."'";
                        // $uTableName = 'leads';
                        // $condition = "  id =".$aInsertDetails;
                        // $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
                        ## code end 

                        ## start openfi code 
                        // $path=getConfig('rootDir');
                        // // file_put_contents($path.'/openfi_event.txt', 'IBM opne signle for '.$sEmail.' '.date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                        // $oThreshold = new thresholdRecords([
                        //         'dbHost' => getConfig('dbHost'),
                        //         'dbUser' => getConfig('dbUser'),
                        //         'dbPassword' => getConfig('dbPassword'),
                        //         'dbName' => getConfig('dbName')
                        // ]);

                        // $sFields='*';
                        // $sCondition=" 1 ORDER BY id DESC LIMIT 1";
                        // $alastUsed=$oThreshold->getThresholdRecords($sFields,$sCondition);
                        
                        // file_put_contents($path.'/openfi_log/openfi_last_used_'.date('Y-m-d').'.txt', 'last cliet used from db '.$alastUsed['last_client_used'].' '.$sEmail.' '.date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                        
                        // $aOpenfiConfig=getConfig('openfi_config')[($alastUsed['last_client_used']=='DYKH') ? 'DYKT' : 'DYKH' ]; 
                        // date_default_timezone_set($aOpenfiConfig['default_timezone']);
                        
                        // // get the thredhold count 
                        // $sFields=' count(*) AS count ';
                        // $sCondition=" last_client_used ='". $aOpenfiConfig['client_name'] ."' AND DATE(created_at)= '".date("Y-m-d")."'";

                        // $aResult=$oThreshold->getThresholdRecords($sFields,$sCondition);
                        
                        // file_put_contents($path.'/openfi_log/openfi_count_'.date('Y-m-d').'.txt', 'last cliet used for db '.$aOpenfiConfig['client_name'].' '.$sEmail.' '.date("Y-m-d H:i:s").' '.$aResult['count'] . PHP_EOL, FILE_APPEND);

                        // if($aResult['count'] >= $aOpenfiConfig['daily_thredhold']) {
                        //         $othresholdLogs= new thresholdLogs([
                        //                 'dbHost' => getConfig('dbHost'),
                        //                 'dbUser' => getConfig('dbUser'),
                        //                 'dbPassword' => getConfig('dbPassword'),
                        //                 'dbName' => getConfig('dbName')
                        //         ]);

                        //         $this->thresholdLogCheckStore($othresholdLogs,$sEmail,$aOpenfiConfig['list_id'],$aOpenfiConfig['client_name']);

                        //         $aOpenfiConfig=getConfig('openfi_config')[$alastUsed['last_client_used']]; 
			//         $sCondition=" last_client_used ='". $aOpenfiConfig['client_name'] ."' AND DATE(created_at)= '".date("Y-m-d")."'";
                        //         $aResult=$oThreshold->getThresholdRecords($sFields,$sCondition);
                                
                        //         file_put_contents($path.'/openfi_log/openfi_count_'.date('Y-m-d').'.txt', 'last cliet used for db in-2  '.$aOpenfiConfig['client_name'].' '.$sEmail.' '.date("Y-m-d H:i:s").' '.$aResult['count'] . PHP_EOL, FILE_APPEND);
                        
                        //         if($aResult['count'] >= $aOpenfiConfig['daily_thredhold']) {
                        //                 $this->thresholdLogCheckStore($othresholdLogs,$sEmail,$aOpenfiConfig['list_id'],$aOpenfiConfig['client_name']);
                        //                 exit();
                        //         }
                        // }

                        // $oPresentDate = date('m/d/y H:i:s');
                        // $aOpenfiInsertContact = array(
                        //         "email" => $sEmail,
                        //         "overwrite"=> true,
                        //         "fields"=> array(
                        //                         "sunset_policy_date"=> $oPresentDate,
                        //                         "vendor_id"=> "openfi"
                        //         )
                        // );
                        // $oOpnefiOngage = new ongage(
                        //         array(
                        //         'username' => getConfig('openfi_ongage')['username'],
                        //         'password' => getConfig('openfi_ongage')['password'],
                        //         'account_code' => getConfig('openfi_ongage')['account_code'],
                        //         )
                        // );

                        // $ONG_RESPONSE=[];
                        // $ONG_RESPONSE =  $oOpnefiOngage->createUpdateContact($aOpenfiInsertContact,$aOpenfiConfig['list_id']);
                        // $aInsertFields=[ 'email','last_client_used','list_id', 'ongage_request', 'ongage_response' ];
                        // $aThreasholdInsertValue[]=[  $sEmail,$aOpenfiConfig['client_name'],$aOpenfiConfig['list_id'], json_encode($aOpenfiInsertContact) , json_encode($ONG_RESPONSE) ];
                        // // check for send single welcome mail in 90 days

                        // $sFields=' count(*) AS count ';
                        // $sCondition=" list_id ='".$aOpenfiConfig['list_id']."' AND email='".$sEmail."' AND DATE(created_at) >= CURDATE() - INTERVAL 90 DAY";
                        // $aResult=$oThreshold->getThresholdRecords($sFields,$sCondition);
                        
                        // file_put_contents($path.'/openfi_log/openfi_last_update'.date('Y-m-d').'.txt', 'last cliet update in db '. $aOpenfiConfig['client_name'] .' '.$sEmail.' '.date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                       
                        // $aInsertDetailsLastId = $oThreshold->insertUpdateThreshold($aInsertFields,$aThreasholdInsertValue);

                        // if($aResult['count'] == 0) { 
                        //         file_put_contents($path.'/openfi_log/openfi_mail.txt','welcome mail sent to '.$sEmail.' '.date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                        //         $this->callSendOpenFiWelcomeEmail($aOpenfiConfig['list_id'], $sEmail, $aInsertDetailsLastId, $sIbmListId, $aOpenfiConfig['client_name']);
                        // }		
                }else{
                        $path = getConfig('rootDir');
                        file_put_contents($path . '/ibm_logs/ibm_not_match' . date('Y-m-d') . '.txt', ' hash : ' . $sEmail . ' ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }

        public function filterArrayBy($data,$key, $value) {
                return  array_filter($data, function ($item) use ($key, $value) {
                        return isset($item[$key]) && $item[$key] === $value;
                });
        }

        public function thresholdLogCheckStore($othresholdLogs,$sEmail,$slistId,$sclientId){
            $sFields=' count(*) AS count ';
            $sCondition=" client_id ='". $sclientId." ' AND list_id= '".$slistId."' AND DATE(created_at)= '".date("Y-m-d")."'";
            $aResult=$othresholdLogs->getThredholdLog($sFields,$sCondition);
            if($aResult['count']==0){
                $aInsertFields=['email','list_id','client_id','message'];
                $aInsertValues[]=[ $sEmail,$slistId,$sclientId,'Daily threshold reached'];
                $othresholdLogs->insertUpdateThresholdLogs($aInsertFields,$aInsertValues);
            }  
        }

        public function callIndex()
        {
               
                $body = file_get_contents("php://input");
                $InboxmailersResponse = json_decode($body, true);

                $sEmail = $InboxmailersResponse['email'];
                $sListId = $InboxmailersResponse['list_id'];
                $sIbmListId = $InboxmailersResponse['ibm_list_id'];

                $aTablename = 'leads';
                $aInsertDetails = array(
                                        'email' => $sEmail,
                                        'ongage_list_id' => $sListId,
                                        'ongage_contact_response' => 0,
                                        'ongage_welcomeemail_response' => 0
                                );
                        
                $oCampaigns = new campaigns();
                $aInsertDetails = $oCampaigns->insertAndGetLastId($aTablename,$aInsertDetails);
                
                if(!empty($InboxmailersResponse['email']))
                {
                        $oOngage = new ongage(
                                array(
                                  'username' => getConfig('username'),
                                  'password' => getConfig('password'),
                                  'account_code' => getConfig('account_code')
                                )
                             );
                        $aGetContactDetails = $oOngage->CURLMethod('get','/contacts/by_email/'.$sEmail,$sListId,0);
                        $aGetContactDetails = json_decode($aGetContactDetails,true);
                        if($aGetContactDetails['payload']['ocx_status_name'] == 'unsubscribed')
                        {
                                // $this->callDeleteContactFromIbm($sEmail,$sIbmListId);
                        }
                        else
                        {
                                $oPresentDate = date('m/d/y H:i:s');
                                $aInsertContact = array(
                                        "email" => $InboxmailersResponse['email'],
                                        "overwrite"=> true,
                                        "fields"=> array(
                                                "sunset_policy_date"=> $oPresentDate,
                                                // "open_signal_engagement_date"=> $oPresentDate,
                                                "vendor_id"=> "IBM",
                                                "IBM" => 4
                                        )
                                );
                                $ONG_RESPONSE =  $oOngage->createUpdateContact($aInsertContact,$sListId);
                        
                                $uStatus = "ongage_contact_response ='".json_encode($ONG_RESPONSE)."'";
                                $uTableName = 'leads';
                                $condition = "  id =".$aInsertDetails;
                                $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
                                // $this->callSendWelcomeEmail($sListId,$sEmail,$aInsertDetails,$sIbmListId);
                        }  
                        
                        ## Add suppression list
                        $nSuppressionListId = getConfig('connectionsForWelcomeEmail')[$sListId]['suppression_id'];
                        $aSuppresstionList = ['list_id' => $nSuppressionListId,'action' => 'add '];
                        $aSuppresstionList['emails'] = array($sEmail); 
                        $oOngage->CURLMethod('put','/suppression',$nSuppressionListId,$aSuppresstionList);
                           
                            
                        ## Delete conatct from IBM
                        // $aRequestContactIds = [];
                        // $aRequestForDeleteContact['list_ids'] = array($sIbmListId);
                        // $aRequestForDeleteContact['contacts'][] = ["email" => $sEmail];
                        // $oIbm = new ibm();
                        
                        // $jIbmResponseData = $oIbm->DeleteContactsFromIBM($aRequestForDeleteContact);
                        // $aIbmResponse = json_decode($jIbmResponseData,TRUE);
                        // if($aIbmResponse['message'] != 'OK')
                        // {
                        //     $sFileName = getConfig('rootDir').'/uploads/leads_log-'.date("j-n-Y").'.log';
                        //     file_put_contents($sFileName,PHP_EOL.date('m/d/y H:i:s').'->'.$sIbmListId.'->'.$sEmail.'->'.json_encode($aIbmResponse), FILE_APPEND | LOCK_EX);
                        // }
                }
                    
                $jayParsedAry = [
                "Response" => [
                        "responseCode" => 202,
                        "success" => 1
                        ] 
                ];
                echo json_encode($jayParsedAry);
        }

        public function callSendWelcomeEmail($aList,$sEmail) {
               
                $explod = explode('@',$sEmail);
                $oConnectionId=($explod[1] == 'gmail.com')?$aList['gmail_connection_id']:$aList['other_connection_id'];
               
                ## Send mail
                $oOngage = new ongage(
                        array(
                                'username' => getConfig('username'),
                                'password' => getConfig('password'),
                                'account_code' => getConfig('account_code')
                        )
                );
                $request = array(
                        "message_id"=> (int)$aList['message_id'],
                        "recipients"=> array( $sEmail ),
                        "sending_connection_id"=> (int)$oConnectionId,
                        "campaign_id" => (int)$aList['transactional_id'], //transactional campaign id 
                        "check_status" => true,
                        "check_global_and_list_suppression" => true
                );
                        
                $aSendWelcomeEmail = $oOngage->CURLMethod('post','/transactional/send',$aList['list_id'],$request);
                $path=getConfig('rootDir');
                // file_put_contents($path.'/ibm_log/mail.txt','welcome mail sent to '.$sEmail.' with list id '. $aList['list_id'].' '.date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                return json_decode($aSendWelcomeEmail, true);
        }

        public function callSendOpenFiWelcomeEmail($sListId,$sEmail,$aInsertDetails,$sIbmListId, $sclientName)
        {
               
                $explod = explode('@',$sEmail);
                if($explod[1] == 'gmail.com')
                {
                        $oMessageId = getConfig('openfi_config')[$sclientName]['message_id'];
                        $oConnectionId = getConfig('openfi_config')[$sclientName]['gmail_connection_id'];
                }
                else
                {
                        $oMessageId = getConfig('openfi_config')[$sclientName]['message_id'];
                        $oConnectionId = getConfig('openfi_config')[$sclientName]['other_connection_id'];
                }

                ##Get transaction campaign id 
                $nTransactionCampaginId = getConfig('openfi_config')[$sclientName]['transactional_id'];

                ## Send mail
                $oOngage = new ongage(
                                array(
                                        'username' => getConfig('openfi_ongage')['username'],
                                        'password' => getConfig('openfi_ongage')['password'],
                                        'account_code' => getConfig('openfi_ongage')['account_code'],
                                )
                        );
                $request = array(
                                "message_id"=> $oMessageId,
                                "recipients"=> array(
                                        $sEmail
                                        ),
                                "sending_connection_id"=> $oConnectionId,
                                "campaign_id" => $nTransactionCampaginId //transactional campaign id 
                        );
                        
                $aSendWelcomeEmail = $oOngage->CURLMethod('post','/transactional/send',$sListId,$request);
                //$aOngageResponseStatus = json_decode($aSendWelcomeEmail, true);

                // $uStatus = "processed = 1,ongage_welcomeemail_response ='".json_encode($aOngageResponseStatus['payload'])."'";
                // $uTableName = 'leads';
                // $condition = "  id =".$aInsertDetails;
                // $oCampaigns = new campaigns();
                // $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
        }
        public function callResetDailyLimit(){
                $oCampaigns = new campaigns();
                $uStatus = "daily_limit_reached = 0";
                $uTableName = 'lists';
                $condition = "daily_limit_reached = 1";
                $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
        }

        public function callResetDailyCounter(){
                $oCampaigns = new campaigns();
                $uStatus = "daily_cap_counter = 0";
                $uTableName = 'lists';
                $condition = "1 = 1";
                $oUpdateStatus = $oCampaigns->update($uStatus ,$uTableName,$condition);
        }

        public function callReportDaliycapCounter(){
                $sQuery = "SELECT l.list_id, l.list_name, DATE(lr.created) AS created_date, COUNT(lr.ongage_list_id) AS record_count, l.daily_cap, l.daily_cap_counter  FROM lists AS l JOIN leads AS lr ON FIND_IN_SET(l.list_id, lr.ongage_list_id) WHERE DATE(lr.created) = '".date("Y-m-d")."' GROUP BY l.list_id , created_date;";
                $oList= new lists($this->dbConfig);

                $sQueryHandler = $oList->executeQuery($sQuery);
                $aLeadsCount = $oList->getData($sQueryHandler, "ARRAY");
                $sFileName = getConfig('rootDir').'/ibm_logs/list_logs/Report-Daliy-cap-'.date("j-n-Y").'.log';
                foreach($aLeadsCount as $data){
                        file_put_contents($sFileName,PHP_EOL.date('m/d/y H:i:s').' -> list: '.$data['list_id']. ' -> list name: '.$data['list_name'].' ->leads count: '.$data['record_count'].' -> daily cap: '.$data['daily_cap'].' -> counter: '.$data['daily_cap_counter'], FILE_APPEND | LOCK_EX);
                }
        }
}