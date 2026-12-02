
<?php
include_once "lib/php/functions.php";

$cart_items = getCartItems();
$cart_total = array_reduce($cart_items, function($r,$o){return $r + $o->total;}, 0);

?><!DOCTYPE html>
<html lang="en">

<head>
    <title>Checkout</title>
    <?php include "sections/meta.php"; ?>
</head>

<body>
    <?php include "sections/navbar.php"; ?>

    <div class="container">
        <div class="grid gap">
            <div class="col-xs-12 col-md-6 card">
                <h2>Checkout</h2>
                <hr>
                <h3>Address</h3>

                <form class="form" method="post" action="confirmation.php">
                    <div class="form-control">
                        <label for="address-street" class="form-label"> Street </label>
                        <input id="address-street"type="text"placeholder="Street Name"class="form-input">
                    </div>
                    <div class="form-control">
                        <div class="grid gap">
                            <div class="col-xs-12 col-md-6">
                                <label for="address-city" class="form-label"> City </label>
                                <input id="address-city" type="text" placeholder="City" class="form-input">
                            </div>
                            <div class="col-xs-12 col-md-6">
                            	<label for="address-state" class="form-label">State</label>
                                <input id="address-state" type="text" placeholder="State" class="form-input">
                            </div>
                        </div>
                    </div>
                    <div class="form-control">
                        <div class="grid gap">
                            <div class="col-xs-12 col-md-6">
                                <label for="address-zip" class="form-label"> Zip Code</label>
                                <input id="address-zip" type="text" placeholder="Zip Code" class="form-input">
                            </div>
                            <div class="col-xs-12 col-md-6">
                                <label for="address-country" class="form-label">Country</label>
                                <input id="address-country" type="text" placeholder="Country" class="form-input">
                            </div>
                        </div>
                    </div>

                    <h3>Payment</h3>
                    <div class="form-control">
                        <label for="payment-name" class="form-label"> Full Name </label> <input id="payment-name" type="text" placeholder="Name" class="form-input">
                    </div>

                    <div class="form-control">
                        <label for="payment-number" class="form-label">Card Number</label>
                        <input id="payment-number" type="text" placeholder="####-####-####-####" class="form-input">
                    </div>

                    <div class="form-control">
                        <div class="grid gap">

                            <div class="col-xs-12 col-md-6">
                                <label for="payment-expiration" class="form-label">
                                    Expiration
                                </label>
                                <input id="payment-expiration" type="text" placeholder="MM / YY" class="form-input">
                            </div>

                            <div class="col-xs-12 col-md-6">
                                <label for="payment-cvv" class="form-label"> CVV </label>
                                <input id="payment-cvv" type="text" placeholder="CVV" class="form-input">
                            </div>

                        </div>
                    </div>

                    <div class="form-control">
                        <label for="payment-zip" class="form-label"> Zip Code</label>
                        <input id="payment-zip" type="text" placeholder="Zip Code" class="form-input">
                    </div>

                    <div class="form-control">
                        <input type="submit" class="form-button" value="Submit">
                    </div>

                </form>
            </div>

            <div class="col-xs-12 col-md-6 card">

                <h2>Your Cart</h2>

                <?php if ($cart_items) { ?>
                    <?php foreach ($cart_items as $item) { ?>
                        <p><?= htmlspecialchars($item->title) ?> &middot; <?= htmlspecialchars($item->size) ?> &times; <?= (int)$item->amount ?> &mdash; $<?= number_format((float)$item->total, 2) ?></p>
                    <?php } ?>
                    <p><strong>Subtotal: $<?= number_format((float)$cart_total, 2) ?></strong></p>
                    <a href="confirmation.php" class="form-button">Place order</a>

                <?php } else { ?>

                    <p>Nothing to check out yet.</p>
                    <a href="product_list.php" class="form-button"> Shop products</a>

                <?php } ?>

            </div>
        </div>
    </div>

    <footer class="footbar">

        <div class="card dark">
            <h3>Sign Up Here</h3>
            <p>Example for sign up info</p>
            <form action="#" class="grid gap">
                <div class="col-xs-12 col-md-8"><div class="hotdog"><input type="email" aria-label="Email address" placeholder="Email address"></div></div>
                <div class="col-xs-12 col-md-4"><button class="form-button dark" type="submit">Sign up</button></div>
            </form>
        </div>

    </footer>
</body>
</html>
