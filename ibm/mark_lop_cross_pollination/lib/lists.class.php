<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package Stepone 
  */
  class lists extends siCommon
  {
        // constructor
        public function __construct($aCredentials) 
        {           
            parent::__construct($aCredentials['dbHost'],$aCredentials['dbUser'],$aCredentials['dbPassword'],$aCredentials['dbName']);
        }
        public function getLists($aFields,$sCondition, $data = "ARRAY" )
        {
            $sQuery = " SELECT 
                            " . $aFields[0] . "
                        FROM 
                            lists 
                        where 
                            " . $sCondition;
            $mQueryCategoryHandler = $this->getList($sQuery);
            return $this->getData($mQueryCategoryHandler,$data);
        }
        public function insertUpdateLists($aInsertFields,$aInsertValues)
        {
            $sTableName = "lists";
            $this->saveRecords($sTableName,$aInsertFields,$aInsertValues);
            return $nLastInsertId = $this->getLastInsertedId();
        }
  }