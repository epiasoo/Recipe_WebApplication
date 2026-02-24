<?php
session_start();
$userLoggedIn = isset($_SESSION["user_id"]) ? true : false;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hibiscus</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" />
    <link rel="stylesheet" type="text/css" href="css/style2.css">
    <link rel="stylesheet" type="text/css" href="css/navbarStyle.css">
    <style>
        body {
            font-family: "Poppins", sans-serif;
            overflow-x: hidden;
            scrollbar-width: none;
        }

        body::-webkit-scrollbar {
            width: 0;
            height: 0;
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

        .title-section {
            position: relative;
            text-align: center;
            margin-top: 4rem;
        }

        .title-section h2 {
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

        .recipe-section {
            padding: 50px 0;
        }


        .recipe-image {
            width: 100%;
            height: 400px;
            background-size: cover;
            border-radius: 0;
        }

        .recipe-image-wrapper {
            position: relative;
        }

        .recipe-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            /* Adjust the opacity here */
        }

        .description {
            line-height: 1.5;
            text-align: justify;
        }

        .attribute-card,
        .ingredient-card,
        .rating-card,
        .instruction-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 20px;
            background-color: #f9f9f9;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            padding: 20px;
        }

        .card-title {
            margin-bottom: 20px;
            color: #333;
            font-size: 1.5em;
            font-weight: bold;
        }

        .card-text {
            font-size: 1rem;
            color: #555;
            line-height: 2;
        }

        .card-text li {
            list-style: circle;
        }

        .card-instruct-text {
            font-size: 1rem;
            color: #555;
            text-align: justify;
            line-height: 2.5;
        }

        .progress-label-left {
            float: left;
            margin-right: 0.5em;
            line-height: 1em;
        }

        .progress-label-right {
            float: right;
            margin-left: 0.3em;
            line-height: 1em;
        }

        .star-light {
            color: #e9ecef;
        }

        .rating-card {
            border-radius: 20px;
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
                            <a class="nav-link" href="index.php#aboutus">About</a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="index.php#latestRec">Recipes</a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="index.php#chefs">Chef</a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="index.php#categories">Category</a>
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

    <div class="recipe-image-wrapper">
        <div class="recipe-overlay"></div>
        <div class="recipe-image"></div>
    </div>

    <section class="container recipe-section">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="container title-section mb-4 mt-1">
                    <div class="line"></div>
                    <h2 id="recipeName" class="text-danger"></h2>
                    <div class="line"></div>
                </div>

                <p class="fs-6 description" id="recipeDesc"></p>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card ingredient-card">
                            <div class="card-body">
                                <h3 class="card-title">Ingredients</h3>
                                <ul class="card-text">

                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card attribute-card">
                            <div class="card-body">
                                <h3 class="card-title">Recipe Info</h3>
                                <ul class="card-text">
                                    <li><span class="text-danger">Category: </span> <span id="recipeCategory"></span></li>
                                    <li><span class="text-danger">Cooking Time: </span> <span id="cookingTime"></span> min </li>
                                    <li><span class="text-danger">Difficulty Level: </span> <span id="difficulty"></span></li>
                                    <li><span class="text-danger">Country: </span> <span id="recipeCountry"></span></li>
                                    <li><span class="text-danger">Overall Rating: </span> <span id="overallRating"></span></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card instruction-card">
                    <div class="card-body">
                        <h3 class="card-title">Instructions</h3>
                        <div class="card-instruct-text">

                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <button class="btn btn-outline-danger btn-sm ">Add to Favorites </button>
                </div>
            </div>
        </div>
    </section>


    <section class="bg-light rating-section">
        <div class="container">
            <div class="mt-5 mb-5">
                <div class="col-md-8 offset-md-2 text-center">
                    <h3>Rate this Recipe</h3>
                    <p>Stars you gave to the recipe:</p>
                </div>

                <div class="mb-3">
                    <h6 class="text-center mt-2 mb-4">
                        <i class="fas fa-star star-light mr-1 user_star"></i>
                        <i class="fas fa-star star-light mr-1 user_star"></i>
                        <i class="fas fa-star star-light mr-1 user_star"></i>
                        <i class="fas fa-star star-light mr-1 user_star"></i>
                        <i class="fas fa-star star-light mr-1 user_star"></i>
                    </h6>
                </div>

                <div class="card rating-card border border-dark" style="max-width: 630px; margin: 0 auto;">
                    <div class="card-body">
                        <div class="row">
                            <div class="stars">
                                <h4 class="text-center mt-2 mb-4">
                                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_1" data-rating="1"></i>
                                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_2" data-rating="2"></i>
                                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_3" data-rating="3"></i>
                                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_4" data-rating="4"></i>
                                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_5" data-rating="5"></i>
                                </h4>
                            </div>
                            <div class="col-sm-6 text-center">
                                <h1 class="text-dark mt-4 mb-4">
                                    <b><span id="average_rating">0.0</span> / 5</b>
                                </h1>
                                <div class="mb-3">
                                    <i class="fas fa-star star-light mr-1 main_star"></i>
                                    <i class="fas fa-star star-light mr-1 main_star"></i>
                                    <i class="fas fa-star star-light mr-1 main_star"></i>
                                    <i class="fas fa-star star-light mr-1 main_star"></i>
                                    <i class="fas fa-star star-light mr-1 main_star"></i>
                                </div>
                                <h3><span id="total_review">0</span> Review</h3>
                            </div>
                            <div class="col-sm-6">
                                <p>
                                <div class="progress-label-left"><b>5</b> <i class="fas fa-star text-warning"></i></div>

                                <div class="progress-label-right">(<span id="total_five_star_review">0</span>)</div>
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="five_star_progress"></div>
                                </div>
                                </p>
                                <p>
                                <div class="progress-label-left"><b>4</b> <i class="fas fa-star text-warning"></i></div>

                                <div class="progress-label-right">(<span id="total_four_star_review">0</span>)</div>
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="four_star_progress"></div>
                                </div>
                                </p>
                                <p>
                                <div class="progress-label-left"><b>3</b> <i class="fas fa-star text-warning"></i></div>

                                <div class="progress-label-right">(<span id="total_three_star_review">0</span>)</div>
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="three_star_progress"></div>
                                </div>
                                </p>
                                <p>
                                <div class="progress-label-left"><b>2</b> <i class="fas fa-star text-warning"></i></div>

                                <div class="progress-label-right">(<span id="total_two_star_review">0</span>)</div>
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="two_star_progress"></div>
                                </div>
                                </p>
                                <p>
                                <div class="progress-label-left"><b>1</b> <i class="fas fa-star text-warning"></i></div>

                                <div class="progress-label-right">(<span id="total_one_star_review">0</span>)</div>
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="one_star_progress"></div>
                                </div>
                                </p>
                            </div>
                            <div class="text-end mt-2">
                                <button type="button" name="add_review" id="save_review" class="btn btn-outline-dark" style="width: 150px;">Save Review</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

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




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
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
        $(document).ready(function() {
            var isLoggedIn = <?php echo $userLoggedIn ? 'true' : 'false'; ?>;
            console.log(isLoggedIn);
            var queryString = window.location.search;
            var urlParams = new URLSearchParams(queryString);
            var recipe_id = urlParams.get('recipe_id');

            $.ajax({
                url: 'api/getRecipesWithId.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    recipe_id: recipe_id
                },
                success: function(data) {
                    $('#recipeName').text(data.recipe_name);
                    $('#recipeDesc').text(data.recipe_desc);
                    $('#recipeCategory').text(data.recipe_category);
                    $('#cookingTime').text(data.cookingTime);
                    $('#recipeCountry').text(data.recipe_country);
                    $('#overallRating').text(data.overall_rating);
                    $('#difficulty').text(data.difficulty);

                    if (data.recipe_image) {
                        $('.recipe-image').css({
                            'background-image': 'url(' + data.recipe_image + ')',
                            'background-position': 'center center',
                            'background-repeat': 'no-repeat'
                        });
                    } else {
                        $('.recipe-image').css({
                            'background-image': 'url("default_image.jpg")',
                            'background-position': 'center center',
                            'background-repeat': 'no-repeat'
                        });
                    }

                },
                error: function(xhr, status, error) {
                    console.error(status + ": " + error);
                }
            });

            $.ajax({
                url: 'api/fetchIngredient.php',
                type: 'POST',
                data: {
                    recipe_id: recipe_id
                },
                dataType: 'json',
                success: function(data) {
                    var ingredientsList = '';
                    data.forEach(function(ingredient) {
                        ingredientsList += '<li>' + ingredient + '</li>';
                    });
                    $('.card.ingredient-card ul.card-text').html(ingredientsList);
                },
                error: function(xhr, status, error) {
                    console.error(status + ": " + error);
                }
            });

            $.ajax({
                url: 'api/fetchInstruction.php',
                type: 'POST',
                data: {
                    recipe_id: recipe_id
                },
                dataType: 'json',
                success: function(data) {
                    var instructions = '';
                    data.forEach(function(instruction) {
                        instructions += '<i class="fa-solid fa-arrow-right"></i> ' + instruction + '<br>';
                    });
                    $('.card.instruction-card .card-instruct-text').html(instructions);
                },
                error: function(xhr, status, error) {
                    console.error(status + ": " + error);
                }
            });

            $.ajax({
                type: 'GET',
                url: 'api/getFavoriteRecipes.php',
                success: function(favoriteRecipes) {
                    console.log(favoriteRecipes);
                    const favoriteRecipeIds = favoriteRecipes.map(favoriteRecipe => favoriteRecipe.recipe_id);
                    console.log(favoriteRecipeIds);
                    var isFavorite = favoriteRecipeIds.includes(parseInt(recipe_id));
                    var buttonText = isFavorite ? 'Added to Favourites' : 'Add to Favorites';
                    var buttonClass = isFavorite ? 'fav-btn' : 'btn-outline-danger';
                    $('.btn-outline-danger').text(buttonText).removeClass('btn-outline-danger').addClass(buttonClass);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching user\'s favorite recipes:', error);
                }
            });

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
                $('.btn-outline-danger').click(function(e) {
                    e.preventDefault();
                    var button = $(this);
                    addToFavorites(recipe_id, button);
                });
            } else {
                $('.btn-outline-danger').click(function(e) {
                    e.preventDefault();
                    $('#loginModal').modal('show');
                });
            }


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


            var rating_data = 0;


            $(document).on('mouseenter', '.submit_star', function() {

                var rating = $(this).data('rating');

                reset_background();

                for (var count = 1; count <= rating; count++) {
                    $('#submit_star_' + count).addClass('text-warning');
                }

            });

            function reset_background() {
                for (var count = 1; count <= 5; count++) {
                    $('#submit_star_' + count).addClass('star-light');
                    $('#submit_star_' + count).removeClass('text-warning');
                }
            }

            $(document).on('mouseleave', '.submit_star', function() {

                reset_background();

                for (var count = 1; count <= rating_data; count++) {
                    $('#submit_star_' + count).removeClass('star-light');
                    $('#submit_star_' + count).addClass('text-warning');
                }

            });


            $(document).on('click', '.submit_star', function() {

                rating_data = $(this).data('rating');

            });

            $('#save_review').click(function() {

                var queryString = window.location.search;
                var urlParams = new URLSearchParams(queryString);
                var recipe_id = urlParams.get('recipe_id');

                if (isLoggedIn) {
                    $.ajax({
                        url: "api/submitRatingApi.php",
                        method: "POST",
                        data: {
                            recipe_id: recipe_id,
                            rating_data: rating_data
                        },
                        success: function(data) {
                            load_rating_data();
                            alert(data);
                        },
                        error: function(xhr, status, error) {
                            console.error(status + ': ' + error);
                        }
                    });
                } else {
                    $('#loginModal').modal('show');
                }
            });

            load_rating_data();

            function load_rating_data() {
                var queryString = window.location.search;
                var urlParams = new URLSearchParams(queryString);
                var recipe_id = urlParams.get('recipe_id');
                $.ajax({
                    url: "api/submitRatingApi.php",
                    method: "POST",
                    data: {
                        action: 'load_data',
                        recipe_id: recipe_id
                    },
                    dataType: "JSON",
                    success: function(data) {
                        $('#average_rating').text(data.average_rating);
                        $('#total_review').text(data.total_review);

                        if (data.user_rating !== null && data.user_rating !== undefined) {
                            var user_rating = data.user_rating;

                            $('.user_star').each(function(index) {
                                if (index < user_rating) {
                                    $(this).removeClass('star-light');
                                    $(this).addClass('text-dark');
                                } else {
                                    $(this).removeClass('text-dark');
                                    $(this).addClass('star-light');
                                }
                            });
                        } else {
                            $('.user_star').removeClass('text-dark').addClass('star-light');
                        }

                        var count_star = 0;

                        $('.main_star').each(function() {
                            count_star++;
                            if (Math.ceil(data.average_rating) >= count_star) {
                                $(this).addClass('text-warning');
                                $(this).addClass('star-light');
                            }
                        });


                        $('#total_five_star_review').text(data.five_star_review);

                        $('#total_four_star_review').text(data.four_star_review);

                        $('#total_three_star_review').text(data.three_star_review);

                        $('#total_two_star_review').text(data.two_star_review);

                        $('#total_one_star_review').text(data.one_star_review);

                        $('#five_star_progress').css('width', (data.five_star_review / data.total_review) * 100 + '%');

                        $('#four_star_progress').css('width', (data.four_star_review / data.total_review) * 100 + '%');

                        $('#three_star_progress').css('width', (data.three_star_review / data.total_review) * 100 + '%');

                        $('#two_star_progress').css('width', (data.two_star_review / data.total_review) * 100 + '%');

                        $('#one_star_progress').css('width', (data.one_star_review / data.total_review) * 100 + '%');


                    }
                })
            }
            fetchAndUpdateNavbar();
        });

        function showConfirmationMessage() {
            $('#successModal').modal('show');
        }
    </script>
</body>

</html>