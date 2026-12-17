<?php
session_start();
include "db.php";

//login check

if(!isset($_SESSION['user_id'])){
    header("location:login.php");
    exit();
}

//check if 'data' exists
if(!isset($_GET['data'])){
    die("invalid access");
}

//decode json value
$data_json=base64_decode($_GET['data']);
//$data_json={'total_amount=5000,transaction_uuid=djshfjsng,transaction_code:ref456, status:success'}

$data=json_decode($data_json,true);
//$data={
//total_amount=>122132
//transaction_uuid=ajhdja
//transaction_code=ref223
//status=success
//}
//$data['total_amount']


//if someone type themself in their browser
//http://localhost/shoppingstore/success.php?data=cadsvsngvvbgfsdfbhfghgdkjgfgfdhgjgfxhfgjfdythfgcfhcghfxth
if(!$data){
    die("invalid access- couldnot decode data");
}

//extract value from decoded data
$amt=$data['total_amount'];
$oid=$data['transaction_uuid'];
$refId=$data['transaction_code'];
$status=$data['status'];

//session data
$name=$_SESSION['name'];
$email=$_SESSION['email'];
$phone=$_SESSION['phone'];
$address=$_SESSION['address'];
$transaction_uuid=$_SESSION['transaction_uuid'];
$total_amount=$_SESSION['total_amount'];
$user_id=$_SESSION['user_id'];

//match check
if($amt != $total_amount || $oid != $transaction_uuid){
    die("transaction mismatch");
}

//dublicate check

$check="select * from orders where transaction_uuid='$oid'";
$check_result=mysqli_query($conn,$check);
if(mysqli_num_rows($check_result)>0){
    die("order already exist");
}

$payment_status="Paid";

//insert order
$sql="insert into orders(user_id,name,email,phone,address,total_amount,transaction_uuid,payment_method,payment_status) VALUES ('$user_id','$name','$email','$phone','$address','$total_amount','$transaction_uuid','esewa','$payment_status')";
$result=mysqli_query($conn,$sql);

//get order id from last inserted order table  
$order_id=mysqli_insert_id($conn);

//insert order items
$sql1="select * from carts where user_id='$user_id'";
$result1=mysqli_query($conn,$sql1);

while($row=mysqli_fetch_assoc($result1)){
    $product_id=$row['product_id'];
    $price=$row['product_price'];
    $quantity=$row['quantity'];

    $sql2="insert into order_items(order_id,product_id,price,quantity) VALUES ('$order_id','$product_id','$price','$quantity')";
    $result2=mysqli_query($conn,$sql2);
}

//clear cart
$sql3="delete from carts where user_id='$user_id'";
$result3=mysqli_query($conn,$sql3);


?>

<h2>payment successful</h2>
<p>transaction id= <?php echo $refId ?></p>
<p>order id= <?php echo $order_id ?></p>
<a href="index.php"> GO HOME</a>