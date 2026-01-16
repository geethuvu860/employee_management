<?php
include('../config/db.php');

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM employees WHERE id=$id")
or die(mysqli_error($conn));

header("Location: list.php");
