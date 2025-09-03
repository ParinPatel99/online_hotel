<?php
session_start();
$conn = new mysqli("localhost", "root", "", "db_hotel");

$bookingId = $_GET['bookingid'];

$query = "SELECT b.BookingID, b.CheckIn, b.CheckOut, b.Status, 
                 r.RoomID, r.Room_type, r.Price, 
                 u.User_Id, u.Name, u.Email, u.Phone
          FROM bookings b
          JOIN room r ON b.RoomID = r.RoomID
          JOIN users u ON b.UserID = u.User_Id
          WHERE b.BookingID = $bookingId";

$result = $conn->query($query);
$bill = $result->fetch_assoc();

// Calculate total nights & price
$checkin = new DateTime($bill['CheckIn']);
$checkout = new DateTime($bill['CheckOut']);
$interval = $checkin->diff($checkout)->days;
$total = $interval * $bill['Price'];

// ✅ Insert bill into bill table
$insert = "INSERT INTO bill (BookingID, UserID, RoomID, CheckIn, CheckOut, TotalDays, TotalAmount) 
           VALUES ('{$bill['BookingID']}', '{$bill['User_Id']}', '{$bill['RoomID']}', 
                   '{$bill['CheckIn']}', '{$bill['CheckOut']}', '$interval', '$total')";

$conn->query($insert);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Bill</title>
</head>
<body>
    <h2>Booking Bill</h2>
    <p><b>Name:</b> <?php echo $bill['Name']; ?></p>
    <p><b>Email:</b> <?php echo $bill['Email']; ?></p>
    <p><b>Phone:</b> <?php echo $bill['Phone']; ?></p>
    <p><b>Room:</b> <?php echo $bill['Room_type']; ?></p>
    <p><b>Check-In:</b> <?php echo $bill['CheckIn']; ?></p>
    <p><b>Check-Out:</b> <?php echo $bill['CheckOut']; ?></p>
    <p><b>Status:</b> <?php echo $bill['Status']; ?></p>
    <p><b>Total Days:</b> <?php echo $interval; ?></p>
    <p><b>Total Amount:</b> ₹<?php echo $total; ?></p>
</body>
</html>
