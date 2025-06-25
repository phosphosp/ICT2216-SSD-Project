<?php
use Alimama\Models\DB;
use Alimama\Models\Session;
Session::start();
?>
<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
        <link rel="stylesheet" type="text/css" href="assets/css/alimama.css">
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <title>Alimama</title>
    </head>

    <body>
        <?php include __DIR__ . '/components/navbar.php'; ?>
        <div class="container mt-5">
            <h2 class="text-center mb-4">🛒 Your Cart</h2>

            <!-- Cart Items -->
            <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <strong>Cart Items</strong>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th style="width: 120px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                    <td>Wireless Mouse</td>
                    <td>$24.99</td>
                    <td><button class="btn btn-sm btn-danger">Remove</button></td>
                    </tr>
                    <tr>
                    <td>Bluetooth Headphones</td>
                    <td>$59.99</td>
                    <td><button class="btn btn-sm btn-danger">Remove</button></td>
                    </tr>
                    <tr>
                    <td>Laptop Stand</td>
                    <td>$45.00</td>
                    <td><button class="btn btn-sm btn-danger">Remove</button></td>
                    </tr>
                </tbody>
                </table>
            </div>
            </div>

            <!-- Total -->
            <div class="text-right mb-4">
            <h4>Total: <strong>$129.98</strong></h4>
            </div>

            <!-- Shipping Address -->
            <div class="card mb-4">
            <div class="card-header bg-light">
                <strong>Shipping Address</strong>
            </div>
            <div class="card-body">
                <div class="form-check mb-3">
                <input class="form-check-input" type="radio" name="address" id="address1" checked>
                <label class="form-check-label" for="address1">
                    <strong>Home</strong><br>
                    123 Orchard Road<br>
                    #12-34, Singapore 238888
                </label>
                </div>
                <div class="form-check">
                <input class="form-check-input" type="radio" name="address" id="address2">
                <label class="form-check-label" for="address2">
                    <strong>Office</strong><br>
                    1 Raffles Place<br>
                    #45-01, Singapore 048616
                </label>
                </div>
            </div>
            </div>

            <!-- Payment Method -->
            <div class="card mb-4">
            <div class="card-header bg-light">
                <strong>Payment Method</strong>
            </div>
            <div class="card-body">
                <div class="form-check mb-3">
                <input class="form-check-input" type="radio" name="payment" id="card1" checked>
                <label class="form-check-label" for="card1">
                    <strong>John Doe</strong><br>
                    Visa **** **** **** 1234<br>
                    Expires 08/26
                </label>
                </div>
                <div class="form-check">
                <input class="form-check-input" type="radio" name="payment" id="card2">
                <label class="form-check-label" for="card2">
                    <strong>John Doe</strong><br>
                    Mastercard **** **** **** 5678<br>
                    Expires 11/25
                </label>
                </div>
            </div>
            </div>

            <!-- Checkout -->
            <div class="text-center mb-5">
            <button class="btn btn-success btn-lg px-5">Proceed to Checkout</button>
            </div>
        </div>
    
    </body>
</html>