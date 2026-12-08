<?php
    // Sheet 4 Task 4: leemos el JSON, estas dos funciones las buscamos en el manual de PHP
    // Sheet 4 Task 4: we read the JSON, we looked up these two functions in the PHP manual
    $data = json_decode(file_get_contents('products.json'), true);
    $products = $data['product'];

    // Nombres que se ven en las migas de pan
    // Names shown in the breadcrumb
    $categoryNames = array("meat" => "Meat &amp; Poultry", "fish" => "Fish &amp; Seafood");
    $subcategoryNames = array(
        "poultry" => "Poultry",
        "beefPork" => "Beef &amp; Pork",
        "freshFish" => "Fresh Fish",
        "seafood" => "Seafood"
    );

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

    // Card con un aviso y un enlace a la portada
    // Card with a warning and a link to the homepage
    function showNotice($message) {
        echo '<div class="card centered notice">';
        echo '<h2>Sorry!</h2>';
        echo '<p>' . $message . '</p>';
        echo '<a class="button-link" href="index.php">Return to Homepage</a>';
        echo '</div>';
    }

    // Sheet 4 Task 4: card pequena de un producto para la comparacion
    // Sheet 4 Task 4: small card of one product for the comparison
    function showCompareCard($product) {
?>
                <div class="col-6">
                    <div class="card">
                        <img src="<?php echo $product["imagepath"]; ?>" alt="<?php echo $product["name"]; ?>" width="300" height="300">
                        <h2><?php echo $product["name"]; ?></h2>
                        <div class="product-info">
                            <p class="price"><?php echo $product["price"]; ?> EUR</p>
                            <p><strong>Description:</strong> <?php echo $product["description"]; ?></p>
                            <p><strong>Origin:</strong> <?php echo $product["origin"]; ?></p>
                            <p><strong>Weight:</strong> <?php echo $product["weight"]; ?></p>
                        </div>
                        <a class="button-link outline" href="product.php?pid=<?php echo $product["pid"]; ?>">View Details</a>
                    </div>
                </div>
<?php
    }

    $message = "";
    $product = NULL;
    $compare = false;

    // Sheet 4 Task 4: dos productos en la misma pagina con pid1 y pid2
    // Sheet 4 Task 4: two products on the same page with pid1 and pid2
    if (isset($_GET["pid1"]) || isset($_GET["pid2"])) {
        $compare = true;
        if (empty($_GET["pid1"]) || empty($_GET["pid2"])) {
            $message = "We need two products to compare!";
        } else {
            $product1 = findProduct($products, $_GET["pid1"]);
            $product2 = findProduct($products, $_GET["pid2"]);
            if ($product1 == NULL || $product2 == NULL) {
                $message = "Product not found!";
            }
        }
    } else {
        // Sheet 4 Task 4: el codigo de la hoja, guardamos el aviso para verlo en una card
        // Sheet 4 Task 4: the code of the sheet, we save the warning to show it in a card
        if (isset($_GET["pid"])) {
            if (empty($_GET["pid"])) {
                $message = "No value for the parameter!";
            } else {
                $product = findProduct($products, $_GET["pid"]);
                if ($product == NULL) {
                    $message = "Product not found!";
                }
            }
        } else {
            $message = "Parameter is missing!";
        }
    }

    // Titulo de la pagina en el navegador
    // Title of the tab
    if ($message != "") {
        $title = "Product";
    } else if ($compare) {
        $title = "Compare products";
    } else {
        $title = $product["name"];
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FreshMarket - <?php echo $title; ?></title>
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
                    <li><a href="login.php">Customer Area</a></li>
                    <li><a href="about.php">Seller Information</a></li>
                    <li><a class="cart-button" href="shoppingCart.php">Shopping Cart</a></li>
                    <!-- Task 2: botones de estilo, llaman a funciones de darkmode.js -->
                    <!-- Task 2: style buttons, they call functions of darkmode.js -->
                    <li><button type="button" onclick="toggleDark()">Dark mode</button></li>
                    <li><button type="button" onclick="toggleLayout()">Layout</button></li>
                </ul>
            </div>
        </div>
        <div class="container">
            <?php if ($message != "") { showNotice($message); } else if ($compare) { ?>
            <!-- Sheet 4 Task 4: los dos productos uno al lado del otro -->
            <!-- Sheet 4 Task 4: the two products next to each other -->
            <p class="breadcrumb"><a href="index.php">Home</a> &gt; Compare products</p>
            <div class="page-title">
                <h1>Compare products</h1>
                <p>Two products side by side.</p>
            </div>
            <div class="row">
                <?php
                    showCompareCard($product1);
                    showCompareCard($product2);
                ?>
            </div>
            <p>
                <a href="index.php">Return to Homepage</a>
            </p>
            <?php } else { ?>
            <!-- Sheet 4 Task 4: ficha del producto con los datos del JSON -->
            <!-- Sheet 4 Task 4: product page with the data of the JSON -->
            <p class="breadcrumb"><a href="index.php">Home</a> &gt; <a href="categoryList.php?category=<?php echo $product["category"]; ?>"><?php echo $categoryNames[$product["category"]]; ?></a> &gt; <a href="categoryList.php?subcategory=<?php echo $product["subcategory"]; ?>"><?php echo $subcategoryNames[$product["subcategory"]]; ?></a> &gt; <?php echo $product["name"]; ?></p>
            <div class="row">
                <!-- imagen - picture -->
                <div class="col-6">
                    <div class="card">
                        <img src="<?php echo $product["imagepath"]; ?>" alt="<?php echo $product["name"]; ?>" width="400" height="400">
                    </div>
                </div>
                <div class="col-6">
                    <div class="card">
                        <h1><?php echo $product["name"]; ?></h1>
                        <h2>Product Details</h2>
                        <div class="product-info">
                            <p class="price"><?php echo $product["price"]; ?> EUR</p>
                            <p><strong>Description:</strong> <?php echo $product["description"]; ?></p>
                            <p><strong>Origin:</strong> <?php echo $product["origin"]; ?></p>
                            <p><strong>Weight:</strong> <?php echo $product["weight"]; ?></p>
                        </div>
                        <hr>
                        <form class="buy-form" action="shoppingCart.php" method="get">
                            <p>
                                <label for="quantity">Quantity:</label>
                                <input type="number" id="quantity" name="quantity" value="1" min="1">
                            </p>
                            <p>
                                <input type="submit" value="Add to Shopping Cart">
                            </p>
                        </form>
                        <hr>
                        <!-- Task 4: calculadora de precio con IVA, usa getTotalPrice() de price.js -->
                        <!-- Task 4: price calculator with tax, it uses getTotalPrice() of price.js -->
                        <div class="calculator">
                            <h2>Price calculator</h2>
                            <p>
                                <label for="priceWOTax">Price without tax (EUR):</label>
                                <input type="number" id="priceWOTax" name="priceWOTax" value="<?php echo $product["price"]; ?>" min="0">
                            </p>
                            <button type="button" onclick="showPrices()">Calculate</button>
                            <p>Price without tax: <strong id="resultWOTax">-</strong></p>
                            <p>Tax (19%): <strong id="resultTax">-</strong></p>
                            <p>Price with tax: <strong id="resultWithTax">-</strong></p>
                        </div>
                    </div>
                </div>
            </div>
            <p>
                <a href="categoryList.php?subcategory=<?php echo $product["subcategory"]; ?>">Back to <?php echo $subcategoryNames[$product["subcategory"]]; ?> Category</a> | <a href="index.php">Return to Homepage</a>
            </p>
            <?php } ?>
        </div>
        <!-- pie de pagina - footer -->
        <div class="footer">
            <p><a href="index.php">Home</a> | <a href="login.php">Customer Area</a> | <a href="about.php">Seller Information</a></p>
            <p>FreshMarket Supermarket &middot; Esplanade 10, 85049 Ingolstadt &middot; +49 888 9999 0</p>
            <p>&copy; 2026 FreshMarket - Group 3 - Web Technologies</p>
        </div>
        <script src="darkmode.js"></script>
        <script src="price.js"></script>
    </body>
</html>
