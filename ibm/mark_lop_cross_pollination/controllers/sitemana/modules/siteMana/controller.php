<?php

/**
 * StepIn Solutions venture
 * 
 *
 * @package stepOne 
 */
class siteManaController
{
        public $aLayout = array("index" => false, "getsignal" => false, "processsignal" => false, "resetdailylimit" => false,"getreuserlimitleads"=>false);
        public $aLoginRequired = array("index" => false, "getsignal" => false, "processsignal" => false, "resetdailylimit" => false,"getreuserlimitleads"=>false);
        private $dbConfig = [];

        public function __construct()
        {
                global $sAction;
                global $oUser;
                global $oSession;
                date_default_timezone_set("America/New_York");
                if ($this->aLoginRequired[$sAction]) {
                        if (!$oUser->isLoggedin()) {
                                redirect(getConfig('siteUrl') . '/' . getConfig('loginModule') . '/' . getConfig('loginAction'));
                        }
                }
                $this->dbConfig = array(
                        'dbHost' => getConfig('dbHost'),
                        'dbUser' => getConfig('dbUser'),
                        'dbPassword' => getConfig('dbPassword'),
                        'dbName' => getConfig('dbName')
                );
        }

        public function callGetSignal()
        {

                $body = file_get_contents("php://input");
                $path = getConfig('rootDir');
                file_put_contents($path . '/sitemana_logs/sitemana_' . date('Y-m-d') . '.txt', 'sitemana received body : ' . $body . ' ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                $siteManaResponse = json_decode($body, true);

                if (!empty($siteManaResponse['md5hash'])) {
                        $descriptorspec = [
                                0 => ["pipe", "r"],  // stdin
                                1 => ["pipe", "w"],  // stdout
                                2 => ["pipe", "w"],  // stderr
                        ];

                        $process = proc_open("php -f  /home/sitemana/public_html/mark_lop_cross_pollination/cli/sitemana/index.php siteMana processsignal {$body}", $descriptorspec, $pipes);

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

        public function callProcessSignal()
        {
                global $argv;

                $hashEmail = explode(':', $argv['3']);
                $userAgent = explode(':', $argv['4']);

                $sHashEmail = $hashEmail[1];
                $sUserAgent = $userAgent[1];

                if (!empty($sHashEmail)) {
                        $oSitemana = new sitemana($this->dbConfig);
                        $aTablename = 'sitemana_leads';
                        $aGetPlainEmail = $oSitemana->getActiveContactListByEmailMd5($sHashEmail);
                        if(!empty($aGetPlainEmail)){
                                $aDbconfig=[
                                        'dbHost' => getConfig('dbHost'),
                                        'dbUser' => getConfig('dbUser'),
                                        'dbPassword' => getConfig('dbPassword'),
                                        'dbName' => getConfig('dbName')
                                ];
                                ## get contact form all list 
                                // api/contacts/cross_account?email=example@example.com
                                $oOngage = new ongage([
                                        'username' => getConfig('username'),
                                        'password' => getConfig('password'),
                                        'account_code' => getConfig('account_code')
                                ]);
                                $uResult = $oOngage->searchAcross($aGetPlainEmail['email']);
                                if($uResult['metadata']['total']>0){
                                        $aListData=$uResult['payload'];
                                        $aListData=$this->filterArrayBy($aListData,'list_type','sending');
                                        $aKays=array_keys($aListData);
                                        $sListids=implode(',',$aKays);
                                        $oList= new lists($aDbconfig);
                                        $sCondition=" activated=1  AND  deleted = 0 AND daily_limit_reached = 0 AND list_id IN ($sListids) ";
                                        $aFinalLists=$oList->getLists(['*'],$sCondition);
                                        // $aGetListDailyCap = $oSitemana->getListDailyCap(); //get daily cap limit
                                        $aFinalListsArr = array();
                                        $aLimitReach = array();
                                
                                        foreach($aFinalLists as $aList){
                                                $aGetPerListDailyCapCount = $oSitemana->getPerListDailyCapCount($aList['list_id'],Date("Y-m-d")); //get per list daily cap count
                                                if($aGetPerListDailyCapCount['count'] < $aList['daily_cap'])
                                                {
                                                        array_push($aFinalListsArr,$aList);
                                                }else{
                                                        // list limit exceeded
                                                        array_push($aLimitReach,$aList['list_id']);
                                                }
                                        }
        
                                        $aListIds = array();
                                        if(count($aFinalListsArr) > 0){
                                        
                                                if(count($aFinalListsArr)>3){
                                                        $randomKeys = array_rand($aFinalListsArr, 3);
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
                                                                "overwrite" => true,
                                                                "fields" => array(
                                                                        "sunset_policy_date" => $oPresentDate,
                                                                        // "open_signal_engagement_date"=> $oPresentDate,
                                                                        "vendor_id" => "sitemana"
                                                                )
                                                        );
                                                        $aOnageContactResponse[$aContactDetails['list_id']]=  $oOngage->createUpdateContact($aInsertContact,$aContactDetails['list_id']);
                                                        $aListIds[] = $aContactDetails['list_id'];
                                                }
                                                 ## send welcome mail using random list 
                                                $aRandomList = $aFinalListsArr[array_rand($aFinalListsArr)];
                                                $nWelcomeEmailListId = $aRandomList['list_id'];
                                                $sCommaSeparatedLists = implode(',', $aListIds);
                                                $aMailRespo = $this->callSendWelcomeEmail($aRandomList, $aGetPlainEmail['email']);
                                                // $aMailRespo['payload']=array();
                                                $aInsertDetails = array(
                                                        'email' => $aGetPlainEmail['email'],
                                                        'useragent' => $sUserAgent,
                                                        'ongage_list_id' => $sCommaSeparatedLists,
                                                        'ongage_contact_response' => json_encode($aOnageContactResponse),
                                                        'ongage_welcomeemail_response' => json_encode($aMailRespo['payload']),
                                                        'welcome_email_list_id' => $nWelcomeEmailListId
                                                );
                                                $oSitemana->insertAndGetLastId($aTablename, $aInsertDetails);
                                        }else{
                                                $oSitemana->insertAndDuplicateValue("limit_after_leads", array('email' => $aGetPlainEmail['email']));
                                        }   
                                        if (!empty($aLimitReach)) {
                                                $uStatus = "daily_limit_reached = 1";
                                                $uTableName = 'lists';
                                                $condition = "  list_id IN (". implode(',',$aLimitReach). ")";
                                                $oUpdateStatus = $oSitemana->update($uStatus ,$uTableName,$condition);
                                        }
                                }else{
                                        $oSitemana->insertAndDuplicateValue("limit_after_leads", array('email' => $aGetPlainEmail['email']));
                                }
                        }else{
                                $path = getConfig('rootDir');
                                file_put_contents($path . '/sitemana_logs/sitemana_not_match' . date('Y-m-d') . '.txt', ' hash : ' . $sHashEmail . ' ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                        }
                }else{
                        $path = getConfig('rootDir');
                        file_put_contents($path . '/sitemana_logs/sitemana_hash' . date('Y-m-d') . '.txt', 'hash : ' . $sHashEmail . ' ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                        
                }
        }

        public function filterArrayBy($data,$key, $value) {
                return  array_filter($data, function ($item) use ($key, $value) {
                        return isset($item[$key]) && $item[$key] === $value;
                });
        }
        public function callSendWelcomeEmail($aList, $sEmail)
        {
                $explod = explode('@', $sEmail);
                $oConnectionId = ($explod[1] == 'gmail.com') ? $aList['gmail_connection_id'] : $aList['other_connection_id'];

                ## Send mail
                $oOngage = new ongage(
                        array(
                                'username' => getConfig('username'),
                                'password' => getConfig('password'),
                                'account_code' => getConfig('account_code')
                        )
                );
                $request = array(
                        "message_id" => (int)$aList['message_id'],
                        "recipients" => array($sEmail),
                        "sending_connection_id" => (int)$oConnectionId,
                        "campaign_id" => (int)$aList['transactional_id'] //transactional campaign id 
                );

                $aSendWelcomeEmail = $oOngage->CURLMethod('post', '/transactional/send', $aList['list_id'], $request);
                $path = getConfig('rootDir');
                file_put_contents($path . '/sitemana_logs/welcome_email.txt', 'welcome mail sent to ' . $sEmail . ' with list id ' . $aList['list_id'] . ' ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                return json_decode($aSendWelcomeEmail, true);
        }
        public function callResetDailyLimit(){
                $oSitemana = new sitemana($this->dbConfig);
                $uStatus = "daily_limit_reached = 0";
                $uTableName = 'lists';
                $condition = "daily_limit_reached = 1";
                $oUpdateStatus = $oSitemana->update($uStatus ,$uTableName,$condition);
        }

        public function getReuserLimitLeads(){
                $oSitemana = new sitemana($this->dbConfig);
                $date='2024-02-06';
                $result=$oSitemana->getLimitLeads($date,'Limit 10');
            
                foreach ($result as $key => $value) {
                      $this->reuserLimit($value['email'],$date);
                }
        }

        public function reuserLimit($email,$date){
                $oSitemana = new sitemana($this->dbConfig);
                $aTablename = 'sitemana_leads';
                $aGetPlainEmail['email']=$email;
                $aDbconfig=[
                        'dbHost' => getConfig('dbHost'),
                        'dbUser' => getConfig('dbUser'),
                        'dbPassword' => getConfig('dbPassword'),
                        'dbName' => getConfig('dbName')
                ];
                ## get contact form all list 
                // api/contacts/cross_account?email=example@example.com
                $oOngage = new ongage([
                        'username' => getConfig('username'),
                        'password' => getConfig('password'),
                        'account_code' => getConfig('account_code')
                ]);
                $uResult = $oOngage->searchAcross($aGetPlainEmail['email']);
                if($uResult['metadata']['total']>0){
                        $aListData=$uResult['payload'];
                        $aListData=$this->filterArrayBy($aListData,'list_type','sending');
                        $aKays=array_keys($aListData);
                        $sListids=implode(',',$aKays);
                        $oList= new lists($aDbconfig);
                        $sCondition=" activated=1  AND  deleted = 0 AND daily_limit_reached = 0 AND list_id IN ($sListids) ";
                        $aFinalLists=$oList->getLists(['*'],$sCondition);
                        $aGetListDailyCap = $oSitemana->getListDailyCap(); //get daily cap limit
                        $aFinalListsArr = array();
                        $aLimitReach = array();
                
                        foreach($aFinalLists as $aList){
                                $aGetPerListDailyCapCount = $oSitemana->getPerListDailyCapCount($aList['list_id'],$date); //get per list daily cap count
                                if($aGetPerListDailyCapCount['count'] < $aGetListDailyCap['list_daily_cap'])
                                {
                                        array_push($aFinalListsArr,$aList);
                                }else{
                                        // list limit exceeded
                                        array_push($aLimitReach,$aList['list_id']);
                                }
                        }

                        $aListIds = array();
                        if(count($aFinalListsArr) > 0){
                                
                                if(count($aFinalListsArr)>3){
                                    $randomKeys = array_rand($aFinalListsArr, 3);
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
                                                "overwrite" => true,
                                                "fields" => array(
                                                        "sunset_policy_date" => $oPresentDate,
                                                        // "open_signal_engagement_date"=> $oPresentDate,
                                                        "vendor_id" => "sitemana"
                                                )
                                        );
                                        $aOnageContactResponse[$aContactDetails['list_id']]=  $oOngage->createUpdateContact($aInsertContact,$aContactDetails['list_id']);
                                        $aListIds[] = $aContactDetails['list_id'];
                                }
                                
                                ## send welcome mail using random list 
                                $aRandomList = $aFinalListsArr[array_rand($aFinalListsArr)];
                                $nWelcomeEmailListId = $aRandomList['list_id'];
                                $sCommaSeparatedLists = implode(',', $aListIds);
                                // $aMailRespo = $this->callSendWelcomeEmail($aRandomList, $aRandomList['email']);
                                $aMailRespo['payload']=array();
                                $aInsertDetails = array(
                                        'email' => $aGetPlainEmail['email'],
                                        'useragent' => $sUserAgent??'',
                                        'ongage_list_id' => $sCommaSeparatedLists,
                                        'ongage_contact_response' => json_encode($aOnageContactResponse),
                                        'ongage_welcomeemail_response' => json_encode($aMailRespo['payload']),
                                        'welcome_email_list_id' => $nWelcomeEmailListId
                                );
                                
                                $key = array_keys($aInsertDetails);
                                $value = array_values($aInsertDetails);
                                $sInsertQuery = "INSERT INTO $aTablename ( " . implode(',', $key) . ") VALUES('" . implode("','", $value) . "')";
                                $oSitemana->insertAndGetLastId($aTablename, $aInsertDetails);
                                $condition="email='".$aGetPlainEmail['email']."'";
                                $oSitemana->delete('limit_after_leads',$condition);
                        }else{
                            
                            $condition="email='".$aGetPlainEmail['email']."'";
                            $oSitemana->update('processed=1','limit_after_leads',$condition);
                        }   
                        if (!empty($aLimitReach)) {
                                $uStatus = "daily_limit_reached = 1";
                                $uTableName = 'lists';
                                $condition = "  list_id IN (". implode(',',$aLimitReach). ")";
                                $oUpdateStatus = $oSitemana->update($uStatus ,$uTableName,$condition);
                        }
                }else{
                    $condition="email='".$aGetPlainEmail['email']."'";
                    $oSitemana->update('processed=1','limit_after_leads',$condition);
                }
                
        }
}