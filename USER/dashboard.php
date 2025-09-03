<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['User_Id'])) {
    header("Location: login.php"); 
    exit;
}

// Database connection (this must come before running queries)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_hotel";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch rooms
$sql = "SELECT r.*, h.Name AS HotelName, h.Location 
        FROM room r
        JOIN hotel h ON r.Hotelid = h.Hotelid
        LIMIT 5";
$result = mysqli_query($conn, $sql);

// Get user name from session
$userName = $_SESSION['Name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="..\USER\dashboard.css"> 
    <title>StayzeeHub - Dashboard</title>
    <link rel="shortcut icon" href="images/down.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<script>
    alert("✅ Welcome <?php echo $userName; ?>!");
</script>

<!-- Navbar -->
<div class="navbar">
    <div id="name">StayzeeHub.com</div>
    <div class="nav-links">
        <div class="dropdown">
            <button class="dropbtn">
                <i class="fa fa-user"></i> My Account
            </button>
            <div class="dropdown-content">
                <a href="profile.php"><i class="fa fa-user"></i> Profile</a>
                <a href="bookings.php"><i class="fa-solid fa-calendar-check"></i> Bookings</a>
                <a href="logout.php"><i class="fa fa-sign-out"></i> Sign Out</a>
            </div>
        </div>
    </div>
</div>

<!-- Banner -->
<div class="container">
    <img src="..\IMAGES\bg_img.jpg" alt="Banner"> 
    <div class="searchbox">
        <div class="welcome">Welcome</div>
        <p>Find and book the perfect stay for your trip.</p>
        <div class="box1">
            <form class="form-flex" action="rooms.php" method="get">
                <div class="form-group">
                    <label for="checkin">Check In</label>
                    <input type="date" id="checkin" name="checkin">
                </div>
                <div class="form-group">
                    <label for="checkout">Check Out</label>
                    <input type="date" id="checkout" name="checkout">
                </div>
                <div class="form-group">
                    <label for="adults">Adults</label>
                    <select id="adults" name="adults">
                        <option>02</option>
                        <option>03</option>
                        <option>04</option>
                        <option>05</option>
                        <option>06</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="children">Children</label>
                    <select id="children" name="children">
                        <option>01</option>
                        <option>02</option>
                        <option>03</option>
                        <option>04</option>
                        <option>05</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="book-btn">Search Rooms</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Rooms Section -->
<div class="h2">Our Rooms</div>
<section class="rooms" id="rooms">
    <div class="scroll-wrapper">
        <button class="scroll-btn left-btn"><i class="fas fa-chevron-left"></i></button>
        <div class="roomscroll">
            <?php 
            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
            ?>
            <div class="roomcard">
                <img src="../IMAGES/<?php echo $row['Image']; ?>" alt="<?php echo $row['HotelName']; ?>">
                <h3><?php echo $row['HotelName']; ?> - <?php echo $row['Room_type']; ?></h3>
                <p>📍 <?php echo $row['Location']; ?></p>
                <p>₹<?php echo $row['Price']; ?> / night</p>
                <small><?php echo $row['Description']; ?></small><br><br>
                <!-- Book Now button (passing RoomID) -->
                <a href="bookings.php?roomid=<?php echo $row['RoomID']; ?>">
                    <button>Book Now</button>
                </a>
            </div>
            <?php
                }
            } else {
                echo "<p>No rooms found.</p>";
            }
            ?>
        </div>
        <button class="scroll-btn right-btn"><i class="fas fa-chevron-right"></i></button>
    </div>
</section>
<div class="destination">
    <div class="trending">Trending Destinations</div>
    <p>Most popular choices for travellers from India</p>
    <div class="destination-wrapper">
        <div class="destination-card">
            <img src="../IMAGES/mumbai1.avif" alt="Mumbai">
            <div class="destination-name">Mumbai</div>
        </div> 
        <div class="destination-card">
            <img src="../IMAGES/delhi1.jpg" alt="Delhi"> 
            <div class="destination-name">Delhi</div>
        </div>
        <div class="destination-card">
            <img src="../IMAGES/varanasi.jpg" alt="Varanasi">
            <div class="destination-name">Varanasi</div>
        </div> 
    </div>
</div>

<p class="why">Why StayzeeHub.com ?</p>
<div class="reason">
    <div class="div1 box">
        <span>Book now, pay at the property.</span> FREE cancellation on most rooms
    </div>
    <div class="div2 box">
        <span>Trusted customer service you can rely on, 24/7</span><br>We're always here to help
    </div>
</div>


<!-- About Section -->
<section id="about">
  <div class="about-container">
    <h2>About Our Website</h2>
    <p>
      Welcome to <strong>StayzeeHub.com</strong>, your trusted platform for easy and reliable hotel bookings. 
      We aim to provide users with a smooth experience to search, compare, and reserve rooms effortlessly. 
      Our goal is to connect travelers with the best accommodations at affordable prices.
    </p>
    <p>
      Whether you're planning a vacation, business trip, or weekend getaway, StayzeeHub makes booking simple, 
      secure, and stress-free.
    </p>
  </div>
</section>


<!-- Footer Section -->
<footer>
  <div class="footer-container">
    <!-- Support -->
    <div class="footer-column">
      <h3>Support</h3>
      <ul>
        <li><a href="#">Help Center</a></li>
        <li><a href="#">Manage Bookings</a></li>
        <li><a href="#">Contact Us</a></li>
        <li><a href="#">FAQs</a></li>
      </ul>
    </div>

    <!-- Discover -->
    <div class="footer-column">
      <h3>Discover</h3>
      <ul>
        <li><a href="#">Top Destinations</a></li>
        <li><a href="#">Holiday Deals</a></li>
        <li><a href="#">Customer Reviews</a></li>
        <li><a href="#">Travel Articles</a></li>
      </ul>
    </div>

    <!-- Terms -->
    <div class="footer-column">
      <h3>Terms & Settings</h3>
      <ul>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Terms & Conditions</a></li>
        <li><a href="#">Accessibility</a></li>
        <li><a href="#">Grievance Redressal</a></li>
      </ul>
    </div>

    <!-- Partners -->
    <div class="footer-column">
      <h3>Partners</h3>
      <ul>
        <li><a href="#">Partner with Us</a></li>
        <li><a href="#">Affiliate Program</a></li>
        <li><a href="#">Hotel Owners</a></li>
        <li><a href="#">Business Solutions</a></li>
      </ul>
    </div>

    <!-- About -->
    <div class="footer-column">
      <h3>About Us</h3>
      <ul>
        <li><a href="#">About StayzeeHub</a></li>
        <li><a href="#">How We Work</a></li>
        <li><a href="#">Careers</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© 2025 StayzeeHub.com | All Rights Reserved</p>
  </div>
</footer>

<script>
const roomScroll = document.querySelector('.roomscroll');
const leftBtn = document.querySelector('.left-btn');
const rightBtn = document.querySelector('.right-btn');
const scrollAmount = 300;

leftBtn.addEventListener('click', () => {
    roomScroll.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
});

rightBtn.addEventListener('click', () => {
    roomScroll.scrollBy({ left: scrollAmount, behavior: 'smooth' });
});
</script>


</body>
</html>

</body>
</html>
