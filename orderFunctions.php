<?php
    // Sheet 5 Task 2: pedidos guardados en orders.json
    // Sheet 5 Task 2: orders saved in orders.json

    // Cuantos pedidos tiene el cliente. Con onlyValid no cuentan cancelados ni rechazados
    // How many orders the customer has. With onlyValid canceled and rejected do not count
    function countOrders($orders, $username, $onlyValid) {
        $number = 0;
        foreach ($orders as $order) {
            if ($order["username"] === $username) {
                $valid = $order["state"] != "canceled" && $order["state"] != "rejected";
                if ($valid || !$onlyValid) {
                    $number++;
                }
            }
        }
        return $number;
    }

    // Sheet 5 Task 1: guarda el carrito como pedido nuevo y lo vacia
    // Sheet 5 Task 1: saves the cart as a new order and empties it
    function placeOrder($user, $products, &$error, &$success) {
        if ($user == NULL || $user["role"] !== "customer") {
            $error = "Please log in as a customer to place an order.";
            return;
        }
        // Sheet 5 Task 2: el bloqueo se comprueba tambien en el servidor
        // Sheet 5 Task 2: the block is also checked on the server
        if ($user["blocked"]) {
            $error = "Your account is blocked by the administrator";
            return;
        }
        $items = cartItems($products);
        if (count($items) == 0) {
            $error = "Your shopping cart is empty, no order was placed.";
            return;
        }
        $orders = loadList("orders.json", "order");
        if ($orders === NULL) {
            return;
        }
        // el formulario trae el numero del pedido, al recargar la pagina ya no coincide
        // the form brings the number of the order, when the page is reloaded it does not match
        $next = countOrders($orders, $user["username"], false) + 1;
        if (postText("orderNumber") !== $next . "") {
            $error = "This order form was already sent. Please check your orders.";
            return;
        }
        saveNewOrder($orders, $user["username"], $items, $success);
    }

    function saveNewOrder($orders, $username, $items, &$success) {
        // Sheet 5 Task 3: el descuento depende del numero de pedido del cliente
        // Sheet 5 Task 3: the discount depends on the order number of the customer
        $totals = calculateTotals($items, discountPercent(countOrders($orders, $username, true) + 1));
        $id = count($orders) + 1;
        $orders[] = array(
            "id" => $id,
            "username" => $username,
            "items" => $items,
            "subtotal" => $totals["subtotal"],
            "discountPercent" => $totals["discountPercent"],
            "discount" => $totals["discount"],
            "tax" => $totals["tax"],
            "total" => $totals["total"],
            "date" => date("d.m.Y H:i"),
            "state" => "ordered",
            "reason" => ""
        );
        if (saveList("orders.json", "order", $orders)) {
            $_SESSION["cart"] = array();
            $success = 'Thank you! Your order #' . $id . ' was placed. <a href="orders.php">See my orders</a>';
        }
    }

    // Cambia el estado de un pedido, solo si ahora esta en el estado from.
    // Con owner distinto de "" tambien tiene que ser de ese cliente
    // Changes the state of an order, only if it is now in the state from.
    // If owner is not "" it also has to belong to that customer
    function changeOrderState($id, $owner, $from, $to, $reason) {
        $orders = loadList("orders.json", "order");
        if ($orders === NULL) {
            return false;
        }
        foreach ($orders as $i => $order) {
            $isOwner = $owner == "" || $order["username"] === $owner;
            if ($order["id"] . "" === $id && $isOwner && $order["state"] === $from) {
                $orders[$i]["state"] = $to;
                $orders[$i]["reason"] = $reason;
                return saveList("orders.json", "order", $orders);
            }
        }
        return false;
    }

    // Sheet 5 Task 2: botones Cancel y I received it del cliente
    // Sheet 5 Task 2: Cancel and I received it buttons of the customer
    function handleCustomerOrderPost($user, &$error, &$success) {
        $id = postText("orderId");
        if (isset($_POST["cancelButton"])) {
            if (changeOrderState($id, $user["username"], "ordered", "canceled", "")) {
                $success = "Your order was canceled.";
            } else {
                $error = "This order can not be canceled.";
            }
        } else if (isset($_POST["receivedButton"])) {
            if (changeOrderState($id, $user["username"], "shipped", "finished", "")) {
                $success = "Thank you! The order is now finished.";
            } else {
                $error = "This order can not be marked as received.";
            }
        }
    }

    // Sheet 5 Task 4: Order again, mete en el carrito los productos de un pedido del cliente
    // Sheet 5 Task 4: Order again, puts the products of an order of the customer in the cart
    function handleOrderAgain($user, $orders, $products, &$error, &$success) {
        if (!isset($_POST["againButton"])) {
            return;
        }
        $added = 0;
        foreach ($orders as $order) {
            if ($order["id"] . "" === postText("orderId") && $order["username"] === $user["username"]) {
                foreach ($order["items"] as $item) {
                    $product = findProduct($products, $item["pid"]);
                    if ($product != NULL) {
                        addToCart($product, $item["quantity"]);
                        $added++;
                    }
                }
            }
        }
        if ($added > 0) {
            $success = 'The products are in your shopping cart again. <a href="shoppingCart.php">Go to cart</a>';
        } else {
            $error = "The products of this order could not be added.";
        }
    }

    function rejectReasons() {
        return array("Products not available", "Wrong address", "Payment problem", "Other");
    }

    // Sheet 5 Task 2: botones Mark as sent y Reject del admin
    // Sheet 5 Task 2: Mark as sent and Reject buttons of the admin
    function handleAdminOrderPost(&$error, &$success) {
        $id = postText("orderId");
        if (isset($_POST["sentButton"])) {
            if (changeOrderState($id, "", "ordered", "shipped", "")) {
                $success = "The order was marked as sent.";
            } else {
                $error = "This order can not be marked as sent.";
            }
        } else if (isset($_POST["rejectButton"])) {
            // el motivo tiene que ser uno de los del desplegable
            // the reason has to be one of the drop-down list
            $reason = "";
            foreach (rejectReasons() as $allowed) {
                if (postText("reason") === $allowed) {
                    $reason = $allowed;
                }
            }
            if ($reason == "") {
                $error = "Please choose a reason to reject the order.";
            } else if (changeOrderState($id, "", "ordered", "rejected", $reason)) {
                $success = "The order was rejected.";
            } else {
                $error = "This order can not be rejected.";
            }
        }
    }

    function stateLabel($state) {
        if ($state == "shipped") {
            return "shipped but not received";
        }
        return $state;
    }

    // Tabla con los productos y los totales de un pedido, para cliente y admin
    // Table with the products and the totals of an order, for customer and admin
    function showOrderDetails($order) {
        echo '<div class="table-scroll"><table class="shop-table">';
        echo '<tr><th>Product</th><th>Price</th><th>Amount</th><th>Total</th></tr>';
        foreach ($order["items"] as $item) {
            echo '<tr><td>' . $item["name"] . '</td><td>' . $item["price"] . ' EUR</td>';
            echo '<td>' . $item["quantity"] . '</td>';
            echo '<td>' . formatPrice(toCents($item["price"]) * $item["quantity"]) . ' EUR</td></tr>';
        }
        echo '</table></div>';
        showTotals($order);
    }

    // Sheet 5 Task 3: el descuento solo sale si lo hay
    // Sheet 5 Task 3: the discount is only shown if there is one
    function showTotals($totals) {
        echo '<div class="totals">';
        echo '<p>Subtotal (without tax): ' . $totals["subtotal"] . ' EUR</p>';
        if ($totals["discountPercent"] > 0) {
            echo '<p class="discount">Discount (' . $totals["discountPercent"] . '%): -' . $totals["discount"] . ' EUR</p>';
        }
        echo '<p>Tax (19%): ' . $totals["tax"] . ' EUR</p>';
        echo '<p><strong>Total: ' . $totals["total"] . ' EUR</strong></p>';
        echo '</div>';
    }

    function showStateBadge($state) {
        echo '<span class="state ' . $state . '">' . stateLabel($state) . '</span>';
    }
?>
