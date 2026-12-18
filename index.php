<?php
    // Sheet 5 Task 1: sesion para el menu y el icono del carrito
    // Sheet 5 Task 1: session for the menu and the cart icon
    session_start();
    require_once 'functions.php';
    $user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FreshMarket</title>
        <link rel="stylesheet" type="text/css" href="mystyle.css">
    </head>
    <body>
        <?php
            // Sheet 4 Task 2: textos de la pagina guardados en variables
            // Sheet 4 Task 2: texts of the page saved in variables
            $heroTitle = "Welcome to FreshMarket Web-Shop";
            $heroText = "Your online shop for fresh meat, fish, and groceries.";
            $heroButton = "Discover our fresh fish";
            $categoriesTitle = "Product Categories";

            // Sheet 4 Task 2: categorias con sus subcategorias, la clave va en el enlace
            // Sheet 4 Task 2: categories with their subcategories, the key goes in the link
            $categories = array(
                "meat" => array(
                    "name" => "Meat &amp; Poultry",
                    "subcategories" => array("poultry" => "Poultry", "beefPork" => "Beef &amp; Pork")
                ),
                "fish" => array(
                    "name" => "Fish &amp; Seafood",
                    "subcategories" => array("freshFish" => "Fresh Fish", "seafood" => "Seafood")
                )
            );
        ?>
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
            <!-- Gran fondo verde - green banner -->
            <div class="hero">
                <div>
                    <h1><?php echo $heroTitle; ?></h1>
                    <p><?php echo $heroText; ?></p>
                    <a class="button-link light" href="categoryList.php?subcategory=freshFish"><?php echo $heroButton; ?></a>
                </div>
                <img src="images/salmon.jpg" alt="Fresh salmon fillet" width="200" height="200">
            </div>
            <h2><?php echo $categoriesTitle; ?></h2>
            <!-- categorias con subcategorias - categories with 2 subcategories each -->
            <ul class="category-list">
                <?php
                    // Sheet 4 Task 2: un li por categoria y dentro sus subcategorias
                    // Sheet 4 Task 2: one li for each category and its subcategories inside
                    foreach ($categories as $category => $info) {
                ?>
                <li>
                    <a href="categoryList.php?category=<?php echo $category; ?>"><?php echo $info["name"]; ?></a>
                    <ul>
                        <?php foreach ($info["subcategories"] as $subcategory => $subName) { ?>
                        <li><a href="categoryList.php?subcategory=<?php echo $subcategory; ?>"><?php echo $subName; ?></a></li>
                        <?php } ?>
                    </ul>
                </li>
                <?php } ?>
            </ul>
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
