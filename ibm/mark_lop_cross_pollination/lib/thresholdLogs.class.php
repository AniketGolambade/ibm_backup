<?php
    /**
     * StepIn Solutions venture
    * 
    *
    * @package Stepone 
    */
    class thresholdLogs extends siCommon {
        /**
         * Constructor
         * @param array $aCredentials
        */
        public $stable="threshold_logs";

        public function __construct($aCredentials) 
        {           
            parent::__construct($aCredentials['dbHost'],$aCredentials['dbUser'],$aCredentials['dbPassword'],$aCredentials['dbName']);

        }

        public function getThredholdLog($aFields,$sCondition)
        {
            $sQuery = " SELECT  " . $aFields. " FROM   ".$this->stable."  where " . $sCondition;
            $query = $this->executeQuery($sQuery);
            return $this->getData($query,"ROW");
        }

        // public function updateOpenfiConfig($sFields,$sWhere)
        // {
        //     $sQuery = " UPDATE ". $this->stable. " SET " .$sFields. " WHERE ".$sWhere;
        //     return $this->executeQuery($sQuery);    
        // }

        public function insertUpdateThresholdLogs($aInsertFields,$aInsertValues){
            $this->saveRecords($this->stable,$aInsertFields,$aInsertValues);
            return $nLastInsertId = $this->getLastInsertedId();
        }
    }