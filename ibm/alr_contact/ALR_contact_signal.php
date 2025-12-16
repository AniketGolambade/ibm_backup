<?php
// Database file include
include('./inc/config.php');

define('LOG_DIR', __DIR__ . '/logs/'); // Log directory
define('LOG_FILE', LOG_DIR . 'open_signal_' . date('Y-m-d') . '.log');

// Connect to Database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    error_log("[" . date('Y-m-d H:i:s') . "] -> Database Connection Failed: " . $conn->connect_error . "\n", 3, LOG_FILE);
    die("Database Connection Failed: " . $conn->connect_error);
}

// Read IBM Webhook JSON Payload
$inputJSON = file_get_contents('php://input');
$inputJSON = preg_replace('/[\x00-\x1F\x7F-\x9F\xA0]/u', '', $inputJSON);
$input = json_decode($inputJSON, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    die("JSON Decode Error: " . json_last_error_msg());
}

// Check if md5_email exists in the request
if (!isset($input['email'])) {
    error_log("[" . date('Y-m-d H:i:s') . "] -> Error: Missing md5_email in webhook payload\n", 3, LOG_FILE);
    die(json_encode(["status" => "error", "message" => "Missing md5_email"]));
}

$md5_email = trim($input['email']);
$list_id = isset($input['list_id']) ? trim($input['list_id']) : '';
$ibm_list_id = isset($input['ibm_list_id']) ? trim($input['ibm_list_id']) : '';

$current_datetime = date('Y-m-d H:i:s');

// Check if md5_email exists in the database
$sql_check = "SELECT id, email, repeat_open_signal, open_signal_status FROM alr_mass_contact WHERE md5_email = ?";
$stmt = $conn->prepare($sql_check);
$stmt->bind_param("s", $md5_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Update record if found
    $row = $result->fetch_assoc();
    $email = $row['email'];
    $repeat_open_signal = $row['repeat_open_signal'];
    $open_signal_status = $row['open_signal_status'];

    if ($open_signal_status == 0) {
        // First time, increment repeat_open_signal to 1
        $sql_update = "UPDATE alr_mass_contact SET open_signal_status = 1, open_signal_datetime = ? WHERE md5_email = ?";
        $status = "success"; // First time, success response
    } else {
        // Repeated open, increment repeat_open_signal
        $sql_update = "UPDATE alr_mass_contact SET repeat_open_signal = repeat_open_signal + 1, open_signal_status = 1, open_signal_datetime = ? WHERE md5_email = ?";
        $status = "duplicate"; // Repeated open, duplicate response
    }

    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("ss", $current_datetime, $md5_email);

    if ($stmt_update->execute()) {
        error_log("[" . date('Y-m-d H:i:s') . "] -> $status: Updated open signal for md5_email: $md5_email\n", 3, LOG_FILE);
        echo json_encode(["status" => $status, "message" => "Record updated","email" => $email,
            "list_id" => $list_id,
            "ibm_list_id" => $ibm_list_id]);
    } else {
        error_log("[" . date('Y-m-d H:i:s') . "] -> Error: Failed to update record for md5_email: $md5_email\n", 3, LOG_FILE);
        echo json_encode(["status" => "error", "message" => "Database update failed"]);
    }
    $stmt_update->close();
} else {
    error_log("[" . date('Y-m-d H:i:s') . "] -> Error: No matching md5_email found: $md5_email\n", 3, LOG_FILE);
    echo json_encode(["status" => "error", "message" => "No matching record found"]);
}

$stmt->close();
$conn->close();
