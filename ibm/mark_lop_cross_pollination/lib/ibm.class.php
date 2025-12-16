<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package Stepone 
  */
  class ibm extends siCommon
  {
    function DeleteContactsFromIBM($aPostArrayData)
    {
        $cURLConnection = curl_init();
        $cURLConnectionTimeout = 5;

        $aURLLink = getConfig('ibmApiUrl').'/contacts';

        if($aPostArrayData && !empty($aPostArrayData))
        {
            $aPostJsonData = json_encode($aPostArrayData);
        }

        $headers = array(
            'x-api-key:'.getConfig('ibmApi')
        );
        curl_setopt($cURLConnection, CURLOPT_HTTPHEADER, array_merge(array('Expect:'), $headers));

        curl_setopt($cURLConnection, CURLOPT_URL, $aURLLink );
        curl_setopt($cURLConnection, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, $aPostJsonData);
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1); 

        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($cURLConnection, CURLOPT_CONNECTTIMEOUT, $cURLConnectionTimeout);

        $aDataDisplay = curl_exec($cURLConnection);
        curl_close($cURLConnection);
        return $aDataDisplay;
    }
    function AddIntoIbm($aPostArrayData)
    {
        $cURLConnection = curl_init();
        $cURLConnectionTimeout = 5;

        $aURLLink = getConfig('ibmApiUrl').'/contacts';

        if($aPostArrayData && !empty($aPostArrayData))
        {
            $aPostJsonData = json_encode($aPostArrayData);
        }

        $aHeadersCredentials = array(
            'x-api-key:'.getConfig('ibmApi')
        );
        curl_setopt($cURLConnection, CURLOPT_HTTPHEADER, array_merge(array('Expect:'), $aHeadersCredentials));
        curl_setopt($cURLConnection, CURLOPT_URL, $aURLLink );
        curl_setopt($cURLConnection, CURLOPT_POST, 1 );
        curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, $aPostJsonData);
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);
    
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($cURLConnection, CURLOPT_CONNECTTIMEOUT, $cURLConnectionTimeout);

        $aDataDisplay = curl_exec($cURLConnection);
        curl_close($cURLConnection);
        return $aDataDisplay;
    }

    public function getPerListDailyCapCount($list_id,$date)
    {
        // $sSelectQuery = "   SELECT 
        //                         COUNT(*) as count
        //                     FROM 
        //                         leads
        //                     WHERE
        //                         FIND_IN_SET(". $list_id .", ongage_list_id) AND Date(`created`) = '".$date."'";
        $sSelectQuery = "SELECT COUNT(*) AS count FROM leads WHERE ongage_list_id LIKE '%".$list_id."%' AND DATE(created) = '$date'";
                                // print_r($sSelectQuery);
                                $path=getConfig('rootDir');
                file_put_contents($path . '/ibm_logs/start' . date('Y-m-d') . '.txt', 'query :  '.$sSelectQuery.' ' . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
        $mQueryHandler = $this->executeQuery($sSelectQuery);
        $result = $this->getData($mQueryHandler,"ROW");
        return $result;
    }
}