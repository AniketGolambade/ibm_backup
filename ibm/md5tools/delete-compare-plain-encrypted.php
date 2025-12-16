<?php
require $_SERVER['DOCUMENT_ROOT'] . "/md5tools/connection.php";

$files = glob(FILE_PATH.'plain-md5/*');
foreach($files as $file){ // iterate files
    if(is_file($file)) {
        unlink($file); // delete file
    }
}

$truncateQuery = "TRUNCATE TABLE plain_email";
$conn->query($truncateQuery);
$truncateQuery = "TRUNCATE TABLE encrypted_email";
$conn->query($truncateQuery);
$truncateQuery = "TRUNCATE TABLE result_md5";
$conn->query($truncateQuery);

$successMessage = "All data deleted successfully!";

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
            window.location.href = "/md5tools/compare-plain-encrypted.php";
        <?php elseif (isset($errorMessage)): ?>
            alert("<?php echo $errorMessage; ?>");
            window.location.href = "/md5tools/compare-plain-encrypted.php"; // Redirect even if there's an error
        <?php endif; ?>
    </script>
</head>
<body>
</body>
</html>