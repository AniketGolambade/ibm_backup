<?php
require $_SERVER['DOCUMENT_ROOT']."/md5tools/connection.php";

$loginObject->checkSession();
if (isset($_SESSION['login_success']) && $_SESSION['login_success'] === true) {
    echo '<div id="successMessage" class="alert alert-success" role="alert">';
    echo 'Login Successful! <span id="closeBtn" style="cursor: pointer; float: right;">&times;</span>';
    echo '</div>';
    unset($_SESSION['login_success']); 
}


?>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<style>
.alert {
    padding: 8px !important;
    margin: 5px auto;
    background-color: green !important;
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
    margin-bottom: 0px !important;
}

.closebtn:hover {
    color: black;
}
@import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap");
@import url('https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap');

 * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
           
            width: 700px;
            height: auto;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding-top: 70px;
        }
        .log {
    display: flex;
    justify-content: flex-end;
    margin-top: -25px;
    margin-bottom:-12px;
  

}



    .divborder {
        padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
            border: 3px dotted #a3a3a3;
  border-radius: 5px;
        }
        .btn-download {
            background-color: #ff6347; /* Red shade similar to #4CAF50 */
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-left: auto;
            margin-right: auto;
        }
        .btn-primary {
            background-color: #008CBA;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }
        .progress {
    background-color: #3fee8c;
    position: relative;
    margin: 20px;
    height: 1.2rem;
}
.progress-bar {
    background-color: #7eeed8;
    width: 100%;
    height: 1.2rem;
}
progress::-webkit-progress-value {
    background: #3fee8c;
}
progress::-webkit-progress-bar {
    background: #1e1e3c;
}
progress::-moz-progress-bar {
    background: #3fee8c;
}

/* CSS styles for file list */
#fileList {
    display: flex;
    flex-direction: column;
    padding-top: 20px;
}

.file-item {
    display: flex;
    align-items: center;
    margin-bottom: 5px;
}

.file-item i {
    margin-right: 50px;
}

.file-item span {
    flex-grow: 1;
}


.grid-container {
   
  display: grid;
  grid-template-columns: auto auto auto;

  padding: 5px;
}

.grid-item {
padding: 15px;
text-align: center; 

}
.grid-item1 {
 
font-weight: 600;
     font-size: 22px;
     margin-right: 10px;
    padding: 15px;
  text-align: left;
  
}
.grid-item2 {
padding: 15px;
text-align: center; 

}
.grid-item2 a{
    text-decoration: none;
}

.grid-item2 a:hover {
    color: #FFF !important;
}
.grid-item2 p {
padding: 5px;
text-align: center; 

}
.grid-item4 {
 
 font-weight: 600;
      font-size: 22px;
      margin-right: 10px;
      margin-top:10px;  
   text-align: left;
   
 }
 .grid-item4 p {
 font-weight: 600;
      font-size: 22px;
      margin-right: 10px;
     padding: 15px;
   text-align: left;
   
 }


.grid-item5  {
padding: 15px;
text-align: center; 

}
.grid-item5 p {
padding-bottom: 14px;
text-align: center; 
}
.grid-item6 {
padding: 15px;
text-align: center; 

}
.grid-item6 p {

   text-align: center;
    
}

.navbar {
    padding: 0.5rem 0rem !important;
}

.log {
    display: flex;
    justify-content: space-between; / Change from flex-end to space-between /
    align-items: center; / Align items vertically in the center /
    margin-top: -25px;
    margin-bottom:-12px;
}


.btn-logout {
    
  
   
        font-size: 30px; 
        padding: 10px; 
        border-radius: 50%; 
        background-color: #008CBA;
    color: #fff;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
     .abtn {
            display: inline-block;
            background-color: #39040f8d; / Green /
            border: none;
            color: white;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            padding: 10px 20px;
            border-radius: 5px;
            transition-duration: 0.4s;
            cursor: pointer;
        }

li.nav-item {
    border-right: solid 1px #cbc7c7;
}

li.nav-item:last-child {
    border-right: solid 0px #000;
}

@media only screen and (max-width: 991px) {
  li.nav-item {
    border-right: solid 0px #000;
}

}
</style>

<div class="container">

<div class="log" >
    <div>
    <a class="abtn" href="dashboard.php" >Convert Plain to MD5</a>
    <a class="abtn" href="compare-plain-encrypted.php" >Compare Plain with MD5</a>
    <a class="abtn" href="mergemd5files.php" >Merge Md5 Files</a>
    </div>
        
       
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i></a>
</div>
