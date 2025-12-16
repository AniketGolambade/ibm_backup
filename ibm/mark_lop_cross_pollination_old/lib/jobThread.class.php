<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package Stepone 
  */
  class jobThread extends siCommon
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
         * Get job thread records as per condition 
         * @param array $aFields,
         * @param array $sCondition
         * @return array
         */
        public function getJobThreads($aFields,$sCondition)
        {
            $sQuery = "SELECT 
                           ".implode(',',$aFields)."
                        FROM 
                            job_threads 
                        where 
                            ".$sCondition;
            $mQueryCategoryHandler = $this->getList($sQuery);
            return $this->getData($mQueryCategoryHandler,"ARRAY");
        }

        /**
         * Create or update job threads
         *  @param array $aInsertFields
         *  @param array $aInsertValues
         *  @return integer
         */
        public function insertUpdateJobThreads($aInsertFields,$aInsertValues)
        {
            $sTableName = "job_threads";
            $this->saveRecords($sTableName,$aInsertFields,$aInsertValues);
            return $this->getLastInsertedId();
        } 

        /**
         * Get job data where match conditions
         * @param array $aFields
         * @param string $sCondition
         * @return array
         */
        public function getJobAndJobThreads(array $aFields ,$sCondition)
        {
            $sQuery = "SELECT 
                            ".implode(',' , $aFields)."
                        FROM
                                    jobs
                        LEFT JOIN
                                    job_threads
                        ON
                                    jobs.id = job_threads.id_jobs
                        WHERE".
                                    $sCondition;
            $sQueryHandler = $this->executeQuery($sQuery);
            $result = $this->getData($sQueryHandler,"ARRAY");
            return $result;
        }
        /**
         * Upload csv to database
         * @param $sPath
         * @param $sTableName
         * @param $nIdJobThreads
         */
        public function csvToDatabase($sPath, $sTableName, $nIdJobThreads,$nListId)
        {
                $sCsvInsertQuery = "LOAD DATA LOCAL INFILE '".$sPath."' INTO TABLE $sTableName FIELDS TERMINATED BY ',' IGNORE 1 ROWS(email) SET id_job_threads = {$nIdJobThreads}, id_list = {$nListId}, email_md5 = MD5(email)";
                $mQueryHandler = $this->executeQuery($sCsvInsertQuery);
                return $mQueryHandler;
        }

        /**
         * Get Data from $sTableName
         * @param $sTableName
         * @param $aFields
         * @param $condition
         * @return array
         * 
         *  */ 
        public function select($sTableName,  $aFields ,$sCondition)
        {
                $sSelectQuery = " SELECT " . $aFields[0] . " FROM " . $sTableName ." where " . $sCondition ;
                $mQueryHandler = $this->executeQuery($sSelectQuery);
                $result = $this->getData($mQueryHandler,"ARRAY");
                return $result;
        }
  }