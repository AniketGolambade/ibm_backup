<?php
require $_SERVER['DOCUMENT_ROOT']."/md5tools/connection.php";

$filename = $_FILES['uploadingfile'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($filename)) {

    $uniqueFilename = $filename['name'];
    $destinationPath = FILE_PATH . $uniqueFilename;

    $fileExtension = pathinfo($filename['name'], PATHINFO_EXTENSION);    
    if (strtolower($fileExtension) !== 'csv') {
        echo "Invalid file format. Please upload a CSV file.";
        exit;
    }

    if (move_uploaded_file($filename['tmp_name'], $destinationPath)) {

        $planeloadQuery = "LOAD DATA INFILE '$destinationPath' INTO TABLE ".MD5_TABLE_NAME." 
            FIELDS TERMINATED BY ',' 
            LINES TERMINATED BY '\n' IGNORE 1 LINES (email) 
            SET md5email = MD5(email)";

        if (mysqli_query($conn, $planeloadQuery)) {
            // Count the total number of rows inserted
            
             $checkNumberOfDatas = "SELECT DISTINCT email FROM ".MD5_TABLE_NAME." ";
            $resultData = mysqli_query($conn, $checkNumberOfDatas);
            
            $totalRowsInserted = mysqli_num_rows($resultData);

            echo "Total number of rows : $totalRowsInserted";
            unlink($destinationPath);
             
            echo '<br>'; echo '<br>';
            echo 'Md5Emails :  ';
            echo '<a href="download.php?flagvalue=md5" style=" background-color: #4CAF50; color:white ; font-weight:400;  padding: 5px 10px; border-radius: 4px; text-decoration: none;">Download</a>';
            echo '<br>'; echo '<br>';
            echo 'Md5Emails And Email  ';
            echo '<a href="download.php?flagvalue=md5Email" style=" background-color: #4CAF50; color: white ; font-weight:400; padding: 5px 10px; border-radius: 4px; text-decoration: none;">Download</a>';
            echo '<br>'; echo '<br>';
            
        } else {
            echo "Error loading data: " .  $conn->error;
        }
    } else {
        echo "Invalid file format. Please upload a CSV file.";
    }

    $loginObject->close();

} else {
    echo "Invalid request.";
}
?>
