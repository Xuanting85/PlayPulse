<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/cart.css">
    <title>PlayPulse - Shopping Cart</title>
    <script defer src="js/cart.js"></script>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <main class="container text-left mt-5 mw-100">
        <div class="row px-5">
            <div class="col-sm-9">
                <h2>My Cart</h2>
                <hr>
                <article class="cartItem mt-4">
                    <div class="row">
                        <div class="col-sm-2 p-0">
                            <figure>
                                <img class="cartImg" src="images/cod.png">
                            </figure>
                        </div>
                        <div class="col-sm-10 px-4">
                            <div class="d-flex itemHeader">
                                <h5>Call of Duty: Infinite Warfare</h5>
                                <h5>$29.99</h5>
                            </div>
                            <div class="qty">
                                <label for="qty"><b>Qty:</b></label>
                                <div class="d-flex">
                                    <button type="button" class="reduceBtn btn btn-secondary">-</button>
                                    <input type="number" class="form-control qtyInput" id="qty" name="qty"
                                        value="1" min="1" required readonly>
                                    <button type="button" class="addBtn btn btn-secondary">+</button>
                                </div>
                            </div>
                            <button class="removeBtn btn btn-danger btn-sm">Remove</button>
                        </div>
                    </div>
                </article>
                <article class="cartItem mt-4">
                    <div class="row">
                        <div class="col-sm-2 p-0">
                            <figure>
                                <img class="cartImg" src="images/valorant.png">
                            </figure>
                        </div>
                        <div class="col-sm-10 px-4">
                            <div class="d-flex itemHeader">
                                <h5>Valorant</h5>
                                <h5>Free</h5>
                            </div>
                            <div class="qty">
                                <label for="qty"><b>Qty:</b></label>
                                <div class="d-flex">
                                    <button type="button" class="reduceBtn btn btn-secondary">-</button>
                                    <input type="number" class="form-control qtyInput" id="qty" name="qty"
                                        value="1" min="1" required readonly>
                                    <button type="button" class="addBtn btn btn-secondary">+</button>
                                </div>
                            </div>
                            <button class="removeBtn btn btn-danger btn-sm">Remove</button>
                        </div>
                    </div>
                </article>
                <hr>
            </div>
            <div class="col-sm-3 py-3 px-4" id="orderSummary">
                <h4>Order Summary</h4>
                <section class="mt-4" id="cost">
                    <div class="d-flex subcost">
                        <span>Subtotal:</span>
                        <span>$29.99</span>
                    </div>
                    <div class="d-flex subcost">
                        <span>GST (8%):</span>
                        <span>$2.40</span>
                    </div>
                    <div class="d-flex subcost">
                        <span id="shippingType">Shipping (FedEx):</span>
                        <span id="shippingCost">$5.00</span>
                    </div>
                </section>
                <hr>
                <div class="d-flex totalcost">
                    <h6>Total:</h6>
                    <h6>$37.39</h6>
                </div>
                <section class="mt-4" id="shipping">
                    <h6>Shipping</h6>
                    <div class="form-check">
                        <input class="form-check-input shippingInput" type="radio" name="FedEx" id="FedEx" value="FedEx" checked>
                        <label class="form-check-label" for="FedEx">
                            FedEx
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input shippingInput" type="radio" name="express" id="express" value="express">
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
                            <img class="paymentImg" src="images/paypal.png">
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input paymentInput" type="radio" name="amex" id="amex" value="amex">
                        <label class="form-check-label" for="amex">
                            <img class="paymentImg" src="images/amex.png">
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input paymentInput" type="radio" name="mcard" id="mcard" value="mcard">
                        <label class="form-check-label" for="mcard">
                            <img class="paymentImg" src="images/mcard.png">
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input paymentInput" type="radio" name="visa" id="visa" value="visa">
                        <label class="form-check-label" for="visa">
                            <img class="paymentImg" src="images/visa.png">
                        </label>
                    </div>
                </section>
                <button type="submit" class="btn btn-info mt-4 w-100">Checkout</button>
            </div>
        </div>
    </main>

    <?php include "footer.inc.php"; ?>
</body>