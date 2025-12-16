<?php

$host = 'localhost';
$db = 'inboxmailers_msv_webhook_contacts';
$user = 'inboxmailers_msv_webhook_contact';
$pass = 'dx@vrFRAw9ck5PQs6ft7';

$logFile = __DIR__ . "/complaint_contacts_log/complaint_contact_" . date('M') . ".log";
function writeLog($message, $logFile)
{
    $timestamp = date('Y-m-d H:i:s');
    error_log("[$timestamp]: $message" . PHP_EOL, 3, $logFile);
}

// Database connection
$mysqli = new mysqli($host, $user, $pass, $db);

// Check connection
if ($mysqli->connect_error) {
    error_log("Connection failed: " . $mysqli->connect_error, 3, '/dberror_log.txt');
    die(json_encode([
        'status' => 'error',
        'message' => 'Database connection failed. Please contact support.',
    ]));
}

// Process incoming data
$rawData = file_get_contents("php://input");
$data = json_decode($rawData, true);

// Check if JSON is valid and is an array
if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
    $successCount = 0;
    $failureCount = 0;

    foreach ($data as $entry) {
        // Validate required fields and ensure status is 'complaint'
        if (
            !empty($entry['email']) && filter_var($entry['email'], FILTER_VALIDATE_EMAIL) &&
            !empty($entry['list_id']) && is_numeric($entry['list_id']) &&
            !empty($entry['status']) && $entry['status'] === 'complaint' &&
            !empty($entry['esp_name'])
        ) {
            $email = $entry['email'];
            $list_id = $entry['list_id'];
            $status = $entry['status'];
            $esp_name = $entry['esp_name'];

            try {
                // Prepare cURL request
                $curl = curl_init();
                $payload = json_encode([
                    "list_id" => 102309,
                    "action" => "add",
                    "emails" => [$email]
                ]);

                curl_setopt_array($curl, [
                    CURLOPT_URL => "https://api.ongage.net/102309/api/suppression",
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CUSTOMREQUEST => 'PUT',
                    CURLOPT_POSTFIELDS => $payload,
                    CURLOPT_HTTPHEADER => [
                        'Content-Type: application/json',
                        'X_USERNAME: ho658433',
                        'X_PASSWORD: 2IMOfribr2brEklwRE*r',
                        'X_ACCOUNT_CODE: lop_solutions'
                    ],
                ]);

                $response = curl_exec($curl);
                $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                curl_close($curl);

                // Decode and log the response
                $responseDecoded = json_decode($response, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    writeLog("API Response: " . json_encode($responseDecoded), $logFile);
                } else {
                    writeLog("Invalid API response. Raw: " . $response, $logFile);
                    $failureCount++;
                    continue;
                }

                // Check metadata and payload
                if (!$responseDecoded['metadata']['error']) {
                    $successCount++;
                    writeLog("Suppression added successfully for email: $email", $logFile);
                } else {
                    $failureCount++;
                    writeLog("Failed suppression for email: $email. API Response: " . json_encode($responseDecoded), $logFile);
                }

                // Insert into database
                $stmt = $mysqli->prepare("
                    INSERT INTO complaint_contacts (email, list_id, status, esp_name, response) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                if (!$stmt) {
                    writeLog("Failed to prepare statement: " . $mysqli->error, $logFile);
                    $failureCount++;
                    continue;
                }

                $responseJson = json_encode($responseDecoded);
                $stmt->bind_param("sisss", $email, $list_id, $status, $esp_name, $responseJson);

                if ($stmt->execute()) {
                    $successCount++;
                    writeLog("Data inserted successfully: " . json_encode($entry), $logFile);
                } else {
                    $failureCount++;
                    writeLog("Failed to insert data: " . $stmt->error . " Entry: " . json_encode($entry), $logFile);
                }
                $stmt->close();
            } catch (Exception $e) {
                $failureCount++;
                writeLog("Error: " . $e->getMessage() . " Entry: " . json_encode($entry), $logFile);
            }
        } else {
            $failureCount++;
            writeLog("Invalid entry or status is not 'complaint'. Entry: " . json_encode($entry), $logFile);
        }
    }

    // Respond with the result
    $message = "Data processing completed. Success: $successCount, Failures: $failureCount.";
    echo json_encode(['status' => 'success', 'message' => $message]);
    writeLog($message, $logFile);
} else {
    // Handle invalid JSON input
    $error = json_last_error_msg();
    writeLog("Invalid JSON received: $error. Raw data: $rawData", $logFile);
    echo json_encode(['status' => 'error', 'message' => "Invalid JSON format: $error"]);
}
