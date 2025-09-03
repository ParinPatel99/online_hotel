<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_hotel";

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Prepared statement
    $stmt = $conn->prepare("SELECT User_Id, Name, Password FROM users WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verify hashed password
        if (password_verify($password, $row['Password'])) {
            $_SESSION['User_Id'] = $row['User_Id'];
            $_SESSION['Name']    = $row['Name'];

            header("Location: dashboard.php");
            exit;
        } else {
            echo "❌ Wrong password!";
        }
    } else {
        echo "❌ Email not found!";
    }

    $stmt->close();
}
$conn->close();
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StazeeHub</title>
    <link rel="shortcut icon" href="images/down.jpg" type="image/x-icon">
    <link rel="stylesheet" href="register.css">
   <style>
/* Style for checkboxes */
input[type="checkbox"] {
    accent-color: #4CAF50;  /* Checkbox tick color */
    width: 16px;
    height: 16px;
    cursor: pointer;
    margin-right: 6px; /* space between box & text */
}

/* Label text */
label {
    font-size: 14px;
    color: #333;
    cursor: pointer;
}

/* Wrapper for checkbox + label */
.remember,
.show-pass {
    display: inline;          /* align in one line */
    align-items: center;    /* vertically center */
    gap: 10px;               /* space between items */
   
  margin: 8px 0;             /*spacing between rows */
}

</style>
<script>
        function reg_submit() {
            var a=document.getElementById("a1").value;
            var b=document.getElementById("a2").value;
            if(a=="" || b=="") {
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
        <form method="post" name="loginform">
            <h2>Log in</h2>
            <table>
            <tr>
                <td><label for="email">Email Id :</label></td>
                <td><input type="email" name="email" placeholder="Email Address" required
                    value="<?php echo isset($_COOKIE['email']) ? $_COOKIE['email'] : ''; ?>" id="a1">
                </td>
            </tr>
            <tr>
                <td><label for="password"  >Password :</label></td>
                <td>
                    <input type="password" id="password" name="password" placeholder="Password" required
                        value="<?php echo isset($_COOKIE['password']) ? $_COOKIE['password'] : ''; ?>" id="a2">
                    </td>
                    </tr>
             
    </td>
</tr>
           
</table>
<tr class="show-pass">
    <td colspan="2">
        <input type="checkbox" onclick="togglePassword()" id="show">
        <label for="show">Show Password</label>
        
               <label class="remember">
              <input type="checkbox" name="remember" 
              <?php if(isset($_COOKIE['email'])) echo "checked"; ?>>
             Remember Me
            </label>
            <button type="submit" name="submit">Login</button>
            <p> Don't have an account? <a href="register.php">Register here </a></p>
        
           </form>
    </div>

    <script>
        function togglePassword() {
            var pass = document.getElementById("password");
            if (pass.type === "password") {
                pass.type = "text";
            } else {
                pass.type = "password";
            }
        }
    </script>
</body>
</html>

