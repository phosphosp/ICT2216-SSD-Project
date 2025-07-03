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
            <?php if (empty($cartItems)): ?>
                <div class="alert alert-warning text-center">Your cart is empty.</div>
            <?php else: ?>
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                        <th>Product</th>
                        <th>Price (SGD)</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $grandTotal = 0; ?>
                        <?php foreach ($cartItems as $item): /* */?>
                        <?php
                            $subtotal = $item->getProductPrice() * $item->getProductQuantity();
                            $grandTotal += $subtotal;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($item->getProductName()) /* */?></td>
                            <td>$<?= number_format($item->getProductPrice(), 2) /* */?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                <?= $item->getProductQuantity() /* */?>
                                <form action="/cart/decrement" method="post" class="ms-2">
                                    <input type="hidden" name="product_id" value="<?= $item->getProductId() /* */?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Reduce quantity">−</button>
                                </form>
                                <form action="/cart/increment" method="post">
                                    <input type="hidden" name="product_id" value="<?= $item->getProductId() /* */?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Increase quantity">+</button>
                                </form>
                                <form action="/cart/delete" method="post" class="ms-2">
                                    <input type="hidden" name="product_id" value="<?= $item->getProductId() /* */?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove item">🗑️</button>
                                </form>
                                </div>
                            </td>
                            <td>$<?= number_format($subtotal, 2) /* */?></td>
                        </tr>
                        <?php endforeach; /* */?>
                    </tbody>
                    <tfoot>
                        <tr>
                        <th colspan="3" class="text-right">Total</th>
                        <th>$<?= number_format($grandTotal, 2) /* */?></th>
                        </tr>
                    </tfoot>
                </table>

                <form id="checkoutForm" method="post" action="/checkout/process">
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <strong>Shipping Address</strong>
                        </div>
                        <div class="card-body">
                            <?php if (empty($shippingEntities)): /* */?>
                            <div class="alert alert-warning text-center">
                                🚫 You currently have no saved addresses.<br>
                                <a href="/userpage" class="btn btn-sm btn-outline-primary mt-2">Click here to add one!</a>
                            </div>
                            <?php else: /* */?>
                            <?php foreach ($shippingEntities as $shipping): /* */?>
                                <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="shipping_address_id" id="address<?= $shipping->getAddressId() /* */?>" value="<?= $shipping->getAddressId() /* */?>" required>
                                <label class="form-check-label" for="address<?= $shipping->getAddressId() /* */?>">
                                    <strong><?= htmlspecialchars($shipping->getAddressName()) /* */?></strong><br>
                                    <?= htmlspecialchars($shipping->getAddress()) /* */?><br>
                                    <?= htmlspecialchars($shipping->getUnitNumber()) /* */?>, <?= htmlspecialchars($shipping->getPostalCode()) /* */?>
                                </label>
                                </div>
                            <?php endforeach; /* */?>
                            <?php endif; /* */?>
                        </div>
                    </div>
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <strong>Payment Method</strong>
                        </div>
                        <div class="card-body">
                            <?php if (empty($paymentEntities)): /* */?>
                            <div class="alert alert-warning text-center">
                                💳 You currently have no saved cards.<br>
                                <a href="/userpage" class="btn btn-sm btn-outline-primary mt-2">Click here to add one!</a>
                            </div>
                            <?php else: /* */?>
                            <?php foreach ($paymentEntities as $payment): /* */?>
                                <?php
                                $last4 = substr($payment->getCardNumber(), -4);
                                ?>
                                <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_card_id" id="card<?= $payment->getCardId() /* */?>" value="<?= $payment->getCardId() /* */?>" required>
                                <label class="form-check-label" for="card<?= $payment->getCardId() /* */?>">
                                    <strong><?= htmlspecialchars($payment->getCardName()) /* */?></strong><br>
                                    <?= htmlspecialchars($payment->getCardType()) /* */?> **** **** **** <?= htmlspecialchars($last4) /* */?><br>
                                    Exp: <?= htmlspecialchars($payment->getCardExpiry()) /* */?>
                                </label>
                                </div>
                            <?php endforeach; /* */?>
                            <?php endif; /* */?>
                        </div>
                    </div>
                    <?php if (!empty($paymentEntities) && !empty($shippingEntities) && !empty($cartItems)): ?>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success btn-lg px-5">Proceed to Checkout</button>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info text-center">
                        Please add items to your cart, and ensure you have at least one shipping address and one payment method saved to proceed with checkout.
                    </div>
                    <?php endif; /* */?>
                </form>
            <?php endif; /* */?>
        </div>
    </body>
</html>