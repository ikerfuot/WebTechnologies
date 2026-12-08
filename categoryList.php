<?php
    // Sheet 4 Task 4: leemos el JSON, estas dos funciones las buscamos en el manual de PHP
    // Sheet 4 Task 4: we read the JSON, we looked up these two functions in the PHP manual
    $data = json_decode(file_get_contents('products.json'), true);
    $products = $data['product'];

    // Nombres que se ven en la pagina
    // Names shown on the page
    $categoryNames = array("meat" => "Meat &amp; Poultry", "fish" => "Fish &amp; Seafood");
    $subcategoryNames = array(
        "poultry" => "Poultry",
        "beefPork" => "Beef &amp; Pork",
        "freshFish" => "Fresh Fish",
        "seafood" => "Seafood"
    );
    // Categoria de cada subcategoria, para las migas de pan
    // Category of each subcategory, for the breadcrumb
    $parents = array("poultry" => "meat", "beefPork" => "meat", "freshFish" => "fish", "seafood" => "fish");

    // Sheet 4 Task 4: miramos si llega subcategory o category y si el valor es correcto
    // Sheet 4 Task 4: we check if subcategory or category arrives and if the value is correct
    $message = "";
    $field = "";
    $value = "";
    $title = "";
    if (isset($_GET["subcategory"])) {
        $field = "subcategory";
        $value = $_GET["subcategory"];
        if (empty($value)) {
            $message = "No value for the parameter!";
        } else if (gettype($value) != "string") {
            // un array en la URL (?subcategory[]=a) daria un error
            // an array in the URL (?subcategory[]=a) would give an error
            $message = "Category not found!";
        } else if (isset($subcategoryNames[$value])) {
            $title = $subcategoryNames[$value];
        } else {
            $message = "Category not found!";
        }
    } else if (isset($_GET["category"])) {
        $field = "category";
        $value = $_GET["category"];
        if (empty($value)) {
            $message = "No value for the parameter!";
        } else if (gettype($value) != "string") {
            // un array en la URL (?subcategory[]=a) daria un error
            // an array in the URL (?subcategory[]=a) would give an error
            $message = "Category not found!";
        } else if (isset($categoryNames[$value])) {
            $title = $categoryNames[$value];
        } else {
            $message = "Category not found!";
        }
    } else {
        $message = "Parameter is missing!";
    }

    // Sheet 4 Task 4: solo los productos de la categoria o subcategoria elegida
    // Sheet 4 Task 4: only the products of the chosen category or subcategory
    $list = array();
    if ($message == "") {
        foreach ($products as $product) {
            if ($product[$field] == $value) {
                $list[] = $product;
            }
        }
    }

    // Pone la clase active en el enlace de la pagina actual
    // Adds the active class to the link of the current page
    function markActive($key, $value) {
        if ($key == $value) {
            echo ' class="active"';
        }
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
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FreshMarket - <?php if ($title == "") { echo "Category"; } else { echo $title; } ?></title>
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
            <?php if ($message != "") { showNotice($message); } else { ?>
            <!-- Sheet 4 Task 4: migas de pan segun el parametro de la URL -->
            <!-- Sheet 4 Task 4: breadcrumb depending on the URL parameter -->
            <?php if ($field == "subcategory") { ?>
            <p class="breadcrumb"><a href="index.php">Home</a> &gt; <a href="categoryList.php?category=<?php echo $parents[$value]; ?>"><?php echo $categoryNames[$parents[$value]]; ?></a> &gt; <?php echo $title; ?></p>
            <?php } else { ?>
            <p class="breadcrumb"><a href="index.php">Home</a> &gt; <?php echo $title; ?></p>
            <?php } ?>
            <div class="row">
                <!-- columna izquierda : categorias - left column: categories -->
                <div class="col-3">
                    <div class="card sidebar">
                        <h3>Categories</h3>
                        <ul>
                            <li>
                                <a<?php markActive("meat", $value); ?> href="categoryList.php?category=meat">Meat &amp; Poultry</a>
                                <ul>
                                    <li><a<?php markActive("poultry", $value); ?> href="categoryList.php?subcategory=poultry">Poultry</a></li>
                                    <li><a<?php markActive("beefPork", $value); ?> href="categoryList.php?subcategory=beefPork">Beef &amp; Pork</a></li>
                                </ul>
                            </li>
                            <li>
                                <a<?php markActive("fish", $value); ?> href="categoryList.php?category=fish">Fish &amp; Seafood</a>
                                <ul>
                                    <li><a<?php markActive("freshFish", $value); ?> href="categoryList.php?subcategory=freshFish">Fresh Fish</a></li>
                                    <li><a<?php markActive("seafood", $value); ?> href="categoryList.php?subcategory=seafood">Seafood</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- columna derecha: productos - right column: products -->
                <div class="col-9">
                    <div class="page-title">
                        <h1><?php echo $title; ?> Category</h1>
                        <p>Available products in the <?php echo $title . " " . $field; ?>.</p>
                    </div>
                    <h2>Product List</h2>
                    <!-- Task 4: buscar y ordenar, llaman a funciones de products.js -->
                    <!-- Task 4: search and sort, they call functions of products.js -->
                    <div class="card product-tools">
                        <label for="searchWord">Search products:</label>
                        <input type="text" id="searchWord" name="searchWord">
                        <button type="button" onclick="searchProducts()">Search</button>
                        <button type="button" onclick="sortByPrice()">Sort by price</button>
                        <p id="searchMessage"></p>
                    </div>
                    <?php if (count($list) == 0) { ?>
                    <div class="card">
                        <p>No products in this category yet.</p>
                    </div>
                    <?php } ?>
                    <ul class="product-list">
                        <?php
                            // Sheet 4 Task 4: una tarjeta por producto, con los datos del JSON
                            // Sheet 4 Task 4: one card for each product, with the data of the JSON
                            foreach ($list as $product) {
                                $quantityId = "quantity" . $product["pid"];
                        ?>
                        <li>
                            <img src="<?php echo $product["imagepath"]; ?>" alt="<?php echo $product["name"]; ?>" width="200" height="200">
                            <h3><?php echo $product["name"]; ?></h3>
                            <p class="description"><?php echo $product["description"]; ?></p>
                            <p class="price"><span class="amount"><?php echo $product["price"]; ?></span> EUR <span class="unit">/ portion</span></p>
                            <p>
                                <label for="<?php echo $quantityId; ?>">Quantity:</label>
                                <input type="number" id="<?php echo $quantityId; ?>" value="1" min="1">
                            </p>
                            <button type="button" onclick="addToCollection('<?php echo $product["name"]; ?>', <?php echo $product["price"]; ?>, '<?php echo $quantityId; ?>')">Add to collection list</button>
                            <a class="button-link outline" href="product.php?pid=<?php echo $product["pid"]; ?>">View Details</a>
                        </li>
                        <?php } ?>
                    </ul>
                    <!-- Task 3: lista de coleccion debajo de los productos, la rellena collection.js -->
                    <!-- Task 3: collection list below the products, collection.js fills it -->
                    <div class="card collection">
                        <h2>Collection List</h2>
                        <div id="collectionList">
                            <p>The collection list is empty.</p>
                        </div>
                    </div>
                    <!-- Sheet 4 Task 4: elegir dos productos y verlos juntos en product.php -->
                    <!-- Sheet 4 Task 4: choose two products and see them together in product.php -->
                    <div class="card">
                        <h2>Compare two products</h2>
                        <form class="compare-form" action="product.php" method="get">
                            <p>
                                <label for="pid1">First product:</label>
                                <select id="pid1" name="pid1">
                                    <?php foreach ($products as $product) { ?>
                                    <option value="<?php echo $product["pid"]; ?>"><?php echo $product["name"]; ?></option>
                                    <?php } ?>
                                </select>
                            </p>
                            <p>
                                <label for="pid2">Second product:</label>
                                <select id="pid2" name="pid2">
                                    <?php foreach ($products as $product) { ?>
                                    <?php if ($product["pid"] == 2) { ?>
                                    <option value="<?php echo $product["pid"]; ?>" selected><?php echo $product["name"]; ?></option>
                                    <?php } else { ?>
                                    <option value="<?php echo $product["pid"]; ?>"><?php echo $product["name"]; ?></option>
                                    <?php } ?>
                                    <?php } ?>
                                </select>
                            </p>
                            <p>
                                <input type="submit" value="Compare">
                            </p>
                        </form>
                    </div>
                </div>
            </div>
            <p>
                <a href="index.php">Return to Homepage</a>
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
        <script src="collection.js"></script>
        <script src="products.js"></script>
    </body>
</html>
