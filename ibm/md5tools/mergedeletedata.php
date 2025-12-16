<?php

require $_SERVER['DOCUMENT_ROOT'] . "/md5tools/connection.php";

$tableName = MD5_TABLE_NAME;


if ($loginObject->CheckDataExists($tableName)) {
    
    $files = glob('/home/inboxmailers/public_html/md5tools/uploads/*'); // get all file names
    foreach($files as $file){ // iterate files
        if(is_file($file)) {
            unlink($file); // delete file
        }
    }
    
    if ($loginObject->ClearData($tableName) === TRUE) {
        $successMessage = "All data deleted successfully!";
    } else {
        $errorMessage = "Error deleting data: " . $loginObject->error;
    }
} else {
    $errorMessage = "No data found to delete.";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Data</title>
    <script>
        <?php if (isset($successMessage)): ?>
            alert("<?php echo $successMessage; ?>");
            window.location.href = "/md5tools/mergemd5files.php";
        <?php elseif (isset($errorMessage)): ?>
            alert("<?php echo $errorMessage; ?>");
            window.location.href = "/md5tools/mergemd5files.php"; // Redirect even if there's an error
        <?php endif; ?>
    </script>
</head>
<body>
</body>
</html>