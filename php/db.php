<?php
$conn = new mysqli(hostname: 'localhost', username: 'root', password: '', database: 'shopping');

if(!$conn){
    echo "Error!:  . $conn->connect_error";
}


?>