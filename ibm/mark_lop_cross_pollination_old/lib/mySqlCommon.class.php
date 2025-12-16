<?php

class mySqlCommon extends mySql
{
  	 
        // constructor
        public function __construct() 
        {
           
            $this->oSession = new sessionManager();
            $sDbHost = getconfig('dbHost');
            $sDbUser = getconfig('dbUser');
            $sDbPassword = getconfig('dbPassword');
            $sDbName = getconfig('dbName');
            parent::__construct($sDbHost, $sDbUser, $sDbPassword, $sDbName);
            
        }
        public function createJob($sTableName,  $aFields )
        {
            
            $sSelectQuery = " SELECT " . $aFields . " FROM " . $sTableName;
            $mQueryHandler = $this->executeQuery($sSelectQuery);
            // var_dump($mQueryHandler);exit;
            if (mysqli_num_rows($mQueryHandler) > 0) {
                while($row = mysqli_fetch_assoc($mQueryHandler)) {
                    echo "id = ". $row["listid"];
                }
            }

        }
}