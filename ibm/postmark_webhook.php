<?php

$host = 'localhost';
$db = 'inboxmailers_postmark_bounce_contact';
$user = 'inboxmailers_postmark_bounce_con';
$pass = 'dx@vrFRAw9ck5PQs6ft7';

// Database connection
$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
    logError("Database connection failed: " . $mysqli->connect_error, 'dberror_log.log');
    respondWithError('Database connection failed. Please contact support.');
}

// Decode JSON input
$inputData = json_decode(file_get_contents("php://input"), true);
$headers = getallheaders();

// Log request
logData([
    'timestamp' => date('Y-m-d H:i:s'),
    'headers' => $headers,
    'request_body' => $inputData,
], 'post_webhook_contact_get.log');

// Extract necessary fields
$email = $inputData['Email'] ?? null;
$email_status = $inputData['Type'] ?? null;
$bounce_date = $inputData['BouncedAt'] ?? null;
$content = $inputData['Content'] ?? null;

$result = extractJobIdListIdAndConnectionId($content);
if (!$result) {
    logError("Failed to extract Job ID, List ID, and Connection ID.", 'dberror_log.log');
    // respondWithError('Invalid data.');
}

$X_listid = isset($result['X-LISTID']) ? (int) $result['X-LISTID'] : null;
$X_jobid = isset($result['X-JOBID']) ? (int) $result['X-JOBID'] : null;
$X_connectionid = isset($result['X-CONNECTIONID']) ? (int) $result['X-CONNECTIONID'] : null;

if($email_status == "HardBounce"){
    $email_status ="bounce";
} else if ($email_status == "SpamComplaint")
{
        $email_status ="complaint";
} else if ($email_status == "SoftBounce")
{
        $email_status ="soft_bounce";
} else if ($email_status == "Transient")
{
        $email_status ="bounce";
} else if ($email_status == "Blocked")
{
        $email_status ="bounce";
}  

$requestData = [
    'list_id' => $X_listid,
    'ocx_child_id' => $X_jobid,
    'emails' => [$email],
    'change_to' => $email_status,
    'ocx_connection_id' => $X_connectionid,
    'ocx_bounce_date'=>$bounce_date,
];

$ongageUrl = "https://api.ongage.net/$X_listid/api/v2/contacts/change_status";

// Make Ongage API request
$response = makeOngageRequest('POST', $ongageUrl, $requestData);
logData([
    'timestamp' => date('Y-m-d H:i:s'),
    'request' => $requestData,
    'response' => $response,
], 'ongage.log');

// Validate and insert data into database
// if ($email && $email_status && $bounce_date && $X_jobid && $X_listid && $X_connectionid) {
    if (insertIntoDatabase($mysqli, $email, $email_status, $X_jobid, $X_listid,$X_connectionid, $bounce_date, $requestData, $response)) {
        respondWithSuccess('Data inserted successfully.');
    } else {
        logError("Failed to insert data into database.", 'dberror_log.log');
        respondWithError('Failed to insert data into the database.');
    }
// } else {
//     logError("Invalid data: Missing required fields.", 'dberror_log.log');
//     respondWithError('Invalid data.');
// }

$mysqli->close();


// Helper Functions

function logData($data, $filename) {
    $logFile = __DIR__ . "/postmark_bounce/$filename";
    file_put_contents($logFile, json_encode($data, JSON_PRETTY_PRINT) . PHP_EOL, FILE_APPEND);
}

// function logError($message, $filename) {
//     $logFile = __DIR__ . "/postmark_bounce/$filename";
//     error_log($message . PHP_EOL, 3, $logFile);
// }
function logError($message, $filename) {
    $logFile = __DIR__ . "/postmark_bounce/$filename";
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

function extractJobIdListIdAndConnectionId($content) {
    $pattern = '/X-JOBID:\s*(\d+).*?X-LISTID:\s*(\d+).*?X-CONNECTIONID:\s*(\d+)/si';
    if (preg_match($pattern, $content, $matches)) {
        return [
            'X-JOBID' => $matches[1],
            'X-LISTID' => $matches[2],
            'X-CONNECTIONID' => $matches[3],
        ];
    }
    return null;
}



function makeOngageRequest($method, $url, $data) {
    $credentials = [
        'username' => 'ho658433',
        'password' => '2IMOfribr2brEklwRE*r',
        'account_code' => 'lop_solutions',
    ];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            "X_USERNAME: {$credentials['username']}",
            "X_PASSWORD: {$credentials['password']}",
            "X_ACCOUNT_CODE: {$credentials['account_code']}",
        ],
    ]);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        return ['error' => $error];
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'statusCode' => $httpCode,
        'body' => json_decode($response, true),
    ];
}

function insertIntoDatabase($mysqli, $email, $email_status, $X_jobid, $X_listid,$connectionid, $bounce_date, $request, $response) {
    $stmt = $mysqli->prepare("
        INSERT INTO postmark_bounce_contact 
        (email, email_status, ocx_child_id, list_id,connectionid, bounce_date, ong_request, ong_response) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    if (!$stmt) {
        logError("Database statement preparation error: " . $mysqli->error, 'dberror_log.log');
        return false;
    }

    $requestJson = json_encode($request, JSON_PRETTY_PRINT);
    $responseJson = json_encode($response, JSON_PRETTY_PRINT);

    $stmt->bind_param("ssiiisss", $email, $email_status, $X_jobid, $X_listid,$connectionid, $bounce_date, $requestJson, $responseJson);

    $success = $stmt->execute();
    $stmt->close();
    return $success;
}

?>
