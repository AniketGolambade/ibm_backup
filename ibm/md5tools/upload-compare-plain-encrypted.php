<?php
require $_SERVER['DOCUMENT_ROOT']."/md5tools/connection.php";

$filename = $_FILES['uploadingfile'];
$filenamemd5 = $_FILES['uploadingmd5file'];

$truncateQuery = "TRUNCATE TABLE plain_email";
$conn->query($truncateQuery);
$truncateQuery = "TRUNCATE TABLE encrypted_email";
$conn->query($truncateQuery);
$truncateQuery = "TRUNCATE TABLE result_md5";
$conn->query($truncateQuery);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($filename)) {

    $uniqueFilename = $filename['name'];
    $destinationPath = FILE_PATH .'plain-md5/'. $uniqueFilename;

    $uniqueFilenamemd5 = $filenamemd5['name'];
    $destinationPathmd5 = FILE_PATH .'plain-md5/'. $uniqueFilenamemd5;

    $fileExtension = pathinfo($filename['name'], PATHINFO_EXTENSION);
    $fileExtensionmd5 = pathinfo($filenamemd5['name'], PATHINFO_EXTENSION);
    
    if (strtolower($fileExtension) !== 'csv') {
        echo "Invalid file format. Please upload a CSV file.";
        exit;
    }
      
    if (strtolower($fileExtensionmd5) !== 'csv') {
        echo "Invalid file format. Please upload a CSV file.";
        exit;
    }

    if (move_uploaded_file($filename['tmp_name'], $destinationPath)) {
        
        $planeloadQuery = "LOAD DATA INFILE '$destinationPath' INTO TABLE plain_email 
            FIELDS TERMINATED BY ',' 
            LINES TERMINATED BY '\r\n' 
            IGNORE 1 LINES (email) SET encrypted_string = MD5(email)";

        if (mysqli_query($conn, $planeloadQuery)) {
            
            unlink($destinationPath);
             
        } else {
            echo "Error loading data: " .  $conn->error;
            exit;
        }
    } else {
        echo "Invalid file format. Please upload a CSV file.";
        exit;
    }

    if (move_uploaded_file($filenamemd5['tmp_name'], $destinationPathmd5)) {
        
        $planeloadQuery = "LOAD 
			    DATA 
            INFILE 
                '$destinationPathmd5' 
            INTO 
                TABLE encrypted_email 
            FIELDS 
                TERMINATED BY ',' 
            LINES 
                TERMINATED BY '\r\n'
            IGNORE 1 LINES  
            (@col1) SET md5=@col1";
        
        /*$planeloadQuery = "LOAD DATA INFILE '$destinationPathmd5' INTO TABLE encrypted_email 
                FIELDS TERMINATED BY ',' 
                LINES TERMINATED BY '\n' 
                IGNORE 1 LINES (@col1) SET md5 = @col1";*/

       /* $planeloadQuery = "LOAD DATA INFILE md5_emails INTO TABLE plain_email 
            FIELDS TERMINATED BY ',' 
            LINES TERMINATED BY '\n' 
            IGNORE 1 LINES (email) SET encrypted_string = MD5(email)";*/

        if (mysqli_query($conn, $planeloadQuery)) {
            
            echo "Data loaded successfully!";
            unlink($destinationPathmd5);
             
            echo '<br>'; echo '<br>';
            echo 'Cpmpare Result :  ';
            echo '<a href="download.php?flagvalue=plainmd5" style=" background-color: #4CAF50; color:white ; font-weight:400;  padding: 5px 10px; border-radius: 4px; text-decoration: none;">Download</a>';

            echo '<br>'; echo '<br>';
            
        } else {
            echo "Error loading data: " .  $conn->error;
            exit;
        }
    } else {
        echo "Invalid file format. Please upload a CSV file.";
        exit;
    }

    $loginObject->close();

} else {
    echo "Invalid request.";
}