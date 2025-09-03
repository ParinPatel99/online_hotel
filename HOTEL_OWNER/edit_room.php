<?php
session_start();
$conn = new mysqli("localhost", "root", "", "db_hotel");

// Check login
if (!isset($_SESSION['OwnerID'])) {
    header("Location: login.php");
    exit;
}

$roomId = $_GET['roomid'];
$ownerId = $_SESSION['OwnerID'];

// Ensure room belongs to this owner
$check = "SELECT r.*, h.Ownerid 
          FROM room r 
          JOIN hotel h ON r.HotelID=h.Hotelid 
          WHERE r.RoomID='$roomId' AND h.Ownerid='$ownerId'";
$res = $conn->query($check);
if ($res->num_rows == 0) {
    die("❌ Access Denied!");
}
$room = $res->fetch_assoc();

// Update room
if (isset($_POST['update'])) {
    $type = $_POST['RoomType'];
    $price = $_POST['Price'];
    $description = $_POST['Description'];
    $avail = $_POST['Availability'];

    $update = "UPDATE room
               SET  Room_Type='$type', Price='$price', availability='$avail' , Description='$description'
               WHERE RoomID='$roomId'";
    if ($conn->query($update)) {
        header("Location: view_rooms.php?hotelid=".$room['Hotelid']);
exit;
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Room</title>
    <style>
        body { font-family: times new roman; background: #f9f9f9; }
        h2{
            color:darkblue;
            text-align:center;
        }
        .card { background: white; padding: 20px; margin: 50px auto; margin-top:10%; 
                width: 500px; 
                border-radius: 8px; box-shadow: 0px 2px 6px rgba(0,0,0,0.2); }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 10px; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
        button { margin-top: 15px; padding: 10px; width: 100%; background: darkblue; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: navy; }
    </style>
</head>
<body>

<div class="card">
<h2>Edit Room</h2>
<form method="POST">
    <table>
       
        <tr>
            <td> Room Type:</td>
            <td><input type="text" name="RoomType" value="<?php echo $room['Room_type']; ?>"></td>
        </tr>
        <tr>
            <td>Price:</td>
            <td><input type="number" step="0.01" name="Price" value="<?php echo $room['Price']; ?>"></td>
        </tr>
        <tr>
            <td>Description:</td>
            <td><input type="text" name="Description" value="<?php echo $room['Description']; ?>"></td>
        </tr>
        <tr>
            <td>Availability:</td>
            <td>
                <select name="Availability">
                    <option value="Available" <?php if($room['availability']=="Available") echo "selected"; ?>>Available</option>
                    <option value="Booked" <?php if($room['availability']=="Booked") echo "selected"; ?>>Booked</option>
                </select>
            </td>
        </tr>
    </table>
    <button type="submit" name="update">Update Room</button>

</form>
</div>
</body>
</html>
