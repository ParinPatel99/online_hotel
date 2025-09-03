<?php
session_start();
$conn = new mysqli("localhost", "root", "", "db_hotel");

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['User_Id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $checkin  = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $guests   = $_POST['guests'];
    $requests = $_POST['requests'];

    $userId = $_SESSION['User_Id'];  
    $roomId = $_GET['roomid'];      

    $bookingDate = date("Y-m-d H:i:s");
    $status = "Confirmed";

    $sql = "INSERT INTO bookings (UserID, RoomID, BookingDate, CheckIn, CheckOut, Status, Guests, Requests) 
            VALUES ('$userId', '$roomId', '$bookingDate', '$checkin', '$checkout', '$status', '$guests', '$requests')";

    if ($conn->query($sql)) {
        $lastId = $conn->insert_id;  // get last inserted booking ID
        header("Location: bill.php?bookingid=$lastId"); // redirect to bill page
        exit;
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <style>body {
    font-family: times new roman;
    background: #f5f6fa;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.form-container {
    background: #fff;
    padding: 25px 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    width: 350px;
    text-align: center;
    padding-right:50px;
   
}

h2 {
    margin-bottom: 20px;
    color: darkblue;
}

label {
    display: block;
    text-align: left;
    margin-bottom: 5px;
    font-weight: bold;
    color: #444;
}

 input , textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
}

.btn-group {
    display: flex;
    justify-content: space-between;
    gap: 10px;
}

.confirm-btn {
    background: darkblue;
    color: #fff;
    border: none;
    padding: 12px;
    flex: 1;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.confirm-btn:hover {
    background: #2980b9;
}

.cancel-btn {
    background: #e74c3c;
    color: #fff;
    border: none;
    padding: 12px;
    flex: 1;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.cancel-btn:hover {
    background: #c0392b;
}
</style>
    <title>Book Room</title>
    <!-- Link external CSS -->
    <link rel="stylesheet" type="text/css" href="book.css">
</head>
<body>
<div class="form-container">
    <h2>Book This Room</h2>
    <form method="post">
    <label>Check-In Date:</label>
    <input type="date" name="checkin" required><br><br>

    <label>Check-Out Date:</label>
    <input type="date" name="checkout" required><br><br>

    <label>Number of Guests:</label>
    <input type="number" name="guests" min="1" value="1" required><br><br>

    <label>Special Requests:</label>
    <textarea name="requests" placeholder="Any special requests..."></textarea><br><br>

    <div class="btn-group">
           
            <button type="button" class="cancel-btn" onclick="window.location.href='rooms.php'">Cancel</button>
            <button type="submit" name="submit" class="confirm-btn">Confirm Booking</button>
        </div>
    </form>
</div>
</body>
</html>