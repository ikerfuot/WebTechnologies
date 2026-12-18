<?php
    session_start();
    require_once 'functions.php';

    $error = "";
    $success = "";
    $user = currentUser();
    $isCustomer = $user != NULL && $user["role"] === "customer";
    $orders = array();
    if ($isCustomer) {
        handleCustomerOrderPost($user, $error, $success);
        // se leen despues de procesar los botones, con el estado nuevo
        // they are read after processing the buttons, with the new state
        $orders = loadList("orders.json", "order");
        if ($orders === NULL) {
            $orders = array();
        }
        handleOrderAgain($user, $orders, loadProducts(), $error, $success);
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FreshMarket - My orders</title>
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
        <div class="container">
            <div class="page-title">
                <h1>My orders</h1>
                <p>You can cancel an order as long as it has not been sent.</p>
            </div>
            <?php showFeedback($error, $success); ?>
            <?php if (!$isCustomer) { showAccessNotice("Please log in as a customer to see your orders."); } else { ?>
            <?php if (countOrders($orders, $user["username"], false) == 0) { ?>
            <div class="card">
                <p>You have no orders yet.</p>
            </div>
            <?php } ?>
            <?php
                // Sheet 5 Task 2: pedidos del cliente, del mas nuevo al mas viejo
                // Sheet 5 Task 2: orders of the customer, from the newest to the oldest
                for ($i = count($orders) - 1; $i >= 0; $i--) {
                    $order = $orders[$i];
                    if ($order["username"] === $user["username"]) {
            ?>
            <div class="card order">
                <h2>Order #<?php echo $order["id"]; ?></h2>
                <p><?php echo $order["date"]; ?> &middot; <?php showStateBadge($order["state"]); ?></p>
                <?php if ($order["state"] == "rejected") { ?>
                <p class="reason"><strong>Reason:</strong> <?php echo $order["reason"]; ?></p>
                <?php } ?>
                <?php showOrderDetails($order); ?>
                <form class="action-form" action="orders.php" method="post">
                    <input type="hidden" name="orderId" value="<?php echo $order["id"]; ?>">
                    <?php if ($order["state"] == "ordered") { ?>
                    <input type="submit" class="secondary" name="cancelButton" value="Cancel">
                    <?php } else if ($order["state"] == "shipped") { ?>
                    <input type="submit" name="receivedButton" value="I received it">
                    <?php } ?>
                    <!-- Sheet 5 Task 4: repetir el pedido -->
                    <!-- Sheet 5 Task 4: repeat the order -->
                    <input type="submit" class="secondary" name="againButton" value="Order again">
                </form>
            </div>
            <?php } ?>
            <?php } ?>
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
    </body>
</html>
