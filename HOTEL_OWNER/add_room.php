<?php
session_start();
$conn = new mysqli("localhost", "root", "", "db_hotel");

// Check login
if (!isset($_SESSION['OwnerID'])) {
    header("Location: login.php");
    exit;
}

// Get hotel id from query string
if (!isset($_GET['hotelid'])) {
    die("Hotel ID is required.");
}
$hotelid = $_GET['hotelid'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $room_type = $_POST['room_type'];
    $room_price = $_POST['room_price'];
    $availability = $_POST['availability'];

    $sql = "INSERT INTO room (HotelId, Room_Type, Price, Availability) 
            VALUES ('$hotelid', '$room_type', '$room_price', '$availability')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Room added successfully!'); window.location='dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Room</title>
    <link rel="shortcut icon" href="../IMAGES/LOGO.jpg" type="image/x-icon">
    <style>
        body { font-family: TIMESNEWROMAN; background:#f5f5f5; }
        h2{
            text-align:center;
            color:darkblue;
        }
        .form-container {
            background:#fff; padding:20px; margin:50px auto; width:500px;
            margin-top:11%;
            border-radius:6px; box-shadow:0 2px 5px rgba(0,0,0,0.2);
        }
        input, select {
            width:90%; padding:10px; margin:10px 0;
            border:1px solid #ccc; border-radius:4px;
        }
        button {
            background:darkblue; color:#fff; padding:10px 15px;
            border:none; cursor:pointer; border-radius:4px; width:100%; 
            margin-top:10px;
        }
        button:hover { background:#333; }
    </style>
</head>
<body>
    <div class="form-container">
    <form method="post">
    <h2>Add Room for Hotel #<?php echo $hotelid; ?></h2>

    <table align="center" border="0" cellpadding="8" cellspacing="0" style="width:100%;" >
    
        <tr>
            <td><label>Room Type:</label></td>
            <td><input type="text" name="room_type" required></td>
        </tr>
        <tr>
            <td><label>Price:</label></td>
            <td><input type="number" name="room_price" required></td>
        </tr>
        <tr>
            <td><label>Availability:</label></td>
            <td>
                <select name="availability">
                    <option value="Available">Available</option>
                    <option value="Booked">Booked</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:center;">
                <button type="submit">Add Room</button>
            </td>
        </tr>
    </table>
</form>
</div>

</body>
</html>
