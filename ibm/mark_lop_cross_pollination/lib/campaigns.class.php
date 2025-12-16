<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package Stepone 
  */
  class campaigns extends siCommon
  {
  	 
        // constructor
        public function __construct()
	{     
                $sDbHost = getconfig('dbHost');
                $sDbUser = getconfig('dbUser');
                $sDbPassword = getconfig('dbPassword');
                $sDbName = getconfig('dbName');

                $this->mConnection = new PDO('mysql:host='.$sDbHost.';dbname='.$sDbName,$sDbUser,$sDbPassword,array(PDO::MYSQL_ATTR_LOCAL_INFILE => TRUE,));
                $this->executeQuery("SET 
                                        character_set_results =  'utf8', 
                                        character_set_client = 'utf8', 
                                        character_set_connection = 'utf8', 
                                        character_set_database = 'utf8', 
                                        character_set_server = 'utf8'");
        }
        
        public function executeQuery($sQuery,$aPlaceHolders = array())
	{
		$mQuery =$this->mConnection->prepare($sQuery);
		$mQuery->execute();
                return $mQuery;
                
	}
        public function getLastInsertedId($sQuery = false)
        {   if($sQuery){
                $mQuery =$this->mConnection->prepare($sQuery);
                $mQuery->execute();
	    }	
            return $nLastInsertId = $this->mConnection->lastInsertId();
        }
        public function getData($mQueryHandler,$sChoice="ARRAY")
	{
            $aRecordSet = array();
        
            switch($sChoice)
            {
                    case "ROW":
                                $aRecordSet = $mQueryHandler->fetch(PDO::FETCH_BOTH);
                    break;

                    case "ARRAY":
                                $aRecordSet = $mQueryHandler->fetchAll();
                    break;						
            } 
            return $aRecordSet;
        }
       
       /**
         * function for insert stock data
         * @param type $aStockData
         * @return boolean
         */
         
        public function select($sTableName,  $aFields ,$condition)
        {
                $sSelectQuery = " SELECT " . $aFields[0] . " FROM " . $sTableName ." where " . $condition ;
                $mQueryHandler = $this->executeQuery($sSelectQuery);
                $result = $this->getData($mQueryHandler,"ARRAY");
                return $result;
        }
        public function get($aFields ,$sCondition)
        {
                $sQuery = "SELECT 
                                ".implode(',' , $aFields)."
                           FROM
                                        campaigns
                           LEFT JOIN
                                        campaign_media
                           ON
                                        campaigns.id_campaign = campaign_media.id_campaign
                           WHERE".
                                        $sCondition;
                $sQueryHandler = $this->executeQuery($sQuery);
                $result = $this->getData($sQueryHandler,"ARRAY");
                return $result;
        }
        public function update($uStatus ,$aTableName,$condition )
        {
                $sUpdateQuery = " UPDATE " . $aTableName . " SET " . $uStatus . " where " . $condition ;
                $mQueryHandler = $this->executeQuery($sUpdateQuery);
                $result = $this->getData($mQueryHandler,"ARRAY");
        }
        public function insert($iTableName,$insertDetail)
        {      
                $key = array_keys($insertDetail); 
                $value = array_values($insertDetail);
                $sInsertQuery = "INSERT INTO $iTableName( ". implode(',' , $key) .") VALUES('". implode("','" , $value) ."')";
                $mQueryHandler = $this->executeQuery($sInsertQuery);
                $result = $this->getData($mQueryHandler,"ARRAY");
        }
        public function insertAndGetLastId($iTableName,$insertDetail)
        {      
                $key = array_keys($insertDetail); 
                $value = array_values($insertDetail);
                $sInsertQuery = "INSERT INTO $iTableName( ". implode(',' , $key) .") VALUES('". implode("','" , $value) ."')";
                // $path=getConfig('rootDir');
                // file_put_contents($path.'/ibm_logs/query.txt', 'query'. $sInsertQuery . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                $mQueryHandler = $this->getLastInsertedId($sInsertQuery);
                return $mQueryHandler;
        }
        public function getCampaigns($sTableName1,$sTableName2,  $aFields ,$condition)
        {
                $sSelectQuery = "SELECT
                                $sTableName1.*,
                                COUNT(
                                        case 
                                                when $sTableName2.processed = 1 
                                                then 1 
                                        end
                                ) AS processed,
                                COUNT($sTableName2.processed) AS total
                        FROM
                                $sTableName1
                        LEFT JOIN
                                $sTableName2
                        ON 
                                $sTableName1.id_campaign = $sTableName2.id_campaign
                        WHERE 
                                $condition
                        GROUP BY
                                id_campaign";
                $mQueryHandler = $this->executeQuery($sSelectQuery);
                $result = $this->getData($mQueryHandler,"ARRAY");
                return $result;
        }
        //sunset_policy app
        public function getjobs($aFields ,$sCondition)
        {
                $sQuery = "SELECT 
                                ".implode(',' , $aFields)."
                           FROM
                                        ongage_jobs
                           LEFT JOIN
                                        ongage_job_threads
                           ON
                                        ongage_jobs.id_list = ongage_job_threads.id_list
                           WHERE".
                                        $sCondition;
                $sQueryHandler = $this->executeQuery($sQuery);
                $result = $this->getData($sQueryHandler,"ARRAY");
                return $result;
        }
        public function csvtodatabase($sPath, $sTableName, $sIdJobThreads)
        {
                $sCsvInsertQuery = "LOAD DATA LOCAL INFILE '".$sPath."' INTO TABLE $sTableName FIELDS TERMINATED BY ',' IGNORE 1 ROWS(email) SET id_job_threads ={$sIdJobThreads}";
                $mQueryHandler = $this->executeQuery($sCsvInsertQuery);
                return $mQueryHandler;
        }
        public function insertAndDuplicateValue($iTableName, $insertDetail)
        {
                $key = array_keys($insertDetail);
                $value = array_values($insertDetail);
                $sInsertQuery = "INSERT INTO $iTableName (" . implode(',', $key) . ", processed) VALUES('" . implode("','", $value) . "',0) ON DUPLICATE KEY UPDATE " . implode(',', array_map(function($col) { return "$col = VALUES($col)"; }, $key)) . ", processed = 0";
                $mQueryHandler = $this->getLastInsertedId($sInsertQuery);
                return $mQueryHandler;
        }
}