<!-- <?php
include("../../Assets/Connection/Connection.php");
include("SessionValidator.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>HomePage</title>
</head>

<body><form action="" method="post">
<h1 align="center">WELCOME!</h1>
<h2 align="center"></h2>
<p align="center">
<a  href="MyProfile.php">My_Profile</a> </br>
<a  href="EditProfile.php">Edit_Profile</a> </br>
<a  href="ChangePassword.php">Change_Password</a> </br>
<a  href="Postcomplaint.php">Post_Complaint</a> </br>
<a  href="Feedback.php">Post_Feedback</a> </br>
<a  href="Viewproducts.php">View_Products</a>
</br>
<a  href="Mycart.php">MyCart</a> </br>
<a href="MyBooking.php">My Booking List</a></br>
<a  href="UInformation.php">Add info</a> 
</p></form>
</body>
</html> -->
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
                                <a href="#" data-toggle="tooltip" data-placement="bottom" title="infodeercreative@gmail.com"><i class="fa fa-envelope-o" aria-hidden="true"></i> <span>Email: botanicalgarden@gmail.com</span></a>
                                <a href="#" data-toggle="tooltip" data-placement="bottom" title="+1 234 122 122"><i class="fa fa-phone" aria-hidden="true"></i> <span>Call Us:+91 7755990011</span></a>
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
                                    <a href="Logout.php"><i class="fa fa-user" aria-hidden="true"></i> <span>Logout</span></a>
                                </div>
                                <!-- Cart -->
                                <div class="cart">
                                    <a href="Mycart.php"><i class="fa fa-shopping-cart" aria-hidden="true"></i> <span>Cart<span class="cart-quantity"></span></span></a>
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
                       <a href="HomePage.php" class="nav-brand"><img src="../Assets/Templates/Main/img/core-img/oasis.png" alt=""></a>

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
                                    <li><a href="HomePage.php">Home</a></li>
                                    <li><a href="MyProfile.php">MyProfile</a></li>
                                    <li><a href="Viewinfo.php">Blog</a>
                                        <ul class="dropdown">
                                           <li><a href="UInformation.php">ShareYourMind</a></li>
                                            <li><a href="UInformation.php">YourShares</a></li>
                                           <li><a href="Viewinfo.php">ViewBlogs</a></li>
                                          </ul>
                                            </li>
                                          <li><a href="SearchProducts.php">Products</a>
                                                <ul class="dropdown">
                                                    <li><a href="SearchProducts.php">Products</a></li>
                                                    <li><a href="Mycart.php">MyCart</a></li>
                                                    <li><a href="MyBooking.php">MyBookingList</a></li>
                                                </ul> 
                                         <li><a href="Postcomplaint.php">Complaints</a></li>
                                    <li><a href="#aid">About</a>
                                    <ul class="dropdown">
                                                  <li><a href="#aid">About Us</a></li>
                                                      <li><a href="#oid">OurServices</a></li>
                                                     <li><a href="Feedback.php">AppFeedback</a></li></ul></li>
</ul>
                                    
                                </ul>

                                <!-- Search Icon -->
                                <div id="searchIcon">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                </div>

                            </div>
                            <!-- Navbar End -->
                        </div>
                    </nav>

                    <!-- Search Form -->
                    <div class="search-form">
                        <form action="SearchProducts.php" method="get">
                            <ul class="dropdown">
                                                    <li><a href="ViewInfo.php">SearchBlogs</a></li>
                                                    <li><a href="SearchProducts.php">SearchProducts</a></li>
                            
                        </form>
                        <!-- Close Icon -->
                        <div class="closeIcon"><i class="fa fa-times" aria-hidden="true"></i></div>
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
                                    <a href="SearchProducts.php" class="btn alazea-btn mr-30">SHOP</a>
                                    <a href="ViewInfo.php" class="btn alazea-btn active">SHARE</a>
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
                                    <a href="SearchProducts.php" class="btn alazea-btn mr-30">SHOP</a>
                                    <a href="ViewInfo.php" class="btn alazea-btn active">SHARE</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- ##### Hero Area End ##### -->

    <!-- ##### Service Area Start ##### -->
    <section class="our-services-area bg-gray section-padding-100-0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Section Heading -->
                    <div class="section-heading text-center">
                        <h2 id=oid>OUR SERVICES</h2>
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
                    <!-- </div> -->
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Service Area End ##### -->

    <!-- ##### About Area Start ##### -->
    <section class="about-us-area section-padding-100-0">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-12 col-lg-5">
                    <!-- Section Heading -->
                    <div class="section-heading">
                        <h2 id=aid>ABOUT US</h2>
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

    <!-- ##### Portfolio Area Start ##### -->
    <section class="alazea-portfolio-area section-padding-100-0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Section Heading -->
                    <div class="section-heading text-center">
                        <h2>OUR PRODUCTS</h2>
                        <p>We devote all of our experience and efforts better service</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="alazea-portfolio-filter">
                        <div class="portfolio-filter">
                            <button class="btn active" data-filter="*">All</button>
                            <button class="btn" data-filter=".design">Exotic Flowers</button>
                            <button class="btn" data-filter=".garden">Trees</button>
                            <button class="btn" data-filter=".home-design">Indoor Plants</button>
                            <button class="btn" data-filter=".office-design">Tools</button>
                        </div>
                    </div>
                </div>
            </div> -->

            <div class="row alazea-portfolio">

                <!-- Single Portfolio Area -->
                <div class="col-12 col-sm-6 col-lg-3 single_portfolio_item design home-design wow fadeInUp" data-wow-delay="100ms">
    <div class="portfolio-thumbnail bg-img" style="background-image: url(../Assets/Templates/Main/img/bg-img/16.jpg);"></div>
    <div class="portfolio-hover-overlay">
        <!-- Removed class 'portfolio-img' to avoid lightbox -->
        <a href="SearchProducts.php" 
           class="d-flex align-items-center justify-content-center" 
           title="Go to Search">
            <div class="port-hover-text">
                <h3>Oasis</h3>
                <h5>Your Online Botanical Garden</h5>
            </div>
        </a>
    </div>
</div>


                <!-- Single Portfolio Area -->
                <div class="col-12 col-sm-6 col-lg-3 single_portfolio_item garden wow fadeInUp" data-wow-delay="200ms">
                    <!-- Portfolio Thumbnail -->
                    <div class="portfolio-thumbnail bg-img" style="background-image: url(../Assets/Templates/Main/img/bg-img/17.jpg);"></div>
                    <!-- Portfolio Hover Text -->
                    <div class="portfolio-hover-overlay">
                        <a href="img/bg-img/17.jpg" class="portfolio-img d-flex align-items-center justify-content-center" title="Portfolio 2">
                            <div class="port-hover-text">
                                <h3>Oasis</h3>
                                <h5>Your Online Botanical Garden</h5>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Single Portfolio Area -->
                <div class="col-12 col-sm-6 col-lg-3 single_portfolio_item garden design wow fadeInUp" data-wow-delay="300ms">
                    <!-- Portfolio Thumbnail -->
                    <div class="portfolio-thumbnail bg-img" style="background-image: url(../Assets/Templates/Main/img/bg-img/18.jpg);"></div>
                    <!-- Portfolio Hover Text -->
                    <div class="portfolio-hover-overlay">
                        <a href="img/bg-img/18.jpg" class="portfolio-img d-flex align-items-center justify-content-center" title="Portfolio 3">
                            <div class="port-hover-text">
                                <h3>Oasis</h3>
                                <h5>Your Online Botanical Garden</h5>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Single Portfolio Area -->
                <div class="col-12 col-sm-6 col-lg-3 single_portfolio_item garden office-design wow fadeInUp" data-wow-delay="400ms">
                    <!-- Portfolio Thumbnail -->
                    <div class="portfolio-thumbnail bg-img" style="background-image: url(../Assets/Templates/Main/img/bg-img/19.jpg);"></div>
                    <!-- Portfolio Hover Text -->
                    <div class="portfolio-hover-overlay">
                        <a href="img/bg-img/19.jpg" class="portfolio-img d-flex align-items-center justify-content-center" title="Portfolio 4">
                            <div class="port-hover-text">
                                <h3>Oasis</h3>
                                <h5>Your Online Botanical Garden</h5>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Single Portfolio Area -->
                <div class="col-12 col-sm-6 col-lg-3 single_portfolio_item design office-design wow fadeInUp" data-wow-delay="100ms">
                    <!-- Portfolio Thumbnail -->
                    <div class="portfolio-thumbnail bg-img" style="background-image: url(../Assets/Templates/Main/img/bg-img/20.jpg);"></div>
                    <!-- Portfolio Hover Text -->
                    <div class="portfolio-hover-overlay">
                        <a href="img/bg-img/20.jpg" class="portfolio-img d-flex align-items-center justify-content-center" title="Portfolio 5">
                            <div class="port-hover-text">
                                <h3>Oasis</h3>
                                <h5>Your Online Botanical Garden</h5>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Single Portfolio Area -->
                <div class="col-12 col-sm-6 col-lg-3 single_portfolio_item garden wow fadeInUp" data-wow-delay="200ms">
                    <!-- Portfolio Thumbnail -->
                    <div class="portfolio-thumbnail bg-img" style="background-image: url(../Assets/Templates/Main/img/bg-img/21.jpg);"></div>
                    <!-- Portfolio Hover Text -->
                    <div class="portfolio-hover-overlay">
                        <a href="img/bg-img/21.jpg" class="portfolio-img d-flex align-items-center justify-content-center" title="Portfolio 6">
                            <div class="port-hover-text">
                                <h3>Oasis</h3>
                                <h5>Your Online Botanical Garden</h5>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Single Portfolio Area -->
                <div class="col-12 col-lg-6 single_portfolio_item home-design wow fadeInUp" data-wow-delay="300ms">
                    <!-- Portfolio Thumbnail -->
                    <div class="portfolio-thumbnail bg-img" style="background-image: url(../Assets/Templates/Main/img/bg-img/22.jpg);"></div>
                    <!-- Portfolio Hover Text -->
                    <div class="portfolio-hover-overlay">
                        <a href="img/bg-img/22.jpg" class="portfolio-img d-flex align-items-center justify-content-center" title="Portfolio 7">
                            <div class="port-hover-text">
                                <h3>Oasis</h3>
                                <h5>Your Online Botanical Garden</h5>
                            </div>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- ##### Portfolio Area End ##### -->

    <!-- ##### Testimonial Area Start ##### -->
   <!-- <section class="testimonial-area section-padding-100">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="testimonials-slides owl-carousel">-->

                        <!-- Single Testimonial Slide -->
                       <!-- <div class="single-testimonial-slide">
                            <div class="row align-items-center">
                                <div class="col-12 col-md-6">
                                    <div class="testimonial-thumb">
                                        <img src="../Assets/Templates/Main/img/bg-img/13.jpg" alt="">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="testimonial-content">-->
                                        <!-- Section Heading -->
                                       <!-- <div class="section-heading">
                                           <h2>TESTIMONIAL</h2>
                                            <p>Some kind words from clients about Alazea</p>
                                        </div>
                                        <p>“Alazea is a pleasure to work with. Their ideas are creative, they came up with imaginative solutions to some tricky issues, their landscaping and planting contacts are equally excellent we have a beautiful but also manageable garden as a result. Thank you!”</p>
                                        <div class="testimonial-author-info">
                                            <h6>Mr. Nick Jonas</h6>
                                            <p>CEO of NAVATECH</p> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>-->

                        <!-- Single Testimonial Slide -->
                        <!--<div class="single-testimonial-slide">
                            <div class="row align-items-center">
                                <div class="col-12 col-md-6">
                                    <div class="testimonial-thumb">
                                        <img src="../Assets/Templates/Main/img/bg-img/14.jpg" alt="">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="testimonial-content">-->
                                        <!-- Section Heading -->
                                     <!--   <div class="section-heading">
                                           <h2>TESTIMONIAL</h2>
                                            <p>Some kind words from clients about Alazea</p>
                                        </div>
                                        <p>“Alazea is a pleasure to work with. Their ideas are creative, they came up with imaginative solutions to some tricky issues, their landscaping and planting contacts are equally excellent we have a beautiful but also manageable garden as a result. Thank you!”</p>
                                        <div class="testimonial-author-info">
                                            <h6>Mr. Nazrul Islam</h6>
                                            <p>CEO of NAVATECH</p> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>-->

                        <!-- Single Testimonial Slide -->
                       <!-- <div class="single-testimonial-slide">
                            <div class="row align-items-center">
                                <div class="col-12 col-md-6">
                                    <div class="testimonial-thumb">
                                        <img src="../Assets/Templates/Main/img/bg-img/15.jpg" alt="">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="testimonial-content">-->
                                        <!-- Section Heading -->
                                       <!-- <div class="section-heading">
                                          <h2>TESTIMONIAL</h2>
                                            <p>Some kind words from clients about Alazea</p>
                                        </div>
                                        <p>“Alazea is a pleasure to work with. Their ideas are creative, they came up with imaginative solutions to some tricky issues, their landscaping and planting contacts are equally excellent we have a beautiful but also manageable garden as a result. Thank you!”</p>
                                        <div class="testimonial-author-info">
                                            <h6>Mr. Jonas Nick</h6>
                                            <p>CEO of NAVATECH</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>-->
    <!-- ##### Testimonial Area End ##### -->

    <!-- ##### Product Area Start ##### -->
   
    <!-- ##### Product Area End ##### -->

    <!-- ##### Blog Area Start ##### -->
    <section class="alazea-blog-area section-padding-100-0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Section Heading -->
                    <div class="section-heading text-center">
                        <h2>TRENDING BLOGS</h2>
                        <p>Tips on Gardening &amp; Decorations</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">

                <!-- Single Blog Post Area -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="single-blog-post mb-100">
                        <div class="post-thumbnail mb-30">
                            <a href="ViewInfo.php"><img src="../Assets/Templates/Main/img/bg-img/6.jpg" alt=""></a>
                        </div>
                        <div class="post-content">
                            <a href="ViewInfo.php" class="post-title">
                                <h5>A variety of Indian Creepers</h5>
                            </a>
                            <!-- <p class="post-excerpt">A detailed study om indian roses</p> -->
                        </div>
                    </div>
                </div>

                <!-- Single Blog Post Area -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="single-blog-post mb-100">
                        <div class="post-thumbnail mb-30">
                            <a href="ViewInfo.php"><img src="../Assets/Templates/Main/img/bg-img/7.jpg" alt=""></a>
                        </div>
                        <div class="post-content">
                            <a href="ViewInfo.php" class="post-title">
                                <h5> Midwest Tree and Shrub for our climate</h5>
                            </a>
                            
                        </div>
                    </div>
                </div>

                <!-- Single Blog Post Area -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="single-blog-post mb-100">
                        <div class="post-thumbnail mb-30">
                            <a href="ViewInfo.php"><img src="../Assets/Templates/Main/img/bg-img/8.jpg" alt=""></a>
                        </div>
                        <div class="post-content">
                            <a href="ViewInfo.php" class="post-title">
                                <h5>The summer coming up, it’s time for both us and the flowers to soak up the sunshine</h5>
                            </a>
                            <div class="post-meta">
                                <!-- <a href="#"><i class="fa fa-clock-o" aria-hidden="true"></i> 19 Jun 2018</a> -->
                                <!-- <a href="#"><i class="fa fa-user" aria-hidden="true"></i> Mason Jenkins</a> -->
                            </div>
                            <!-- <p class="post-excerpt">Save your plants from relentless summer heats</p> -->
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- ##### Blog Area End ##### -->

    <!-- ##### Subscribe Area Start ##### -->
    <section class="subscribe-newsletter-area" style="background-image: url(../Assets/Templates/Main/img/bg-img/subscribe.png);">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-12 col-lg-5">
                    <!-- Section Heading -->
                    <div class="section-heading mb-0">
                      <!--  <h2>Join the Newsletter</h2>
                        <p>Subscribe to our newsletter and get 10% off your first purchase</p>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="subscribe-form">
                        <form action="#" method="get">
                            <input type="email" name="subscribe-email" id="subscribeEmail" placeholder="Enter your email">
                            <button type="submit" class="btn alazea-btn">SUBSCRIBE</button> -->
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subscribe Side Thumbnail -->
        <div class="subscribe-side-thumb wow fadeInUp" data-wow-delay="500ms">
            <img class="first-img" src="../Assets/Templates/Main/img/core-img/leaf.png" alt="">
        </div>
    </section>
    <!-- ##### Subscribe Area End ##### -->

    <!-- ##### Contact Area Start ##### -->
    <section class="contact-area section-padding-100-0">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-12 col-lg-5">
                    <!-- Section Heading -->
                    <div class="section-heading">
                        <h2>TERMS & CONDITIONS</h2>
                       
                    </div>
                    <!-- Contact Form Area -->
                    <div class="contact-form-area mb-100">
                        <form action="#" method="post">
                            <p>Order cancellations should be before shipment</p>
                           <p>Payment should be done for orders to proceed</p>
                           <p>Payment can be done while ordering or within 3 days</p>
                           <p>Not completing payment the order can be cancelled by seller(Payment duration is seller dependent)</p>
                           <p>A processing fee of 3% will be deducted during cancellations</p>
                        </form>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                     
                    <div class="map-area mb-100">
                        <img src="../Assets/Templates/Main/img/bg-img/22.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Contact Area End ##### -->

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
                                <a href="HomePage.php"><img src="../Assets/Templates/Main/img/core-img/oasis.png" alt=""></a>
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
                                <p><span>Phone:</span> +91 7755990011</p>
                                <p><span>Email:</span> botanicalgarden@gmail.com</p>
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