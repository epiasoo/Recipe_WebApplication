<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pure Eats</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" />
    <link rel="stylesheet" type="text/css" href="css/style2.css">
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

        .searchIcon {
            cursor: pointer;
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

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="input-group mb-3">
                    <input type="text" class="form-control shadow-none border-dark" id="searchInput" placeholder="Search" aria-label="Search" list="recipeNames">
                    <datalist id="recipeNames">
                        <!-- Populate options dynamically recipe names -->
                    </datalist>
                    <span class="input-group-text border-dark">
                        <ion-icon name="search-outline" class="searchIcon"></ion-icon>
                    </span>
                </div>
            </div>
        </div>

        <!-- Dropdowns -->
        <div class="row justify-content-center align-items-center">
            <div class="col-3 col-lg-2 col-md-3 col-sm-6 mb-3">
                <label for="category">Category:</label>
                <select id="category" class="form-select border-dark">
                    <option value="all"> All</option>
                    <option value="Breakfast"> Breakfast</option>
                    <option value="Lunch"> Lunch </option>
                    <option value="Dinner"> Dinner </option>
                    <option value="Dessert">Dessert</option>
                    <option value="Vegan">Vegan</option>
                    <option value="Snacks">Snacks</option>
                </select>
            </div>
            <div class="col-3 col-lg-2 col-md-3 col-sm-6 mb-3">
                <label for="cooking-time">Time Taken:</label>
                <select id="cooking-time" class="form-select border-dark">
                    <option value="all">All</option>
                    <option value="20"> 20 min</option>
                    <option value="25"> 25 min</option>
                    <option value="35"> 35 min</option>
                    <option value="40"> 40 min</option>
                    <option value="45"> 45 min</option>
                </select>
            </div>
            <div class="col-3 col-lg-2 col-md-3 col-sm-6 mb-3">
                <label for="country">Country:</label>
                <select id="country" class="form-select border-dark">
                    <option value="all">All</option>
                    <option value="India">India</option>
                    <option value="Australia">Australia</option>
                    <option value="Thailand">Thailand</option>
                    <option value="Japan">Japan</option>
                </select>
            </div>
            <div class="col-3 col-lg-2 col-md-3 col-sm-6 mb-3">
                <label for="difficulty">Difficulty:</label>
                <select id="difficulty" class="form-select border-dark">
                    <option value="all">All</option>
                    <option value="Easy">Easy</option>
                    <option value="Medium">Medium</option>
                    <option value="Difficult">Difficult</option>
                </select>
            </div>
        </div>

        <div class="col-3 col-lg-2 col-md-3 col-sm-6 mb-3">
            <label for="sort-by">Sort By:</label>
            <select id="sortBy" class="form-select border-dark">
                <option value="default">Default</option>
                <option value="name-asc">Name (A-Z)</option>
                <option value="name-desc">Name (Z-A)</option>
                <option value="rating-asc">Rating</option>
                <!-- Add more options based on what you want to sort -->
            </select>
        </div>

        <div id="selectedFilters" class="mt-3 row row-cols-md-5 row-cols-sm-4 row-cols-4"></div>
    </div>

    <div class="container mt-4">
        <div class="row" id="cards-container"></div>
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

        function showErrorMessage(message) {
            let cardsContainer = document.getElementById('cards-container');
            cardsContainer.innerHTML = `<div class="alert alert-warning" role="alert">${message}</div>`;
        }


        $(document).ready(function() {
            let searchFromURL = false;
            updateFilteredResults();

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
                        const profileImageUrl = response.profile.replace("../", "");

                        updateUserNavbar(profileImageUrl);
                    },
                    error: function() {
                        console.error("Failed to fetch user information");
                    },
                });
            }


            function performSearch(searchTerm, sortBy) {
                $.ajax({
                    url: 'api/searchRecipeApi.php',
                    method: 'GET',
                    dataType: 'json',
                    data: {
                        searchTerm: searchTerm,
                        sortBy: sortBy
                    },

                    success: function(data) {
                        console.log(data);
                        renderRecipes(data);
                    },
                    error: function(err) {
                        showErrorMessage(err.responseText);
                    }

                });
            }

            function fetchSortedRecipes(sortBy) {
                $.ajax({
                    url: 'api/filterDropdownApi.php',
                    method: 'GET',
                    dataType: 'json',
                    data: {
                        ...selectedFilters,
                        sortBy: sortBy,
                    },
                    success: function(data) {
                        renderRecipes(data);
                    },
                    error: function(err) {
                        showErrorMessage(err.responseText);
                    }
                });
            }

            $('#sortBy').change(function() {
                var sortByValue = $(this).val();
                if (searchFromURL === true) {
                    performSearch(searchTerm, sortByValue);
                } else {
                    fetchSortedRecipes(sortByValue);
                }
            });

            function renderRecipes(data) {
                console.log(data);
                console.log('renderRecipes function called');
                console.trace('Invoked from:');
                console.log(searchFromURL);
                let cardsContainer = document.getElementById('cards-container');
                cardsContainer.innerHTML = '';
                if (searchFromURL === true) {
                    if (Array.isArray(data) && data.length > 0) {
                        data.forEach(function(recipe) {
                            console.log(recipe);
                            var starsHTML = generateStars(recipe.overall_rating);
                            var cardHTML = `
                            <div class="col-lg-4 col-md-6 mb-3">
                                <div class="card h-100 border-0 shadow">
                                    <div class="card-img-top position-relative">
                                        <div class="${recipe.recipe_category}-label">${recipe.recipe_category}</div>
                                        <img src="${recipe.recipe_image}" alt="" class="card-img-top">
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title fw-bold ">${recipe.recipe_name}</h5>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <p class="stars mb-0">${starsHTML}</p>
                                                <p class="preparation-time mb-0"><i class="fa-regular fa-clock"></i> ${recipe.cooking_time} min</p>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <p class="vegan mb-0 ms-2 text-muted small-text">${recipe.recipe_country}</p>
                                                <p class="level mb-0 me-2 text-muted small-text">${recipe.difficulty}</p>
                                            </div>
                                        
                                        <a class="btn mt-auto btn-dark" href="recipe.php?recipe_id=${recipe.recipe_id}" class="card-link"><i class="fa-solid fa-magnifying-glass"></i> View Recipe</a>
                                    </div>
                                </div>
                            </div>
                        `;
                            $('#cards-container').append(cardHTML);

                        });
                    } else {
                        showErrorMessage("No recipes found based on URL query.");
                    }
                } else {
                    if (Array.isArray(data) && data.length > 0) {
                        data.forEach(function(recipe) {
                            console.log(recipe);
                            var starsHTML = generateStars(recipe.overall_rating);
                            var cardHTML = `
                            <div class="col-lg-4 col-md-6 mb-3">
                                <div class="card h-100 border-0 shadow">
                                    <div class="card-img-top position-relative">
                                        <div class="${recipe.recipe_category}-label">${recipe.recipe_category}</div>
                                        <img src="${recipe.recipe_image}" alt="" class="card-img-top">
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title fw-bold">${recipe.recipe_name}</h5>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <p class="stars mb-0">${starsHTML}</p>
                                                <p class="preparation-time mb-0"><i class="fa-regular fa-clock"></i> ${recipe.cooking_time} min</p>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <p class="vegan mb-0 ms-2 text-muted small-text">${recipe.recipe_country}</p>
                                                <p class="level mb-0 me-2 text-muted small-text">${recipe.difficulty}</p>
                                            </div>
                                       
                                        <a class="btn mt-auto btn-dark" href="recipe.php?recipe_id=${recipe.recipe_id}" class="card-link"><i class="fa-solid fa-magnifying-glass"></i> View Recipe</a>
                                    </div>
                                </div>
                            </div>
                        `;
                            $('#cards-container').append(cardHTML);

                        });
                    } else {
                        showErrorMessage("No recipes found based on selected filters.");
                    }
                }
            }

            //Search bars searching with enter
            $('#searchInput').on('keypress', function(e) {
                if (e.key === 'Enter') {
                    var searchTerm = $(this).val();
                    var sortByValue = $('#sortBy').val();
                    performSearch(searchTerm, sortByValue);
                }
            });


            // Event listener for clicking the search icon
            $('.input-group-text').on('click', function() {
                var searchTerm = $('#searchInput').val();
                var sortByValue = $('#sortBy').val();
                performSearch(searchTerm, sortByValue);
            });



            // Retrieve the searchQuery parameter from the URL
            const urlParams = new URLSearchParams(window.location.search);
            const searchQuery = urlParams.get('query');

            function sanitizeQuery(query) {
                return query.replace(/[^\w\s]/gi, '').trim();
            }

            if (searchQuery) {
                const sanitizedQuery = sanitizeQuery(searchQuery);

                document.getElementById('searchInput').value = sanitizedQuery;
                console.log(sanitizedQuery);
                searchFromURL = true;
                performSearch(sanitizedQuery);
            }


            // filter with dropdown values
            var selectedFilters = {};

            function updateFilteredResults() {
                searchFromURL = false;
                $.ajax({
                    type: "GET",
                    url: "api/filterDropdownApi.php",
                    data: selectedFilters,
                    success: function(response) {
                        console.log(selectedFilters);
                        if (Array.isArray(response) && response.length === 0) {
                            showErrorMessage("Recipes Not Found");
                        } else if (searchFromURL === false) {
                            renderRecipes(response);
                        }
                    },
                    error: function(err) {
                        console.error(err);
                    }
                });
            }

            function addSelectedFilter(filterType, filterValue) {
                $('.selected-filter[data-type="' + filterType + '"]').remove();

                if (filterType === 'cooking-time') {
                    filterValue += ' min';
                }

                var filterHTML = '<div class="selected-filter" data-type="' + filterType + '">' + filterValue + '<span class="close-icon ms-1 " data-type="' + filterType + '"><ion-icon name="close-outline"></ion-icon></span></div>';
                $('#selectedFilters').append(filterHTML);
            }

            $('.form-select').change(function() {
                var filterType = $(this).attr('id');
                var filterValue = $(this).val();
                selectedFilters[filterType] = filterValue;

                addSelectedFilter(filterType, filterValue);

                updateFilteredResults();
            });

            $('#selectedFilters').on('click', '.close-icon', function() {
                var filterType = $(this).data('type');
                $(this).parent('.selected-filter').remove();
                delete selectedFilters[filterType];
                updateFilteredResults();
            });


            fetchAndUpdateNavbar();
        });
    </script>

</body>

</html>