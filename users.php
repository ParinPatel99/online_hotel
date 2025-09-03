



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

// Fetch Users
$userQuery = "SELECT * FROM users ORDER BY User_Id DESC";
$userResult = mysqli_query($conn, $userQuery);

// Optional: Fetch Hotels (not used here)
$hotelQuery = "SELECT * FROM hotel ORDER BY Hotel_Id DESC";
$hotelResult = mysqli_query($conn, $hotelQuery);
?>
<?php 
if(isset($_GET['msg'])){
    if($_GET['msg'] == 'deleted'){
        echo "<p style='color:green; font-weight:bold;'>User deleted successfully!</p>";
    } elseif($_GET['msg'] == 'updated'){
        echo "<p style='color:green; font-weight:bold;'>User updated successfully!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users - StazeeHub</title>
<link rel="stylesheet" href="admin.css">
<link rel="shortcut icon" href="../IMAGES/LOGO.jpg" type="image/x-icon">
<style>
/* (Your existing CSS stays the same) */
body 
{ 
    font-family: Arial, sans-serif;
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
    color:darkblue;
 }
.card { 
    background:#fff; 
    padding:15px; 
    margin-top:80px;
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
        <span>Welcome, <?php echo isset($_SESSION['Email']) ? $_SESSION['Email'] : "Admin"; ?></span>
        <a href="admin_dashboard.php"><input type="button" value="Dashboard"></a>
        <a href="hotel.php"><input type="button" value="Hotels"></a>
        <a href="users.php"><input type="button" value="Users"></a>
        <a href="logout.php"><input type="button" value="Log out"></a>
    </div>
</div>

<div class="container">

    <!-- Users Section -->
    <div class="card">
        <h2>Manage Users</h2>

        <?php 
        // Show message if a user was deleted
        if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'){
            echo "<p style='color:green; font-weight:bold;'>User deleted successfully!</p>";
        }
        ?>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
            <?php if(mysqli_num_rows($userResult) > 0): ?>
                <?php while($user = mysqli_fetch_assoc($userResult)): ?>
                    <tr>
                        <td><?php echo $user['User_Id']; ?></td>
                        <td><?php echo $user['Name']; ?></td>
                        <td><?php echo $user['Email']; ?></td>
                        <td><?php echo $user['Phone']; ?></td>
                        <td>
                        <button onclick="window.location.href='edit_user.php?id=<?php echo $user['User_Id']; ?>'">Edit</button>

                            <button onclick="if(confirm('Are you sure you want to delete this user?')) { window.location.href='delete_user.php?id=<?php echo $user['User_Id']; ?>'; }">Delete</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No users found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

</div> <!-- Close container -->
</body>
</html>
