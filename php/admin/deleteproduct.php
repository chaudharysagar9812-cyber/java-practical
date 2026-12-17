<?php
session_start();
include('../db.php');
if(!isset($_SESSION['user_email'])){
    header('location:../index.php');
}
else if ($_SESSION['user_role']=="user"){
    header(header: 'location:../index.php');
}
if(isset($_GET['product_id'])){
    $id = $_GET['product_id'];
    $sql= "DELETE FROM product WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    if($result){
        header("location:viewproduct.php");
    }
}
?>