<?php
    // Sheet 5 Task 1: lo que usan todas las paginas: JSON, avisos y menu
    // Sheet 5 Task 1: what all the pages use: JSON, messages and menu
    require_once 'userFunctions.php';
    require_once 'cartFunctions.php';
    require_once 'orderFunctions.php';

    $dataError = "";

    // Lee un archivo JSON, si algo falla guarda el aviso y devuelve NULL
    // Reads a JSON file, if something fails it saves the warning and returns NULL
    function readJson($file) {
        global $dataError;
        $text = file_get_contents($file);
        if ($text === false) {
            $dataError = "The file " . $file . " could not be read. Please try again later.";
            return NULL;
        }
        $data = json_decode($text, true);
        if ($data === NULL) {
            $dataError = "The file " . $file . " could not be read. Please try again later.";
        }
        return $data;
    }

    function loadList($file, $key) {
        $data = readJson($file);
        if ($data === NULL) {
            return NULL;
        }
        return $data[$key];
    }

    // Guarda la lista entera en su archivo, devuelve false si no se pudo
    // Saves the whole list in its file, returns false if it was not possible
    function saveList($file, $key, $list) {
        global $dataError;
        $text = json_encode(array($key => $list));
        // si json_encode falla no escribimos, o el archivo quedaria vacio
        // if json_encode fails we do not write, or the file would end up empty
        if ($text === false || file_put_contents($file, $text) === false) {
            $dataError = "The file " . $file . " could not be saved. Please try again later.";
            return false;
        }
        return true;
    }

    // Devuelve un campo del formulario, o "" si no llega o no es texto
    // Returns a field of the form, or "" if it is missing or it is not text
    function postText($name) {
        if (isset($_POST[$name]) && gettype($_POST[$name]) == "string") {
            return $_POST[$name];
        }
        return "";
    }

    // Solo vale un numero entero escrito normal: "3" si, "3.5", "abc" o "" no
    // Only a normal whole number is valid: "3" yes, "3.5", "abc" or "" no
    function isWholeNumber($text) {
        if ($text === "" || strlen($text) > 6) {
            return false;
        }
        return ((int)$text) . "" === $text;
    }

    function showFeedback($error, $success) {
        global $dataError;
        if ($dataError != "") {
            echo '<div class="card feedback bad">' . $dataError . '</div>';
        }
        if ($error != "") {
            echo '<div class="card feedback bad">' . $error . '</div>';
        }
        if ($success != "") {
            echo '<div class="card feedback good">' . $success . '</div>';
        }
    }

    // Aviso para las paginas que necesitan otro usuario
    // Warning for the pages that need another user
    function showAccessNotice($message) {
        echo '<div class="card centered notice">';
        echo '<h2>Sorry!</h2>';
        echo '<p>' . $message . '</p>';
        echo '<a class="button-link" href="login.php">Go to Login</a>';
        echo '</div>';
    }

    // Sheet 5 Task 1: enlaces del menu segun quien esta conectado
    // Sheet 5 Task 1: links of the menu depending on who is logged in
    function showUserLinks($user) {
        if ($user == NULL) {
            echo '<li><a href="login.php">Customer Area</a></li>';
        } else if ($user["role"] === "admin") {
            echo '<li><a href="admin.php">Orders</a></li>';
            echo '<li><a href="adminCustomers.php">Customers</a></li>';
            echo '<li><a href="adminDiscounts.php">Discounts</a></li>';
            echo '<li><a href="logout.php">Log out</a></li>';
        } else {
            echo '<li><a href="customer.php">My profile</a></li>';
            echo '<li><a href="orders.php">My orders</a></li>';
            echo '<li><a href="favorites.php">Favorites</a></li>';
            echo '<li><a href="logout.php">Log out</a></li>';
        }
    }

    // Sheet 5 Task 1: icono del carrito, cambia si hay productos en la sesion
    // Sheet 5 Task 1: cart icon, it changes if there are products in the session
    function showCartLink() {
        echo '<li><a class="cart-button" href="shoppingCart.php">';
        if (count(getCart()) == 0) {
            echo '<img src="images/cart-empty.png" alt="Shopping cart (empty)" width="32" height="32">';
        } else {
            echo '<img src="images/cart-full.png" alt="Shopping cart (with products)" width="32" height="32">';
        }
        echo '</a></li>';
    }
?>
