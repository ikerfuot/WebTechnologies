<?php
    // Sheet 5 Task 1: productos, carrito en la sesion y totales
    // Sheet 5 Task 1: products, cart in the session and totals

    function loadProducts() {
        $products = loadList("products.json", "product");
        if ($products === NULL) {
            return array();
        }
        return $products;
    }

    // Busca un producto por su pid, si no esta devuelve NULL
    // Looks for a product by its pid, if it is not there it returns NULL
    function findProduct($products, $pid) {
        foreach ($products as $product) {
            // el pid de la URL es texto, por eso == y no ===
            // the pid of the URL is text, that is why == and not ===
            if ($product["pid"] == $pid) {
                return $product;
            }
        }
        return NULL;
    }

    // El carrito es un array pid => cantidad
    // The cart is an array pid => quantity
    function getCart() {
        return $_SESSION["cart"] ?? array();
    }

    function addToCart($product, $quantity) {
        $cart = getCart();
        $pid = $product["pid"];
        $cart[$pid] = ($cart[$pid] ?? 0) + $quantity;
        $_SESSION["cart"] = $cart;
    }

    // Sheet 5 Task 1: quita un producto, se hace un carrito nuevo sin el
    // Sheet 5 Task 1: removes a product, a new cart is built without it
    function removeFromCart($pid) {
        $newCart = array();
        foreach (getCart() as $cartPid => $quantity) {
            if ($cartPid != $pid) {
                $newCart[$cartPid] = $quantity;
            }
        }
        $_SESSION["cart"] = $newCart;
    }

    // Sheet 5 Task 1: botones de anadir al carrito y de favoritos (tarjetas y ficha)
    // Sheet 5 Task 1: add to cart and favorites buttons (cards and product page)
    function handleShopPost($products, $user, &$error, &$success) {
        $cartButton = isset($_POST["cartButton"]);
        $addFavorite = isset($_POST["addFavorite"]);
        $removeFavorite = isset($_POST["removeFavorite"]);
        if (!$cartButton && !$addFavorite && !$removeFavorite) {
            return;
        }
        $product = findProduct($products, postText("pid"));
        if ($product == NULL) {
            $error = "Product not found!";
        } else if ($cartButton) {
            $quantity = postText("quantity");
            if (!isWholeNumber($quantity) || (int)$quantity < 1) {
                $error = "Please enter a whole quantity of at least 1.";
            } else {
                addToCart($product, (int)$quantity);
                $success = $product["name"] . ' was added to your shopping cart. <a href="shoppingCart.php">Go to cart</a>';
            }
        } else if ($user == NULL) {
            $error = 'Please log in to save favorites. <a href="login.php">Go to Login</a>';
        } else {
            setFavorite($user, $product, $addFavorite, $error, $success);
        }
    }

    // Boton de favoritos que va dentro de los formularios de producto
    // Favorites button that goes inside the product forms
    function showFavoriteButton($user, $pid) {
        if (isFavorite($user, $pid)) {
            echo '<input type="submit" class="secondary" name="removeFavorite" value="Remove from favorites" formnovalidate>';
        } else {
            echo '<input type="submit" class="secondary" name="addFavorite" value="Add to favorites" formnovalidate>';
        }
    }

    // Calculamos en centimos (enteros) para no tener errores de decimales
    // We calculate in cents (integers) so we have no decimal errors
    function toCents($price) {
        return (int)($price * 100 + 0.5);
    }

    // De centimos a texto con dos decimales: 1299 da "12.99"
    // From cents to text with two decimals: 1299 gives "12.99"
    function formatPrice($cents) {
        $euros = (int)($cents / 100);
        $rest = $cents % 100;
        if ($rest < 10) {
            return $euros . ".0" . $rest;
        }
        return $euros . "." . $rest;
    }

    // Lineas del carrito, el nombre y el precio salen siempre de products.json
    // Lines of the cart, the name and the price always come from products.json
    function cartItems($products) {
        $items = array();
        foreach (getCart() as $pid => $quantity) {
            $product = findProduct($products, $pid);
            if ($product != NULL) {
                $items[] = array(
                    "pid" => $product["pid"],
                    "name" => $product["name"],
                    "price" => $product["price"],
                    "quantity" => $quantity
                );
            }
        }
        return $items;
    }

    // Sheet 5 Task 1: subtotal, descuento, IVA del 19% y total
    // Sheet 5 Task 1: subtotal, discount, 19% tax and total
    function calculateTotals($items, $percent) {
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += toCents($item["price"]) * $item["quantity"];
        }
        // sumar 50 antes de dividir entre 100 redondea al centimo mas cercano
        // adding 50 before dividing by 100 rounds to the nearest cent
        $discount = (int)(($subtotal * $percent + 50) / 100);
        $net = $subtotal - $discount;
        $tax = (int)(($net * 19 + 50) / 100);
        return array(
            "subtotal" => formatPrice($subtotal),
            "discountPercent" => $percent,
            "discount" => formatPrice($discount),
            "tax" => formatPrice($tax),
            "total" => formatPrice($net + $tax)
        );
    }

    // Sheet 5 Task 3: porcentaje para el pedido numero number, gana el mayor
    // Sheet 5 Task 3: percentage for the order number "number", the higher one wins
    function discountPercent($number) {
        $rules = loadList("discounts.json", "rule");
        if ($rules === NULL) {
            return 0;
        }
        $percent = 0;
        foreach ($rules as $rule) {
            if ($number % $rule["every"] == 0 && $rule["percent"] > $percent) {
                $percent = $rule["percent"];
            }
        }
        return $percent;
    }

    // Sheet 5 Task 1: cambiar la cantidad o quitar un producto en shoppingCart.php
    // Sheet 5 Task 1: change the amount or remove a product in shoppingCart.php
    function handleCartPost($products, &$error, &$success) {
        $update = isset($_POST["updateButton"]);
        $remove = isset($_POST["removeButton"]);
        if (!$update && !$remove) {
            return;
        }
        $product = findProduct($products, postText("pid"));
        $cart = getCart();
        if ($product == NULL || !isset($cart[$product["pid"]])) {
            $error = "This product is not in your shopping cart.";
            return;
        }
        if ($remove) {
            removeFromCart($product["pid"]);
            $success = $product["name"] . " was removed from your shopping cart.";
            return;
        }
        $quantity = postText("quantity");
        if (!isWholeNumber($quantity) || (int)$quantity < 1) {
            $error = "Please enter a whole quantity of at least 1.";
            return;
        }
        $cart[$product["pid"]] = (int)$quantity;
        $_SESSION["cart"] = $cart;
        $success = "The amount of " . $product["name"] . " was updated.";
    }
?>
