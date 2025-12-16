<?php
session_start();
if ($_SERVER['SERVER_NAME'] == 'localhost' || $_SERVER['SERVER_NAME'] == 'old-md5.si') {
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'md5tools_live'; 
} else{
    $host = 'localhost';  
    $username = 'inboxmailers_md5web'; 
    $password = 'K8Q[4_P=(IYG'; 
    $database = 'inboxmailers_md5web';
}

$conn = mysqli_connect($host, $username, $password, $database);

class DB_con
{
	public $connection;
    
    function __construct(){
          
        if ($_SERVER['SERVER_NAME'] == 'localhost' || $_SERVER['SERVER_NAME'] == 'old-md5.si') {
            $host = 'localhost';
            $username = 'root';
            $password = '';
            $database = 'md5tools_live'; 
        } else{
            $host = 'localhost';  
            $username = 'inboxmailers_md5web'; 
            $password = 'K8Q[4_P=(IYG'; 
            $database = 'inboxmailers_md5web';
        }

        $this->connection = mysqli_connect($host,$username,$password,$database);
        if (mysqli_connect_errno())
        {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            exit;
        }
    }

    public function checkSession() {
    
        if (!isset($_SESSION['username'])) {
            header('Location: index.php');
            exit;
        }
    }
    
 public function logout() {
        
        $_SESSION['logout_success'] = true;
        session_destroy();
    }

 
    
    public function login($username, $password) {
        
        $userExists = $this->checkUserExists($username, $password);
        if ($userExists) {
            $_SESSION['username'] = $username;
            $_SESSION['login_success'] = true; 
            header('Location: dashboard.php');
            exit;
        } else {
            header('Location: index.php?error=1');
            exit;
        }
    }
    
     public function ClearData($tablename){
        $result = mysqli_query($this->connection,"DELETE FROM $tablename");
   
        if($result)
        {
            return TRUE;
        }
    }

public function CheckDataExists($tableName) {
        $query = "SELECT COUNT(*) as count FROM $tableName";
        $result = $this->connection->query($query);

        if ($result === FALSE) {
            $this->error = $this->connection->error;
            return FALSE;
        }

        $row = $result->fetch_assoc();
        return ($row['count'] > 0);
    }


    private function checkUserExists($username, $password) {
        $result = mysqli_query($this->connection, "SELECT * FROM `users` WHERE `email` = '$username' AND `password` = '$password'");
        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                return true; 
            }
        }

        return false; 
    }

    public function getDbh(){
        return $this->connection;
    }

    public function query($sql){
        return mysqli_query($this->connection, $sql);
    }

    public function close(){
        mysqli_close($this->connection);
    }
}

define('MD5_TABLE_NAME', 'md5_emails');
define('FILE_PATH', $_SERVER['DOCUMENT_ROOT'].'/md5tools/uploads/');
define('FILE_NAME', date('Ymd_His') . '.csv');

$publicHtmlFolder = "/home/inboxmailers/public_html";
$permissions = 0777;

// Check if the folder exists
if (file_exists($publicHtmlFolder)) {
    // Set folder permissions
    if (!chmod($publicHtmlFolder, $permissions)) {
        echo "Folder permissions updated successfully.";
    }
} else {
    echo "Folder does not exist.";
}

$loginObject = new DB_con();