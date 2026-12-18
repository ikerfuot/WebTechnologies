<?php
    session_start();
    require_once 'functions.php';

    // Sheet 5 Task 1: perfil del usuario conectado y cambio de contrasena
    // Sheet 5 Task 1: profile of the logged in user and password change
    $error = "";
    $success = "";
    $user = currentUser();
    if ($user != NULL && isset($_POST["profileButton"])) {
        changePassword($user, $error, $success);
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FreshMarket - Customer Profile</title>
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
            <h1>Customer Profile</h1>
            <p>Welcome to your personal account area.</p>
            <?php showFeedback($error, $success); ?>
            <?php if ($user == NULL) { showAccessNotice("Please log in to see your profile."); } else { ?>
            <form action="customer.php" method="post">
                <h2>Personal Information</h2>
                <p>
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" value="<?php echo $user["username"]; ?>" readonly>
                    <span class="message" id="usernameMessage"></span>
                </p>
                <p>
                    <label for="currentPassword">Current Password:</label>
                    <input type="password" id="currentPassword" name="currentPassword">
                </p>
                <p>
                    <label for="password">New Password:</label>
                    <input type="password" id="password" name="password">
                    <span class="message" id="passwordMessage"></span>
                </p>
                <p>
                    <label for="confirmPassword">Repeat New Password:</label>
                    <input type="password" id="confirmPassword" name="confirmPassword">
                    <span class="message" id="confirmPasswordMessage"></span>
                </p>
                <p>
                    <!-- Task 1: el boton valida los campos antes de enviar -->
                    <!-- Task 1: the button validates the fields before sending -->
                    <input type="submit" name="profileButton" value="Change password" onclick="return checkProfile()">
                </p>
            </form>
            <div class="card centered">
                <h2>Account Options</h2>
                <ul class="button-list">
                    <li><a class="button-link" href="logout.php">Log out</a></li>
                    <li><a class="button-link outline" href="index.php">Return to Homepage</a></li>
                </ul>
            </div>
            <?php } ?>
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
