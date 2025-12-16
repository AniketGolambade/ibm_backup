<?php

/**
 * StepIn Solutions venture
 * 
 *
 * @package stepOne 
 */
class DashboardController
{
    public $aLayout = array('index' => 'main','listsdetails' => 'main','updatelists' => false,'setting' => 'main','updatedailycap' => false);
    public $aLoginRequired = array('index' => true,'listsdetails' => true,'updatelists' => true,'setting' => true, 'updatedailycap' => true);
    private $dbConfig=[];

    public function __construct()
    {
        global $sAction;
        global $oUser;
        //Login Is Required
        if ($this->aLoginRequired[$sAction]) {
            if (!$oUser->isLoggedin()) {
                redirect(getConfig('siteUrl') . '/users/login');
            }
        }
        $this->dbConfig=array(
            'dbHost' => getConfig('dbHost'),
            'dbUser' => getConfig('dbUser'),
            'dbPassword' => getConfig('dbPassword'),
            'dbName' => getConfig('dbName')
        );
    }
    public function callIndex()
    {
        global $oSession;
        $oIbm = new ibm();
        $defaultFromDate = date('Y-m-d', strtotime('-7 day'));
        $defaultToDate = date('Y-m-d');

        $nFromDate = isset($_POST['fromDate']) && !empty($_POST['fromDate']) ? $_POST['fromDate'] : $defaultFromDate;
        $nToDate = isset($_POST['toDate']) && !empty($_POST['toDate']) ? $_POST['toDate'] : $defaultToDate;
        $nListId = isset($_POST['states']) && !empty($_POST['states']) ? $_POST['states'] : array();

        if (in_array("all", $nListId) || empty($nListId)) {
            $sListIdCondition = '';
        } else {
            $nCommaSeparatedListId = implode("', '", $nListId);
            $sListIdCondition = " AND l.list_id IN ('$nCommaSeparatedListId')";
        }
        if(isset($_POST['datewise']) && $_POST['datewise'] == true){
            $sSelectQuery = "DATE(lr.created) AS created_date,";
            $sDateWiseFilter = ", created_date";
        }else{
            $sSelectQuery = "";
            $sDateWiseFilter = "";
        }

        $sQuery = "SELECT
                        l.list_id,
                        l.list_name,
                        $sSelectQuery
                        COUNT(lr.ongage_list_id) AS record_count
                    FROM
                        lists AS l
                    JOIN
                    leads AS lr ON FIND_IN_SET(l.list_id, lr.ongage_list_id)
                    WHERE
                        DATE(lr.created) BETWEEN '".$nFromDate."' AND '".$nToDate."'
                        $sListIdCondition
                    GROUP BY
                        l.list_id $sDateWiseFilter";

        $sQueryHandler = $oIbm->executeQuery($sQuery);
        $aLeadsCount = $oIbm->getData($sQueryHandler, "ARRAY");

        $sTableName = 'leads';
        $sFields = array('COUNT(*) as count','Date(`created`) as dates');
        $sCondition = '`created` >= CURDATE() - INTERVAL 2 DAY
                    GROUP BY 
                        dates ORDER BY `dates` DESC;';
        $oSitemana = new ibm($this->dbConfig);
        // Fetch the updated list data
        $aLstThreedayLeeds = $oSitemana->getSelect($sTableName, $sFields, $sCondition, "ARRAY");
        require("dashboard.tpl.php");
    }
    public function callListsDetails()
    {
        global $oSession;
        $oListId = array('*');
        $sCondition = '1=1';
        $oLists = new lists($this->dbConfig);
        // Fetch the updated list data
        $aListQuery = $oLists->getLists($oListId, $sCondition);
        require("lists.tpl.php");
    }
    public function callUpdateLists() {
        $response = array();
    
        if (isset($_POST['listId']) && isset($_POST['isActive'])) {
            $listId = $_POST['listId'];
            $isActive = $_POST['isActive'];
    
            $oLists = new lists($this->dbConfig);
            $aInsertValues = [];
            $aInsertFields = array('list_id', 'activated');
            $aInsertValues[] = array($listId, $isActive);
            $oLists->insertUpdateLists($aInsertFields, $aInsertValues);
    
            // You can customize the success message based on your needs
            $response['success'] = true;
            $response['message'] = 'List status updated successfully';
        } else {
            $response['success'] = false;
            $response['message'] = 'There is a error while updating list status';
        }
    
        // Send the JSON response
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }
    public function callSetting(){
        global $oSession;
        
        $oSitemana = new sitemana($this->dbConfig);
        if(!empty($_POST)){
            $uStatus="list_daily_cap=' ".$_POST['list_daily_cap']."'";
            $condition="id=1";
            $oSitemana->update($uStatus ,'setting',$condition );
        } 
        
        $oListId = array('*');
        $sCondition = '1=1';
        // Fetch the updated list data
        $aGetListDailyCap = $oSitemana->getListDailyCap(); //get daily cap limit
        require("setting.tpl.php");
    }
    public function callupdatedailycap()
    {
        $response = array();
        
        if (isset($_POST['listId']) && isset($_POST['dailycap'])) {
            $listId = $_POST['listId'];
            $dailycap = $_POST['dailycap'];
            
            $aInsertValues = [];
            $aInsertFields = array('list_id', 'daily_cap');
            $aInsertValues[] = array($listId, $dailycap);
            $oLists = new lists($this->dbConfig);
            $oLists->insertUpdateLists($aInsertFields, $aInsertValues);

            // You can customize the success message based on your needs
            $response['success'] = true;
            $response['message'] = 'List daily cap limit updated successfully';
            $sFileName = getConfig('rootDir').'/uploads/daily-cap-limit-'.date("j-n-Y").'.log';
            file_put_contents($sFileName,PHP_EOL.date('m/d/y H:i:s').', list id->'.$listId.', daily cap limit-> '. $dailycap.', message->'.$response['message'], FILE_APPEND | LOCK_EX);
        } else {
            $response['success'] = false;
            $response['message'] = 'There is a error while updating list daily cap';
        }

        // Send the JSON response
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }
    
}
