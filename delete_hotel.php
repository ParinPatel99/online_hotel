<?php
session_start();
if(!isset($_SESSION['Admin_Id'])){
    header("Location: login.php");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_hotel";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['id'])){
    $id = intval($_POST['id']);
    $deleteQuery = "DELETE FROM hotel WHERE Hotelid = $id";
    mysqli_query($conn, $deleteQuery);
    header("Location: hotel.php?msg=deleted");
    exit;
}
?>
