<?php
session_start();

if (isset($_SESSION["user_id"])) {
    $mysqli = require __DIR__ . "/database.php";
    
    // Fetch user details
    $sql = "SELECT * FROM login_tbl WHERE user_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $_SESSION["user_id"]);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Fetch rooms including room images
    $sql_rooms = "SELECT * FROM rooms_tbl";
    $result_rooms = $mysqli->query($sql_rooms);
    $rooms = $result_rooms->fetch_all(MYSQLI_ASSOC);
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
        <link rel="icon" type="images/x-icon" href="logo.png">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="shortcut icon" href="images/fav-icon.png"/>
        <script src="https://kit.fontawesome.com/c8e4d183c2.js" crossorigin="anonymous"></script>
        <style>
            <?php include "navbar.css" ?>
            <?php include "Session_CSS/s_navbar.css" ?>
            <?php include "Gallery2.css" ?>
            <?php include "toggle_navbar.css" ?>
        </style>
    </head>
    
    <body>
        <header class="header">
            <div class="logointro">
                <img src="pictures/logo.png" alt="PreciousSuites Logo" width="55px">
            </div>
            <a href="index.php" id="quote">Precious Suites</a>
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

        <div id = "lab1">
        <label id = "roomlab">Condo Suite Rooms</label>
    </div>

    <div id = "lab2">
        <label id = "roomlab">Transient Rooms</label>
    </div>

    <div id = "lab3">
        <label id = "roomlab">Transient House</label>
    </div>

    <div id = "feat">
       <label id = "featlab">Condo Suite Features</label>
        <dl>
        <br>
        <dt id = "featlab">Ameneties</dt>
        <dd>-A Twin sized Bed</dd>
        <dd>-A small kitchen</dd>
        <dd>-A small bathroom</dd>
        <dd>-A Living Area</dd>
        <br>
         <dt id = "featlab">Rates</dt>
         <dd>-Bedroom Condo 1-3 pax(1,500/night)</dd>
        </dl>
    </div>

    <div id = "feat2">
       <label id = "featlab">Transient Suite Features</label>
        <dl>
        <br>
        <dt id = "featlab">Ameneties</dt>
        <dd>-A Twin sized Bed</dd>
        <dd>-A small kitchen</dd>
        <dd>-A small bathroom</dd>
        <dd>-An Air conditioner</dd>
        <br>
         <dt id = "featlab">Rates</dt>
         <dd>-Bedroom With Aircon(1,200/night)</dd>
         <dd>-Bedroom With E-fan(800/night)</dd>
        </dl>
    </div>

    <div id = "feat3">
       <label id = "featlab">Transient House Features</label>
        <dl>
        <br>
        <dt id = "featlab">Ameneties</dt>
        <dd>-3 Bed Rooms</dd>
        <dd>-A small kitchen</dd>
        <dd>-A small bathroom</dd>
        <dd>-A small Living area</dd>
        <dd>-A Dining area</dd>
        <dd>-A Patio</dd>
        <dd>-A Bonfire Area</dd>
        <br>
         <dt id = "featlab">Rates</dt>
         <dd>-Maximum 10 pax(4000/night)</dd>
        </dl>
    </div>

    <div class="wrapper">
        <div class="container">
            <input type="radio" name="slide" id="c1" checked>
            <label for="c1" class="card">
                <div class="row">
                    <div class="icon">1</div>
                    <div class="description">
                        <h4>Bed</h4>
                        <p>A twin size bed to make your stay relaxing and free</p>
                    </div>
                </div>
            </label>

            <input type="radio" name="slide" id="c2">
            <label for="c2" class="card">
                <div class="row">
                    <div class="icon">2</div>
                    <div class="description">
                        <h4>Living Area</h4>
                        <p>A spacious area for you to debrief</p>
                    </div>
                </div>
            </label>

            <input type="radio" name="slide" id="c3">
            <label for="c3" class="card">
                <div class="row">
                    <div class="icon">3</div>
                    <div class="description">
                        <h4>Kitchen</h4>
                        <p>A small kitchen to cook yourself a good meal</p>
                    </div>
                </div>
            </label>

            <input type="radio" name="slide" id="c4">
            <label for="c4" class="card">
                <div class="row">
                    <div class="icon">4</div>
                    <div class="description">
                        <h4>Hallway</h4>
                        <p>A hallway to greet you upon arrival</p>
                    </div>
                </div>
            </label>
    </div>


    <div class="container2">
        <input type="radio" name="slide" id="c5">
        <label for="c5" class="card">
            <div class="row">
                <div class="icon">1</div>
                <div class="description">
                    <h4>Sink</h4>
                    <p>A sink to wash all your items</p>
                </div>
            </div>
        </label>

        <input type="radio" name="slide" id="c6">
        <label for="c6" class="card">
            <div class="row">
                <div class="icon">2</div>
                <div class="description">
                    <h4>Twin Bed</h4>
                    <p>A twin size bed to make your stay relaxing and free</p>
                </div>
            </div>
        </label>

        <input type="radio" name="slide" id="c7">
        <label for="c7" class="card">
            <div class="row">
                <div class="icon">3</div>
                <div class="description">
                    <h4>Dining Area</h4>
                    <p>A small area to enjoy your meal</p>
                </div>
            </div>
        </label>

        <input type="radio" name="slide" id="c8">
        <label for="c8" class="card">
            <div class="row">
                <div class="icon">4</div>
                <div class="description">
                    <h4>Hallway</h4>
                    <p>A hallway to greet you upon arrival</p>
                </div>
            </div>
        </label>
    </div>

    <div class="container3">
        <input type="radio" name="slide" id="c11">
        <label for="c11" class="card">
            <div class="row">
                <div class="icon">1</div>
                <div class="description">
                    <h4>Bedroom</h4>
                    <p>A spacious room for resting</p>
                </div>
            </div>
        </label>

        <input type="radio" name="slide" id="c12">
        <label for="c12" class="card">
            <div class="row">
                <div class="icon">2</div>
                <div class="description">
                    <h4>Dining Area</h4>
                    <p>Enjoy your meal on our dining area</p>
                </div>
            </div>
        </label>

        <input type="radio" name="slide" id="c13">
        <label for="c13" class="card">
            <div class="row">
                <div class="icon">3</div>
                <div class="description">
                    <h4>Kitchen Area</h4>
                    <p>A small area to cook your meal</p>
                </div>
            </div>
        </label>

        <input type="radio" name="slide" id="c14">
        <label for="c14" class="card">
            <div class="row">
                <div class="icon">4</div>
                <div class="description">
                    <h4>Living Area</h4>
                    <p>Debrief here after a long day</p>
                </div>
            </div>
        </label>

        <input type="radio" name="slide" id="c15">
        <label for="c15" class="card">
            <div class="row">
                <div class="icon">5</div>
                <div class="description">
                    <h4>patio Area</h4>
                    <p>Enjoy and relax here</p>
                </div>
            </div>
        </label>

        <input type="radio" name="slide" id="c16">
        <label for="c16" class="card">
            <div class="row">
                <div class="icon">6</div>
                <div class="description">
                    <h4>Bonfire Area</h4>
                    <p>Coverse in deep stories here</p>
                </div>
            </div>
        </label>

        <input type="radio" name="slide" id="c18">
        <label for="c18" class="card">
            <div class="row">
                <div class="icon">7</div>
                <div class="description">
                    <h4>Bathroom Area</h4>
                    <p>wash away your tiredness here</p>
                </div>
            </div>
        </label>


    </div>

    </div>
        
        <script src="s_navbar.js"></script>
    </body>
</html>