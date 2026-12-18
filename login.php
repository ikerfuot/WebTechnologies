<?php
    session_start();
    require_once 'functions.php';

    // Sheet 5 Task 1: login de verdad contra users.json
    // Sheet 5 Task 1: real login against users.json
    $error = "";
    if (isset($_POST["loginButton"])) {
        loginUser($error);
    }
    $user = currentUser();
    $newOrders = array();
    if ($user != NULL && $user["role"] === "admin") {
        foreach (loadList("orders.json", "order") ?? array() as $order) {
            if ($order["state"] === "ordered") {
                $newOrders[] = $order;
            }
        }
    }
?>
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
            <h1>Customer Login</h1>
            <?php if ($user == NULL) { ?>
            <p>Please enter your credentials to access your account.</p>
            <?php showFeedback($error, ""); ?>
            <?php showLoginForm(); ?>
            <?php } else if ($user["role"] === "admin") { ?>
            <!-- Sheet 5 Task 2: al entrar, el admin ve sus pedidos nuevos -->
            <!-- Sheet 5 Task 2: after logging in, the admin sees the new orders -->
            <p>You are logged in as <?php echo $user["username"]; ?>.</p>
            <?php showFeedback("", ""); ?>
            <div class="card">
                <h2>New orders</h2>
                <?php if (count($newOrders) == 0) { ?>
                <p class="left">There are no new orders.</p>
                <?php } else { ?>
                <div class="table-scroll">
                    <table class="shop-table">
                        <tr><th>Order</th><th>Customer</th><th>Date</th><th>Total</th></tr>
                        <?php foreach ($newOrders as $order) { ?>
                        <tr>
                            <td>#<?php echo $order["id"]; ?></td>
                            <td><?php echo $order["username"]; ?></td>
                            <td><?php echo $order["date"]; ?></td>
                            <td><?php echo $order["total"]; ?> EUR</td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
                <?php } ?>
                <ul class="button-list">
                    <li><a class="button-link" href="admin.php">Manage orders</a></li>
                </ul>
            </div>
            <?php } else { ?>
            <div class="card centered">
                <h2>Welcome, <?php echo $user["username"]; ?>!</h2>
                <p>You are logged in.</p>
                <ul class="button-list">
                    <li><a class="button-link" href="customer.php">My profile</a></li>
                    <li><a class="button-link" href="orders.php">My orders</a></li>
                    <li><a class="button-link outline" href="shoppingCart.php">Shopping cart</a></li>
                </ul>
            </div>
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
