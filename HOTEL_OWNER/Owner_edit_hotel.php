<?php
session_start();
// if(!isset($_SESSION['OwnerId'])){
//     header("Location: login.php");
//     exit;
// }

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_hotel";

$conn = mysqli_connect($host, $user, $pass, $db);
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

// Get hotel ID from URL
if(!isset($_GET['id'])){
    die("Hotel ID not provided!");
}
$hotelId = intval($_GET['id']);

// Fetch hotel details
$query = "
    SELECT h.Hotelid, h.Name AS HotelName, h.Location, h.Price, h.Description, h.Ownerid, 
           o.Name AS OwnerName
    FROM hotel h
    JOIN hotel_owner o ON h.Ownerid = o.OwnerID
    WHERE h.Hotelid = $hotelId
";
$result = mysqli_query($conn, $query);
$hotel = mysqli_fetch_assoc($result);

if(!$hotel){
    die("Hotel not found!");
}

// Fetch all owners (for dropdown)
$ownersResult = mysqli_query($conn, "SELECT OwnerID, Name FROM hotel_owner");

// Handle form submission
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $price = floatval($_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $ownerid = intval($_POST['ownerid']);

    $updateQuery = "
        UPDATE hotel 
        SET Name='$name', Location='$location', Price='$price', Description='$description', Ownerid='$ownerid'
        WHERE Hotelid=$hotelId
    ";

    if(mysqli_query($conn, $updateQuery)){
        header("Location: hotel.php?msg=updated");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Hotel</title>
    <link rel="shortcut icon" href="../IMAGES/LOGO.jpg" type="image/x-icon">
    <style>
        body { font-family: Arial; background:#f5f5f5; }
        h2{
            text-align:center;
            color:darkblue;
        }
        .form-container {
            background:#fff; padding:20px; margin:50px auto; width:500px;
            border-radius:5px; box-shadow:0 2px 5px rgba(0,0,0,0.2);
        }
        input, select, textarea {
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
        <h2 >Edit Hotel</h2>
        <form method="POST">
            <table border="0" cellpadding="8" cellspacing="0" style="width:100%;">
                <tr>
                    <td><label>Hotel Name:</label></td>
                    <td><input type="text" name="name" value="<?php echo $hotel['HotelName']; ?>" required></td>
                </tr>
                <tr>
                    <td><label>Location:</label></td>
                    <td><input type="text" name="location" value="<?php echo $hotel['Location']; ?>" required></td>
                </tr>
                <tr>
                    <td><label>Price:</label></td>
                    <td><input type="number" name="price" value="<?php echo $hotel['Price']; ?>" required></td>
                </tr>
                <tr>
                    <td><label>Description:</label></td>
                    <td><textarea name="description" required><?php echo $hotel['Description']; ?></textarea></td>
                </tr>
                <tr>
                    <td><label>Owner:</label></td>
                    <td>
                        <select name="ownerid">
                            <?php while($owner = mysqli_fetch_assoc($ownersResult)) { ?>
                                <option value="<?php echo $owner['OwnerID']; ?>"
                                    <?php if($owner['OwnerID'] == $hotel['Ownerid']) echo "selected"; ?>>
                                    <?php echo $owner['Name']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <button type="submit">Update Hotel</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
