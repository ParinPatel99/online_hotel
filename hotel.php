<?php
session_start();


// Check if admin is logged in
if(!isset($_SESSION['Admin_Id']))

  {   header("Location: login.php");
    exit;
}

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_hotel";

$conn = mysqli_connect($host, $user, $pass, $db);
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}


// Fetch Hotels
// $hotelQuery = "SELECT * FROM hotel ORDER BY Hotelid DESC"; 


$hotelQuery = "
    SELECT h.Hotelid, 
           h.Name AS HotelName, 
           h.Location, 
           h.Price, 
           h.Description, 
           o.Name AS OwnerName
    FROM hotel h
    JOIN hotel_owner o ON h.Ownerid = o.OwnerID
    ORDER BY h.Hotelid DESC
";


$hotelResult = mysqli_query($conn, $hotelQuery);


// $hotelResult = mysqli_query($conn, $hotelQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - StazeeHub</title>
<link rel="shortcut icon" href="../IMAGES/LOGO.jpg" type="image/x-icon">
<link rel="stylesheet" href="admin.css">
<style>
body 
{ 
    font-family: Arial, sans-serif;
    margin:0; 
    padding:0; 
    background:#f5f5f5; 
}

#insert{
    /* text-align:right; */
    margin-left:1000px;
}
.container 
{ 
    padding:50px;
 }
h2 
{ 
    margin-top:0;
    color:darkblue;
 }
.card { 
    background:#fff; 
    padding:15px; 
    margin-top:90px;
    margin-bottom:20px; 
    margin-left:30px;
    border-radius:5px; 
    box-shadow:0 2px 5px rgba(0,0,0,0.1); 
}
table { 
    width:100%; 
    border-collapse: collapse; 
    padding-left:20%;
}
th, td { 
    padding:10px; 
    border:1px solid #ddd; 
    text-align:left; 
}
th { 
    background:#f0f0f0; 
    
}
button { 
    padding:7px 12px; 
    margin-right:12px;
    margin-left:10px;
    width:90px; 
    cursor:pointer; 
    border:none;
    color:white;
    background-color:darkblue;
    border-radius:5px;
}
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
</style>
</head>
<body>



<div class="navbar">
    <div id="name">StayzeeHub.com</div>
    <div class="nav-links">
        
       
    <span>Welcome, <?php echo $_SESSION['Email']; ?></span>
    <a href="admin_dashboard.php"><input type="button" value="Dashboard"></a>
        <a href="hotel.php"><input type="button" value="Hotels"></a>
        <a href="users.php"><input type="button" value="Users"></a>
        <a href="logout.php"><input type="button" value="Log out"></a>
    </div>
</div>
<div class="card">
        <h2>Manage Hotels
        <button id="insert" ><a href="insert_hotel.php">Insert</a></button></h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Hotel Name</th>
                <th>Location</th>
                <th>Owner</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
            <?php while($hotel = mysqli_fetch_assoc($hotelResult)){ ?>
                <tr>
                    <td><?php echo $hotel['Hotelid']; ?></td>
                    <td><?php echo $hotel['HotelName']; ?></td>
                    <td><?php echo $hotel['Location']; ?></td>
                    <td><?php echo $hotel['OwnerName']; ?></td>
                    <td><?php echo $hotel['Price']; ?></td>
           
                    <td>
    <a href="edit_hotel.php?id=<?php echo $hotel['Hotelid']; ?>">
        <button type="button">Edit</button>
    </a>

    <form action="delete_hotel.php" method="POST" style="display:inline;">
        <input type="hidden" name="id" value="<?php echo $hotel['Hotelid']; ?>">
        <button type="submit" onclick="return confirm('Are you sure you want to delete this hotel?');"> Delete</button>
    </form>
</td>

                    
            </td>
            </tr>

            <?php } ?>






            
        </table>
    </div>

</div>
</body>
</html>


