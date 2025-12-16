<?php

/**
 * StepIn Solutions venture
 * 
 *
 * @package stepOne 
 */
class DashboardController
{
    public $aLayout = array('index' => 'main','listsdetails' => 'main','updatelists' => false,'setting' => 'main','updatedailycap' => false, 'sunsettedreport' => 'main');
    public $aLoginRequired = array('index' => true,'listsdetails' => true,'updatelists' => true,'setting' => true, 'updatedailycap' => true, 'sunsettedreport' => true);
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

            $oListId = array('activated');
            $sCondition = "list_id = ".$listId."";
            $oLists = new lists($this->dbConfig);
            // Fetch the updated list data
            $aListQuery = $oLists->getLists($oListId, $sCondition, "ROW");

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
        $sFileName = getConfig('rootDir').'/ibm_logs/list_logs/list-status-'.date("j-n-Y").'.log';
        file_put_contents($sFileName,PHP_EOL.date('m/d/y H:i:s').' -> Change status of '.$_POST['listId']. '->'.$aListQuery['activated'].' to '.$_POST['isActive'].', message ->'.$response['message'], FILE_APPEND | LOCK_EX);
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
            
            $oListId = array('daily_cap');
            $sCondition = "list_id = ".$listId."";
            $oLists = new lists($this->dbConfig);
            // Fetch the updated list data
            $aListQuery = $oLists->getLists($oListId, $sCondition, "ROW");

            $aInsertValues = [];
            if($dailycap > $aListQuery['daily_cap'])
            {
                $aInsertFields = array('list_id', 'daily_cap','daily_limit_reached');
                $aInsertValues[] = array($listId, $dailycap, '0');
                $oLists->insertUpdateLists($aInsertFields, $aInsertValues);
            }else
            {
                $aInsertFields = array('list_id', 'daily_cap');
                $aInsertValues[] = array($listId, $dailycap);
                $oLists->insertUpdateLists($aInsertFields, $aInsertValues);
            }
            

            // You can customize the success message based on your needs
            $response['success'] = true;
            $response['message'] = 'List daily cap limit updated successfully';           
        } else {
            $response['success'] = false;
            $response['message'] = 'There is a error while updating list daily cap';
        }
        $sFileName = getConfig('rootDir').'/ibm_logs/list_logs/daily-cap-limit-'.date("j-n-Y").'.log';
        file_put_contents($sFileName,PHP_EOL.date('m/d/y H:i:s').' -> list id -> '.$_POST['listId'].' -> daily cap limit updated -> '. $aListQuery['daily_cap'].' to '.$_POST['dailycap'].' , message ->'.$response['message'], FILE_APPEND | LOCK_EX);            
        // Send the JSON response
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }
    public function callsunsettedreport()
    {
        global $oSession;

        $nListIdSunset = isset($_POST['states_Sunsetted']) && !empty($_POST['states_Sunsetted']) ? $_POST['states_Sunsetted'] : array();
        $ncmpDatefrom = isset($_POST['cmpDatefrom']) && !empty($_POST['cmpDatefrom']) ? $_POST['cmpDatefrom'] :  '';
        $ncmpDateto = isset($_POST['cmpDateto']) && !empty($_POST['cmpDateto']) ? $_POST['cmpDateto'] : '';

        if((!empty($ncmpDatefrom) && empty($ncmpDateto)) || (empty($ncmpDatefrom) && !empty($ncmpDateto))){
            echo "<script>alert('Please fill in both dates.');</script>";
        }

        if (in_array("all", $nListIdSunset) || empty($nListIdSunset)) {
            $sListIdCondition = '';
        } else {
            $nCommaSeparatedListId = implode("', '", $nListIdSunset);
            $sListIdCondition = !empty($ncmpDatefrom) && !empty($ncmpDateto) ? "where t1.listid IN ('$nCommaSeparatedListId')" :  "Where listid IN ('$nCommaSeparatedListId')";
        }

        if(!empty($_POST['cmpDatefrom']) && !empty($_POST['cmpDateto'])){
            $nSelect = 't1.listid,
                        t1.created AS date1,
                        t2.created AS date2,
                        (t1.total - t2.total) AS total,
                        (t1.active - t2.active) AS active,
                        (t1.bounced - t2.bounced) AS bounced,
                        (t1.complaint - t2.complaint) AS complaint,
                        (t1.unsubscribed - t2.unsubscribed) AS unsubscribed
                    FROM
                        list_count t1
                    JOIN
                        list_count t2
                    ON
                        t1.listid = t2.listid';
            $sListIdCondition .= " AND
                            DATE(t1.created) = '".$ncmpDatefrom."'
                            AND
                            DATE(t2.created) = '".$ncmpDateto."'";

        }else{
            $nSelect = '* FROM 
                    list_count';
            $nOrderby = 'ORDER BY 
                    listid ASC, created DESC';
        }
        $conn = mysqli_connect(getConfig('dbSunsettedHost'), getConfig('dbSunsettedUser'), getConfig('dbSunsettedPassword'), getConfig('dbSunsettedName'));
        $nOrderby = isset($nOrderby)? $nOrderby : '';
        $sql = "SELECT 
                    $nSelect 
                    $sListIdCondition
                    $nOrderby";
        $aLstThreedayLeeds = mysqli_query($conn, $sql);
        require("sunsetted.tpl.php");
    }
    
}
