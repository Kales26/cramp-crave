<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
header("Location: admin_login.php");
exit();
}

$id=$_GET['id'];

$sql="DELETE FROM orders WHERE id='$id'";

if(mysqli_query($conn,$sql)){
header("Location: admin_orders.php");
}else{
echo "Error deleting order";
}

?>