<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_hotel";  

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

$error = ""; // to hold error messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST['email'];     
    $password = $_POST['password']; 

    // check email exists in admin table
    $sql = "SELECT * FROM admin WHERE Email='$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // ✅ verify hashed password
        if (password_verify($password, $row['Password'])) {
            $_SESSION['Admin_Id'] = $row['Admin_Id'];
            $_SESSION['Email']    = $row['Email'];

            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "❌ Wrong password!";
        }
    } else {
        $error = "❌ Email not found!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - StazeeHub</title>
    <link rel="stylesheet" href="login.css">
    <link rel="shortcut icon" href="../IMAGES/LOGO.jpg" type="image/x-icon">
    <style>
        input[type="checkbox"] {
            accent-color: #4CAF50;
            width: 16px;
            height: 16px;
            cursor: pointer;
            margin-right: 6px;
        }
        label { font-size: 14px; color: #333; cursor: pointer; }
        .remember, .show-pass { display: inline; align-items: center; gap: 10px; margin: 8px 0; }
        .error { color: red; font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="form">
        <form method="post" onsubmit="return reg_submit()">
            <h2>Admin Log in</h2>

            <?php if(!empty($error)) { ?>
                <p class="error"><?php echo $error; ?></p>
            <?php } ?>

            <table>
                <tr>
                    <td><label for="email">Email Id :</label></td>
                    <td><input type="email" name="email" placeholder="Email Address" required></td>
                </tr>
                <tr>
                    <td><label for="password">Password :</label></td>
                    <td><input type="password" id="password" name="password" placeholder="Password" required></td>
                </tr>
            </table>

            <div class="show-pass">
                <input type="checkbox" onclick="togglePassword()" id="show">
                <label for="show">Show Password</label>
            </div>

            <button type="submit" name="submit">Login</button>
        </form>
    </div>

<script>
function togglePassword() {
    var pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}

function reg_submit() {
    var a = document.querySelector('input[name="email"]').value;
    var b = document.querySelector('input[name="password"]').value;
    if(a=="" || b=="") {
        alert("⚠️ All fields are mandatory!");
        return false;
    }
    return true;
}
</script>
</body>
</html>
