<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package Stepone 
  */
  class ongage
  {
    private $credentials;
    public $curlOptions;
    public $curlInstance;
    public function __construct($aCredentials)
    {
        $this->credentials = array(
            'X_USERNAME:'.$aCredentials['username'],
            'X_PASSWORD:' . $aCredentials['password'],
            'X_ACCOUNT_CODE:' .$aCredentials['account_code']
        );
        $this->setOptions(array(CURLOPT_HTTPHEADER, array_merge(array('Expect:'), $this->credentials)));//10023
        $this->setOptions(array(CURLOPT_RETURNTRANSFER, true));//19913
        $this->setOptions(array(CURLOPT_SSL_VERIFYHOST, false));//81
        $this->setOptions(array(CURLOPT_SSL_VERIFYPEER, false));//64
    }
    public function setOptions($aCurlOptions)
    {
        $this->curlOptions[$aCurlOptions[0]] = $aCurlOptions[1];
    }
    public function execute($sMethod,$sUrl,$aPostData)
    {
        $this->curlInstance = curl_init(); 
        switch($sMethod)
		{
			case "POST":
                $this->setOptions(
                        array(
                            CURLOPT_POST, 1    //47
                        )
                );
                $this->setOptions(
                    array(
                        CURLOPT_CUSTOMREQUEST, "POST"//10036
                    )
                );
                if($aPostData)
                    $this->setOptions(
                        array(
                            CURLOPT_POSTFIELDS, $aPostData//10015
                        )
                    );

			break;
			case "GET":
                $this->setOptions(
                    array(
                        CURLOPT_CUSTOMREQUEST, "GET"//10036
                    )
                );
                $this->setOptions(
                    array(
                        CURLOPT_POSTFIELDS, null//10015
                    )
                );
			break;
		}

        $this->setOptions(
            array(
                CURLOPT_URL, $sUrl//10002
            )
        );

        curl_setopt_array($this->curlInstance,$this->curlOptions);
        $jResult = curl_exec($this->curlInstance);  
       
        curl_close($this->curlInstance);
        return $jResult;
    }
    public function createUpdateContact($aContact, $sListId ,$sOcxStatus=0)
    {
        $jsGetResponse = '';
        $sGetPayload = $sOcxStatus;
        if($sOcxStatus === 0)
        {
            $jsGetResponse = $this->execute('GET',getConfig('ongageApi').'/'.$sListId."/api/contacts/by_email/" . $aContact['email'],false);
            $aGetData = json_decode($jsGetResponse,true);
            $sGetPayload = @$aGetData['payload']['ocx_status'];
        }
        
        $sChangedToActive = '';

     	if($sGetPayload === "Unsubscribe")
     	{
     		// $aChangeStatus = array(
     		// 	"change_to" => "resubscribe",
     		// );
     		// $aChangeStatus["emails"] = array(
     		// 	"email" => $aContact['email'],
     		// );

     		// $sChangedToActive = $this->execute('POST',getConfig('ongageApi').'/'.$sListId. "/api/contacts/change_status",json_encode($aChangeStatus));
     		// $sResponsePost = $this->execute('POST',getConfig('ongageApi').'/'.$sListId. "/api/contacts",json_encode($aContact));
             $sChangedToActive = 'Unsubscribe';
             $$sResponsePost = '';
     	}
        else
     	{
    		$sResponsePost = $this->execute('POST',getConfig('ongageApi').'/'.$sListId. "/api/contacts",json_encode($aContact));
        }

        return array(
            'get_contact' => $jsGetResponse,
            'update_contact' => $sResponsePost,
            'resubscribe' => $sChangedToActive
        );
    }
    public function __descruct()
    {
        curl_close($this->curlInstance, $this->curlOptions);
    }
    function GetLists($aURL)
    {
        $cURLConnection = curl_init();
        $cURLConnectionTimeout = 5;

        $aURLLink = getConfig('ongageApi').'/api'.$aURL.'/?type=sending';

        $aHeadersCredentials = array(
            'X_USERNAME:'.getConfig('username'),
            'X_PASSWORD:' .getConfig('password'),
            'X_ACCOUNT_CODE:' .getConfig('account_code'),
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
    function CURLMethod($sMethod , $aURL ,$list_id ,$aPostArrayData )
    {
        $cURLConnection = curl_init();
        $cURLConnectionTimeout = 5;

        $list_id_url = '';

        if($list_id > 0)
        {
            $list_id_url = $list_id;
        }

        $aURLLink = getConfig('ongageApi').'/'.$list_id_url.'/api'.$aURL;

        if($aPostArrayData && !empty($aPostArrayData))
        {
            $aPostJsonData = json_encode($aPostArrayData);
        }

        $aHeadersCredentials = array(
            'X_USERNAME:'.getConfig('username'),
            'X_PASSWORD:' .getConfig('password'),
            'X_ACCOUNT_CODE:' .getConfig('account_code'),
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
    function CreateExport($list_id ,$aPostArrayData )
    {
        $cURLConnection = curl_init();
        $cURLConnectionTimeout = 5;

        $aURLLink = getConfig('ongageApi').'/'.$list_id.'/api/export/?type=segment';

        if($aPostArrayData && !empty($aPostArrayData))
        {
            $aPostJsonData = json_encode($aPostArrayData);
        }

        $aHeadersCredentials = array(
            'X_USERNAME:'.getConfig('username'),
            'X_PASSWORD:' .getConfig('password'),
            'X_ACCOUNT_CODE:' .getConfig('account_code'),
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
    function CreateContactActivity($list_id ,$aPostArrayData )
    {
        $cURLConnection = curl_init();
        $cURLConnectionTimeout = 5;

        $aURLLink = getConfig('ongageApi').'/'.$list_id.'/api/contact_activity';

        if($aPostArrayData && !empty($aPostArrayData))
        {
            $aPostJsonData = json_encode($aPostArrayData);
        }

        $aHeadersCredentials = array(
            'X_USERNAME:'.getConfig('username'),
            'X_PASSWORD:' .getConfig('password'),
            'X_ACCOUNT_CODE:' .getConfig('account_code'),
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

    function contactExportStatus($nExportId) 
    {   
        
        $cURLConnection = curl_init();
        $cURLConnectionTimeout = 5;

        $aURLLink = getConfig('ongageApi').'/api/export/'.$nExportId;

        $aHeadersCredentials = array(
            'X_USERNAME:'.getConfig('username'),
            'X_PASSWORD:' .getConfig('password'),
            'X_ACCOUNT_CODE:' .getConfig('account_code'),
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
    function contactActivityStatus($nContactactivityId) 
    {   
        
        $cURLConnection = curl_init();
        $cURLConnectionTimeout = 5;

        $aURLLink = getConfig('ongageApi').'/api/contact_activity/'.$nContactactivityId;

        $aHeadersCredentials = array(
            'X_USERNAME:'.getConfig('username'),
            'X_PASSWORD:' .getConfig('password'),
            'X_ACCOUNT_CODE:' .getConfig('account_code'),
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

    function downloadExport($exportId, $fileName )
    {
        $cURLConnectionTimeout = 5;

        $aHeadersCredentials = array(
            'X_USERNAME:'.getConfig('username'),
            'X_PASSWORD:' .getConfig('password'),
            'X_ACCOUNT_CODE:' .getConfig('account_code'),
        );
        
        $aURLForGetReport  = getConfig('ongageApi').'/api/export/'.$exportId.'/retrieve';
        $aDownloadPath = getConfig('rootDir').'/uploads/Contacts/'.$fileName.'.zip';
        
        $fp = fopen($aDownloadPath, 'w+');

        $cURLConnection = curl_init(str_replace(" ","%20", $aURLForGetReport));
        curl_setopt($cURLConnection, CURLOPT_TIMEOUT, $cURLConnectionTimeout);
        
        curl_setopt($cURLConnection, CURLOPT_HTTPHEADER, array_merge(array('Expect:'), $aHeadersCredentials));
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($cURLConnection, CURLOPT_TIMEOUT, 240);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYPEER, 0);

        curl_setopt($cURLConnection, CURLOPT_FILE, $fp);
        curl_setopt($cURLConnection, CURLOPT_FOLLOWLOCATION, true);
        $page = curl_exec($cURLConnection);
        if(!$page) {
        echo "Error :- ".curl_error($cURLConnection);
        }
        curl_close($cURLConnection);
        return $page;
    }
    function downloadContactActivity($nReportId, $sFileName )
    {
        $cURLConnectionTimeout = 5;

        $aHeadersCredentials = array(
            'X_USERNAME:'.getConfig('username'),
            'X_PASSWORD:' .getConfig('password'),
            'X_ACCOUNT_CODE:' .getConfig('account_code'),
        );
        
        $aURLForGetReport  = getConfig('ongageApi').'/api/contact_activity/'.$nReportId.'/export';
        $aDownloadPath = getConfig('rootDir').'/uploads/Contacts/'.$sFileName.'.csv';
        
        $fp = fopen($aDownloadPath, 'w+');

        $cURLConnection = curl_init(str_replace(" ","%20", $aURLForGetReport));
        curl_setopt($cURLConnection, CURLOPT_TIMEOUT, $cURLConnectionTimeout);
        
        curl_setopt($cURLConnection, CURLOPT_HTTPHEADER, array_merge(array('Expect:'), $aHeadersCredentials));
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($cURLConnection, CURLOPT_TIMEOUT, 240);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYPEER, 0);

        curl_setopt($cURLConnection, CURLOPT_FILE, $fp);
        curl_setopt($cURLConnection, CURLOPT_FOLLOWLOCATION, true);
        $page = curl_exec($cURLConnection);
        if(!$page) {
        echo "Error :- ".curl_error($cURLConnection);
        }
        curl_close($cURLConnection);
        return $page;
    }

    /**
     * @defination This function search the email cross in ongage from all the list 
     * @param  { string } email as for searching the inforation. 😊
     * @return { array } response as getting from the side of ongage 👍 
    **/
    public function searchAcross($email){

        $aURLLink = getConfig('ongageApi').'/api/contacts/cross_account?email='.$email;

        $aHeadersCredentials = array(
            'X_USERNAME:'.getConfig('username'),
            'X_PASSWORD:' .getConfig('password'),
            'X_ACCOUNT_CODE:' .getConfig('account_code'),
        );

        $cURLConnectionTimeout = 5;
        $cURLConnection = curl_init();
        curl_setopt($cURLConnection, CURLOPT_URL, $aURLLink );
        curl_setopt($cURLConnection, CURLOPT_HTTPHEADER, array_merge(array('Expect:'), $aHeadersCredentials));
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($cURLConnection, CURLOPT_CONNECTTIMEOUT, $cURLConnectionTimeout);
        $jResult = curl_exec($cURLConnection);
        curl_close($cURLConnection);
        return json_decode($jResult,true);
        
    }
}
  