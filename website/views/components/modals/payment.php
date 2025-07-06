<?php
use Alimama\Models\Session;
?>
<div class="modal fade" id="paymentMethodModal" tabindex="-1" aria-labelledby="paymentMethodModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentMethodModalLabel">Your Payment Methods</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <?php if (empty($paymentEntities)): ?>
                <div class="alert alert-warning text-center">
                    💳 No card added yet — add one now!
                </div>
                <?php else: ?>
                <?php foreach ($paymentEntities as $payment): ?>
                    <?php
                    $cardType = $payment->getCardType();
                    $logoMap = [
                        'Visa' => 'assets/card-logos/visa.png',
                        'Mastercard' => 'assets/card-logos/mastercard.png',
                        'Amex' => 'assets/card-logos/amex.png',
                        'Discover' => 'assets/card-logos/discover.png',
                        'Unionpay' => 'assets/card-logos/unionpay.png',
                        "Jcb" => 'assets/card-logos/jcb.png'
                    ];
                    $logo = $logoMap[$cardType] ?? 'assets/card-logos/generic.jpg';
                    $last4 = substr($payment->getCardNumber(), -4);
                    ?>
                    <div class="card mb-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                        <img src="<?= $logo ?>" alt="<?= $cardType ?>" style="height: 30px; margin-right: 15px;">
                        <div>
                            <strong><?= htmlspecialchars($payment->getCardName()) ?></strong><br>
                            <?= htmlspecialchars($payment->getCardNumber()) ?><br>
                            Exp: <?= htmlspecialchars($payment->getCardExpiry()) ?>
                        </div>
                        </div>
                        <div>
                        <button
                            class="btn btn-sm btn-outline-primary me-2"
                            data-bs-toggle="modal"
                            data-bs-target="#editPaymentModal"
                            data-id="<?= $payment->getCardId() ?>"
                            data-name="<?= htmlspecialchars($payment->getCardName(), ENT_QUOTES) ?>"
                            data-number="<?= htmlspecialchars($payment->getCardNumber(), ENT_QUOTES) ?>"
                            data-expiry="<?= htmlspecialchars($payment->getCardExpiry(), ENT_QUOTES) ?>"
                            data-type="<?= htmlspecialchars($payment->getCardType(), ENT_QUOTES) ?>"
                            >
                            Edit
                        </button>
                        <button class="btn btn-sm btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deletePaymentModal"
                            data-id="<?= $payment->getCardId() ?>"
                            >
                            Delete
                        </button>
                        </div>
                    </div>
                    </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPaymentModal">Add New Card</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Payment Modal -->
<div class="modal fade" id="addPaymentModal" tabindex="-1" aria-labelledby="addPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="add-payment-form">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPaymentModalLabel">Add Payment Method</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- Cardholder Name -->
                <div class="mb-3">
                    <label for="cardholder_name" class="form-label">Cardholder Name</label>
                    <input type="text" class="form-control" id="cardholder_name" placeholder="John Doe" required>
                </div>

                <!-- Stripe Card Element -->
                <div class="mb-3">
                    <label for="card-element" class="form-label">Card Details</label>
                    <div id="card-element" class="form-control" style="height: 44px; padding: 10px;"></div>
                    <div id="card-errors" class="text-danger mt-1" role="alert"></div>
                </div>

                <!-- CSRF Token -->
                <input type="hidden" id="apayment_csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
        </form>
    </div>
</div>

<!-- Edit Payment Modal -->
<div class="modal fade" id="editPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="edit-payment-form">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title">Edit Payment Method</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="edit_card_id">
                    <!-- Cardholder Name -->
                    <div class="mb-2">
                        <label class="form-label">Name on Card</label>
                        <input class="form-control" id="edit_card_name" placeholder="Cardholder Name" required>
                    </div>

                    <!-- Stripe Card Element -->
                    <div class="mb-2">
                        <label class="form-label">Card Details</label>
                        <div id="edit-card-element" class="form-control" style="height: 44px; padding: 10px;"></div>
                        <div id="edit-card-errors" class="text-danger mt-1" role="alert"></div>
                    </div>

                    <input type="hidden" id="edit_card_id">
                    <input type="hidden" name="csrf_token" id="epayment_csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                </div>
                <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Payment Modal -->
<div class="modal fade" id="deletePaymentModal" tabindex="-1" aria-labelledby="deletePaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form onsubmit="submitDeletePayment(event)">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deletePaymentModalLabel">Delete Payment Method</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong id="delete_card_info">this card</strong>?
                <input type="hidden" id="delete_card_id">
                <input type="hidden" name="csrf_token" id="dpayment_csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
        </form>
    </div>
</div>