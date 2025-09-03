<?php
session_start();



// Check if user ID is passed
if(isset($_GET['id'])){
    $userId = $_GET['id'];

    // Database connection
    $conn = mysqli_connect("localhost", "root", "", "db_hotel");
    if(!$conn){
        die("Connection failed: " . mysqli_connect_error());
    }

    // Delete user query
    $deleteQuery = "DELETE FROM users WHERE User_Id = $userId";
    if(mysqli_query($conn, $deleteQuery)){
        header("Location: admin_dashboard.php?msg=deleted");
        exit;
    } else {
        echo "Error deleting user: " . mysqli_error($conn);
    }
} else {
    // header("Location: admin_dashboard.php");
    exit;
}
?>
