<?php
    session_start();
    require_once 'functions.php';

    // Sheet 5 Task 1: registro de verdad, el usuario se guarda en users.json
    // Sheet 5 Task 1: real registration, the user is saved in users.json
    $error = "";
    $created = false;
    if (isset($_POST["registerButton"])) {
        $created = registerUser($error);
    }
    $user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FreshMarket - Customer Registration</title>
        <link rel="stylesheet" type="text/css" href="mystyle.css">
    </head>
    <body>
        <!-- Barra superior - top bar -->
        <div class="topbar">Free home delivery from 60 EUR &middot; Fresh products every day</div>
        <!-- header: logo + main menu (same on every page) -->
        <div class="header">
            <a href="index.php"><img src="images/logo.png" alt="FreshMarket logo" width="200" height="50"></a>
            <div class="menu">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <?php showUserLinks($user); ?>
                    <li><a href="about.php">Seller Information</a></li>
                    <?php showCartLink(); ?>
                    <!-- Task 2: botones de estilo, llaman a funciones de darkmode.js -->
                    <!-- Task 2: style buttons, they call functions of darkmode.js -->
                    <li><button type="button" onclick="toggleDark()">Dark mode</button></li>
                    <li><button type="button" onclick="toggleLayout()">Layout</button></li>
                </ul>
            </div>
        </div>
        <div class="container narrow">
            <h1>Customer Registration</h1>
            <p>Please enter your details to create a new user account.</p>
            <?php showFeedback($error, ""); ?>
            <?php if ($created) { ?>
            <div class="card centered">
                <h2>Your account was created</h2>
                <p>You can log in now with your username and password.</p>
                <a class="button-link" href="login.php">Go to Login</a>
            </div>
            <?php } else { ?>
            <form action="registration.php" method="post">
                <p>
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username">
                    <span class="message" id="usernameMessage"></span>
                </p>
                <p>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password">
                    <span class="message" id="passwordMessage"></span>
                </p>
                <p>
                    <label for="confirmPassword">Confirm Password:</label>
                    <input type="password" id="confirmPassword" name="confirmPassword">
                    <span class="message" id="confirmPasswordMessage"></span>
                </p>
                <p>
                    <!-- Task 1: el boton valida y solo si todo esta bien se envia el formulario -->
                    <!-- Task 1: the button validates and the form is only sent if all is correct -->
                    <input type="submit" name="registerButton" value="Register" onclick="return checkRegistration()">
                    <a href="login.php"><button type="button" class="secondary">Cancel</button></a>
                </p>
            </form>
            <?php } ?>
            <p>
                <a href="index.php">Return to Homepage</a>
            </p>
        </div>
        <!-- pie de pagina - footer -->
        <div class="footer">
            <p><a href="index.php">Home</a> | <a href="login.php">Customer Area</a> | <a href="about.php">Seller Information</a></p>
            <p>FreshMarket Supermarket &middot; Esplanade 10, 85049 Ingolstadt &middot; +49 888 9999 0</p>
            <p>&copy; 2026 FreshMarket - Group 3 - Web Technologies</p>
        </div>
        <script src="darkmode.js"></script>
        <script src="validation.js"></script>
    </body>
</html>
