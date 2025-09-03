<?php
session_start();
$conn = new mysqli("localhost", "root", "", "db_hotel");

if (!isset($_SESSION['OwnerID'])) {
    header("Location: login.php");
    exit;
}

$roomId = $_GET['roomid'];
$hotelId = $_GET['hotelid'];
$ownerId = $_SESSION['OwnerID'];

// Check if this room belongs to owner
$check = "SELECT r.RoomID 
          FROM room r 
          JOIN hotel h ON r.HotelID=h.Hotelid 
          WHERE r.RoomID='$roomId' AND h.Ownerid='$ownerId'";
$res = $conn->query($check);

if ($res->num_rows == 0) {
    die("❌ Access Denied!");
}

// Delete room
$delete = "DELETE FROM room WHERE RoomID='$roomId'";
if ($conn->query($delete)) {
    header("Location: view_rooms.php?hotelid=$hotelId");
    exit;
} else {
    echo "❌ Error: " . $conn->error;
}
?>
