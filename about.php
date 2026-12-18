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
        <title>FreshMarket - About Seller</title>
        <link rel="stylesheet" type="text/css" href="mystyle.css">
    </head>
    <body>
        <?php
            // Sheet 4 Task 2: textos de la pagina guardados en variables
            // Sheet 4 Task 2: texts of the page saved in variables
            $pageTitle = "Seller Information";
            $pageText = "General contact and legal details about the web-shop owner.";

            // Sheet 4 Task 2: datos de las dos tablas, nombre de la fila => valor
            // Sheet 4 Task 2: data of the two tables, row name => value
            $companyDetails = array(
                "Store Name" => "FreshMarket Supermarket",
                "Owner / Representative" => "Group 3",
                "Address" => "Esplanade 10, 85049 Ingolstadt, Germany"
            );
            $contactInfo = array(
                "Phone" => "+49 888 9999 0",
                "Email" => "info@freshmarket.de",
                "Opening Hours" => "Mon - Sat, 9:00 - 21:30"
            );
        ?>
        <!-- Barra superior - Top bar -->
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
                <h1><?php echo $pageTitle; ?></h1>
                <p><?php echo $pageText; ?></p>
            </div>
            <div class="row">
                <div class="col-6">
                    <div class="card">
                        <h2>Company Details</h2>
                        <table>
                            <?php
                                // Sheet 4 Task 2: una fila de la tabla por cada dato
                                // Sheet 4 Task 2: one table row for each data
                                foreach ($companyDetails as $label => $value) {
                                    echo "<tr><th>$label</th><td>$value</td></tr>";
                                }
                            ?>
                        </table>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card">
                        <h2>Contact Information</h2>
                        <table>
                            <?php
                                foreach ($contactInfo as $label => $value) {
                                    echo "<tr><th>$label</th><td>$value</td></tr>";
                                }
                            ?>
                        </table>
                    </div>
                </div>
            </div>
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
