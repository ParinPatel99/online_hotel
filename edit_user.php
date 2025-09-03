<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Only allow admin
session_start();
// Check if admin is logged in
if(!isset($_SESSION['Admin_Id']))

  {   header("Location: login.php");
    exit;
}

// Database connection
$conn = mysqli_connect("localhost", "root", "", "db_hotel");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

// Check if ID is provided
if(!isset($_GET['id'])){
    header("Location: users.php");
    exit;
}

$userId = $_GET['id'];

// Fetch user data
$result = mysqli_query($conn, "SELECT * FROM users WHERE User_Id = $userId");
if(mysqli_num_rows($result) == 0){
    echo "User not found!";
    exit;
}

$user = mysqli_fetch_assoc($result);

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $updateQuery = "UPDATE users SET Name='$name', Email='$email', Phone='$phone' WHERE User_Id=$userId";
    if(mysqli_query($conn, $updateQuery)){
        header("Location: users.php?msg=updated");
        exit;
    } else {
        $error = "Error updating user: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit User</title>
<link rel="shortcut icon" href="../IMAGES/LOGO.jpg" type="image/x-icon">
<style>
/* Simple styling */
form { max-width:400px; margin:auto; padding:20px; background:#fff; border-radius:5px; box-shadow:0 2px 5px rgba(0,0,0,0.2);}
input[type=text], input[type=email] { width:100%; padding:10px; margin:10px 0; }
input[type=submit] { padding:10px 20px; background:darkblue; color:white; border:none; cursor:pointer; }
</style>
</head>
<body>

<h2 style="text-align:center;">Edit User</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="post">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo $user['Name']; ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $user['Email']; ?>" required>

    <label>Phone:</label>
    <input type="text" name="phone" value="<?php echo $user['Phone']; ?>" required>

    <input type="submit" value="Update User">
</form>

</body>
</html>
