<?php
require $_SERVER['DOCUMENT_ROOT'].'/md5tools/connection.php';

$flagValue = $_GET['flagvalue'];

if ($flagValue === 'md5') {

    $exportedFilePath = FILE_PATH .'convertmd5/convert-md5'. FILE_NAME;

    $exportQuery = "SELECT md5email INTO OUTFILE '$exportedFilePath'
                FIELDS TERMINATED BY ',' 
                LINES TERMINATED BY '\r\n'
                FROM md5_emails";
                
    if ($loginObject->connection->query($exportQuery) === TRUE) {
        header('Content-Type: application/csv');
        header('Content-Disposition: attachment; filename="' . basename($exportedFilePath) . '"');
        header('Content-Length: ' . filesize($exportedFilePath));
        readfile($exportedFilePath);

        unlink($exportedFilePath);
    } else {
        echo "Error exporting data: " . $loginObject->connection->error;
    }
}else if($flagValue === 'plainmd5'){

    $exportedFilePath = FILE_PATH .'plain-md5/compare-result'. FILE_NAME;

   /* $sql = "INSERT INTO 
		    result_md5(matching_md5) 
		SELECT 
		    encrypted_string 
		FROM 
		    plain_email 
		INTERSECT 
		    SELECT 
			    md5 
	    	FROM 
			    encrypted_email";*/
			    
		$sql = "INSERT INTO result_md5 (matching_md5) 
		    SELECT 
		        DISTINCT plain_email.encrypted_string 
		    FROM 
		        plain_email 
		    INNER JOIN 
		        encrypted_email 
		    ON 
		        plain_email.encrypted_string = encrypted_email.md5";
    
    
    if ($loginObject->connection->query($sql) === TRUE) {
        $resultQuery = "SELECT
						email
					FROM
						plain_email
					WHERE encrypted_string IN (
						SELECT
					matching_md5
						FROM
					result_md5		
				)
        INTO OUTFILE '$exportedFilePath'";

        if ($loginObject->connection->query($resultQuery) === TRUE) {
            
            header('Content-Type: application/csv');
            header('Content-Disposition: attachment; filename="' . basename($exportedFilePath) . '"');
            header('Content-Length: ' . filesize($exportedFilePath));
            readfile($exportedFilePath);
    
            unlink($exportedFilePath);
        }else{
            echo "Error exporting data: " . $loginObject->connection->error;
        }
    }
        
}else{

    $exportedFilePath = FILE_PATH .'convertmd5/convert-plain-md5'. FILE_NAME;

    $exportedFilesDirectory = $_SERVER['DOCUMENT_ROOT'] . '/md5tools/uploads/';
    $mergedOutputFilePath = $exportedFilesDirectory .'convertmd5/convert-md5'. FILE_NAME;
    
    $exportedEmailFilePath = $exportedFilesDirectory . 'exported_email_' . uniqid() . '.csv';
    $exportedMd5EmailFilePath = $exportedFilesDirectory . 'exported_md5email_' . uniqid() . '.csv';
    
    $exportEmailQuery = "SELECT email INTO OUTFILE '$exportedEmailFilePath'
                     FIELDS TERMINATED BY ',' 
                     LINES TERMINATED BY '\n'
                     FROM md5_emails";
    if ($loginObject->connection->query($exportEmailQuery) === FALSE) {
        die("Error exporting email data: " . $loginObject->connection->error);
    }
    
    $exportMd5EmailQuery = "SELECT md5email INTO OUTFILE '$exportedMd5EmailFilePath'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\n'
                        FROM md5_emails";
                        
    if ($loginObject->connection->query($exportMd5EmailQuery) === FALSE) {
        die("Error exporting md5email data: " . $loginObject->connection->error);
    }
    
    $emailData = file($exportedEmailFilePath, FILE_IGNORE_NEW_LINES);
    $md5EmailData = file($exportedMd5EmailFilePath, FILE_IGNORE_NEW_LINES);

    if ($emailData === FALSE || $md5EmailData === FALSE) {
        die("Error reading exported files.");
    }

    $maxCount = max(count($emailData), count($md5EmailData));
    $emailData = array_pad($emailData, $maxCount, '');
    $md5EmailData = array_pad($md5EmailData, $maxCount, '');

    $mergedData = implode("\n", array_map(function($email, $md5Email) {
        return "$email,$md5Email";
    }, $emailData, $md5EmailData));

    file_put_contents($mergedOutputFilePath, $mergedData);

    unlink($exportedEmailFilePath);
    unlink($exportedMd5EmailFilePath);     

    header('Content-Type: application/csv');
    header('Content-Disposition: attachment; filename="' . basename($mergedOutputFilePath) . '"');
    header('Content-Length: ' . filesize($mergedOutputFilePath));
    readfile($mergedOutputFilePath);

    unlink($mergedOutputFilePath);
}

/*
$exportQuery = "SELECT md5email INTO OUTFILE '$exportedFilePath'
                FIELDS TERMINATED BY ',' 
                LINES TERMINATED BY '\r\n'
                FROM md5_emails";


if ($loginObject->connection->query($exportQuery) === TRUE) {
    header('Content-Type: application/csv');
    header('Content-Disposition: attachment; filename="' . basename($exportedFilePath) . '"');
    header('Content-Length: ' . filesize($exportedFilePath));
    readfile($exportedFilePath);

    unlink($exportedFilePath);
    
} else {
    echo "Error exporting data: " . $loginObject->connection->error;
}
*/

$loginObject->connection->close();