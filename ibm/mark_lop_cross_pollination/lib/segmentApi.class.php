<?php
class segments
{
    function CreateSegment($sMethod, $aURL, $list_id, $aPostArrayData)
    {
        $cURLConnection = curl_init();
        $cURLConnectionTimeout = 5;

        $aURLLink = 'https://api.ongage.net/'.$list_id.'/api'.$aURL;

        if($aPostArrayData && !empty($aPostArrayData))
        {
            $aPostJsonData = json_encode($aPostArrayData);
        }

        $aHeadersCredentials = array(
            'X_USERNAME:'.'ib135676',
            'X_PASSWORD:' . 'zOrlklwra*l7lclbrath',
            'X_ACCOUNT_CODE:' .'lop_solutions',
        );
        curl_setopt($cURLConnection, CURLOPT_HTTPHEADER, array_merge(array('Expect:'), $aHeadersCredentials));

        switch($sMethod)
        {
            case "get":
                curl_setopt($cURLConnection, CURLOPT_URL, $aURLLink );
                break;
            case "post":
                curl_setopt($cURLConnection, CURLOPT_URL, $aURLLink );
                curl_setopt($cURLConnection, CURLOPT_POST, 1 );
                curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, $aPostJsonData);
                curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);
                break;
            case "put":
                curl_setopt($cURLConnection, CURLOPT_URL, $aURLLink);
                curl_setopt($cURLConnection, CURLOPT_PUT, 1);
                $fCurlTempFile = tmpfile();
                fwrite($fCurlTempFile, $aPostJsonData);
                fseek($fCurlTempFile, 0);
                curl_setopt($cURLConnection, CURLOPT_INFILE, $fCurlTempFile);
                curl_setopt($cURLConnection, CURLOPT_INFILESIZE, strlen($aPostJsonData));
                break;
        }

        
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($cURLConnection, CURLOPT_CONNECTTIMEOUT, $cURLConnectionTimeout);

        $aDataDisplay = curl_exec($cURLConnection);
        curl_close($cURLConnection);
        return $aDataDisplay;

    }
    function ExportSegment($aURL, $list_id, $segment_id)
    {
        $cURLConnection = curl_init();
        $cURLConnectionTimeout = 5;

        $aURLLink = 'https://api.ongage.net/'.$list_id.'/api/segments/'.$segment_id.$aURL;

        $aHeadersCredentials = array(
            'X_USERNAME:'.'Pratik',
            'X_PASSWORD:' . 'Support123!@#',
            'X_ACCOUNT_CODE:' .'lop_solutions',
        );
        curl_setopt($cURLConnection, CURLOPT_HTTPHEADER, array_merge(array('Expect:'), $aHeadersCredentials));
        curl_setopt($cURLConnection, CURLOPT_URL, $aURLLink );
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($cURLConnection, CURLOPT_CONNECTTIMEOUT, $cURLConnectionTimeout);

        $aDataDisplay = curl_exec($cURLConnection);
        curl_close($cURLConnection);
        return $aDataDisplay;

    }
}