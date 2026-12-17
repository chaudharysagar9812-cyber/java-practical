<?php
session_start();

include "../db.php";

if(!isset($_SESSION['user_email'])){
    header(header: 'location:../index.php');
}
else if ($_SESSION['user_role']=="user"){
    header(header: 'location:../index.php');
}


if(isset($_GET['id'])){
   $id=$_GET['id'];
   $sql="update orders set payment_status='Paid' where id='$id'";
   $result=mysqli_query($conn,$sql);
   header("location:vieworders.php");
   exit();
}
?>