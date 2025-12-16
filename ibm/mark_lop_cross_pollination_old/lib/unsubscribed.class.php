<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package Stepone 
  */
  class unsubscribed extends siCommon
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
         * Get unsubscribed records as per condition 
         * @param array $aFields,
         * @param array $sCondition
         * @return array
         */
        public function getUnsubscribedContacts($aFields,$sCondition)
        {
           
            $sQuery = "SELECT 
                           ".implode(',',$aFields)."
                        FROM 
                            unsubscribed_contacts
                        INNER JOIN
                            lists
                        ON
                            lists.list_id = unsubscribed_contacts.id_list    
                        where 
                            ".$sCondition;
                          
            $mQueryCategoryHandler = $this->getList($sQuery);
            return $this->getData($mQueryCategoryHandler,"ARRAY");
        }

        /**
         * Create or update 
         *  @param array $aInsertFields
         *  @param array $aInsertValues
         *  @return integer
         */
        public function insertUpdateUnsubscribed($aInsertFields,$aInsertValues)
        {
            $sTableName = "unsubscribed_contacts";
            $this->saveRecords($sTableName,$aInsertFields,$aInsertValues);
            return $this->getLastInsertedId();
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
        public function updateMultipleContacts($aUpdatedContactId,$nProcessed)
        {
            $sUpdateQuery = " UPDATE unsubscribed_contacts SET processed =".$nProcessed." where id IN (". implode(',',$aUpdatedContactId).")";
            $this->executeQuery($sUpdateQuery);
        }
  }