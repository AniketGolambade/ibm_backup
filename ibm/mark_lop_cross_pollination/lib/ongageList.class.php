<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package Stepone 
  */
  class ongageList extends siCommon
  {
        
        /**
         * Constructor
         * @param array $aCredentials
         */
        public function __construct(array  $aCredentials) 
        {           
            parent::__construct($aCredentials['dbHost'],$aCredentials['dbUser'],$aCredentials['dbPassword'],$aCredentials['dbName']);
        }
        
        /**
         * Get list records as per condition 
         * @param array $aFields,
         * @param array $sCondition
         * @return array
         */
        public function getLists(array $aFields,$sCondition)
        {
            $sQuery = " SELECT 
                            ".implode(',',$aFields)."
                        FROM 
                            lists 
                        where 
                            " . $sCondition;
            $mQueryCategoryHandler = $this->getList($sQuery);
            return $this->getData($mQueryCategoryHandler,"ARRAY");
        }

         /**
         * Create or update list 
         *  @param array $aInsertFields
         *  @param array $aInsertValues
         *  @return integer
         */
        public function insertUpdateLists($aInsertFields,$aInsertValues)
        {
            $sTableName = "lists";
            $this->saveRecords($sTableName,$aInsertFields,$aInsertValues);
            return  $this->getLastInsertedId();
        }
  }