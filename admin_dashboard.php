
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
if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

// Fetch total users
$userQuery = "SELECT COUNT(*) AS total_users FROM users";
$userResult = mysqli_query($conn, $userQuery);
$userCount = mysqli_fetch_assoc($userResult)['total_users'];

// Fetch total hotels
$hotelQuery = "SELECT COUNT(*) AS total_hotels FROM hotel";
$hotelResult = mysqli_query($conn, $hotelQuery);
$hotelCount = mysqli_fetch_assoc($hotelResult)['total_hotels'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - StazeeHub</title>
<link rel="shortcut icon" href="../IMAGES/LOGO.jpg" type="image/x-icon">
<style>
body 
{ 
    font-family:  'Times New Roman';
    margin:0; 
    padding:0; 
    background:#f5f5f5; 
}
.container 
{ 
    padding:20px;
 }
h2 
{ 
    margin-top:0;
 }
.card { 
    background:#fff; 
    padding:15px; 
    margin-top:50px;
    margin-bottom:20px; 
    border-radius:5px; 
    box-shadow:0 2px 5px rgba(0,0,0,0.1); 
}
table { 
    width:100%; 
    border-collapse: collapse; 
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
    padding:5px 10px; 
    margin-right:5px; 
    cursor:pointer; 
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
        <a href="hotel.php"><input type="button" value="Hotels"></a>
        <a href="users.php"><input type="button" value="Users"></a>
        <a href="log_out.php"><input type="button" value="Log out"></a>
    </div>
</div>

<div class="container">

    <!-- Users Section -->
    <div class="card">
        <h2>Users</h2>
        <table>
            <tr>
                <th>Total Users</th>
            </tr>
            <tr>
                <td><?php echo $userCount; ?></td>  
            </tr>
        </table>
    </div>

    <!-- Hotels Section -->
    <div class="card">
        <h2>Hotels</h2>
        <table>
            <tr>
                <th>Total Hotels</th>   
            </tr>
           
            <tr>
                <td><?php echo $hotelCount; ?></td>   
            </tr>
           
        </table>
    </div>

</div>
</body>
</html>


