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
                        'MasterCard' => 'assets/card-logos/mastercard.png',
                        'American Express' => 'assets/card-logos/amex.png',
                        'Discover' => 'assets/card-logos/discover.png'
                    ];
                    $logo = $logoMap[$cardType] ?? 'assets/card-logos/generic.png';
                    $last4 = substr($payment->getCardNumber(), -4);
                    ?>
                    <div class="card mb-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                        <img src="<?= $logo ?>" alt="<?= $cardType ?>" style="height: 30px; margin-right: 15px;">
                        <div>
                            <strong><?= htmlspecialchars($payment->getCardName()) ?></strong><br>
                            **** **** **** <?= htmlspecialchars($last4) ?><br>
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
        <form onsubmit="submitAddPayment(event)">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPaymentModalLabel">Add Payment Method</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Card Name -->
                <input class="form-control mb-2" id="card_name" placeholder="Cardholder name" required>
                <!-- Card Number + Logo -->
                <div class="input-group mb-2">
                    <input class="form-control" id="card_number" placeholder="Card Number" required pattern="\d{16}" maxlength="16" title="Card number must be exactly 16 digits" oninput="detectCardType(this.value, 'card_type', 'card_logo_img')">
                    <span class="input-group-text" style="width: 60px; background-color: white;">
                    <img id="card_logo_img" src="" alt="" style="height: 24px; display: none;">
                    </span>
                </div>
                <!-- Expiry -->
                <div class="d-flex gap-2 align-items-center mb-2">
                    <input class="form-control" id="expiry_month" placeholder="MM" maxlength="2" required pattern="(0[1-9]|1[0-2])" title="Month must be 01-12">
                    <span>/</span>
                    <input class="form-control" id="expiry_year" placeholder="YY" maxlength="2" required pattern="\d{2}" title="Year must be 2 digits">
                </div>
                <!-- CVV (Not stored) -->
                <input class="form-control mb-2" id="cvv" placeholder="CVV" required pattern="\d{3,4}" maxlength="4" title="3- or 4-digit CVV">
                <!-- Auto-detected card type -->
                <input type="hidden" class="form-control mb-2" id="card_type" placeholder="Card Type" readonly>
                <input type="hidden" name="csrf_token" id="apayment_csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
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
        <form onsubmit="submitEditPayment(event)">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title">Edit Payment Method</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="edit_card_id">
                    <!-- Card Name -->
                    <div class="mb-2">
                        <label class="form-label">Name on Card</label>
                        <input class="form-control" id="edit_card_name" placeholder="Cardholder Name" required>
                    </div>
                    <!-- Card Number + Logo -->
                    <div class="mb-2">
                        <label class="form-label">Card Number</label>
                        <div class="input-group">
                        <input class="form-control" id="edit_card_number" placeholder="Card Number" required pattern="\d{16}" maxlength="16" title="Card number must be exactly 16 digits" oninput="detectCardType(this.value, 'edit_card_type', 'edit_card_logo_img')">
                        <span class="input-group-text" style="width: 60px; background-color: white;">
                            <img id="edit_card_logo_img" src="" alt="" style="height: 24px; display: none;">
                        </span>
                        </div>
                    </div>
                    <!-- Expiry -->
                    <label class="form-label">Expiry (MM/YY)</label>
                    <div class="d-flex gap-2 align-items-center mb-2">
                        <input class="form-control" id="edit_card_expiry_month" placeholder="MM" maxlength="2" required pattern="(0[1-9]|1[0-2])" title="Month must be 01-12">
                        <span>/</span>
                        <input class="form-control" id="edit_card_expiry_year" placeholder="YY" maxlength="2" required pattern="\d{2}" title="Year must be 2 digits">
                    </div>
                    <!-- CVV (Not stored) -->
                    <div class="mb-2">
                        <label class="form-label">CVV</label>
                        <input class="form-control mb-2" id="edit_cvv" placeholder="CVV" required pattern="\d{3,4}" maxlength="4" title="3- or 4-digit CVV">
                    </div>
                    <!-- Card Type (auto-detected) -->
                    <div class="mb-2">
                        <input type="hidden" class="form-control" id="edit_card_type" placeholder="Card Type" readonly>
                    </div>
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