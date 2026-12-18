<?php
    session_start();
    require_once 'functions.php';

    // Sheet 5 Task 2: solo el admin puede usar esta pagina, se comprueba en el servidor
    // Sheet 5 Task 2: only the admin can use this page, it is checked on the server
    $error = "";
    $success = "";
    $user = currentUser();
    $isAdmin = $user != NULL && $user["role"] === "admin";

    // Sheet 5 Task 2: las cuatro vistas y el estado que ensena cada una
    // Sheet 5 Task 2: the four views and the state that each one shows
    $viewStates = array("new" => "ordered", "process" => "shipped", "rejected" => "rejected", "finished" => "finished");
    $viewNames = array("new" => "New orders", "process" => "Orders in process", "rejected" => "Rejected orders", "finished" => "Finished orders");
    $view = $_GET["view"] ?? "new";
    if (gettype($view) != "string" || !isset($viewStates[$view])) {
        $view = "new";
    }

    $orders = array();
    if ($isAdmin) {
        handleAdminOrderPost($error, $success);
        $orders = loadList("orders.json", "order");
        if ($orders === NULL) {
            $orders = array();
        }
    }
    $list = array();
    foreach ($orders as $order) {
        if ($order["state"] === $viewStates[$view]) {
            $list[] = $order;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FreshMarket - <?php echo $viewNames[$view]; ?></title>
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
                <h1><?php echo $viewNames[$view]; ?></h1>
                <p>Order management for the administrator.</p>
            </div>
            <?php showFeedback($error, $success); ?>
            <?php if (!$isAdmin) { showAccessNotice("Only the administrator can see this page."); } else { ?>
            <ul class="tabs">
                <?php foreach ($viewNames as $key => $name) { ?>
                <?php if ($key == $view) { ?>
                <li><a class="active" href="admin.php?view=<?php echo $key; ?>"><?php echo $name; ?></a></li>
                <?php } else { ?>
                <li><a href="admin.php?view=<?php echo $key; ?>"><?php echo $name; ?></a></li>
                <?php } ?>
                <?php } ?>
            </ul>
            <?php if (count($list) == 0) { ?>
            <div class="card">
                <p>There are no orders in this view.</p>
            </div>
            <?php } ?>
            <?php foreach ($list as $order) { ?>
            <div class="card order">
                <h2>Order #<?php echo $order["id"]; ?></h2>
                <p><?php echo $order["username"]; ?> &middot; <?php echo $order["date"]; ?> &middot; <?php showStateBadge($order["state"]); ?></p>
                <?php if ($order["state"] == "rejected") { ?>
                <p class="reason"><strong>Reason:</strong> <?php echo $order["reason"]; ?></p>
                <?php } ?>
                <?php showOrderDetails($order); ?>
                <?php if ($order["state"] == "ordered") { ?>
                <form class="action-form" action="admin.php" method="post">
                    <input type="hidden" name="orderId" value="<?php echo $order["id"]; ?>">
                    <input type="submit" name="sentButton" value="Mark as sent">
                </form>
                <!-- Sheet 5 Task 2: para rechazar hay que elegir un motivo -->
                <!-- Sheet 5 Task 2: a reason has to be chosen to reject -->
                <form class="action-form" action="admin.php" method="post">
                    <input type="hidden" name="orderId" value="<?php echo $order["id"]; ?>">
                    <select name="reason">
                        <option value="">Choose a reason</option>
                        <?php foreach (rejectReasons() as $reason) { ?>
                        <option value="<?php echo $reason; ?>"><?php echo $reason; ?></option>
                        <?php } ?>
                    </select>
                    <input type="submit" class="secondary" name="rejectButton" value="Reject">
                </form>
                <?php } ?>
            </div>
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
