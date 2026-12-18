<?php
    session_start();
    require_once 'functions.php';

    // Sheet 5 Task 2: lista de clientes para bloquear y desbloquear, solo admin
    // Sheet 5 Task 2: list of customers to block and unblock, only admin
    $error = "";
    $success = "";
    $user = currentUser();
    $isAdmin = $user != NULL && $user["role"] === "admin";
    $users = array();
    $orders = array();
    if ($isAdmin) {
        if (isset($_POST["blockButton"])) {
            setBlocked(postText("position"), true, $error, $success);
        } else if (isset($_POST["unblockButton"])) {
            setBlocked(postText("position"), false, $error, $success);
        }
        $users = loadList("users.json", "user") ?? array();
        $orders = loadList("orders.json", "order") ?? array();
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FreshMarket - Customers</title>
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
                <h1>Customers</h1>
                <p>Blocked customers can not place orders.</p>
            </div>
            <?php showFeedback($error, $success); ?>
            <?php if (!$isAdmin) { showAccessNotice("Only the administrator can see this page."); } else { ?>
            <div class="card">
                <div class="table-scroll">
                    <table class="shop-table">
                        <tr><th>Username</th><th>Orders</th><th>Status</th><th>Action</th></tr>
                        <?php foreach ($users as $position => $customer) { ?>
                        <?php if ($customer["role"] === "customer") { ?>
                        <tr>
                            <td><?php echo $customer["username"]; ?></td>
                            <td><?php echo countOrders($orders, $customer["username"], false); ?></td>
                            <td><?php if ($customer["blocked"]) { echo "blocked"; } else { echo "active"; } ?></td>
                            <td>
                                <form class="row-form" action="adminCustomers.php" method="post">
                                    <input type="hidden" name="position" value="<?php echo $position; ?>">
                                    <?php if ($customer["blocked"]) { ?>
                                    <input type="submit" name="unblockButton" value="Unblock">
                                    <?php } else { ?>
                                    <input type="submit" class="secondary" name="blockButton" value="Block">
                                    <?php } ?>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php } ?>
                    </table>
                </div>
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
    </body>
</html>
