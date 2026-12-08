<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FreshMarket - Customer Login</title>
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
                    <li><a href="login.php">Customer Area</a></li>
                    <li><a href="about.php">Seller Information</a></li>
                    <li><a class="cart-button" href="shoppingCart.php">Shopping Cart</a></li>
                    <!-- Task 2: botones de estilo, llaman a funciones de darkmode.js -->
                    <!-- Task 2: style buttons, they call functions of darkmode.js -->
                    <li><button type="button" onclick="toggleDark()">Dark mode</button></li>
                    <li><button type="button" onclick="toggleLayout()">Layout</button></li>
                </ul>
            </div>
        </div>
        <div class="container narrow">
            <h1>Customer Login</h1>
            <p>Please enter your credentials to access your account.</p>
            <form action="customer.php" method="get">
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
                <!-- primer boton al registro, al formulario. -->
                <!-- first button goes to the registration, second one sends the form -->
                <p>
                    <a href="registration.php"><button type="button" class="secondary">Go to Registration</button></a>
                    <!-- Task 1: el boton valida y solo si todo esta bien va a customer.php -->
                    <!-- Task 1: the button validates and only goes to customer.php if all is correct -->
                    <button type="button" onclick="checkLogin()">Login</button>
                </p>
            </form>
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
