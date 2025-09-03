<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_hotel";  

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['insert'])){
    $name = $_POST['name'];
    $location = $_POST['location'];
    $price = $_POST['price'];
    $description = $_POST['description'];
  $ownerid = $_POST['ownerid'];  // added this

    $sql = "INSERT INTO hotel (Name, Location, Price, Description, Ownerid) 
            VALUES ('$name', '$location', '$price', '$description', '$ownerid')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Hotel inserted successfully'); </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Insert Hotel | ADMIN</title>
    <link rel="shortcut icon" href="../IMAGES/LOGO.jpg" type="image/x-icon">
    <style>
       body 
{ 
    font-family:  'Times New Roman';
 background:#f5f5f5; }
        h2{
            text-align:center;
            color:darkblue;
        }
        .form-container {
            background:#fff; padding:20px; margin:50px auto; width:500px; margin-top:80px;
            border-radius:5px; box-shadow:0 2px 5px rgba(0,0,0,0.2);
        }
        input, select, textarea {
            width:350px; padding:10px; margin:10px 0; margin-left:20px;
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
        <h2>Insert Hotel</h2>
        <form method="POST" action="insert_hotel.php">
            <table>
                <tr>
                    <td><label>Hotel Name:</label></td>
                    <td><input type="text" name="name" required></td>
                </tr>
                <tr>
                    <td><label>Location:</label></td>
                    <td><input type="text" name="location" required></td>
                </tr>
                <tr>
                    <td><label>Price:</label></td>
                    <td><input type="number" name="price" required></td>
                </tr>
                <tr>
                    <td><label>Description:</label></td>
                    <td><textarea name="description" required></textarea></td>
                </tr>
                <tr>
                    <td><label>Owner:</label></td>
                    <td>
                        <select name="ownerid">
                            <?php 
                            // Fetch all owners from database
                            $ownersResult = mysqli_query($conn, "SELECT * FROM hotel_owner");
                            while($owner = mysqli_fetch_assoc($ownersResult)) { ?>
                                <option value="<?php echo $owner['OwnerID']; ?>">
                                    <?php echo $owner['Name']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <button type="submit" name="insert">Insert Hotel</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>














