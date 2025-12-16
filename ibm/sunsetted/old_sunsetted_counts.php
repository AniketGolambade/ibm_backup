<?php

$config = require 'config.php';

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

$sql = "SELECT * FROM list_segments WHERE status = 0";
$result = mysqli_query($conn, $sql);
$rowCount = mysqli_num_rows($result);
if ($rowCount > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $listId = trim($row['listid']);
        $segmentId = trim($row['segmentid']);
        $reportStatus = '';
        $curlReport = curl_init();
        curl_setopt_array($curlReport, array(
            CURLOPT_URL => $apiURL . $listId . '/api/segments/' . $segmentId,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'X_USERNAME: ' . $apiUsername,
                'X_PASSWORD: ' . $apiPassword,
                'X_ACCOUNT_CODE: ' . $accountCode
            ),
        ));
        $responseReport = curl_exec($curlReport);
        $responseREPRT = json_decode($responseReport, true);
        curl_close($curlReport);
        if (isset($responseREPRT['payload']['counts'])) {
            $countArray = json_decode($responseREPRT['payload']['counts'], true);
            $total = array_sum($countArray);

            $total = (empty($total) && $total !== '0') ? 'NULL' : $total;
            $active = (empty($countArray['active']) && $countArray['active'] !== '0') ? 'NULL' : $countArray['active'];
            $bounced = (empty($countArray['bounced']) && $countArray['bounced'] !== '0') ? 'NULL' : $countArray['bounced'];
            $complaint = (empty($countArray['complaint']) && $countArray['complaint'] !== '0') ? 'NULL' : $countArray['complaint'];
            $unsubscribed = (empty($countArray['unsubscribed']) && $countArray['unsubscribed'] !== '0') ? 'NULL' : $countArray['unsubscribed'];

            $queryInst = "INSERT INTO list_count (listid, total, active, bounced, complaint, unsubscribed) 
                            VALUES ('$listId', '$total', '$active', '$bounced', '$complaint', '$unsubscribed')";
            if (!mysqli_query($conn, $queryInst)) {
                error_log("Error updating list_count: " . mysqli_error($conn));
            }
        }
    }
}
mysqli_close($conn);
