<?php
// Database file include
include('./inc/config.php');

define('LOG_DIR', __DIR__ . '/logs/'); // Log directory
define('LOG_FILE_IMPORT', LOG_DIR . 'import_' . date('Y-m-d') . '.log');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    error_log("Database Connection Failed: " . $conn->connect_error, 3, LOG_FILE_IMPORT);
    die("Connection Failed: " . $conn->connect_error);
}

// Open CSV File
// $file = 'ALR_contact.csv';
$handle = fopen($file, "r");
if (!$handle) {
    error_log("Error: Unable to open CSV file.\n", 3, LOG_FILE_IMPORT);
    die("Error: Unable to open CSV file.");
}

fgetcsv($handle); // Skip header row
$batch = []; // Store batch of rows
$insertedCount = 0;
$failedCount = 0;

while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
    if (count($data) !== 2) {
        error_log("Skipping invalid row: " . implode(",", $data) . "\n", 3, LOG_FILE_IMPORT);
        continue; // Skip if incorrect column count
    }

    $email = trim($data[0]);
    $md5_email = trim($data[1]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($md5_email)) {
        error_log("Skipping invalid email: $email\n", 3, LOG_FILE_IMPORT);
        continue; // Skip invalid emails
    }

    $batch[] = "('$email', '$md5_email')";

    if (count($batch) >= CHUNK_SIZE) {
        insertBatch($batch, $conn);
        $batch = []; // Reset batch
    }
}

// Insert remaining records
if (!empty($batch)) {
    insertBatch($batch, $conn);
}

fclose($handle);
$conn->close();

error_log("Import Completed: $insertedCount records inserted, $failedCount failed.\n", 3, LOG_FILE_IMPORT);
echo "Import Completed: $insertedCount records inserted, $failedCount failed.\n";

// Function to insert batch records
function insertBatch($batch, $conn) {
    global $insertedCount, $failedCount;
    
    $sql = "INSERT INTO alr_mass_contact (email, md5_email) VALUES " . implode(",", $batch) . " 
            ON DUPLICATE KEY UPDATE email=email";

    if ($conn->query($sql) === TRUE) {
        $insertedCount += count($batch);
        error_log("Inserted " . count($batch) . " records successfully.\n", 3, LOG_FILE_IMPORT);
    } else {
        $failedCount += count($batch);
        error_log("Insert Failed: " . $conn->error . "\n", 3, LOG_FILE_IMPORT);
    }
}
?>
