<!doctype html>
<html lang="en">
<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/cart.css">
    <title>PlayPulse - Shopping Cart</title>
    <script defer src="js/cart.js"></script>
</head>

<body>
    <?php include "nav.inc.php" ?>
    
    <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    Item deleted from cart!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <main class="container text-left mt-5 mw-100">
        <div class="row px-5">
            <div class="col-sm-9">
                <h2>My Cart</h2>
                <hr>
                <?php
                    // Create database connection.
                    $config = parse_ini_file('../../private/db-config.ini');
                    $conn = new mysqli($config['servername'], $config['username'],
                            $config['password'], $config['dbname']);

                    // Check connection
                    if ($conn->connect_error) {
                        echo "Connection failed";
                    } else {
                        // Prepare the statement:
                        $stmt = $conn->prepare("SELECT products.image AS image, "
                                             . "products.name         AS name, "
                                             . "products.price        AS price, "
                                             . "cart.cart_item_id     AS cart_id "
                                             . "FROM playpulse.cart_item AS cart "
                                             . "INNER JOIN playpulse.products AS products ON cart.product_id = products.product_id "
                                             . "WHERE member_id = ?;");
                        $stmt->bind_param("s", $_SESSION['user_id']);

                        $stmt->execute();
                        $result = $stmt->get_result();
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()){
                                echo "<article class=\"cartItem mt-4\">";
                                echo "<div class=\"row\">";
                                echo "<div class=\"col-sm-2 p-0\"><figure><img class=\"cartImg\" src=\"".$row["image"]."\" alt=\"CartImg\"></figure></div>";
                                echo "<div class=\"col-sm-10 px-4\">";
                                echo "<div class=\"d-flex itemHeader\">";
                                echo "<h5 class=\"itemName\">".$row["name"]."</h5><h5 class=\"itemPrice\">$".$row["price"]."</h5></div>";
                                echo "<div class=\"qty\">";
                                echo "<label for=\"qty\"><b>Qty:</b></label>";
                                echo "<div class=\"d-flex\">";
                                echo "<button type=\"button\" class=\"reduceBtn btn btn-secondary\">-</button>";
                                echo "<input type=\"number\" class=\"form-control qtyInput\" name=\"qty\" value=\"1\" min=\"1\" required readonly>";
                                echo "<button type=\"button\" class=\"addBtn btn btn-secondary\">+</button></div></div>";
                                echo "<a href=\"removeCart.php?cartId=".$row["cart_id"]."\"><span class=\"removeBtn material-icons\">delete</span></a>";
                                echo "</div></div></article>";
                            }
                            echo "<hr>";
                        } else {
                            echo "<div class=\"row mt-4 justify-content-center\">";
                            echo "<h4><i>No Items in Cart</i></h4>";
                            echo "</div>";
                            
                            echo "<div class=\"row mt-1 justify-content-center\">";
                            echo "<a href=\"products.php\"><button type=\"button\" class=\"btn btn-secondary mt-3\">Browse Products</button></a>";
                            echo "</div>";
                        }
                        $stmt->close();
                    }
                    $conn->close();
                ?>
            </div>
            <div class="col-sm-3 py-3 px-4" id="orderSummary">
                <h4>Order Summary</h4>
                <section class="mt-4" id="cost">
                    <div class="d-flex subcost">
                        <span>Subtotal:</span>
                        <span id="subtotal">$29.99</span>
                    </div>
                    <div class="d-flex subcost">
                        <span>GST (8%):</span>
                        <span id="gst">$2.40</span>
                    </div>
                    <div class="d-flex subcost">
                        <span id="shippingType">Shipping (FedEx):</span>
                        <span id="shippingCost">$5.00</span>
                    </div>
                </section>
                <hr>
                <div class="d-flex totalcost">
                    <h6>Total:</h6>
                    <h6 id="totalPrice">$37.39</h6>
                </div>
                <section class="mt-4" id="shipping">
                    <h6>Shipping</h6>
                    <div class="form-check">
                        <input class="form-check-input shippingInput" type="radio" name="FedEx" id="FedEx" value="5" checked>
                        <label class="form-check-label" for="FedEx">
                            FedEx
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input shippingInput" type="radio" name="express" id="express" value="10">
                        <label class="form-check-label" for="express">
                            Express
                        </label>
                    </div>
                </section>
                <section class="mt-4" id="payment">
                    <h6>Payment Method</h6>
                    <div class="form-check mt-2">
                        <input class="form-check-input paymentInput" type="radio" name="paypal" id="paypal" value="paypal" checked>
                        <label class="form-check-label" for="paypal">
                            <img class="paymentImg" src="images/paypal.png" alt="Paypal">
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input paymentInput" type="radio" name="amex" id="amex" value="amex">
                        <label class="form-check-label" for="amex">
                            <img class="paymentImg" src="images/amex.png" alt="American Express">
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input paymentInput" type="radio" name="mcard" id="mcard" value="mcard">
                        <label class="form-check-label" for="mcard">
                            <img class="paymentImg" src="images/mcard.png" alt="Mastercard">
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input paymentInput" type="radio" name="visa" id="visa" value="visa">
                        <label class="form-check-label" for="visa">
                            <img class="paymentImg" src="images/visa.png" alt="Visa">
                        </label>
                    </div>
                </section>
                <button type="submit" class="btn btn-info mt-4 w-100">Checkout</button>
            </div>
        </div>
    </main>

    <?php include "footer.inc.php"; ?>
</body>
</html>