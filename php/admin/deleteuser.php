<?php
session_start();
include('../db.php');
if(!isset($_SESSION['user_email'])){
    header('location:../index.php');
}
else if ($_SESSION['user_role']=="user"){
    header(header: 'location:../index.php');
}
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql= "DELETE FROM user WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    header("location:viewusers.php");
    exit();
    }

?>