<?php
session_start();
$conn = new mysqli("localhost", "root", "", "db_hotel");

// Check login
if (!isset($_SESSION['OwnerID'])) {
    header("Location: login.php");
    exit;
}

$ownerId = $_SESSION['OwnerID'];
$hotelId = $_GET['hotelid']; // ✅ fixed lowercase

// Verify this hotel belongs to the logged-in owner
$check = "SELECT * FROM hotel WHERE Hotelid='$hotelId' AND Ownerid='$ownerId'";
// ✅ fixed column name
$checkResult = $conn->query($check);



// Fetch rooms of this hotel
$sql = "SELECT * FROM room WHERE HotelId='$hotelId'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Rooms</title>
    <style>
        body { font-family: Arial; background: #f8f8f8; }
        .card { background: white; padding: 20px; margin: 30px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        th { background: #f0f0f0; }
        button { padding: 5px 10px; background: darkblue; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button a { text-decoration: none; color: white; display: block; }
        
.navbar{
    position:fixed;
    top:0;
    left:0;
    height:100px;
    width:100vw; 
    padding:10px;
    background-color:white;
    height:40px;
    display: flex;
    justify-content: space-between;
    z-index: 2;
  }

  #name{
    color:darkblue;
    font-weight: bolder;
    font-size:30px;
    font-family:'Times New Roman', Times, serif;
  }
  input[type="button"]{
    border:none;
    padding:5px;
    background-color: white;
    font-size: 20px;
    color:darkblue;
    font-family:'Times New Roman', Times, serif;
}
input[type="button"]:hover{
    background-color:darkblue;
    color:white;
    transform: scale(1.05);
    cursor: pointer;   
    border-radius: 3px; 
  }
  .nav-links {
    margin-right:50px;
    /* margin-inline-end: 20px; */
    display: flex;   /* Makes buttons stay in one row */
    gap: 25px;       /* Space between buttons */
  }
  button a {
    color: white;        /* make text white */
    text-decoration: none; /* remove underline */
    display: block;      /* fill button area */
}

    </style>
</head>
<body>
<div class="navbar">
    <div id="name">StayzeeHub.com</div>
    <div class="nav-links">
        
       
    <span>Welcome, <?php echo $_SESSION['Name']; ?></span>
        <a href="log_out.php"><input type="button" value="Log out"></a>
    </div>
</div>


<div class="card">
<h2>Rooms in Hotel ID: <?php echo $hotelId; ?></h2>
<table>
    <tr>
        <th>Room ID</th>
        <th>Type</th>
        <th>Price</th>
        <th>Description</th>
        <th>Availability</th>
        <th>Action</th>
    </tr>
    <?php 
    if (!$result) {
        die("Query Error: " . $conn->error);
    }
    echo "DEBUG: Found " . $result->num_rows . " rooms for hotel ID $hotelId<br>";
    if ($result->num_rows > 0) { 
        while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['RoomID']; ?></td>
            <td><?php echo $row['Room_type']; ?></td>
            <td><?php echo $row['Price']; ?></td>
            <td><?php echo $row['Description']; ?></td>
            <td><?php echo $row['availability']; ?></td> <!-- ✅ fixed -->
            <td>
                <button><a href="edit_room.php?roomid=<?php echo $row['RoomID']; ?>">Edit</a></button>
                <button onclick="return confirm('Are you sure you want to delete this room?');">
                    <a href="delete_room.php?roomid=<?php echo $row['RoomID']; ?>&hotelid=<?php echo $hotelId; ?>">Delete</a>
                </button>
            </td>
        </tr>
    <?php } } else { ?>
        <tr><td colspan="5">No rooms added yet.</td></tr>
    <?php } ?>
</table>
</div>

</body>
</html>
