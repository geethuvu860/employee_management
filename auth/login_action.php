<?php
include('../config/db.php');

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($conn,
 "SELECT * FROM admins WHERE username='$username' AND password='$password'");

if(mysqli_num_rows($query) == 1){
    $_SESSION['admin'] = $username;
    header("Location: ../admin/dashboard.php");
}else{
    echo "Invalid Login";
}
