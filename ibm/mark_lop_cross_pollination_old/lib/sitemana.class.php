<?php

/**
 * StepIn Solutions venture
 * 
 *
 * @package Stepone 
 */
class sitemana extends siCommon
{
    // constructor
    public function __construct($aCredentials)
    {
        parent::__construct($aCredentials['dbHost'], $aCredentials['dbUser'], $aCredentials['dbPassword'], $aCredentials['dbName']);
    }
    public function insertAndGetLastId($iTableName, $insertDetail)
    {
        $key = array_keys($insertDetail);
        $value = array_values($insertDetail);
        $sInsertQuery = "INSERT INTO $iTableName( " . implode(',', $key) . ") VALUES('" . implode("','", $value) . "')";
        $mQueryHandler = $this->getLastInsertedId($sInsertQuery);
        return $mQueryHandler;
    }
    public function getActiveContactListByEmailMd5($sEmailMd5)
    {
        $sSelectQuery = "   SELECT 
                                email
                            FROM        
                                active_contacts
                            WHERE 
                                email_md5 = '".$sEmailMd5."'";

        $mQueryHandler = $this->executeQuery($sSelectQuery);
        $result = $this->getData($mQueryHandler,"ROW");
        return $result;
    }
    function AddIntoSitemana($aPostArrayData)
    {
        $cURLConnection = curl_init();
        $cURLConnectionTimeout = 5;

        $aURLLink = getConfig('sitemanaUrl') . '?apikey=' . getConfig('sitemanaApi');

        if ($aPostArrayData && !empty($aPostArrayData)) {
            $aPostJsonData = json_encode($aPostArrayData);
        }

        curl_setopt($cURLConnection, CURLOPT_URL, $aURLLink);
        curl_setopt($cURLConnection, CURLOPT_POST, 1);
        curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, $aPostJsonData);
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);

        // Set Content-Type header for JSON
        curl_setopt($cURLConnection, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($cURLConnection, CURLOPT_CONNECTTIMEOUT, $cURLConnectionTimeout);

        // Check if cURL is initialized successfully
        if ($cURLConnection === false) {
            die('Failed to initialize cURL');
        }

        $aDataDisplay = curl_exec($cURLConnection);

        // Check for cURL errors
        if (curl_errno($cURLConnection)) {
            die('cURL error: ' . curl_error($cURLConnection));
        }

        curl_close($cURLConnection);
        return $aDataDisplay;
    }
    public function getListDailyCap()
    {
        $sSelectQuery = "   SELECT 
                                *
                            FROM        
                                setting";
        $mQueryHandler = $this->executeQuery($sSelectQuery);
        $result = $this->getData($mQueryHandler,"ROW");
        return $result;
    }

    public function getPerListDailyCapCount($list_id,$date)
    {
        $sSelectQuery = "   SELECT 
                                COUNT(*) as count
                            FROM 
                                sitemana_leads
                            WHERE
                                FIND_IN_SET(". $list_id .", ongage_list_id) AND Date(`created`) = '".$date."'";
        $mQueryHandler = $this->executeQuery($sSelectQuery);
        $result = $this->getData($mQueryHandler,"ROW");
        return $result;
    }

    public function update($uStatus ,$aTableName,$condition )
    {
        $sUpdateQuery = " UPDATE " . $aTableName . " SET " . $uStatus . " where " . $condition ;
        $mQueryHandler = $this->executeQuery($sUpdateQuery);
        $result = $this->getData($mQueryHandler,"ARRAY");
    }


    public function getSelect($sTableName,$aFields,$sCondition,$rType)
    {
        $sQuery = " SELECT 
                        " . implode(', ', $aFields) . "
                    FROM 
                        " . $sTableName . " 
                    where 
                        " . $sCondition;
        $mQueryCategoryHandler = $this->getList($sQuery);
        return $this->getData($mQueryCategoryHandler,$rType);
    }

    public function getLimitLeads($dates,$extra=null){
        $sSelectQuery = "   SELECT 
                                *
                            FROM 
                                limit_after_leads
                            WHERE
                                Date(`created`) = '$dates' ".$extra;
        $mQueryHandler = $this->executeQuery($sSelectQuery);
        $result = $this->getData($mQueryHandler,"ROW");
        return $result;
    }

    public function delete($aTableName,$condition )
    {
        $sUpdateQuery = "DELETE FROM  ".$aTableName." WHERE " . $condition ;
        $mQueryHandler = $this->executeQuery($sUpdateQuery);
    }

    public function insertAndDuplicateValue($iTableName, $insertDetail)
    {
        $key = array_keys($insertDetail);
        $value = array_values($insertDetail);
        $sInsertQuery = "INSERT INTO $iTableName (" . implode(',', $key) . ") VALUES('" . implode("','", $value) . "') ON DUPLICATE KEY UPDATE " . implode(',', array_map(function($col) { return "$col = VALUES($col)"; }, $key));
        $mQueryHandler = $this->getLastInsertedId($sInsertQuery);
        return $mQueryHandler;
    }
}
