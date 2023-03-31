<?php
    session_start();
    global $num_cart;
    
    // Create database connection.
    $config = parse_ini_file('../../private/db-config.ini');
    $conn = new mysqli($config['servername'], $config['username'],
            $config['password'], $config['dbname']);

    // Check connection
    if ($conn->connect_error) {
        echo "Connection failed";
    } else {
        // Prepare the statement:
        $stmt = $conn->prepare("SELECT COUNT(cart_item_id) as num_cart FROM playpulse.cart_item WHERE member_id=?;");

        // Bind & execute the query statement:
        $stmt->bind_param("s", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            // Note that email field is unique, so should only have one row in the result set.
            $row = $result->fetch_assoc();
            $num_cart = $row["num_cart"];
        } else {
            echo "No rows fetched";
        }
        $stmt->close();
    }
    $conn->close();
?>

<nav class="navbar sticky-top navbar-expand-sm navbar-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img class="logo" src="images/logo.png" alt="Playpulse Logo">
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="collapseBtn"><i class="fa fa-bars" aria-hidden="true"></i></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <?php
                        if (isset($_SESSION["loggedin"])) {
                            if ($_SESSION["loggedin"]) {
                                if($_SESSION["user_type"] == "admin"){
                                    echo "<a class=\"nav-link\" href=\"admin.php\">Products</a>";
                                } else {
                                    echo "<a class=\"nav-link\" href=\"products.php\">Products</a>";
                                }
                                
                            } else {
                                echo "<a class=\"nav-link\" href=\"products.php\">Products</a>";
                            }
                        } else {
                            echo "<a class=\"nav-link\" href=\"products.php\">Products</a>";
                        }
                    ?>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About Us</a>
                </li>
            </ul>
            <ul class="d-flex navbar-nav">
                <?php
                if (isset($_SESSION["loggedin"])) {
                    if ($_SESSION["loggedin"]) {
                        if($_SESSION["user_type"] == "member"){
                            echo "<li class=\"nav-item\"><a class=\"nav-link\" href=\"cart.php\"><i class=\"fa-solid fa-cart-shopping icons\"></i>Cart<span id=\"cart_num\" class=\"badge badge-pill badge-secondary ml-1\">".$num_cart."</span></a></li>";
                        }
                        echo "<li class=\"nav-item\"><a class=\"nav-link\" href=\"profile.php\"><i class=\"fa-regular fa-user\"></i>" . $_SESSION['user'] . "</a></li>";
                        echo "<li class=\"nav-item\"><a class=\"nav-link\" href=\"logout.php\"><i class=\"fa-solid fa-right-to-bracket\"></i>Logout</a></li>";
                    } else {
                        echo "<li class=\"nav-item\"><a class=\"nav-link\" href=\"login.php\"><i class=\"fa-regular fa-user\"></i>Login / Signup</a></li>";
                    }
                } else {
                    echo "<li class=\"nav-item\"><a class=\"nav-link\" href=\"login.php\"><i class=\"fa-regular fa-user\"></i>Login / Signup</a></li>";
                }
                ?>
        
            </ul>
        </div>
    </div>
</nav>