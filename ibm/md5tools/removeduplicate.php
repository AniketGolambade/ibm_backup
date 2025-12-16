<?php


require $_SERVER['DOCUMENT_ROOT'].'/md5tools/connection.php';

$tableName = "md5_emails";

$checkDuplicateQuery = "SELECT COUNT(*) AS duplicateCount FROM (
    SELECT email, md5email, COUNT(*) AS occurrences 
    FROM $tableName 
    GROUP BY email, md5email 
    HAVING occurrences > 1
) AS temp";
$checkResult = $loginObject->connection->query($checkDuplicateQuery);
if ($checkResult) {
    $duplicateCount = $checkResult->fetch_assoc()["duplicateCount"];
    $checkResult->close();

 

    if ($duplicateCount > 0) {
        $exportedFilePath = FILE_PATH . FILE_NAME;

        if (file_exists($exportedFilePath)) {
            unlink($exportedFilePath);
        }

        $exportQuery = "SELECT DISTINCT email, md5email INTO OUTFILE '$exportedFilePath'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        FROM $tableName";

        if ($loginObject->connection->query($exportQuery) === TRUE) {
            $truncateQuery = "TRUNCATE TABLE $tableName";
            if ($loginObject->connection->query($truncateQuery) === TRUE) {
                $loadDataQuery = "LOAD DATA INFILE '$exportedFilePath' INTO TABLE $tableName 
                                  FIELDS TERMINATED BY ','  
                                  LINES TERMINATED BY '\r\n' IGNORE 0 LINES (email, md5email)";
                if ($loginObject->connection->query($loadDataQuery) === TRUE) {
                    $response = "Duplicate Data is removed";
                    unlink($exportedFilePath);
                } else {
                    $response = "Error loading data: " . $loginObject->connection->error;
                }
            } else {
                $response = "Error truncating table: " . $loginObject->connection->error;
            }
        } else {
            $response = "Error exporting data: " . $loginObject->connection->error;
        }
    } else {
        $response = "No duplicate records found in the table.";
    }
} else {
    $response = "Error checking duplicate records: " . $loginObject->connection->error;
}

echo $response;
?>
