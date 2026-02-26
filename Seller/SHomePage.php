<!--<?php include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>HomePage</title>
</head>

<body>
<h1 align="center">WELCOME!</h1>
<p align="center">
<a  href="SellerProfile.php">My_Seller_Profile</a> </br>
<a  href="SEditProfile.php">Edit_My_Profile</a> </br>
<a  href="SChangePassword.php">Change_Password</a> </br>
<a  href="Product.php">Add_products</a> </br>
<a  href="ViewBooking.php">ViewBookings</a> </br>
</p>
 </body>
</html>-->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Title -->
    <title>Oasis-Online Botanical Garden</title>

    
    <!-- Favicon -->
    <link rel="icon" href="../Assets/Templates/Main/img/core-img/favicon.ico">

    <!-- Core Stylesheet -->
    <link rel="stylesheet" href="../Assets/Templates/Main/style.css">

</head>

<body>
    <!-- Preloader -->
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="preloader-circle"></div>
        <div class="preloader-img">
           <img src="../Assets/Templates/Main/img/core-img/leaf.png" alt="">
        </div>
    </div>

    <!-- ##### Header Area Start ##### -->
    <header class="header-area">

        <!-- ***** Top Header Area ***** -->
        <div class="top-header-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="top-header-content d-flex align-items-center justify-content-between">
                            <!-- Top Header Content -->
                            <div class="top-header-meta">
                                <a href="#" data-toggle="tooltip" data-placement="bottom" title="infodeercreative@gmail.com"><i class="fa fa-envelope-o" aria-hidden="true"></i> <span>Email: oasisbotgarden@gmail.com</span></a>
                                <a href="#" data-toggle="tooltip" data-placement="bottom" title="+1 234 122 122"><i class="fa fa-phone" aria-hidden="true"></i> <span>Call Us:+91 7755990012</span></a>
                            </div>

                            <!-- Top Header Content -->
                            <div class="top-header-meta d-flex">
                               <!-- Language Dropdown -->
                                <div class="language-dropdown">
                                    <div class="dropdown">
                                       <!-- <button class="btn btn-secondary dropdown-toggle mr-30" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Language</button> -->
                                        <!-- <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="#">USA</a>
                                            <a class="dropdown-item" href="#">UK</a>
                                            <a class="dropdown-item" href="#">Bangla</a>
                                            <a class="dropdown-item" href="#">Hindi</a>
                                            <a class="dropdown-item" href="#">Spanish</a>
                                            <a class="dropdown-item" href="#">Latin</a> >
                                        </div> -->
                                    </div>
                                </div>
                                <!-- Login -->
                                <div class="login">
                                    <a href="../User/Logout.php"><i class="fa fa-user" aria-hidden="true"></i> <span>Logout</span></a>
                                </div>
                                <!-- Cart -->
                               <!-- <div class="cart"> -->
                                  <!--  <a href="#"><i class="fa fa-shopping-cart" aria-hidden="true"></i> <span>Cart <span class="cart-quantity">(1)</span></span></a> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ***** Navbar Area ***** -->
        <div class="alazea-main-menu">
            <div class="classy-nav-container breakpoint-off">
                <div class="container">
                    <!-- Menu -->
                    <nav class="classy-navbar justify-content-between" id="alazeaNav">

                        <!-- Nav Brand -->
                        <a href="SHomePage.php" class="nav-brand"><img src="../Assets/Templates/Main/img/core-img/oasis.png" alt=""></a> 

                        <!-- Navbar Toggler -->
                        <div class="classy-navbar-toggler">
                            <span class="navbarToggler"><span></span><span></span><span></span></span>
                        </div>

                        <!-- Menu -->
                        <div class="classy-menu">

                            <!-- Close Button -->
                            <div class="classycloseIcon">
                                <div class="cross-wrap"><span class="top"></span><span class="bottom"></span></div>
                            </div>

                            <!-- Navbar Start -->
                            <div class="classynav">
                                <ul>
                                    <li><a href="SHomePage.php">Home</a></li>
                                    <li><a href="SellerProfile.php">MyProfile</a></li>
                                    <li><a href="Product.php">MyProducts</a>
                                        <ul class="dropdown">
                                           <li><a href="Product.php">AddProducts</a></li>
                                            <li><a href="Product.php#product">ProductList</a></li>
                                            
                                           
                                          </ul>
                                            </li>
                                             <li><a href="ViewBooking.php">MyBookings</a></li>
                                              
                                    <li><a href="#aid">About</a>
                                    <ul class="dropdown">
                                                  <li><a href="#ssid">About Us</a></li>
                                                      <li><a href="#ppid">OurServices</a></li>
                                                      <li><a href="mailto:oasisbotgarden@gmail.com?subject=Complaint&body=Write your complaint here">Complaints</a></li>
                                                     </ul></li> </ul>
                                           <!-- <li><a href="shop.html">Shop</a>-->
                                               <!-- <ul class="dropdown">-->
                                                  <!--  <li><a href="shop.html">Shop</a></li>
                                                    <li><a href="shop-details.html">Shop Details</a></li>
                                                    <li><a href="cart.html">Shopping Cart</a></li>
                                                    <li><a href="checkout.html">Checkout</a></li> 
                                                </ul>
                                            </li> -->                       
                                      <!--   <li><a href="Guest/Login.php">Login</a></li>--></ul>
                                              <!--  <ul class="dropdown">
                                                    <li><a href="portfolio.html">Portfolio</a></li>
                                                    <li><a href="single-portfolio.html">Portfolio Details</a></li>
                                                </ul> 
                                            </li>-->
                                           <!-- <li><a href="blog.html">Blog</a>
                                                <ul class="dropdown">
                                                    <li><a href="blog.html">Blog</a></li>
                                                    <li><a href="single-post.html">Blog Details</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="contact.html">Contact</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="shop.html">Shop</a></li>
                                    <li><a href="portfolio.html">Portfolio</a></li>
                                    <li><a href="contact.html">Contact</a></li>
                                </ul> -->

                                <!-- Search Icon -->
                               <!-- <div id="searchIcon">
                                    <i class="fa fa-search" aria-hidden="true"></i>-->
                                </div> 

                            </div>
                            <!-- Navbar End -->
                        </div>
                    </nav>

                    <!-- Search Form -->
                 <!--   <div class="search-form">
                        <form action="#" method="get">
                            <input type="search" name="search" id="search" placeholder="Type keywords &amp; press enter...">
                            <button type="submit" class="d-none"></button>-->
                        </form>
                        <!-- Close Icon -->
                        <!-- <div class="closeIcon"><i class="fa fa-times" aria-hidden="true"></i></div> -->
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- ##### Header Area End ##### -->

    <!-- ##### Hero Area Start ##### -->
    <section class="hero-area">
        <div class="hero-post-slides owl-carousel">

            <!-- Single Hero Post -->
            <div class="single-hero-post bg-overlay">
                <!-- Post Image -->
                <div class="slide-img bg-img" style="background-image: url(../Assets/Templates/Main/img/bg-img/1.jpg);"></div>
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-12">
                            <!-- Post Content -->
                            <div class="hero-slides-content text-center">
                                <h2>Plants exist in the weather and light rays that surround them</h2>
                                <p>Where Every Leaf Tells a Story</p>
                                <div class="welcome-btn-group">
                                    <a href="Product.php" class="btn alazea-btn mr-30">ADD</a>
                                    <a href="ViewBooking.php" class="btn alazea-btn active">ORDERS</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Single Hero Post -->
            <div class="single-hero-post bg-overlay">
                <!-- Post Image -->
                <div class="slide-img bg-img" style="background-image: url(../Assets/Templates/Main/img/bg-img/2.jpg);"></div>
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-12">
                            <!-- Post Content -->
                            <div class="hero-slides-content text-center">
                                <h2>Green thrives in the embrace of weather and light</h2>
                                <p>Search,Shop,Share</p>
                                <div class="welcome-btn-group">
                                    <a href="Product.php" class="btn alazea-btn mr-30">ADD</a>
                                    <a href="ViewBooking.php" class="btn alazea-btn active">ORDERS</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- ##### Hero Area End ##### -->

    <!-- ##### Portfolio Area Start ##### -->
    
    <!-- ##### Portfolio Area End ##### -->

    <!-- ##### Service Area Start ##### -->
    <section class="our-services-area bg-gray section-padding-100-0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Section Heading -->
                    <div class="section-heading text-center">
                        <h2 id="ssid">OUR SERVICES</h2>
                        <p>We provide the perfect service for you.</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-between">
                <div class="col-12 col-lg-5">
                    <div class="alazea-service-area mb-100">

                        <!-- Single Service Area -->
                        <div class="single-service-area d-flex align-items-center wow fadeInUp" data-wow-delay="100ms">
                            <!-- Icon -->
                            <div class="service-icon mr-30">
                                <img src="../Assets/Templates/Main/img/core-img/s1.png" alt="">
                            </div>
                            <!-- Content -->
                            <div class="service-content">
                                <h5>Plants Shopping</h5>
                                <p>A wide variety of plants to browse and purchase</p>
                            </div>
                        </div>

                        <!-- Single Service Area -->
                        <div class="single-service-area d-flex align-items-center wow fadeInUp" data-wow-delay="300ms">
                            <!-- Icon -->
                            <div class="service-icon mr-30">
                                <img src="../Assets/Templates/Main/img/core-img/s2.png" alt="">
                            </div>
                            <!-- Content -->
                            <div class="service-content">
                               <h5>Gardening tools &amp; Manure</h5>
                                <p>Provides tools and fertilizers</p> 
                            </div>
                        </div>

                        <!-- Single Service Area -->
                        <div class="single-service-area d-flex align-items-center wow fadeInUp" data-wow-delay="500ms">
                            <!-- Icon -->
                            <div class="service-icon mr-30">
                                <img src="../Assets/Templates/Main/img/core-img/s3.png" alt="">
                            </div>
                            <!-- Content -->
                            <div class="service-content">
                               <h5>Plant Blogging</h5>
                                <p>Post about your plants and techniques</p>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <!-- <div class="alazea-video-area bg-overlay mb-100"> -->
                        <img src="../Assets/Templates/Main/img/bg-img/23.jpg" alt="">
                        <!-- <a href="http://www.youtube.com/watch?v=7HKoqNJtMTQ" class="video-icon"> -->
                            <!-- <i class="fa fa-play" aria-hidden="true"></i> -->
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Service Area End ##### -->

    <!--##### About Area Start ##### -->
   <section class="about-us-area section-padding-100-0">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-12 col-lg-5">
                    <!-- Section Heading -->
                    <div class="section-heading">
                        <h2 id="ppid">ABOUT US</h2>
                        <p>We are leading in the plants service fields.</p>
                    </div>
                  <!--  <p>Quisque orci quam, vulputate non commodo finibus, molestie ac ante. Duis in sceleri quesem. Nulla sit amet varius nunc. Maecenas dui, tempeu ullam corper in.</p>-->

                    <!-- Progress Bar Content Area -->
                    <div class="alazea-progress-bar mb-50">
                        <!-- Single Progress Bar -->
                        <div class="single_progress_bar">
                            <p>Welcome to Botanical Garden – Your Online Oasis of Green🌿
</p>
                            <p>Step into a world where nature and community grow together. At Botanical Garden, we don’t just sell plants – we provide everything you need to create and care for your green space. From air-purifying indoor plants, flowering favorites, fruit saplings, and rare collectibles to nutrient-rich manure and essential gardening tools, we’ve got it all under one roof.</p>
</br>
<p>Share your experiences, tips, and opinions with fellow plant lovers in our interactive community – because gardening is better when we grow together.</p>
</br><p>
Whether you’re a first-time gardener or a seasoned green thumb, Botanical Garden is here to help your home, balcony, or garden bloom beautifully. Shop with us today and nurture life, one plant at a time. </p> </div>
                        </div>
                    </div>
                


                <div class="col-12 col-lg-6">
                    <div class="alazea-benefits-area">
                        <div class="row">
                            <!-- Single Benefits Area -->
                            <div class="col-12 col-sm-6">
                                <div class="single-benefits-area">
                                    <img src="../Assets/Templates/Main/img/core-img/b1.png" alt="">
                                    <h5>Quality Products</h5>
                                    <p>We provide quality products across Kerala.</p>
                                </div>
                            </div>

                            <!-- Single Benefits Area -->
                            <div class="col-12 col-sm-6">
                                <div class="single-benefits-area">
                                    <img src="../Assets/Templates/Main/img/core-img/b2.png" alt="">
                                    <h5>Perfect Service</h5>
                                    <p>Fast and efficient delivery.</p>
                                </div>
                            </div>

                            <!-- Single Benefits Area -->
                            <div class="col-12 col-sm-6">
                                <div class="single-benefits-area">
                                    <img src="../Assets/Templates/Main/img/core-img/b3.png" alt="">
                                    <h5>Trusted Sources</h5>
                                    <p>We provide tools from top quality suppliers.</p>
                                </div>
                            </div>

                            <!-- Single Benefits Area -->
                            <div class="col-12 col-sm-6">
                                <div class="single-benefits-area">
                                    <img src="../Assets/Templates/Main/img/core-img/b4.png" alt="">
                                    <h5>Environmentally friendly</h5>
                                    <p>Enviourment friendly fertilizer options.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                   </div>
                    <h2>CONTACT VIA EMAIL OR PHONE FOR INQUIRIES.</h2>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="border-line"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### About Area End ##### --> 


    <!-- ##### Footer Area Start ##### -->
    <footer class="footer-area bg-img" style="background-image: url(../Assets/Templates/Main/img/bg-img/3.jpg);">
        <!-- Main Footer Area -->
        <div class="main-footer-area">
            <div class="container">
                <div class="row">

                    <!-- Single Footer Widget -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="single-footer-widget">
                            <div class="footer-logo mb-30">
                              <a href="SHomePage.php"><img src="../Assets/Templates/Main/img/core-img/oasis.png" alt=""></a>
                            </div>
                            <p>Kerala's Online Plant Seller</p>
                            <div class="social-info">
                                <a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                               <a href="#"><i class="fa fa-google-plus" aria-hidden="true"></i></a>
                                <a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                                
                            </div>
                        </div>
                    </div>

                    <!-- Single Footer Widget -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="single-footer-widget">
                            <div class="widget-title">
                               
                            </div>
                           
                            
                        </div>
                    </div>

                    <!-- Single Footer Widget -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="single-footer-widget">
                            <div class="widget-title">
                                
                            </div>

                            <!-- Single Best Seller Products -->
                           

                            <!-- Single Best Seller Products -->
                            
                               
                        </div>
                    </div>

                    <!-- Single Footer Widget -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="single-footer-widget">
                            <div class="widget-title">
                                <h5>CONTACT</h5>
                            </div>

                            <div class="contact-information">
                                <p><span>Address:</span> Allapra,Ernakulam</p>
                                <p><span>Phone:</span> +91 7755990012</p>
                                <p><span>Email:</span> oasisbotgarden@gmail.com</p>
                               <!-- <p><span>Open hours:</span> Mon - Sun: 8 AM to 9 PM</p>
                                <p><span>Happy hours:</span> Sat: 2 PM to 4 PM</p>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom Area -->
        <div class="footer-bottom-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="border-line"></div>
                    </div>
                    <!-- Copywrite Text -->
                    <div class="col-12 col-md-6">
                        <div class="copywrite-text">
                            <p>&copy; <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
</p>
                        </div>
                    </div>
                    <!-- Footer Nav -->
                    <div class="col-12 col-md-6">
                        <div class="footer-nav">
                            <nav>
                                <ul>
                                    <li><a href="Index.php">Home</a></li>
                                    <li><a href="#ppid">About</a></li>
                                    <li><a href="#ssid">OurServices</a></li>
                                    
                                   
                                    
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- ##### Footer Area End ##### -->

    <!-- ##### All Javascript Files ##### -->
    <!-- jQuery-2.2.4 js -->
    <script src="../Assets/Templates/Main/js/jquery/jquery-2.2.4.min.js"></script>
    <!-- Popper js -->
    <script src="../Assets/Templates/Main/js/bootstrap/popper.min.js"></script>
    <!-- Bootstrap js -->
    <script src="../Assets/Templates/Main/js/bootstrap/bootstrap.min.js"></script>
    <!-- All Plugins js -->
    <script src="../Assets/Templates/Main/js/plugins/plugins.js"></script>
    <!-- Active js -->
    <script src="../Assets/Templates/Main/js/active.js"></script>
</body>

</html>