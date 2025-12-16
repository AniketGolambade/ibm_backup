<?php

$host = '162.216.7.26';
$db = 'polling_survey_new';
$user = 'polling_survey_new';
$pass = 'Ru+ypFOQvdm}';

$logFile = __DIR__ . '/dberror_log';
function writeLog($message, $logFile)
{
    $timestamp = date('Y-m-d H:i:s');
    error_log("[$timestamp]: $message" . PHP_EOL, 3, $logFile);
}

// Database connection
// $mysqli = new mysqli($host, $user, $pass, $db);

// // Check connection
// if ($mysqli->connect_error) {
//     error_log("Connection failed: " . $mysqli->connect_error, 3, '/dberror_log.txt');
//     writeLog("Invalid JSON received: $error. Raw data: $mysqli->connect_error", $logFile);
//     die(json_encode([
//         'status' => 'error',
//         'message' => 'Database connection failed. Please contact support.',
//     ]));
// }

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
