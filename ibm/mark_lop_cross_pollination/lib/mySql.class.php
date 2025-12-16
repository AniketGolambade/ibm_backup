<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package Stepone 
  */
  class mySql
  {
        
  	private $mConnection;
  	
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
        public function countQueryRow($sQuery)
	{
		$aRecordSet = $this->getData($sQuery);
                return count($aRecordSet);
	}
        public function connectionClose()
	{
		$this->mConnection= null;
	}
        public function selectJob($sTableName,  $aFields ,$condition)
        {
            
                $sSelectQuery = " SELECT DISTINCT " . $aFields[0] . " FROM " . $sTableName ." where " . $condition ." LIMIT 1";
                $mQueryHandler = $this->executeQuery($sSelectQuery);
                $result = $this->getData($mQueryHandler,"ARRAY");
                return $result;
        }
        public function updatestatus($uStatus ,$iTableName,$condition )
        {
                $sUpdateQuery = " UPDATE " . $iTableName . " SET " . $uStatus . " where " . $condition ;
                $mQueryHandler = $this->executeQuery($sUpdateQuery);
                $result = $this->getData($mQueryHandler,"ARRAY");
        }
        public function deletejob($dTablename,  $dCondition)
        {
                $sDeleteQuery = "DELETE FROM " . $dTablename . " WHERE ". $dCondition ;
             //   var_dump($sDeleteQuery);exit;
                $mQueryHandler = $this->executeQuery($sDeleteQuery);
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
        public function select($sTableName,  $aFields ,$condition)
        {
            
                $sSelectQuery = " SELECT DISTINCT " . $aFields[0] . " FROM " . $sTableName ." where " . $condition;
                $mQueryHandler = $this->executeQuery($sSelectQuery);
                $result = $this->getData($mQueryHandler,"ARRAY");
                return $result;
        }
}
  
