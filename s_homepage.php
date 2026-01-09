<?php
session_start();

if (!empty($_SESSION["user_id"])) {
    $mysqli = require __DIR__ . "/database.php";
    $user_id = $_SESSION["user_id"];
    
    // Prepare and execute the SQL statement
    $sql = "SELECT * FROM login_tbl WHERE user_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $user_id); // Use $user_id here
    $stmt->execute();
    
    
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $sql2 = "SELECT fname, room_selected, reviews FROM pastbooking_tbl WHERE reviews IS NOT NULL"; 
    $stmt2 = $mysqli->prepare($sql2); 
    $stmt2->execute(); 
    $result2 = $stmt2->get_result();
    
    if (!$user) {
        // Redirect if user not found in database
        header("Location: login.php");
        exit;
    }

} else {
    header("Location: login.php");
    exit; 
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Precious Suites by Kim D.</title>
        <link rel="icon" type="images/x-icon" href="logo.png"> <!-- change the logo.png to file name -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"><!--change to font that will be used-->
        <link rel="shortcut icon" href="images/fav-icon.png"/>
        <script src="https://kit.fontawesome.com/c8e4d183c2.js" crossorigin="anonymous"></script>
        <style>
            <?php include "Session_CSS/homepage.css" ?>
            <?php include "navbar.css" ?>
            <?php include "Session_CSS/s_navbar.css" ?>
            <?php include "toggle_navbar.css" ?>
         </style>

    </head>
    
    <body>
      <!--header-->
        <header class="header">

         <div class="logointro">
            <img src="pictures/logo.png" alt="PreciousSuites Logo" width="55px">
         </div>
            <a href ="s_homepage.php" id="quote">Precious Suites</a>
            <nav class="navbar">
               <a href="s_homepage.php">Home</a>
               <a href="s_rooms.php">Rooms</a>
               <a href="s_booking.php">Booking</a>
               <a href="s_contactus.php">Contact Us</a>
               <a href="#" class="btn" onclick="toggleMenu()">Profile</a>

               <div class="sub-menu-wrap" id="subMenu">
                    <div class="sub-menu">
                        <div class="user-info">
                            <?php if (isset($user)): ?>
                                <center><h3>Hello! <?= htmlspecialchars($user["fname"]) ?></h3></center>
                            <?php endif; ?>
                        </div>
                        <hr>
                        <a href="profile.php" class="sub-menu-link">
                            <p>View Profile</p>
                            <span>></span>
                        </a>
                        <a href="reservation.php" class="sub-menu-link">
                            <p>Check Reservation</p>
                            <span>></span>
                        </a>
                        <a href="pendingrequest.php" class="sub-menu-link">
                            <p>Check Request</p>
                            <span>></span>
                        </a>
                        <a href="makereviews.php" class="sub-menu-link">
                            <p>Rate your stay</p>
                            <span>></span>
                        </a>
                        <a href="logout.php" class="sub-menu-link">
                            <p>Log Out</p>
                            <span>></span>
                        </a>
                    </div>
                </div>
            </nav>
         </header>

         

         <img id="roompic" src="pictures/introductionimage.png">
                  <h1 class="hook1">Cozy, Comfort, & Affordability</h1>
                  <h3 class="hook2">Find Your Perfect Stay Today</h3>
                  <br>
                  <span><hr></span>
                  <br>
                  <p class="hook3"> <!-- change introduction -->
                    Precious Suites by Kim D was born from a vision to provide affordable,<br>
                    fully equipped accommodations that cater to the needs of transient <br>
                    travelers, students, and workers. Recognizing the demand for budget-friendly<br>
                    and functional lodging in the province, Precious Suites was thoughtfully <br>
                    designed with studio-type rooms that include a bedroom, bathroom, and <br>
                    kitchen facilities. This all-in-one setup allows guests the flexibility <br>
                    to cook their own meals—an uncommon yet highly valued amenity for those <br>
                    seeking comfort and convenience during their stay.<br>
                    <br>
                    Located in Tuguegarao City, Precious Suites offers both nightly stays and <br>
                    competitive provincial rates, making it a practical choice for guests booking <br>
                    through Airbnb. Each location reflects our commitment to balancing <br>
                    affordability with functionality, ensuring a comfortable stay for anyone <br>
                    looking for a home away from home.<br>
                  </p>

         <!--end header-->

         <center>
         <!--rooms and suites-->
         <div class="rooms">
            <section class="roomsSections">
               <h1 class="hook4">Why choose Precious Suites?</h1>
               <br>
               <hr>
               <br>
               <p>Experience a stay like no other at Precious Suites, where comfort meets style in the heart of Tuguegarao.<br>
               Whether you're looking to unwind in a serene, homey atmosphere or explore vibrant local attractions just minutes away,<br>
               our space offers the perfect blend of relaxation and adventure. Imagine waking up to breathtaking views,<br>
               enjoying all the modern amenities, and feeling right at home with thoughtful touches designed to enhance your stay.<br>
               Your perfect getaway is just a booking away.<br>
               <br>
               <br>
            </p>
         </center>

         <div id="roomimages">
            <div class="card-container">
               <div class="card">
                  <img src ="imageshomepage/transient.jpg">
                  <div class="card-content">
                     <h3>Transient Rooms</h3>
                     <p>Precious Suite offers two budget-friendly Regular Rooms with electric fans and three air-conditioned Deluxe Rooms. All rooms feature a single bed, mini kitchen, private bathroom, Wi-Fi, and access to the on-site mini-mart.</p>
                     <a href="s_rooms.php" class="btn">Explore</a> <!-- this will lead to another webpage and show the specific details of the room -->
                  </div>
               </div>
            </div>

            <div class="card-container">
               <div class="card">
                  <img src ="imageshomepage/condo.png">
                  <div class="card-content">
                     <h3>Condominium</h3>
                     <p>Spacious room with a queen bed, full kitchen, air conditioning, and private bathroom, ideal for longer stays with Wi-Fi and mini-mart access.</p>
                     <a href="s_rooms.php" class="btn">Explore</a>
                  </div>
               </div>
            </div>

            <div class="card-container">
               <div class="card">
                  <img src ="imageshomepage/loyaltycard.png">
                  <div class="card-content">
                     <h3>Loyalty Cards</h3>
                     <p>Exclusively for registered users, this card rewards frequent guests with discounts and perks on future stays at Precious Suite, adding extra value and convenience to each visit.</p>
                     <a href="#" class="btn">Claim yours!</a> <!-- this will lead to another webpage and show the specific details of the room -->
                  </div>
               </div>
            </div>

         </div>
         </section>
      </div>
         <!--end of rooms and suites-->
      



    <!--reviews-->
    <section id="testimonials">
    <!-- Heading -->
    <div class="testimonial-heading">
        <h1>See some of the reviews</h1>
    </div>
    <div class="testimonial-box-container">
        <?php
        // Check if results exist and iterate through the rows
        if ($result2->num_rows > 0) {
            while ($row = $result2->fetch_assoc()) {
                ?>
                <div class="testimonial-box">
                    <div class="box-top">
                        <div class="profile">
                            <div class="name-user">
                                <strong><?php echo htmlspecialchars($row['fname']); ?></strong>
                                <span>Room Selected: <?php echo htmlspecialchars($row['room_selected']); ?></span>
                            </div>
                        </div>
                    </div>
                    <!-- Comments -->
                    <div class="client-comment">
                        <p><?php echo htmlspecialchars($row['reviews']); ?></p>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>No reviews available.</p>";
        }
        ?>
    </div>
</section>
         <!--end of reviews-->
         



         <!--map-->
         <div id="mapnavi">
            <section id="sectionmap1">
                <div style="flex: 1;">
                <h2 style="color: white; font-size: 45px;">Our Location</h2><br><br><br>
                <p id="addmapnavi">
                    Transient: LAVALAV Residences, Zone 6 Cusipag Street, Barangay Linao East, Tuguegarao City, Cagayan<br>
                    <br>
                    <br>
                    Condo: BAYANI HALL, 32 Lecaros Street, Tuguegarao City, Cagayan
                </p>

                <p id="p_mapnavi">
                    Facebook: <a href="https://web.facebook.com/profile.php?id=61560680863835&sk=about"> Precious Suites</a><br>
                    Mobile Number: 0966-760-7153<br>
                    Email: kmbrlydngcn1@gmail.com<br>
                    Fax: (123)-456-7890<br>
                </p>
                </div>

                <div id="mapContainer">
                <section id="iframesection">
                    <iframe height="450px" width="450px" src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3802.0050089413794!2d121.72392507463272!3d17.649921795190107!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMTfCsDM4JzU5LjciTiAxMjHCsDQzJzM1LjQiRQ!5e0!3m2!1sen!2sph!4v1731304831379!5m2!1sen!2sph" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </section>
                
                <section id="iframesection">
                    <iframe height="450px" width="450px" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d950.7178187099507!2d121.7234375!3d17.6088465!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33858509d9732a1b%3A0x9b58a6b4cd090dcf!2sBAYANI%20HALL%20LECAROS%20TUGUEGARAO!5e0!3m2!1sen!2sph!4v1731305328698!5m2!1sen!2sph" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </section>
                </div>
            </section>
            </div>
          <!--end of map-->

      <!-- footer -->
 
         <section class="footer">
      
            <div class="name">
               <h2>Precious Suites</h2>
            </div>
      
            <div class="box-container">
               <div class="box">
                  <h3>Contact Info</h3>
                     <a href="#"> <i class="fas fa-phone"></i>(+63)966-760-7153</a>
                     <a href="#"> <i class="fas fa-phone"></i>kmbrlydngcn1@gmail.com</a>
                     <a href="https://web.facebook.com/profile.php?id=61560680863835&sk=about"> <i class="fas fa-phone"></i>Precious Suites</a>
               </div>
               <div class="box">
                  <h3>Site Links</h3>
                    <a href="s_homepage.php"><i class="fas fa-arrow-right"></i>Home</a>
                    <a href="s_rooms.php"><i class="fas fa-arrow-right"></i>Rooms</a>
                    <a href="s_booking.php"><i class="fas fa-arrow-right"></i>Booking</a>
                    <a href="s_contactus.php"><i class="fas fa-arrow-right"></i>Contact Us</a>
               </div>
            </div>
         </section>
         <script src="s_navbar.js"></script>
    </body>
</html>