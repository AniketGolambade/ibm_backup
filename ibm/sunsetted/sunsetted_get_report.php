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

// Fetch reports to process
$batchSize = 20;
$sql = "SELECT * FROM generated_reports WHERE processed = 0 LIMIT $batchSize";
$result = mysqli_query($conn, $sql);
$rowCount = mysqli_num_rows($result);
if ($rowCount > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        
        $listId = trim($row['list_id']);
        $reportId = trim($row['report_id']);
        $curlReport = curl_init();
        curl_setopt_array($curlReport, array(
            CURLOPT_URL => $apiURL . $listId . '/api/contact_counts//' . $reportId,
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
        if (isset($responseREPRT['payload']) && !empty($responseREPRT['payload'])) {
            $active=(int)$responseREPRT['payload']['active'];
            $complaint=(int)$responseREPRT['payload']['complaint'];
            $unsubscribed=(int)$responseREPRT['payload']['unsubscribed'];
            $bounced=(int)$responseREPRT['payload']['bounced'];
            $total=$active+$bounced+$complaint+$unsubscribed;
            $queryInst = "INSERT INTO list_count (listid, total, active, bounced, complaint, unsubscribed) 
            VALUES ('$listId', '$total', '$active', '$bounced', '$complaint', '$unsubscribed')";
            if (!mysqli_query($conn, $queryInst)) {
                error_log("Error updating list_count: " . mysqli_error($conn));
            }else{
                $updateQuery = "UPDATE generated_reports SET processed = 1 WHERE report_id = '$reportId'";
                mysqli_query($conn, $updateQuery);
            }
        }
        
    }
}
mysqli_close($conn);

