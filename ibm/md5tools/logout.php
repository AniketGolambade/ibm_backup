<?php
require $_SERVER['DOCUMENT_ROOT']."/md5tools/connection.php";

$loginObject->logout();

if (isset($_SESSION['logout_success']) && $_SESSION['logout_success'] === true) {
    
    echo '<div id="logoutMessage" class="alert alert-success" role="alert">';
    echo 'Logout Successful! <span id="closeLogoutBtn" style="cursor: pointer; float: right;">&times;</span>';
    echo '</div>';
    echo "";

    unset($_SESSION['logout_success']);
} else {
    echo '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    .alert {
    padding: 8px !important;
    margin: 5px auto;
    background-color: red !important;
    color: white !important;
    width: 600px;
    text-align: center; 
    justify-content: center; 
    align-items: center; 
}

    .callout-success {
        border: snow !important;
    }

    #alert {
        padding: 13px;
        background-color: #e11414;
        color: white;
        border-radius: 10px !important;
    }

    .closebtn {
        margin-left: 15px;
        color: white;
        font-weight: bold;
        float: right;
        font-size: 22px;
        line-height: 20px;
        cursor: pointer;
    }

    .callout.callout-danger {
        background-color: snow;
        border: snow;
        padding: 0px;
    }

    .callout.callout-success {
        padding: 0px;
    }

    p {
        margin-top: 1px !important;
        margin-bottom: 7px !important;
    }

    </style>
</head>
<body>
    <script>
        document.getElementById("closeLogoutBtn").addEventListener("click", function() {
            document.getElementById("logoutMessage").style.display = "none";
        });

        setTimeout(function() {
            document.getElementById("logoutMessage").style.display = "none";
            window.location.href = "index.php";
        }, 1000);
    </script>
</body>
</html>
