<?php

$host = 'localhost';
$db = 'inboxmailers_pfi_webhook';
$user = 'inboxmailers_pfi_webhook';
$pass = '0HSPogxJrjX7';

// Database connection
$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
    logError("Database connection failed: " . $mysqli->connect_error, 'dberror_log.log');
    respondWithError('Database connection failed. Please contact support.');
}

$authKey = "96p1uxzps5ik";

$headers = getallheaders();

if (!isset($headers['Security']) || $headers['Security'] !== $authKey) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

// Get parameters from URL
$email = $_GET['email'];

$vid = $_GET['vid'];

if (!$email || !$vid) {
    respondWithError("Missing required fields.");
}

// Check if the email exists within the last 10 minutes
if (isEmailRecent($mysqli, $email)) {
    respondWithSuccess("Email already processed within the last 10 minutes. Skipping.");
}

// Insert into database
$insertedId = insertIntoDatabase($mysqli, $email, $vid);

if ($insertedId) {

    $keapResult = addEmailToKeap($email);

    $keapRequest = $keapResult["request"];
    $keapResponse = $keapResult["response"];
    // $isKeapSuccess = $keapResult["status"] ? 1 : 0;
    $isKeapSuccess =  0;

    $updateSuccess = updateKeapResponse($mysqli, $insertedId, $keapRequest, $keapResponse, $isKeapSuccess);

    if ($updateSuccess) {
        respondWithSuccess("Data inserted successfully & added to Keap.");
    } else {
        respondWithError("Inserted into DB but failed to add to Keap.");
    }

    // respondWithSuccess("Data inserted successfully.");
} else {
    respondWithError("Failed to insert data.");
}



$mysqli->close();


// Helper Functions


function logData($data, $filename) {
    $logDir = __DIR__ . "/pfi_webhook"; 
    
    $logFile = $logDir . "/$filename"; 
    file_put_contents($logFile, json_encode($data, JSON_PRETTY_PRINT) . PHP_EOL, FILE_APPEND);
}

function logError($message, $filename) {
    $logFile = __DIR__ . "/pfi_webhook/$filename";
    $dateTime = date('Y-m-d H:i:s'); // Get the current date and time
    $messageWithTimestamp = "[$dateTime] $message"; // Prepend the timestamp to the message
    error_log($messageWithTimestamp . PHP_EOL, 3, $logFile);
}

function respondWithError($message) {
    echo json_encode(['status' => 'error', 'message' => $message]);
    exit;
}

function respondWithSuccess($message) {
    echo json_encode(['status' => 'success', 'message' => $message]);
    exit;
}

// function insertIntoDatabase($mysqli, $email, $vid) {
//     $stmt = $mysqli->prepare("
//         INSERT INTO pfi_webhook 
//         (email, vid) 
//         VALUES (?,?)
//     ");
//     if (!$stmt) {
//         logError("Database statement preparation error: " . $mysqli->error, 'dberror_log.log');
//         return false;
//     }

//     $stmt->bind_param("ss", $email, $vid);
//     $success = $stmt->execute();
//     $insertedId = $stmt->insert_id; // Get last inserted ID
//     $stmt->close();
//     return $success ? $insertedId : false;
// }

function insertIntoDatabase($mysqli, $email, $vid) {
    $query = "INSERT INTO pfi_webhook (email, vid) VALUES (?, ?)";
    $stmt = $mysqli->prepare($query);
    
    if (!$stmt) {

        logError("Database statement preparation error: " . $mysqli->error, 'dberror_log.log');
        return false;
    }

   $stmt->bind_param("ss", $email, $vid);

    $success = $stmt->execute();
    $insertedId = $stmt->insert_id; // Get last inserted ID
    $stmt->close();
    
    return $success ? $insertedId : false;
}


function isEmailRecent($mysqli, $email) {
    $query = "SELECT created_at FROM pfi_webhook WHERE email = ? ORDER BY created_at DESC LIMIT 1";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($created_at);
    $stmt->fetch();
    $stmt->close();

    if ($created_at) {
        $currentTime = time();
        $recordTime = strtotime($created_at);
        $timeDifference = $currentTime - $recordTime;
        $timeDiffInMinutes = round($timeDifference / 60, 2); // Convert to minutes

            // Log only if email is skipped (processed within last 10 minutes)
    if ($timeDifference <= 600) {
        logData([
            "email" => $email,
            "created_at" => $created_at,
            "current_time" => date('Y-m-d H:i:s', $currentTime),
            "time_difference_minutes" => $timeDiffInMinutes,
            "status" => "Recent (Skipping)"
        ], 'email_check.txt');
    }


        // Check if record is within 10 minutes (600 seconds)
        return $timeDifference <= 600;
    }

    return false;
}

//Orignal simple flow 
function addEmailToKeap($email) {
    $accessToken = "tvGWMuvaTDiHI7ALroCAzKG3dScB"; // Replace with a valid token
    $keapApiUrl = "https://api.infusionsoft.com/crm/rest/v1/contacts"; // Keap API endpoint

    $data = [
        "email_addresses" => [
            ["email" => $email, "field" => "EMAIL1"]
        ]
    ];

    $jsonData = json_encode($data, JSON_PRETTY_PRINT);

    // Log the request
    logData(["request" => $jsonData], 'keap_api.log');

    $ch = curl_init($keapApiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $accessToken",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    // Log the response
    logData(["response_code" => $httpCode, "response_body" => $response, "error" => $curlError], 'keap_api.log');

 return [
        "request" => $jsonData ,
        "response" => $response,
    ];
}

// Update database with Keap response using `id`
function updateKeapResponse($mysqli, $id, $keapRequest, $keapResponse, $isKeapSuccess) {
    $stmt = $mysqli->prepare("
        UPDATE pfi_webhook 
        SET keap_request = ?, keap_response = ?, retries = ?
        WHERE id = ?
    ");

    if (!$stmt) {
        logError("Database statement preparation error (Update): " . $mysqli->error, 'dberror_log.log');
        return false;
    }

    $keapRequest = $keapRequest ?: "";
    $keapResponse = $keapResponse ?: "";

    $stmt->bind_param("ssii", $keapRequest, $keapResponse, $isKeapSuccess, $id);
    $success = $stmt->execute();
    $stmt->close();

    return $success;
}




?>  
