<?php

require 'config.php';

// Database connection
$servername = $config['dbHost'];
$dbUsername = $config['dbUser'];
$dbPassword = $config['dbPassword'];
$database = $config['dbName'];
$conn = mysqli_connect($servername, $dbUsername, $dbPassword, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$apiURL = $config['apiURL'];
$apiUsername = $config['username'];
$apiPassword = $config['password'];
$accountCode = $config['account_code'];

// Fetch data in batches (e.g., 100 records at a time)
$batchSize = 100;
$offset = 0;

// Define the types to be queried



$sql = "SELECT * FROM list_segments WHERE status = 0";
$result = mysqli_query($conn, $sql);
$rowCount = mysqli_num_rows($result);

if ($rowCount > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $listId = trim($row['listid']);
        $segmentId = trim($row['segmentid']);

       
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $apiURL . $listId . '/api/contact_counts/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode([
                "segment_id"=>$segmentId,
            ]),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'X_USERNAME: ' . $apiUsername,
                'X_PASSWORD: ' . $apiPassword,
                'X_ACCOUNT_CODE: ' . $accountCode
            ),
        ));

        $response = curl_exec($curl);
        $responseData = json_decode($response, true);
        curl_close($curl);
        if (isset($responseData['payload']['id'])) {
            $queryInst = "INSERT INTO generated_reports (list_id, report_id) VALUES ('$listId', '".$responseData['payload']['id']."')";
            if (!mysqli_query($conn, $queryInst)) {
                error_log("Error inserting report details: " . mysqli_error($conn));
            }
        }
        
    }
}



mysqli_close($conn);

