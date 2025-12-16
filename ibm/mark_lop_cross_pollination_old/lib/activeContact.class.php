<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package Stepone 
  */
  class activeContact extends siCommon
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
         * Get active records as per condition 
         * @param array $aFields,
         * @param array $sCondition
         * @return array
         */
        public function getActiveContacts($aFields,$sCondition)
        {
            $sQuery = "SELECT 
                           ".implode(',',$aFields)."
                        FROM 
                            active_contacts
                        INNER JOIN
                            lists
                        ON
                            lists.list_id = active_contacts.id_list    
                        where 
                            ".$sCondition;
            $mQueryCategoryHandler = $this->getList($sQuery);
            return $this->getData($mQueryCategoryHandler,"ARRAY");
        }
        public function InsertUpdateActive($aInsertFields,$aInsertValues)
        {
            $sTableName = "active_contacts";
            $this->saveRecords($sTableName,$aInsertFields,$aInsertValues);
            return $this->getLastInsertedId();
        } 
        public function updateMultipleContacts($aUpdatedContactId,$nProcessed)
        {
            $sUpdateQuery = " UPDATE active_contacts SET processed =".$nProcessed." where id IN (". implode(',',$aUpdatedContactId).")";
            $this->executeQuery($sUpdateQuery);
        }
        public function updateContacts($sTableName,$sValues,$sWhere){
            $sQuery="UPDATE $sTableName SET $sValues WHERE id in (". implode(',',$sWhere).")";
            $this->executeQuery($sQuery);
        }
  }