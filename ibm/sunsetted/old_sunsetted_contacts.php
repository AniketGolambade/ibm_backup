<?php

$config = require 'config.php';

$servername =  $config['dbHost'];
$username =  $config['dbUser'];
$password =  $config['dbPassword'];
$database =  $config['dbName'];
$conn = mysqli_connect($servername, $username, $password, $database);
$apiURL = $config['apiURL'];
$username = $config['username'];
$password = $config['password'];
$account_code = $config['account_code'];

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM list_segments where status = 0";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL =>  $apiURL . trim($row['listid']) . '/api/contact_search',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
        "title":"All sunsetted contacts",
        "filters":{
            "type":"Active",
            "criteria":[
            {
                "type":"segment",
                "operand": [ ' . trim($row['segmentid']) . '], 
                "condition": "or"      
            }
            ]
        }
        }',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'X_USERNAME: ' . $username,
                'X_PASSWORD: ' . $password,
                'X_ACCOUNT_CODE: ' . $account_code
            ),
        ));

        $response = curl_exec($curl);
        $responseData = json_decode($response, true);
        curl_close($curl);

        if ($responseData['payload']['id']) {
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => $apiURL . trim($row['listid']) . '/api/contact_search/' . $responseData['payload']['id'] . '',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'X_USERNAME: ' . $username,
                    'X_PASSWORD: ' . $password,
                    'X_ACCOUNT_CODE: ' . $account_code
                ),
            ));

            sleep(120);
            resReport:

            $responseReport = curl_exec($curl);
            $responseREPRT = json_decode($responseReport, true);
            if ($responseREPRT['payload']['status_desc'] == 'Completed') {
                $queryInst = "INSERT INTO list_count (listid, count, reportid) VALUES ('".trim($row['listid'])."', '".trim($responseREPRT['payload']['count'])."', '".trim($responseREPRT['payload']['id'])."')";
                if (!mysqli_query($conn, $queryInst)) {
                    echo "Error list_count updating record: " . mysqli_error($conn);
                }
            } else {
                sleep(300);
                goto resReport;
            }
            curl_close($curl);
        }
    }
}
mysqli_close($conn);
