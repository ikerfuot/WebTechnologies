<?php
    // Sheet 5 Task 1: usuarios: login, registro y cambio de contrasena
    // Sheet 5 Task 1: users: login, registration and password change

    function findUser($users, $username) {
        foreach ($users as $user) {
            if ($user["username"] === $username) {
                return $user;
            }
        }
        return NULL;
    }

    // Lee al usuario conectado de users.json, asi el rol y el bloqueo estan al dia
    // Reads the logged in user from users.json, so the role and the block are up to date
    function currentUser() {
        if (!isset($_SESSION["username"])) {
            return NULL;
        }
        $users = loadList("users.json", "user");
        if ($users === NULL) {
            return NULL;
        }
        return findUser($users, $_SESSION["username"]);
    }

    // Mira si hay alguna letra entre first y last, por ejemplo entre A y Z
    // Checks if there is a letter between first and last, for example between A and Z
    function hasLetterBetween($text, $first, $last) {
        for ($i = 0; $i < strlen($text); $i++) {
            if ($text[$i] >= $first && $text[$i] <= $last) {
                return true;
            }
        }
        return false;
    }

    // Las mismas reglas que validation.js, devuelve "" si todo esta bien
    // The same rules as validation.js, it returns "" if everything is correct
    function checkUsernameRules($username) {
        if (strlen($username) < 5) {
            return "The username needs at least 5 characters.";
        }
        if (!hasLetterBetween($username, "A", "Z") || !hasLetterBetween($username, "a", "z")) {
            return "The username needs a capital letter and a lower case letter.";
        }
        return "";
    }

    function checkPasswordRules($password, $repeat) {
        if (strlen($password) < 10) {
            return "The password needs at least 10 characters.";
        }
        if ($repeat !== $password) {
            return "The passwords are not the same.";
        }
        return "";
    }

    // Sheet 5 Task 1: comprueba usuario y contrasena y guarda el usuario en la sesion
    // Sheet 5 Task 1: checks username and password and saves the user in the session
    function loginUser(&$error) {
        $username = postText("username");
        $password = postText("password");
        $error = checkUsernameRules($username);
        if ($error == "") {
            $error = checkPasswordRules($password, $password);
        }
        if ($error != "") {
            return;
        }
        $users = loadList("users.json", "user");
        if ($users === NULL) {
            return;
        }
        $user = findUser($users, $username);
        if ($user == NULL || $user["password"] !== $password) {
            $error = "Wrong username or password.";
            return;
        }
        $_SESSION["username"] = $user["username"];
    }

    // Sheet 5 Task 1: crea un cliente nuevo en users.json, true si se ha guardado
    // Sheet 5 Task 1: creates a new customer in users.json, true if it was saved
    function registerUser(&$error) {
        $username = postText("username");
        $password = postText("password");
        $error = checkUsernameRules($username);
        if ($error == "") {
            $error = checkPasswordRules($password, postText("confirmPassword"));
        }
        if ($error != "") {
            return false;
        }
        $users = loadList("users.json", "user");
        if ($users === NULL) {
            return false;
        }
        if (findUser($users, $username) != NULL) {
            $error = "This username is already taken.";
            return false;
        }
        $users[] = array(
            "username" => $username,
            "password" => $password,
            "role" => "customer",
            "blocked" => false,
            "favorites" => array()
        );
        return saveList("users.json", "user", $users);
    }

    // Sheet 5 Task 1: cambia la contrasena del usuario conectado
    // Sheet 5 Task 1: changes the password of the logged in user
    function changePassword($user, &$error, &$success) {
        if (postText("currentPassword") !== $user["password"]) {
            $error = "The current password is not correct.";
            return;
        }
        $error = checkPasswordRules(postText("password"), postText("confirmPassword"));
        if ($error != "") {
            return;
        }
        $users = loadList("users.json", "user");
        if ($users === NULL) {
            return;
        }
        foreach ($users as $i => $saved) {
            if ($saved["username"] === $user["username"]) {
                $users[$i]["password"] = postText("password");
            }
        }
        if (saveList("users.json", "user", $users)) {
            $success = "Your password was changed.";
        }
    }

    function showLoginForm() {
?>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                <p>
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username">
                    <span class="message" id="usernameMessage"></span>
                </p>
                <p>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password">
                    <span class="message" id="passwordMessage"></span>
                </p>
                <!-- primero checkLogin() valida, si devuelve false no se envia -->
                <!-- first checkLogin() validates, if it returns false nothing is sent -->
                <p>
                    <input type="submit" name="loginButton" value="Login" onclick="return checkLogin()">
                    <a href="registration.php"><button type="button" class="secondary">Go to Registration</button></a>
                </p>
            </form>
<?php
    }

    // Sheet 5 Task 2: el admin bloquea o desbloquea a un cliente
    // Sheet 5 Task 2: the admin blocks or unblocks a customer
    function setBlocked($position, $blocked, &$error, &$success) {
        $users = loadList("users.json", "user");
        if ($users === NULL) {
            return;
        }
        if (!isWholeNumber($position) || !isset($users[$position]) || $users[$position]["role"] !== "customer") {
            $error = "Customer not found.";
            return;
        }
        $users[$position]["blocked"] = $blocked;
        if (saveList("users.json", "user", $users)) {
            if ($blocked) {
                $success = "The customer was blocked.";
            } else {
                $success = "The customer was unblocked.";
            }
        }
    }

    function isFavorite($user, $pid) {
        if ($user == NULL) {
            return false;
        }
        foreach ($user["favorites"] as $favorite) {
            if ($favorite == $pid) {
                return true;
            }
        }
        return false;
    }

    // Sheet 5 Task 4: pone o quita un producto de los favoritos del usuario
    // Sheet 5 Task 4: adds or removes a product from the favorites of the user
    function setFavorite($user, $product, $add, &$error, &$success) {
        $users = loadList("users.json", "user");
        if ($users === NULL) {
            return;
        }
        foreach ($users as $i => $saved) {
            if ($saved["username"] === $user["username"]) {
                // lista nueva sin el producto, y al final otra vez si se anade
                // new list without the product, and at the end again if it is added
                $favorites = array();
                foreach ($saved["favorites"] as $favorite) {
                    if ($favorite != $product["pid"]) {
                        $favorites[] = $favorite;
                    }
                }
                if ($add) {
                    $favorites[] = $product["pid"];
                }
                $users[$i]["favorites"] = $favorites;
            }
        }
        if (saveList("users.json", "user", $users)) {
            if ($add) {
                $success = $product["name"] . ' was added to your favorites. <a href="favorites.php">See favorites</a>';
            } else {
                $success = $product["name"] . " was removed from your favorites.";
            }
        }
    }
?>
