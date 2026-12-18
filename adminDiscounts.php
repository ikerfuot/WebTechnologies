<?php
    session_start();
    require_once 'functions.php';

    // Sheet 5 Task 3: valida y guarda las dos reglas de descuento
    // Sheet 5 Task 3: validates and saves the two discount rules
    function saveRules(&$error, &$success) {
        $rules = array();
        for ($i = 0; $i < 2; $i++) {
            $every = postText("every" . $i);
            $percent = postText("percent" . $i);
            if (!isWholeNumber($every) || (int)$every < 1) {
                $error = "The number of orders has to be a whole number of at least 1.";
                return;
            }
            if (!isWholeNumber($percent) || (int)$percent < 0 || (int)$percent > 100) {
                $error = "The percentage has to be a whole number between 0 and 100.";
                return;
            }
            $rules[] = array("every" => (int)$every, "percent" => (int)$percent);
        }
        if (saveList("discounts.json", "rule", $rules)) {
            $success = "The discounts were saved.";
        }
    }

    $error = "";
    $success = "";
    $user = currentUser();
    $isAdmin = $user != NULL && $user["role"] === "admin";
    $rules = array();
    if ($isAdmin) {
        if (isset($_POST["saveButton"])) {
            saveRules($error, $success);
        }
        $rules = loadList("discounts.json", "rule") ?? array();
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FreshMarket - Discounts</title>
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
            <h1>Discounts</h1>
            <p>If an order matches both rules, only the higher percentage is used.</p>
            <?php showFeedback($error, $success); ?>
            <?php if (!$isAdmin) { showAccessNotice("Only the administrator can see this page."); } else if (count($rules) > 0) { ?>
            <form action="adminDiscounts.php" method="post">
                <?php foreach ($rules as $i => $rule) { ?>
                <fieldset>
                    <legend>Rule <?php echo $i + 1; ?></legend>
                    <p>
                        <label for="every<?php echo $i; ?>">Every how many orders:</label>
                        <input type="number" id="every<?php echo $i; ?>" name="every<?php echo $i; ?>" value="<?php echo $rule["every"]; ?>" min="1">
                    </p>
                    <p>
                        <label for="percent<?php echo $i; ?>">Discount in %:</label>
                        <input type="number" id="percent<?php echo $i; ?>" name="percent<?php echo $i; ?>" value="<?php echo $rule["percent"]; ?>" min="0">
                    </p>
                </fieldset>
                <?php } ?>
                <p>
                    <input type="submit" name="saveButton" value="Save discounts">
                </p>
            </form>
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
