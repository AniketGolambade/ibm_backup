<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package Stepone 
  */
  class job extends siCommon
  {
        /**
         * Constructor
         * @param array $aCredentials
        */
        public function __construct($aCredentials) 
        {           
            parent::__construct($aCredentials['dbHost'],$aCredentials['dbUser'],$aCredentials['dbPassword'],$aCredentials['dbName']);
        }

         /**
         * Get job  records as per condition 
         * @param array $aFields,
         * @param array $sCondition
         * @return array
         */
        public function getJobs($aFields,$sCondition)
        {
            $sQuery = " SELECT 
                           ".implode(',',$aFields)."
                        FROM 
                            jobs 
                        where 
                            " . $sCondition;
            $mQueryCategoryHandler = $this->getList($sQuery);
            return $this->getData($mQueryCategoryHandler,"ARRAY");
        }

        /**
         * Create or update job 
         *  @param array $aInsertFields
         *  @param array $aInsertValues
         *  @return integer
         */
        public function insertUpdateJobs($aInsertFields,$aInsertValues)
        {
            $sTableName = "jobs";
            $this->saveRecords($sTableName,$aInsertFields,$aInsertValues);
            return $this->getLastInsertedId();
        }

         
  }