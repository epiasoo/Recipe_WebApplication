<?php
session_start();
$userLoggedIn = isset($_SESSION["user_id"]) ? true : false;
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pure Eats</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" />
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="css/style2.css">
    <link rel="stylesheet" type="text/css" href="css/navbarStyle.css">
    <link rel="stylesheet" type="text/css" href="css/cardLabelStyle.css">
    <style>
        :root {

            --border-radius: 95% 4% 97% 5%/4% 94% 3% 95%;
            --border-radius-hover: 4% 95% 6% 95%/95% 4% 92% 5%;
        }

        body {
            font-family: "Poppins", sans-serif;
            overflow-x: hidden;
            scrollbar-width: none;
        }

        body::-webkit-scrollbar {
            width: 0;
            height: 0;
        }

        .title-section {
            position: relative;
            text-align: center;
            margin-top: 4rem;
        }

        .title-section h1 {
            display: inline-block;
            padding: 0 20px;
            background-color: #fff;
            font-size: 1.5em;
            font-weight: bold;
            position: relative;
            z-index: 1;
        }

        .title-section .line {
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            height: 1px;
            background-color: grey;
            z-index: 0;
        }

        .title-section .line::before,
        .title-section .line::after {
            content: '';
            position: absolute;
            top: 0;
            width: 20px;
            height: 1px;
            background-color: grey;
        }

        .title-section .line::before {
            left: -20px;
        }

        .title-section .line::after {
            right: -20px;
        }

        .fav-btn {
            background-color: #960C0B;
            color: white;
        }

        .fav-btn:hover {
            background-color: #700B08;
            color: white;
        }

        .btn-outline-danger:hover {
            background-color: #960C0B;
            border-color: #960C0B;
        }

        .swiper-pagination-bullet-active {
            background: grey;
        }



        .cat-card {
            text-align: center;
            background: rgb(240, 238, 239);
            background: linear-gradient(185deg, rgba(240, 238, 239, 1) 3%, rgba(228, 184, 49, 0.482069854308911) 100%);
            padding: 1em;
            border-radius: 20px;
            margin: 0.5em;
            height: 170px;
            width: 140px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-decoration: none !important;
        }


        .cat-card h6 {
            color: black;
            font-weight: 600;
            padding-top: 1.5em;
        }

        .card-2 {
            background: rgb(240, 238, 239);
            background: linear-gradient(185deg, rgba(240, 238, 239, 1) 3%, rgba(219, 58, 58, 0.482069854308911) 100%);
        }

        .card-3 {
            background: rgb(240, 238, 239);
            background: linear-gradient(185deg, rgba(240, 238, 239, 1) 3%, rgba(223, 129, 52, 0.482069854308911) 100%);
        }

        .card-4 {
            background: rgb(240, 238, 239);
            background: linear-gradient(185deg, rgba(240, 238, 239, 1) 3%, rgba(226, 63, 58, 0.482069854308911) 100%);
        }

        .card-5 {
            background: rgb(240, 238, 239);
            background: linear-gradient(185deg, rgba(240, 238, 239, 1) 3%, rgba(37, 193, 53, 0.482069854308911) 100%);
        }

        .card-6 {
            background: rgb(240, 238, 239);
            background: linear-gradient(185deg, rgba(240, 238, 239, 1) 3%, rgba(166, 120, 12, 0.482069854308911) 100%);
        }

        .cat-card img {
            object-fit: cover;
            max-width: 80px;
            display: block;
            -webkit-box-reflect: below 0px linear-gradient(transparent, transparent, rgba(0, 0, 0, 0.4))
        }

        .cat-card:hover {
            transform: scale(0.95);
            -webkit-transform: scale(0.95);
            -moz-transform: scale(0.95);
            -ms-transform: scale(0.95);
            -o-transform: scale(0.95);
        }


        .testimonials-img {
            flex: 1 1 42rem;
            position: relative;
            /* Ensures proper positioning of the image */
            overflow: hidden;
            /* Hides overflow from the animated image */
        }

        .testimonials-img img {
            width: 100%;
            border-radius: 2rem;
            animation: aboutImage 9s linear infinite;
        }

        @keyframes aboutImage {

            0%,
            100% {
                transform: scale(0.95);
                border-radius: var(--border-radius-hover);
            }

            50% {
                transform: scale(0.8);
                border-radius: var(--border-radius);
            }
        }

        .testimonials-box {
            display: flow-root;
            position: relative;
            padding: 30px;
            padding-top: 0;
            border-radius: 30px;
            margin: 50px 0 30px;
            background: linear-gradient(145deg, #ececec, #ffffff);
            box-shadow: 28px 28px 45px #e6e6e6, -28px -28px 45px #ffffff;
            transition: 0.8s cubic-bezier(0.22, 0.78, 0.45, 1.02);
        }

        .testimonials-box:hover {
            transform: scale(1.05);
            z-index: 2;
        }

        .testimonial-box-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .testimonials-box-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            overflow: hidden;
            box-shadow: 10px 10px 60px #d4d4d4;
            margin-top: -50px;
        }

        .testimonials-box-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .testimonials-box-text .h3-title {
            margin-bottom: 10px;
            text-transform: capitalize;
        }

        .testimonials-box-text p {
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .sec-sub-title {
            text-transform: uppercase;
            display: inline-block;
            background-color: #f0f0f0;
            padding: 8px 20px;
            border-radius: 20px;
            color: #555;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .social-icon {
            display: inline-block;
            width: 30px;
            height: 30px;
            line-height: 30px;
            text-align: center;
            border-radius: 50%;
            border: 2px solid white;
            transition: all 0.3s ease;
            color: white;
            margin: 0 10px;
        }

        .social-icon:hover {
            background-color: white;
            color: #333;
        }

        .subscribe {
            margin-left: 200px;
        }

        .subscribe .form-control {
            background-color: transparent;
            border: 1px solid #ccc;
        }

        .subscribe .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .about-us {
            padding: 50px 0;
            background-color: #f9f9f9;
        }

        .about-us {
            padding: 50px 0;
            background-color: #f9f9f9;
        }

        .about-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
            transition: box-shadow 0.3s;
        }

        .about-card:hover {
            box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2);
        }

        .card-body {
            text-align: center;
        }

        @media(max-width: 991px) {
            .sidebar {
                background-color: rgba(232, 234, 236, 0.9);
                backdrop-filter: blur(10px);
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary navbar-light sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="images/logo (2).png" alt="Logo" width="75" height="53" class="d-inline-block align-text-top rounded-circle">
            </a>
            <button class="navbar-toggler shadow-none border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="sidebar offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">

                <div class="offcanvas-header text-dark border-bottom border-dark">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Marco's Cooking</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>

                <div class="offcanvas-body d-flex flex-column p-4 flex-lg-row p-lg-0 ">
                    <ul class="navbar-nav justify-content-center align-items-center flex-grow-1 pe-3">
                        <li class="nav-item mx-2">
                            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="#aboutus">About</a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="#latestRec">Recipes</a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="#chefs">Chef</a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="#categories">Category</a>
                        </li>
                    </ul>
                    <form class="d-flex flex-column flex-lg-row justify-content-center align-items-center gap-2" action="searchRecipe.php" method="GET">
                        <div class="search">
                            <span class="icon d-block d-lg-none" id="searchSmallicon"> <!-- Show on small and medium screens, hide on large screens -->
                                <ion-icon name="search-outline" class="searchBtnforSmall"></ion-icon>
                            </span>
                            <span class="icon d-none d-lg-block">
                                <ion-icon name="search-outline" class="searchBtn"></ion-icon>
                                <ion-icon name="close-outline" class="closeBtn "></ion-icon>
                            </span>
                        </div>
                        <div class="search-box d-none d-lg-block">
                            <input type="text" class="form-control d-none d-lg-block shadow-none " placeholder="Search" aria-label="Search" id="navSearch" name="query" list="recipeNames" autocomplete="off">
                            <datalist id="recipeNames">
                                <!-- Populate options dynamically recipe names -->
                            </datalist>
                        </div>
                        <a class="btn btn-outline-secondary mx-2 login-button" href="login.php">Login</a>
                        <a class="btn btn-outline-secondary register-button" href="register.php">Register</a>
                    </form>
                </div>
            </div>
        </div>
    </nav>


    <section class="home" id="home">
        <div class="swiper home-slider">
            <div class="swiper-wrapper wrapper">
                <div class="swiper-slide slide">
                    <div class="content">
                        <h1 class="text-danger fw-bold">Breakfast</h1>
                        <p>Start your day right with our flavorful breakfast options. </p>
                        <a class="btn mt-auto btn-dark" href="fetch_menu.php?type=Breakfast" class="card-link"><i class="fa-solid fa-magnifying-glass"></i> View Recipes </a>
                    </div>
                    <div class="image">
                        <img src="images/redBreakfast.png" alt="">
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <div class="content">
                        <h1 class="text-danger fw-bold"> Lunch </h1>
                        <p>Discover the art of lunch with our chef-inspired creations </p>
                        <a class="btn mt-auto btn-dark" href="fetch_menu.php?type=Lunch" class="card-link"><i class="fa-solid fa-magnifying-glass"></i> View Recipes</a>
                    </div>
                    <div class="image">
                        <img src="images/lunch2.png" alt="">
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <div class="content">
                        <h1 class="text-danger fw-bold"> Dinner </h1>
                        <p>Make dinner a breeze with our collection of quick and delicious recipes. </p>
                        <a class="btn mt-auto btn-dark" href="fetch_menu.php?type=Dinner" class="card-link"><i class="fa-solid fa-magnifying-glass"></i> View Recipes</a>
                    </div>
                    <div class="image">
                        <img src="images/dinner.png" alt="">
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <div class="content">
                        <h1 class="text-danger fw-bold"> Dessert </h1>
                        <p>Satisfy your dessert cravings with our delightful recipes.</p>
                        <a class="btn mt-auto btn-dark" href="fetch_menu.php?type=Dessert" class="card-link"><i class="fa-solid fa-magnifying-glass"></i> View Recipes</a>
                    </div>
                    <div class="image ">
                        <img src="images/dessert5.png" alt="">
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <div class="content">
                        <h1 class="text-danger fw-bold"> Vegetarian Meals </h1>
                        <p>Elevate your vegetarian culinary experience with our diverse and satisfying recipes.</p>
                        <a class="btn mt-auto btn-dark" href="fetch_menu.php?type=Vegan" class="card-link"><i class="fa-solid fa-magnifying-glass"></i> View Recipes</a>
                    </div>
                    <div class="image">
                        <img src="images/vegan2.png" alt="">
                    </div>
                </div>
                <div class="swiper-slide slide">
                    <div class="content">
                        <h1 class="text-danger fw-bold"> Snacks </h1>
                        <p>Discover a range of snacks that redefine deliciousness and make every bite sweet.</p>
                        <a class="btn mt-auto btn-dark" href="fetch_menu.php?type=Snacks" class="card-link"><i class="fa-solid fa-magnifying-glass"></i> View Recipes</a>
                    </div>
                    <div class="image">
                        <img src="images/snack.png" alt="">
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

    <!-- category -->
    <section class="category container" id="categories">
        <div class="row ms-2 my-4 ">
            <h2 class="fw-bold">Categories</h2>
        </div>
        <div class="row">
            <div class="col-4 col-md-4 col-lg-2">
                <a href="fetch_menu.php?type=Breakfast" class="cat-card">
                    <img src="images/pancake-icon.png" alt="">
                    <h6> Breakfast </h6>
                </a>
            </div>
            <div class="col-4 col-md-4 col-lg-2">
                <a href="fetch_menu.php?type=Lunch" class="cat-card card-2">
                    <img src="images/lunch-icon-5.png" alt="">
                    <h6> Lunch </h6>
                </a>
            </div>
            <div class="col-4 col-md-4 col-lg-2">
                <a href="fetch_menu.php?type=Dinner" class="cat-card card-3">
                    <img src="images/dinner-icon2.png" alt="">
                    <h6> Dinner </h6>
                </a>
            </div>
            <div class="col-4 col-md-4 col-lg-2">
                <a href="fetch_menu.php?type=Dessert" class="cat-card card-4">
                    <img src="images/dessert-icon2.png" alt="">
                    <h6> Dessert </h6>
                </a>
            </div>
            <div class="col-4 col-md-4 col-lg-2">
                <a href="fetch_menu.php?type=Vegan" class="cat-card card-5">
                    <img src="images/vegan-icon.png" alt="">
                    <h6> Vegan </h6>
                </a>
            </div>
            <div class="col-4 col-md-4 col-lg-2">
                <a href="fetch_menu.php?type=Snacks" class="cat-card card-6">
                    <img src="images/snacks2-icon.png" alt="">
                    <h6> Snacks </h6>
                </a>
            </div>
        </div>
    </section>

    <!-- chefs section -->
    <section class="testimonials section bg-light" id="chefs">
        <div class="sec-wp">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sec-title text-center mb-5">
                            <p class="sec-sub-title">Chef Spotlight</p>
                            <div class="container title-section mt-3">
                                <div class="line"></div>
                                <h1> Introducing <span class="text-danger"> Our Master Chefs </span></h1>
                                <div class="line"></div>
                            </div>


                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-5">
                        <div class="testimonials-img">
                            <img src="images/chefBlack.jpg" alt="">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="testimonials-box">
                                    <div class="testimonial-box-top">
                                        <div class="testimonials-box-img">
                                            <img src="images/chef01.jpg" class="rounded-circle" alt="Chef Image">
                                        </div>
                                    </div>
                                    <div class="testimonials-box-text">
                                        <h3 class="h3-title text-danger fw-bold">
                                            Jamie Oliver
                                        </h3>
                                        <p>Renowned for her approachable style, Oliver emphasizes simple, healthy cooking and has been an advocate for healthier school meals and food education.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="testimonials-box">
                                    <div class="testimonial-box-top">
                                        <div class="testimonials-box-img">
                                            <img src="images/yang-se-jong.jpg" class="rounded-circle" alt="Chef Image">
                                        </div>
                                    </div>
                                    <div class="testimonials-box-text">
                                        <h3 class="h3-title text-danger fw-bold">
                                            Yang Se Jong
                                        </h3>
                                        <p> Known for his fiery temperament on television shows like "Hell's Kitchen" and "MasterChef," Ramsay has numerous Michelin stars and is celebrated for his culinary expertise.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="testimonials-box">
                                    <div class="testimonial-box-top">
                                        <div class="testimonials-box-img">
                                            <img src="images/chef-02.jpg" class="rounded-circle" alt="Chef Image">
                                        </div>
                                    </div>
                                    <div class="testimonials-box-text">
                                        <h3 class="h3-title text-danger fw-bold">
                                            Nigella
                                        </h3>
                                        <p>Celebrated for her comforting and indulgent recipes, Lawson's cooking shows and books emphasize home cooking and enjoyment of food.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="testimonials-box">
                                    <div class="testimonial-box-top">
                                        <div class="testimonials-box-img">
                                            <img src="images/chef04.jpg" class="rounded-circle" alt="Chef Image">
                                        </div>
                                    </div>
                                    <div class="testimonials-box-text">
                                        <h3 class="h3-title text-danger fw-bold">
                                            Clare Smyth
                                        </h3>
                                        <p>The first female chef to run a three-Michelin-starred restaurant in the UK, Smyth helms Restaurant Gordon Ramsay. Her cooking reflects a blend of British heritage and modern techniques.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- crousel -->
    <div class="container-fluid my-5" id="latestRec">
        <h3 class="text-center fw-bold mb-5"> Latest <span class="text-danger">Recipes</span></h3>
        <div class="row">
            <div class="col-12 m-auto">
                <div class="owl-carousel owl-theme"></div>
            </div>
        </div>
    </div>

    <div class="modal" id="successModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Success</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Recipe added to favorites!
                </div>
            </div>
        </div>
    </div>

    <div class="modal mt-5" id="loginModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Please Login or Register</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>You need to be logged in to perform this action. Please login or register to continue. </p>
                </div>
            </div>
        </div>
    </div>
    <!-- aboutus -->
    <div class="container title-section mt-3 mb-3" id="aboutus">
        <h1 class="fw-bold"> About Us </h1>
    </div>

    <div class="container">
        <div class="row">

            <div class="col-lg-12 about-us mb-5">

                <div class="row mt-3">
                    <div class="col-sm-4 col-md-4">
                        <div class="card about-card h-100">
                            <div class="card-body">
                                <h5 class="about-card-title text-danger fw-bold">Our Mission</h5>
                                <p class="card-text">We're dedicated to sharing the joy of cooking by providing delicious recipes and culinary inspiration to food enthusiasts worldwide.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-4">
                        <div class="card about-card h-100">
                            <div class="card-body">
                                <h5 class="about-card-title text-danger fw-bold">Our Team</h5>
                                <p class="card-text">Meet our team of passionate chefs and food lovers who curate and create exceptional recipes, ensuring a delightful experience for every home cook.</p>
                            </div>
                        </div>
                    </div>
                    <div class=" col-sm-4 col-md-4">
                        <div class="card about-card h-100">
                            <div class="card-body">
                                <h5 class="about-card-title text-danger fw-bold">Our Vision</h5>
                                <p class="card-text">We envision a world where everyone can cook with confidence and explore diverse cuisines, fostering creativity and culinary skills in every kitchen.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- footer -->
    <footer class="footer bg-dark text-light py-4">
        <div class="container text-center">
            <div class="row">
                <div class="col-md-6">
                    <h5>Contact Us</h5>
                    <p>Email: eiphyusinoo61@gmail.com</p>
                    <p>Phone: +959 777712348</p>
                </div>
                <div class="col-md-6">
                    <h5>Follow Us</h5>
                    <div class="d-flex justify-content-center">
                        <a href="#" class="social-icon">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                    <div class="col-md-6 subscribe">
                        <div class="mt-3 ml-auto ">
                            <h6 class="text-start">Subscribe to Newsletter</h6>
                            <form action="#" method="post" class="form-inline justify-content-center">
                                <div class="input-group">
                                    <input type="email" class="form-control" id="emailInput" placeholder="Your Email..." name="email" style="max-width: 300px;">
                                    <button type="submit" class="btn btn-light">
                                        <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col">
                    <p>&copy; 2023 PureEats ALL RIGHT RESERVED. </p>
                </div>
            </div>
        </div>
    </footer>







    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/d95a706c26.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script src="js/navbar.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var searchIcon = document.getElementById('searchSmallicon');

            searchIcon.addEventListener('click', function() {
                window.location.href = 'searchRecipe.php';
            });
        });

        function generateStars(overall_rating) {
            let filledStars = overall_rating;
            let emptyStars = 5 - overall_rating;


            let filledStarHTML = '';
            for (let i = 0; i < filledStars; i++) {
                filledStarHTML += '<i class="fa-solid fa-star"></i>';
            }


            let emptyStarHTML = '';
            for (let i = 0; i < emptyStars; i++) {
                emptyStarHTML += '<i class="fa-regular fa-star"></i>';
            }


            let starsHTML = filledStarHTML + emptyStarHTML;

            return starsHTML;
        }
        $(document).ready(function() {
            var isLoggedIn = <?php echo $userLoggedIn ? 'true' : 'false'; ?>;
            console.log(isLoggedIn);

            function updateUserNavbar(profileImageUrl) {
                $.ajax({
                    type: "GET",
                    url: "api/checkLoginStatus.php",
                    success: function(response) {
                        const userLoggedIn = response.userLoggedIn;

                        const profileLink = userLoggedIn ?
                            $("<a>")
                            .attr("href", "userinfo.php")
                            .append(
                                $("<img>")
                                .attr({
                                    src: profileImageUrl,
                                    alt: "Profile Picture",
                                    width: 40,
                                    height: 40,
                                    class: "rounded-circle ms-2",
                                })
                            ) :
                            null;

                        // Create the logout button
                        const logoutButton = $("<a>")
                            .addClass("btn btn-outline-secondary mx-2 logout-button")
                            .attr("href", "login.php")
                            .text("Logout")
                            .click(function() {
                                $.ajax({
                                    type: "GET",
                                    url: "api/clearSession.php",
                                    success: function(response) {
                                        window.location.href = "login.php";
                                    },
                                    error: function(xhr, status, error) {
                                        console.error("Error clearing session:", error);
                                    }
                                });
                            });

                        if (userLoggedIn) {
                            $(".login-button").replaceWith(profileLink);
                            $(".register-button").replaceWith(logoutButton);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error checking login status:", error);
                    }
                });
            }

            function fetchAndUpdateNavbar() {
                $.ajax({
                    type: "GET",
                    url: "api/userInfoApi.php",
                    dataType: "json",
                    success: function(response) {
                        if (response && response.profile) {
                            const profileImageUrl = response.profile.replace("../", "");
                            updateUserNavbar(profileImageUrl);
                        } else {
                            updateUserNavbar(null);
                        }
                    },
                    error: function() {
                        console.error("Failed to fetch user information");
                    },
                });
            }

            $.ajax({
                type: 'GET',
                url: 'api/getFavoriteRecipes.php',
                success: function(favoriteRecipes) {
                    console.log(favoriteRecipes);
                    const favoriteRecipeIds = favoriteRecipes.map(favoriteRecipe => favoriteRecipe.recipe_id);
                    console.log(favoriteRecipeIds);
                    renderRecipes(favoriteRecipeIds);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching user\'s favorite recipes:', error);
                }
            });

            function renderRecipes(favoriteRecipeIds) {
                $.ajax({
                    url: 'api/latestRecipes.php',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        data.forEach(function(recipe) {
                            var starsHTML = generateStars(recipe.overall_rating);
                            var isFavorite = favoriteRecipeIds.includes(parseInt(recipe.recipe_id));
                            var buttonText = isFavorite ? 'Added to Favourites' : 'Add to Favorites';
                            var buttonClass = isFavorite ? 'fav-btn' : 'btn-outline-danger';
                            var recipeCardHTML = `
                    <div class="item mb-4">
                        <div class="card h-100 border-0 shadow">
                            <div class="card-img-top position-relative">
                                <div class="${recipe.recipe_category}-label">${recipe.recipe_category}</div>
                                <img src="${recipe.recipe_image}" alt="" class="card-img-top">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold text-start">${recipe.recipe_name}</h5>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <p class="stars mb-0">${starsHTML}</p>
                                    <p class="preparation-time mb-0"><i class="fa-regular fa-clock"></i> ${recipe.cooking_time} min</p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <p class="vegan mb-0 ms-2 text-muted small-text">${recipe.recipe_country}</p>
                                    <p class="level mb-0 me-2 text-muted small-text">${recipe.difficulty}</p>
                                </div>
                                <button class="btn btn-sm ${buttonClass} mb-1">
                                ${buttonText}
                                </button>
                                <a class="btn mt-auto btn-dark" href="recipe.php?recipe_id=${recipe.recipe_id}" class="card-link"><i class="fa-solid fa-magnifying-glass"></i> View Recipe</a>
                            </div>
                        </div>
                    </div>`;
                            $('.owl-carousel').append(recipeCardHTML);
                        });
                        $('.owl-carousel').owlCarousel({
                            loop: true,
                            margin: 15,
                            nav: true,
                            responsive: {
                                0: {
                                    items: 1
                                },
                                600: {
                                    items: 2
                                },
                                1000: {
                                    items: 3
                                }
                            }
                        })

                        function addToFavorites(recipeId, button) {
                            $.ajax({
                                type: 'POST',
                                url: 'api/addToFavorites.php',
                                data: {
                                    recipeId: recipeId
                                },
                                success: function(response) {
                                    console.log('Added to favorites!');
                                    showConfirmationMessage();
                                    $(button).text('Added to Favorites').removeClass('btn-outline-danger').addClass('fav-btn');
                                },
                                error: function(xhr, status, error) {
                                    console.error('Error adding to favorites:', error);
                                }
                            });
                        }

                        if (isLoggedIn) {
                            $('.owl-carousel').on('click', '.btn-outline-danger', function(e) {
                                e.preventDefault();
                                var button = $(this);
                                var recipeId = button.closest('.item').find('.btn-dark').attr('href').split('=')[1];
                                addToFavorites(recipeId, button);
                            });
                        } else {
                            $('.btn-outline-danger').click(function(e) {
                                e.preventDefault();
                                $('#loginModal').modal('show');
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(status + ': ' + error);
                    }
                });
            }
            fetchAndUpdateNavbar();
        });

        function showConfirmationMessage() {
            $('#successModal').modal('show');
        }


        var swiper = new Swiper(".home-slider", {
            spaceBetween: 30,
            centeredSlides: true,
            autoplay: {
                delay: 4500,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            loop: true,
        });
    </script>



</body>

</html>