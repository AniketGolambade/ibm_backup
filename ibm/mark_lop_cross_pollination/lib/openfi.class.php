<?php
    /**
     * StepIn Solutions venture
    * 
    *
    * @package Stepone 
    */
    class openfi extends siCommon {
        /**
         * Constructor
         * @param array $aCredentials
        */
        public $table="openfi_config";

        public function __construct($aCredentials) 
        {           
            parent::__construct($aCredentials['dbHost'],$aCredentials['dbUser'],$aCredentials['dbPassword'],$aCredentials['dbName']);

        }

        public function getOpnefiConfig($aFields,$sCondition)
        {
            $sQuery = " SELECT  " . $aFields. " FROM   ".$this->table."  where " . $sCondition;
            $query = $this->executeQuery($sQuery);
            return $this->getData($query,"ROW");
        }

        public function updateOpenfiConfig($sFields,$sWhere)
        {
            $sQuery = " UPDATE ". $this->table. " SET " .$sFields. " WHERE ".$sWhere;
            return $this->executeQuery($sQuery);    
        }
    }