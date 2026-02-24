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
    <script src="https://kit.fontawesome.com/d95a706c26.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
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

        .delete-icon {
            cursor: pointer;
        }

        .profile-pic {
            max-width: 230px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }



        .errorMsg {
            font-size: smaller;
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

    <div class="container mt-4">
        <h3 class="fw-bold"> Account <span class="text-danger">Setting</span></h3>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5 text-center mb-3 mb-md-6" style="margin-top: 70px;">
                        <img src="" class="img-fluid rounded-circle profile-pic" alt="User Avatar" id="profile">
                        <div class="mt-2">
                            <div class="fw-lighter">
                                <div>
                                    <span id="username"></span>
                                </div>
                                <div>
                                    <span id="email"></span>
                                </div>
                                <div>
                                    Role: <span id="role"></span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="button" class="btn btn-dark" id="updateProfileButton">Update Profile</button>


                            <input type="file" id="profileImageInput" accept="image/*" style="display: none;">
                        </div>
                    </div>


                    <div class="col-md-7 text-md-start">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <div class="col-4">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link text-dark active" id="accountTab" data-bs-toggle="tab" data-bs-target="#accountSetting" type="button" role="tab" aria-controls="Account Setting" aria-selected="true">Information Setting </button>
                                </li>
                            </div>
                            <div class="col-4">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link text-dark " id="passwordTab" data-bs-toggle="tab" data-bs-target="#passwordSetting" type="button" role="tab" aria-controls="Password Setting" aria-selected="true">Password & Security</button>
                                </li>
                            </div>
                            <div class="col-4">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link text-dark " id="recipesTab" data-bs-toggle="tab" data-bs-target="#favRecipes" type="button" role="tab" aria-controls="Favourite" aria-selected="true">Favourite Recipes</button>
                                </li>
                            </div>
                        </ul>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="accountSetting" role="tabpanel" aria-labelledby="accountTab">
                                <form class="mt-4">
                                    <div class="mb-3">
                                        <label for="username" class="form-label fw-bold">Username</label>
                                        <input type="text" class="form-control" id="usernameField" value="" disabled>
                                        <div id="name-error" class="mt-2 text-danger errorMsg"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-bold">Email</label>
                                        <input type="email" class="form-control" id="emailField" value="" disabled>
                                        <div id="email-error" class="mt-2 text-danger errorMsg"></div>
                                        <div id="email-exists-error" class="mt-2 text-danger errorMsg d-none"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="role" class="form-label fw-bold">Role</label>
                                        <input type="text" class="form-control" id="roleField" value="" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label for="phoneNumber" class="form-label fw-bold">Phone Number</label>
                                        <input type="tel" class="form-control" id="phoneNumber" value="" disabled>
                                        <div id="phone-error" class="mt-2 text-danger errorMsg"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="dob" class="form-label fw-bold">Date of Birth</label>
                                        <input type="date" class="form-control" id="dob" value="" disabled>
                                    </div>
                                    <div class="mb-5">
                                        <label for="gender" class="form-label fw-bold">Gender</label>
                                        <select class="form-select" id="gender" disabled>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-12 text-end mt-3 mb-2">
                                        <button type="button" class="btn btn-dark" id="editButton">Edit</button>
                                        <button type="button" class="btn btn-dark d-none" id="updateButton">Update</button>
                                        <button type="button" class="btn btn-dark d-none" id="cancelButton">Cancel</button>

                                    </div>
                                </form>
                            </div>
                            <div class="tab-pane fade" id="passwordSetting" role="tabpanel" aria-labelledby="passwordTab-tab">
                                <form class="mt-4">
                                    <h4 class="fw-bold mb-4">Change Password</h4>
                                    <div class="mb-3">
                                        <label for="oldPassword" class="form-label fw-bold">Old Password</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control shadow-none" id="oldPassword" required>
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-eye"></i>
                                            </span>
                                        </div>
                                        <div id="oldpass-error" class="mt-2 text-danger errorMsg"></div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="newPassword" class="form-label fw-bold">New Password</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control shadow-none" id="newPassword" required>
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-eye"></i>
                                            </span>
                                        </div>
                                        <div id="newpass-error" class="mt-2 text-danger errorMsg"></div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="retypeNewPassword" class="form-label fw-bold">Re-type New Password</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control shadow-none" id="retypeNewPassword" required>
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-eye"></i>
                                            </span>
                                        </div>
                                        <div id="retypeNewPass-error" class="mt-2 text-danger errorMsg"></div>
                                    </div>
                                    <div class="col-12 text-end mt-3 mb-2">
                                        <button type="button" class="btn btn-dark" id="updatePasswordButton">Update Password</button>
                                    </div>
                                    <h4 class="fw-bold mb-4"> Security </h4>
                                    <h6 class="fw-bold mb-4"> Two Factor Authentication </h6>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" role="switch" id="twoFactor">
                                        <label class="form-check-label" for="twoFactor">Two-factor authentication</label>
                                    </div>
                                    <div class="mb-3">
                                        <label for="twoFactorOptions" class="form-label fw-bold">Choose Two-Factor Authentication Method</label>
                                        <select class="form-select" id="twoFactorOptions" required>
                                            <option value="authenticator">Authentication App</option>
                                            <option value="textMessage">Text Message</option>
                                            <option value="email">Email</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="twoFactorCode" class="form-label fw-bold">Two-Factor Authentication Code</label>
                                        <input type="text" class="form-control" id="twoFactorCode" required>
                                        <small class="form-text text-muted">Enter the code from your selected authentication method.</small>
                                    </div>

                                    <div class="col-12 text-end mt-3 mb-2">
                                        <button type="button" class="btn btn-dark" id="confirm">Confirm</button>
                                    </div>

                                </form>
                            </div>
                            <div class="tab-pane fade" id="favRecipes" role="tabpanel" aria-labelledby="recipesTab">

                                <div class="popular container">
                                    <div class="row mx-auto">
                                        <h3 class="fw-bold mt-4 mb-4">Favorite Recipes</h3>
                                    </div>
                                    <div class="container">
                                        <div id="latest-card-container" class="row">
                                            <!-- append cards here -->
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/d95a706c26.js" crossorigin="anonymous"></script>
    <script src="js/navbar.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var searchIcon = document.getElementById('searchSmallicon');

            searchIcon.addEventListener('click', function() {
                window.location.href = 'searchRecipe.php';
            });
        });

        function validateEmail(email) {
            const re = /\S+@\S+\.\S+/;
            return re.test(String(email).toLowerCase());
        }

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


        $("#updateProfileButton").click(function() {
            $("#profileImageInput").trigger("click");
        });

        $(document).ready(function() {
            $('.fa-eye').on('click', function() {
                var inputField = $(this).closest('.input-group').find('input');
                if (inputField.attr('type') === 'password') {
                    inputField.attr('type', 'text');
                } else {
                    inputField.attr('type', 'password');
                }
            });


            $('#updatePasswordButton').on('click', function(e) {
                e.preventDefault();
                var oldPassword = $('#oldPassword').val();
                var newPassword = $('#newPassword').val();
                var retypeNewPassword = $('#retypeNewPassword').val();

                $('#oldpass-error, #newpass-error, #retypeNewPass-error').html('');


                var error = false;
                if (oldPassword === '') {
                    $('#oldpass-error').html("Please fill out this field");
                    error = true;
                }
                if (newPassword === '') {
                    $('#newpass-error').html("Please fill out this field");
                    error = true;
                }
                if (retypeNewPassword === '') {
                    $('#retypeNewPass-error').html("Please fill out this field");
                    error = true;
                }

                if (error) {
                    return;
                }

                if (newPassword !== retypeNewPassword) {
                    $('#retypeNewPass-error').html("Passwords do not match");
                    return;
                }

                var passV = /^(?=.*[0-9])(?=.*[!@#$%^&*])[a-zA-Z0-9!@#$%^&*]{7,15}$/;

                if (!passV.test(newPassword)) {
                    $('#newpass-error').html('Password must contain 7 to 15 characters with at least one numeric digit and a special character');
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: 'api/changePasswordApi.php',
                    data: {
                        oldPassword: oldPassword,
                        newPassword: newPassword
                    },

                    success: function(response) {
                        var responseData = JSON.parse(response);
                        if (responseData.success) {
                            alert("Password updated successfully!");
                            $('#oldPassword').val('');
                            $('#newPassword').val('');
                            $('#retypeNewPassword').val('');
                        } else if (responseData.error === "Old password is incorrect") {

                            $('#oldpass-error').html(responseData.error);
                        } else {
                            alert(responseData.error);
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseText;
                        $('#oldpass-error').text(errorMessage);
                    }
                });
            });

            function displayFavoriteRecipes() {
                $.ajax({
                    type: 'GET',
                    url: 'api/getFavoriteRecipes.php',
                    dataType: 'json',
                    success: function(response) {
                        if (response.length > 0) {
                            response.forEach(function(recipe) {
                                var starsHTML = generateStars(recipe.overall_rating);
                                var cardHtml = `
                                    <div class="card col-lg-6 my-2 h-100 border-0 shadow">
                                    <ion-icon name="close-outline" class="delete-icon position-absolute top-0 end-0 mt-2 me-2 fs-5" data-recipe-id="${recipe.recipe_id}"></ion-icon>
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
                                    </div>`;
                                $('#latest-card-container').append(cardHtml);
                            });
                            $('#latest-card-container').on('click', '.delete-icon', function() {
                                var recipeId = $(this).data('recipe-id');
                                var $clickedIcon = $(this);
                                $.ajax({
                                    method: 'POST',
                                    url: 'api/deleteFavRecipe.php',
                                    data: {
                                        recipeId: recipeId
                                    },
                                    success: function(response) {
                                        $clickedIcon.closest('.card').remove();
                                    },
                                    error: function() {}
                                });
                            });
                        } else {
                            $('#latest-card-container').append('<p>No favorite recipes found.</p>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching favorite recipes:', error);
                    }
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
                        const profileImageUrl = response.profile.replace("../", "");

                        updateUserNavbar(profileImageUrl);
                    },
                    error: function() {
                        console.error("Failed to fetch user information");
                    },
                });
            }

            $("#usernameField, #emailField, #phoneNumber, #dob, #gender").prop(
                "disabled",
                true
            );

            // Edit button click event
            $("#editButton").click(function() {
                $("#usernameField, #emailField, #phoneNumber, #dob, #gender").prop(
                    "disabled",
                    false
                );
                $("#updateButton").removeClass("d-none");
                $("#cancelButton").removeClass("d-none");
                $(this).addClass("d-none");
            });

            $.ajax({
                type: "GET",
                url: "api/userInfoApi.php",
                dataType: "json",
                success: function(response) {
                    $("#username").html(response.username);
                    $("#email").html(response.email);
                    $("#role").html(response.role);
                    $("#usernameField").val(response.username);
                    $("#emailField").val(response.email);
                    $("#roleField").val(response.role);
                    $("#phoneNumber").val(response.phone);
                    $("#dob").val(response.birthday);
                    $("#gender").val(response.gender);
                    const correctedImageUrl = response.profile.replace("../", "");
                    $("#profile").attr("src", correctedImageUrl);
                },
                error: function() {
                    console.error("Failed to fetch user information");
                },
            });

            $("#cancelButton").click(function() {
                // Fetch original values
                $.ajax({
                    type: "GET",
                    url: "api/userInfoApi.php",
                    dataType: "json",
                    success: function(response) {
                        $("#usernameField").val(response.username);
                        $("#emailField").val(response.email);
                        $("#phoneNumber").val(response.phone);
                        $("#dob").val(response.birthday);
                        $("#gender").val(response.gender);
                        $('#name-error').text("");
                        $("#email-error").text("");
                    },
                    error: function() {
                        console.error("Failed to fetch user information");
                    },
                });
                $("#usernameField, #emailField, #phoneNumber, #dob, #gender").prop(
                    "disabled",
                    true
                );
                $("#updateButton").addClass("d-none");
                $("#editButton").removeClass("d-none");
                $("#cancelButton").addClass("d-none");
                $("#email-exists-error").addClass("d-none").text("");
            });

            $("#updateButton").click(function() {
                var updatedUsername = $("#usernameField").val();
                var updatedEmail = $("#emailField").val();
                var updatedPhone = $("#phoneNumber").val();
                var updatedDob = $("#dob").val();
                var updatedGender = $("#gender").val();

                $("#name-error, #email-error").empty();

                var error = false;
                if (updatedUsername === "") {
                    $("#name-error").html("Please fill out this field");
                    error = true;
                }
                if (updatedEmail === "") {
                    $("#email-error").html("Please fill out this field");
                    error = true;
                } else if (!validateEmail(updatedEmail)) {
                    $("#email-error").html("Please enter a valid email address");
                    error = true;
                }
                if (error) {
                    return;
                }

                $.ajax({
                    type: "POST",
                    url: "api/updateUserApi.php",
                    data: {
                        username: updatedUsername,
                        email: updatedEmail,
                        phone: updatedPhone,
                        birthday: updatedDob,
                        gender: updatedGender,
                    },
                    dataType: "json",
                    success: function(response) {
                        console.log("User information updated successfully:", response);
                        $("#usernameField, #emailField, #phoneNumber, #dob, #gender").prop(
                            "disabled",
                            true
                        );

                        $("#editButton").removeClass("d-none");
                        $("#updateButton").addClass("d-none");
                        $("#cancelButton").addClass("d-none");
                        $("#email-exists-error").addClass("d-none").text("");
                    },
                    error: function(xhr) {
                        if (
                            xhr.responseJSON &&
                            xhr.responseJSON.error === "Email already exists"
                        ) {
                            $("#email-exists-error")
                                .removeClass("d-none")
                                .text(xhr.responseJSON.error);
                            $("#email-error").empty();
                        } else {
                            console.error("Failed to update user information");
                        }
                    },
                });
            });

            $("#profileImageInput").change(function(event) {
                const file = event.target.files[0];

                const formData = new FormData();
                formData.append("profileImage", file);
                $.ajax({
                    type: "POST",
                    url: "api/updateProfileApi.php",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        console.log("Profile picture updated successfully:", response);

                        $("#profile").attr("src", URL.createObjectURL(file));
                    },
                    error: function(xhr) {
                        console.error("Failed to update profile picture:", xhr);
                    },
                });
            });
            fetchAndUpdateNavbar();
            displayFavoriteRecipes();
        });
    </script>
</body>

</html>