<?php
session_start();
$userLoggedIn = isset($_SESSION["user_id"]) ? true : false;
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- <link rel="stylesheet" type="text/css" href="css/style.css"> -->
    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/navbarStyle.css">
    <link rel="stylesheet" type="text/css" href="css/cardLabelStyle.css">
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

    <div class="container title-section">
        <div class="line"></div>
        <h1>What to Cook for <span class="text-danger"> </span></h1>
        <div class="line"></div>
    </div>

    <div id="recipesContainer" class="mt-5">
        <div class="row">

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


    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/d95a706c26.js" crossorigin="anonymous"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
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

            function getUrlParameter(name) {
                name = name.replace(/[[]/, '\\[').replace(/[\]]/, '\\]');
                var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
                var results = regex.exec(location.search);
                return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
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


            var recipeType = getUrlParameter('type');
            document.querySelector('.title-section h1 span').textContent = recipeType;

            function renderRecipes(favoriteRecipeIds) {
                $.ajax({
                    url: 'api/fetchMenuApi.php',
                    method: 'GET',
                    data: {
                        type: recipeType
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#recipesContainer').empty();

                        response.forEach(function(recipe) {
                            var starsHTML = generateStars(recipe.overall_rating);
                            var isFavorite = favoriteRecipeIds.includes(parseInt(recipe.recipe_id));
                            var buttonText = isFavorite ? 'Added to Favourites' : 'Add to Favorites';
                            var buttonClass = isFavorite ? 'fav-btn' : 'btn-outline-danger';
                            var recipeCard = `
                            <div class="card h-100 border-0 shadow">
                                <div class="row">
                                    <div class="col-md-5 col-lg-6">
                                        <div class="card-img-top position-relative">
                                        <div class="${recipe.recipe_category}-label">${recipe.recipe_category}</div>
                                            <img src="${recipe.recipe_image}" alt="" class="card-img-top">
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-lg-6">
                                        <div class="card-body d-flex flex-column">
                                        <p class="level mb-1 me-2 text-muted small-text">${recipe.difficulty}</p>
                                            <h5 class="card-title fw-bold"> ${recipe.recipe_name}</h5>

                                            <div class="d-flex align-items-around mb-2">
                                                <p class="vegan mb-0 me-3 text-muted small-text">${recipe.recipe_category}</p>
                                                <p class="servings mb-0 me-3 text-muted"><i class="fa-solid fa-utensils" style="color: #7a7775;"></i> 16 servings </p>
                                                <p class="preparation-time mb-0 text-muted"><i class="fa-regular fa-clock"></i> ${recipe.cooking_time} min</p>
                                            </div>


                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                            <p class="stars mb-0 text-warning">${starsHTML}</p>
                                            </div>

                                            <div class="description text-muted mb-3">
                                            ${recipe.recipe_desc}
                                            </div>

                                            <button class="btn btn-sm ${buttonClass} mb-1">
                                            ${buttonText}
                                            </button>
                                            <a class="btn mt-auto btn-dark" href="recipe.php?recipe_id=${recipe.recipe_id}" class="card-link"><i class="fa-solid fa-magnifying-glass"></i> View Recipe</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                            $('#recipesContainer').append(recipeCard);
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
                                var recipeId = $(this).closest('.card').find('.btn-dark').attr('href').split('=')[1];
                                console.log(recipeId);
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
                        console.error(error);
                    }
                });
            }
            fetchAndUpdateNavbar();
        });

        function showConfirmationMessage() {
            $('#successModal').modal('show');
        }
    </script>

</body>

</html>