<?php
session_start();
$conn = new mysqli("localhost", "root", "", "db_hotel");

// Check login
if (!isset($_SESSION['OwnerID'])) {
    header("Location: login.php");
    exit;
}

$ownerId = $_SESSION['OwnerID'];
$query = "SELECT * FROM hotel WHERE Ownerid='$ownerId'";
$result = mysqli_query($conn, $query);
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hotel Owner | Dashboard - StazeeHub</title>
<link rel="shortcut icon" href="../IMAGES/LOGO.jpg" type="image/x-icon">
<style>
<style>
body 
{ 
    font-family: Arial, sans-serif;
    margin:0; 
    padding:0; 
    background:#f0f0f0; 
}

#insert{
    /* text-align:right; */
    margin-left:1000px;
}
.container 
{ 
    padding:0px;
   
   
 }
h2 
{ 
    margin-top:0px;
    color:darkblue;
 }
.card { 
    background:white;
    padding:20px; 
    margin-top:80px;
    margin-bottom:20px; 
    margin-left:20px;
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
    /* border:nonw */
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

<div class="container">

<div class="card">
<h2>My Hotels</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Hotel ID</th>
        <th>Name</th>
        <th>Location</th>
        <th>Price</th>
        <th>Description</th>
        <th>Action</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['Hotelid']; ?></td>
            <td>
    <a href="view_rooms.php?hotelid=<?php echo $row['Hotelid']; ?>">
        <?php echo $row['Name']; ?>
    </a>
</td>

            <td><?php echo $row['Location']; ?></td>
            <td><?php echo $row['Price']; ?></td>
            <td><?php echo $row['Description']; ?></td>
            <td>
                <button><a href="Owner_edit_hotel.php?id=<?php echo $row['Hotelid']; ?>">Edit</a></button>
              
                <button><a href="add_room.php?hotelid=<?php echo $row['Hotelid']; ?>">Add Room</a></button>
            </td>
        </tr>
    <?php } ?>
</table>

</div>
</div>
</body>
</html>

