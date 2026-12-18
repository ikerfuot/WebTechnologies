<?php
    session_start();
    require_once 'functions.php';

    // Sheet 5 Task 1: primero se procesan los formularios, asi el icono sale bien
    // Sheet 5 Task 1: first the forms are processed, so the icon is correct
    $error = "";
    $success = "";
    $products = loadProducts();
    if (isset($_POST["loginButton"])) {
        loginUser($error);
    }
    $user = currentUser();
    if (isset($_POST["loginButton"]) && $user != NULL) {
        $success = "You are now logged in as " . $user["username"] . ".";
    }
    handleCartPost($products, $error, $success);
    if (isset($_POST["orderButton"])) {
        placeOrder($user, $products, $error, $success);
    }

    $items = cartItems($products);
    $percent = 0;
    $orderNumber = 0;
    $discountNumber = 0;
    if ($user != NULL && $user["role"] === "customer") {
        $orders = loadList("orders.json", "order");
        if ($orders !== NULL) {
            // Sheet 5 Task 3: el descuento se ve aqui antes de confirmar el pedido
            // Sheet 5 Task 3: the discount is shown here before the order is confirmed
            $discountNumber = countOrders($orders, $user["username"], true) + 1;
            $percent = discountPercent($discountNumber);
            $orderNumber = countOrders($orders, $user["username"], false) + 1;
        }
    }
    $totals = calculateTotals($items, $percent);

    // Sheet 5 Task 4: barra de envio gratis desde 60 EUR, step va de 0 a 10
    // Sheet 5 Task 4: free delivery bar from 60 EUR, step goes from 0 to 10
    $missing = 6000 - toCents($totals["total"]);
    $step = (int)(toCents($totals["total"]) * 10 / 6000);
    if ($step > 10) {
        $step = 10;
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FreshMarket - Shopping Cart</title>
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
                <h1>Shopping Cart</h1>
                <p>Prices per product are without tax.</p>
            </div>
            <?php showFeedback($error, $success); ?>
            <?php if (count($items) == 0) { ?>
            <div class="card centered">
                <h2>Your shopping cart is empty</h2>
                <p>Add some fresh products and they will appear here.</p>
                <a class="button-link" href="index.php">Go shopping</a>
            </div>
            <?php } else { ?>
            <!-- Sheet 5 Task 1: productos con cantidad, precio de uno y total -->
            <!-- Sheet 5 Task 1: products with amount, price of one item and total -->
            <div class="card">
                <h2>Selected products</h2>
                <div class="table-scroll">
                    <table class="shop-table">
                        <tr><th>Product</th><th>Price per item</th><th>Amount</th><th>Line total</th></tr>
                        <?php foreach ($items as $item) { ?>
                        <tr>
                            <td><a href="product.php?pid=<?php echo $item["pid"]; ?>"><?php echo $item["name"]; ?></a></td>
                            <td><?php echo $item["price"]; ?> EUR</td>
                            <td>
                                <form class="row-form" action="shoppingCart.php" method="post">
                                    <input type="hidden" name="pid" value="<?php echo $item["pid"]; ?>">
                                    <input type="number" name="quantity" value="<?php echo $item["quantity"]; ?>" min="1">
                                    <input type="submit" name="updateButton" value="Update">
                                    <input type="submit" class="secondary" name="removeButton" value="Remove" formnovalidate>
                                </form>
                            </td>
                            <td><?php echo formatPrice(toCents($item["price"]) * $item["quantity"]); ?> EUR</td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
            <div class="card">
                <h2>Order summary</h2>
                <?php if ($percent > 0) { ?>
                <p class="discount-note">This is your order number <?php echo $discountNumber; ?>, so you get <?php echo $percent; ?>% off!</p>
                <?php } ?>
                <?php showTotals($totals); ?>
                <!-- Sheet 5 Task 4: solo informa, no se cobra envio -->
                <!-- Sheet 5 Task 4: it only informs, no delivery is charged -->
                <div class="delivery">
                    <?php if ($missing > 0) { ?>
                    <p>Add <?php echo formatPrice($missing); ?> EUR more for free delivery</p>
                    <?php } else { ?>
                    <p class="delivery-done">You have free delivery</p>
                    <?php } ?>
                    <div class="delivery-bar">
                        <div class="delivery-fill step-<?php echo $step; ?>"></div>
                    </div>
                </div>
                <?php if ($user == NULL) { ?>
                <p>Please log in to place your order. New here? <a href="registration.php">Create an account</a>.</p>
                <?php } else if ($user["role"] === "admin") { ?>
                <p>The administrator account can not place orders.</p>
                <input type="submit" value="Place order" disabled>
                <?php } else if ($user["blocked"]) { ?>
                <!-- Sheet 5 Task 2: cliente bloqueado, boton desactivado con el aviso -->
                <!-- Sheet 5 Task 2: blocked customer, disabled button with the message -->
                <p class="blocked-note">Your account is blocked by the administrator</p>
                <input type="submit" value="Place order" disabled>
                <?php } else { ?>
                <!-- Sheet 5 Task 1: confirmar el pedido -->
                <!-- Sheet 5 Task 1: confirm the order -->
                <form class="plain-form" action="shoppingCart.php" method="post">
                    <input type="hidden" name="orderNumber" value="<?php echo $orderNumber; ?>">
                    <input type="submit" name="orderButton" value="Place order">
                </form>
                <?php } ?>
            </div>
            <?php if ($user == NULL) { ?>
            <!-- Sheet 5 Task 1: login dentro del carrito, despues seguimos en esta pagina -->
            <!-- Sheet 5 Task 1: login inside the cart, afterwards we stay on this page -->
            <div class="login-box">
                <h2>Log in to order</h2>
                <?php showLoginForm(); ?>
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
        <script src="validation.js"></script>
    </body>
</html>
