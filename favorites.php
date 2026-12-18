<?php
    session_start();
    require_once 'functions.php';

    // Sheet 5 Task 4: productos favoritos del cliente, guardados en users.json
    // Sheet 5 Task 4: favorite products of the customer, saved in users.json
    $error = "";
    $success = "";
    $products = loadProducts();
    $user = currentUser();
    handleShopPost($products, $user, $error, $success);
    // se vuelve a leer por si han cambiado los favoritos
    // it is read again in case the favorites have changed
    $user = currentUser();
    $isCustomer = $user != NULL && $user["role"] === "customer";
    $list = array();
    if ($isCustomer) {
        foreach ($products as $product) {
            if (isFavorite($user, $product["pid"])) {
                $list[] = $product;
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FreshMarket - Favorites</title>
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
                <h1>My favorites</h1>
                <p>The products you like the most, in one place.</p>
            </div>
            <?php showFeedback($error, $success); ?>
            <?php if (!$isCustomer) { showAccessNotice("Please log in as a customer to see your favorites."); } else { ?>
            <?php if (count($list) == 0) { ?>
            <div class="card">
                <p>You have no favorites yet.</p>
            </div>
            <?php } ?>
            <ul class="product-list">
                <?php foreach ($list as $product) { ?>
                <li>
                    <img src="<?php echo $product["imagepath"]; ?>" alt="<?php echo $product["name"]; ?>" width="200" height="200">
                    <h3><?php echo $product["name"]; ?></h3>
                    <p class="price"><?php echo $product["price"]; ?> EUR <span class="unit">/ portion</span></p>
                    <form class="plain-form" action="favorites.php" method="post">
                        <input type="hidden" name="pid" value="<?php echo $product["pid"]; ?>">
                        <p>
                            <label for="quantity<?php echo $product["pid"]; ?>">Quantity:</label>
                            <input type="number" id="quantity<?php echo $product["pid"]; ?>" name="quantity" value="1" min="1">
                        </p>
                        <input type="submit" name="cartButton" value="Add to cart">
                        <?php showFavoriteButton($user, $product["pid"]); ?>
                    </form>
                    <a class="button-link outline" href="product.php?pid=<?php echo $product["pid"]; ?>">View Details</a>
                </li>
                <?php } ?>
            </ul>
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
