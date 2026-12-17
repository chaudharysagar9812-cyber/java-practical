<?php
session_start();
include "db.php";
if(isset($_GET['cart_id'])){
    $cart_id = $_GET['cart_id'];
    $user_id = $_SESSION['user_id'];
    $sql = "delete from carts where id='$cart_id' and user_id='$user_id'";
    $result = mysqli_query($conn, $sql);
    header("location:view_cart.php");
}



?>