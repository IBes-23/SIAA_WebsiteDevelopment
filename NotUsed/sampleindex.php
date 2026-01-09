<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Precious Suites</title>
        <link rel="icon" type="images/x-icon" href="logo.png"> <!-- change the logo.png to file name -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"><!--change to font that will be used-->
        <link rel="shortcut icon" href="images/fav-icon.png"/>
        <script src="https://kit.fontawesome.com/c8e4d183c2.js" crossorigin="anonymous"></script>
        <!-- add or change the css name in accordance to css file name -->
        <style>
            <?php include "sampleindex.css" ?>
            
         </style>

    </head>
    
    <body>

      <!--header-->
        <header class="header">
         <div class="introduction">
            <h4>Precious Suites</h4>
         </div>
            <nav class="navbar">
               <a href="">Contact Us</a>
               <a href="" class="btn">Register</a>
               <a href="" class="btn">Login</a>
            </nav>
         </header>
         

         <img id="roompic" src="pictures/introductionimage.png">
        <h1>Discover Tuguegarao</h1><br>
        <h3>The Gateway to Northern Wonders</h3>

         <div id="intro"></div>
            <section class="headerSection"> 
                  <h1 class="hook1">Luxury, Comfort, and Affordability</h1>
                  <h3 class="hook2">Find Your Perfect Stay Today</h3>
                  <br>
                  <hr>
                  <br>
                  <p class="hook3"> <!-- change introduction -->
                  Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. <br>
                  Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure <br>
                  dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat <br>
                  non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                  </p>
                  
            </section>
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
            </p>
         </center>
         <div id="roomimages">
            <div class="card-container">
               <div class="card">
                  <img src ="imageshomepage/transient.png">
                  <div class="card-content">
                     <h3>Transient Rooms</h3>
                     <p>"Description"</p>
                     <a href="#" class="btn">Explore</a> <!-- this will lead to another webpage and show the specific details of the room -->
                  </div>
               </div>
            </div>

            <div class="card-container">
               <div class="card">
                  <img src ="room2.jpg">
                  <div class="card-content">
                     <h3>Airbnb</h3>
                     <p>"Description"</p>
                     <a href="#" class="btn">Explore</a> <!-- this will lead to another webpage and show the specific details of the room -->
                  </div>
               </div>
            </div>

            <div class="card-container">
               <div class="card">
                  <img src ="room1.jpg">
                  <div class="card-content">
                     <h3>Transient Rooms</h3>
                     <p>"Description"</p>
                     <a href="#" class="btn">Explore</a> <!-- this will lead to another webpage and show the specific details of the room -->
                  </div>
               </div>
            </div>

         </div>
         </section>
      </div>
         <!--end of rooms and suites-->
      



         <!--reviews-->
          <section id="testimonials">
        <!--heading--->
        <div class="testimonial-heading">
            <h1>Reviews</h1>
        </div>
        <!--testimonials-box-container------>
        <div class="testimonial-box-container">
            <!--BOX-1-------------->
            <div class="testimonial-box">
                <!--top------------------------->
                <div class="box-top">
                    <!--profile----->
                    <div class="profile">
                        <!--img---->
                        <div class="profile-img">
                            <img src="profilepictures/images.jpg" />
                        </div>
                        <!--name-and-username-->
                        <div class="name-user">
                            <strong>Hong Seunghan</strong>
                            <span>@hseunghan</span>
                        </div>
                    </div>
                    <div class="reviews">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <!--Comments---------------------------------------->
                <div class="client-comment">
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem, quaerat quis? Provident temporibus architecto asperiores nobis maiores nisi a. Quae doloribus ipsum aliquam tenetur voluptates incidunt blanditiis sed atque cumque.</p>
                </div>
            </div>
            <!--BOX-2-------------->
            <div class="testimonial-box">
                <!--top------------------------->
                <div class="box-top">
                    <!--profile----->
                    <div class="profile">
                        <!--img---->
                        <div class="profile-img">
                            <img src="profilepictures/images2.jpg" />
                        </div>
                        <!--name-and-username-->
                        <div class="name-user">
                            <strong>Kim Mingyu</strong>
                            <span>@min9yu_k</span>
                        </div>
                    </div>
                    <!--reviews------>
                    <div class="reviews">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i><!--Empty star-->
                    </div>
                </div>
                <!--Comments---------------------------------------->
                <div class="client-comment">
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem, quaerat quis? Provident temporibus architecto asperiores nobis maiores nisi a. Quae doloribus ipsum aliquam tenetur voluptates incidunt blanditiis sed atque cumque.</p>
                </div>
            </div>
            <!--BOX-3-------------->
            <div class="testimonial-box">
                <!--top------------------------->
                <div class="box-top">
                    <!--profile----->
                    <div class="profile">
                        <!--img---->
                        <div class="profile-img">
                            <img src="profilepictures/images3.jpg" />
                        </div>
                        <!--name-and-username-->
                        <div class="name-user">
                            <strong>Lalisa Manoban</strong>
                            <span>@lalalalisa_m</span>
                        </div>
                    </div>
                    <!--reviews------>
                    <div class="reviews">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i><!--Empty star-->
                    </div>
                </div>
                <!--Comments---------------------------------------->
                <div class="client-comment">
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem, quaerat quis? Provident temporibus architecto asperiores nobis maiores nisi a. Quae doloribus ipsum aliquam tenetur voluptates incidunt blanditiis sed atque cumque.</p>
                </div>
            </div>
            <!--BOX-4-------------->
            <div class="testimonial-box">
                <!--top------------------------->
                <div class="box-top">
                    <!--profile----->
                    <div class="profile">
                        <!--img---->
                        <div class="profile-img">
                            <img src="profilepictures/images4.jpg" />
                        </div>
                        <!--name-and-username-->
                        <div class="name-user">
                            <strong>Kim Jong-in</strong>
                            <span>@zkdlin</span>
                        </div>
                    </div>
                    <!--reviews------>
                    <div class="reviews">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i><!--Empty star-->
                    </div>
                </div>
                <!--Comments---------------------------------------->
                <div class="client-comment">
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem, quaerat quis? Provident temporibus architecto asperiores nobis maiores nisi a. Quae doloribus ipsum aliquam tenetur voluptates incidunt blanditiis sed atque cumque.</p>
                </div>
            </div>
        </div>
        <center>
            <div class="morereviews">
                <p><a class="btn" href="">More Reviews</a></p>
            </div>
            </center>
    </section>
         <!--end of reviews-->
         



         <!--map-->
         <div id="mapnavi">
            <section div id="sectionmap1">
              <div style="flex: 1;">
                 <h2 style="color: white; font-size: 45px;">Our Location</h2><br><br><br>
                <p div id="addmapnavi">
                  Bayanihall Confominium, Tuguegarao City, Philippines, 3500<br>
                </p>

                <p div id="p_mapnavi">
                  Facebook: <a href="https://web.facebook.com/profile.php?id=61560680863835&sk=about"> Precious Suites</a></a><br>
                  Mobile Number: 0966 760 7153<br>
                  Email: kmbrlydngcn1@gmail.com<br>
                  Fax: (123)-456-7890<br>

                </p>
              </div>

              <div>
               <section div id="iframesection">
               <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1900.9674336920523!2d121.72239579311196!3d17.65324361245115!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x338585f968dab729%3A0xf566463f5dab156e!2sLinao%20East%2C%20Tuguegarao%2C%20Cagayan!5e0!3m2!1sen!2sph!4v1729161077334!5m2!1sen!2sph" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                  width="500" height="390" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            </section>
          </div>
          <!--end of map-->

      <!-- footer -->
 
         <section class="footer">
      
            <div class="name">
               <h2>Precious Suites</h2>
            </div>

            <br>
            <br>
      
            <div class="box-container">
               <div class="box">
                  <h3>Contact Info</h3>
                     <a href="#"> <i class="fas fa-phone"></i>(+63)51-233-7051</a>
                     <a href="#"> <i class="fas fa-phone"></i>(+63)74-097-0034</a>
                     <a href="#"> <i class="fas fa-envelope"></i>(+63)89-890-6904</a>
                     <a href="#"> <i class="fas fa-map"></i>(+63)90-823-6543</a>
               </div>
               <div class="box">
                  <h3>Site Links</h3>
                    <a href=""><i class="fas fa-arrow-right"></i>Home</a>
                    <a href=""><i class="fas fa-arrow-right"></i>About Us</a>
                    <a href=""><i class="fas fa-arrow-right"></i>Rooms</a>
                    <a href=""><i class="fas fa-arrow-right"></i>Contact Us</a>
               </div>
            </div>
         </section>
      <!-- end -->
    </body>
</html>