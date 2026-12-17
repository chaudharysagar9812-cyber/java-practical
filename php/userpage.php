username
<a href="logout.php">logout</a>
<?php
session_start();

if(!isset($_SESSION['user_email'])){
    header(header: 'location:login.php');
}
// else if ($_SESSION['user_role']=="admin"){
//     header(header: 'location:login.php');
// }

?>