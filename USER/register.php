<?php
session_start(); // add this at the very top

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_hotel";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $password = $_POST['password'];

    // hash password before saving
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (Name, Email, Phone, Password, Date) 
            VALUES ('$name', '$email', '$phone', '$hashedPassword', NOW())";

    if (mysqli_query($conn, $sql)) {
        // ✅ success → set session message & go to login page
        $_SESSION['success'] = "✅ Registration successful! Please login.";
        header("Location: login.php");
        exit;
    } else {
        // ❌ error → show on same page
        $_SESSION['error'] = "❌ Error: " . mysqli_error($conn);
        header("Location: register.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - StayzeeHub</title>
    <link rel="shortcut icon" href="images/down.jpg" type="image/x-icon">
    <link rel="stylesheet" href="register.css">
    <script>
        function reg_submit() {
            var a=document.getElementById("a1").value;
            var b=document.getElementById("a2").value;
            var c=document.getElementById("a3").value;
            var d=document.getElementById("a4").value;

            if(a=="" || b=="" || c=="" || d=="") {
                alert("⚠️ All fields are mandatory!");
                return false; // stop submission
            }
            return true; // allow submit
        }
    </script>
</head>
<body>
        
<div class="navbar">
    <div id="name">StayzeeHub.com</div>
    <div class="nav-links">
        
       
    <a href="index.php"><input type="button" value="Home"></a>
        <a href="login.php"><input type="button" value="Login"></a>
        <a href="register.php"><input type="button" value="Register"></a>
       
    </div>
</div>
<div class="form">
    <h2>Create Account</h2>
    <form method="post" onsubmit="return reg_submit()">

    <!-- message display -->
    <?php if(isset($_SESSION['success'])) { ?>
    <p style="color:green; font-weight:bold;"><?php echo $_SESSION['success']; ?></p>
    <?php unset($_SESSION['success']); ?>
<?php } ?>

<?php if(isset($_SESSION['error'])) { ?>
    <p style="color:red; font-weight:bold;"><?php echo $_SESSION['error']; ?></p>
    <?php unset($_SESSION['error']); ?>
<?php } ?>


    <table>
        <tr>
            <td><label for="name">Name :</label></td>
            <td><input type="text" name="name" placeholder="Full Name" id="a1"></td>
        </tr>
        <tr>
            <td><label for="email">Email Id :</label></td>
            <td><input type="email" name="email" placeholder="Email Address" id="a2"></td>
        </tr>
        <tr>
            <td><label for="phone">Phone Number :</label></td>
            <td><input type="text" name="phone" placeholder="Phone Number" id="a3"></td>
        </tr>
        <tr>
            <td><label for="password">Password :</label></td>
            <td><input type="password" name="password" placeholder="Password" id="a4"></td>
        </tr>
    </table>

    <button type="submit" name="submit">Register</button>
    <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
</div>
</body>
</html>
