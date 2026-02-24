<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <script src="https://kit.fontawesome.com/d95a706c26.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/navbarStyle.css">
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

        .errorMsg {
            font-size: smaller;
        }

        .register {
            background-color: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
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
                        <a class="btn btn-outline-secondary mx-2" href="login.php">Login</a>
                        <a class="btn btn-outline-secondary" href="register.php">Register</a>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    <div class="container pt-3">
        <div class="row justify-content-end">
            <div class="col-12 col-md-6">
                <form class="p-4 register mb-3">
                    <h3 class="text-center text-danger fw-bold">Registration</h3>
                    <div class="mb-3">
                        <label for="username" class="form-label fw-bold">Username</label>
                        <input type="text" class="form-control p-2" id="username">
                        <div id="name-error" class="mt-2 text-danger errorMsg"></div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Email</label>
                        <input type="email" class="form-control p-2" id="email">
                        <div id="email-error" class="mt-2 text-danger errorMsg"></div>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">Role</label>
                        <select class="form-select p-2" id="role">
                            <option value="Chef">Chef</option>
                            <option value="User">User</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Password</label>
                        <input type="password" class="form-control p-2" id="password">
                        <div id="pass-error" class="mt-2 text-danger errorMsg"></div>
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label fw-bold">Confirm Password</label>
                        <input type="password" class="form-control p-2" id="confirmPassword">
                        <div id="confirm-pass-error" class="mt-2 text-danger errorMsg"></div>
                    </div>

                    <div class="mb-3">
                        <label for="profilePicture" class="form-label fw-bold">Upload Profile</label>
                        <input type="file" class="form-control" id="profilePicture" accept="image/*">
                        <div id="profile-picture-error" class="mt-2 text-danger errorMsg"></div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 mb-3" id="register_btn">Register</button>
                    <div class="text-center">
                        Already have an account? <a href="login.php">Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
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
        $('document').ready(function() {
            $('#register_btn').click(function(e) {
                e.preventDefault();
                var username = $('#username').val();
                var email = $('#email').val();
                var role = $('#role').val();
                var password = $('#password').val();
                var confirmPassword = $('#confirmPassword').val();
                var profilePic = $('#profilePicture')[0].files[0];

                $('#name-error, #email-error, #pass-error, #confirm-pass-error, #profile-picture-error').empty();

                var error = false;
                if (username === '') {
                    $('#name-error').html('Please fill out this field');
                    error = true;
                }
                if (email === '') {
                    $('#email-error').html('Please fill out this field');
                    error = true;
                } else if (!validateEmail(email)) {
                    $('#email-error').html('Please enter a valid email address');
                    error = true;
                }

                if (password === '') {
                    $('#pass-error').html('Please fill out this field');
                    error = true;
                }
                if (confirmPassword === '') {
                    $('#confirm-pass-error').html('Please fill out this field');
                    error = true;
                }
                if (!profilePic) {
                    $('#profile-picture-error').html('Please upload a profile picture');
                    error = true;
                }

                if (error) {
                    return;
                }

                if (password !== confirmPassword) {
                    $('#confirm-pass-error').html('Passwords do not match');
                    return;
                }

                var passV = /^(?=.*[0-9])(?=.*[!@#$%^&*])[a-zA-Z0-9!@#$%^&*]{7,15}$/;

                if (!passV.test(password)) {
                    $('#pass-error').html('Password must contain 7 to 15 characters with at least one numeric digit and a special character');
                    return;
                }

                var formData = new FormData();
                formData.append('username', username);
                formData.append('email', email);
                formData.append('role', role);
                formData.append('password', password);

                formData.append('profilePicture', profilePic);

                $.ajax({
                        type: "POST",
                        url: "api/registerAPI.php",
                        data: formData,
                        contentType: false,
                        processData: false,
                        cache: false,
                    })
                    .done(function(msg) {
                        if (msg == 'Success') {
                            window.location.href = "userInfo.php";
                        } else if (msg == 'Email already registered') {
                            $('#email-error').html('This email is already registered');
                        } else {
                            alert("Unable to register!");
                        }
                    });
            })
        })
    </script>
</body>

</html>