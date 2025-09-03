<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    \
    <title>My Profile - StayzeeHub</title>
    <link rel="shortcut icon" href="images/down.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .profile-card {
    background: #fff;
    padding: 20px;
    margin: 30px auto;
    margin-top:50px;
    width: 600px;
    height: 300px;
    border-radius: 15px;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
    
}

.profile-card h2 {
    font-size: 30px;
    margin-bottom: 30px;
    color: darkblue;
    text-align: center;
    margin-top:45px;
}

.profile-info {
    display: flex;
    align-items: center;
    gap: 20px;
}

.profile-pic {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 2px solid darkblue;
    object-fit: cover;
}

.profile-info p {
    margin: 5px 0;
    font-size: 18px;
}

.profile-actions {
    text-align: center;
    margin-top: 15px;
}

.profile-actions button {
    background: darkblue;
    color: white;
    border: none;
    padding: 8px 16px;
    margin: 5px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.profile-actions button:hover {
    background: navy;
    
}
.profile-card i{
    margin-right: 20px;  /* space between icon and text */
  font-size: 25px;    /* make it small */
  vertical-align: middle;
}
.profile-info i{
    margin-right: 40px;  /* space between icon and text */
    margin-left:40px;
  font-size: 60px;    /* make it small */
  vertical-align: middle;
                 
    /* border: 2px solid black;
    height:80px;
    width:80px; */
}
body{
    margin-top:80px;
    /* background:#f4f3f3; */
   
}
</style>
</head>
<body>
<div class="profile-card">
    <h2><i class="fa fa-user"></i>My Profile</h2>
    <div class="profile-info">
        <!-- <img src="images/user.png" alt="User Photo" class="profile-pic"> -->
        <i class="fa fa-user"></i>
        <div>
            <p><strong>Name:</strong> </p>
            <p><strong>Email:</strong></p>
            <p><strong>Phone:</strong> </p>
            <p><strong>Member Since:</strong> </p>
        </div>
    </div>
    <div class="profile-actions">
        <a href="profile.php"><button>Edit Profile</button></a>
        <a href="bookings.php"><button>My Bookings</button></a>
    </div>
</div>
</body>
</html>





