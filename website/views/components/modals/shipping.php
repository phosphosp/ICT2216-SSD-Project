<?php
use Alimama\Models\Session;
?>
<div class="modal fade" id="shippingAddressModal" tabindex="-1" aria-labelledby="shippingAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="shippingAddressModalLabel">Your Shipping Addresses</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <?php if (empty($shippingEntities)): ?>
                <div class="alert alert-warning text-center">
                    📦 No shipping address added yet — add one now!
                </div>
                <?php else: ?>
                <?php foreach ($shippingEntities as $shipping): ?>
                    <div class="card mb-3">
                    <div class="card-body py-2 d-flex justify-content-between align-items-center">
                        <span><?= htmlspecialchars($shipping->getAddressName()) ?></span>
                        <div>
                        <button class="btn btn-sm btn-outline-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#editAddressModal"
                            data-id="<?= $shipping->getAddressId() ?>"
                            data-name="<?= htmlspecialchars($shipping->getAddressName(), ENT_QUOTES) ?>"
                            data-address="<?= htmlspecialchars($shipping->getAddress(), ENT_QUOTES) ?>"
                            data-unit="<?= htmlspecialchars($shipping->getUnitNumber(), ENT_QUOTES) ?>"
                            data-postal="<?= htmlspecialchars($shipping->getPostalCode(), ENT_QUOTES) ?>"
                            >
                            Edit
                        </button>
                        <button type="button"
                                class="btn btn-sm btn-outline-danger"
                                onclick="deleteAddress(<?= $shipping->getAddressId() ?>, '<?= htmlspecialchars(Session::getCsrfToken()) ?>')">
                            Delete
                        </button>
                        </div>
                    </div>
                    </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="modal-footer">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                Add New Address
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<!-- Add Shipping Modal -->
<div class="modal fade" id="addAddressModal" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form onsubmit="submitAddAddress(event)">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAddressModalLabel">Add New Shipping Address</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="address_name" class="form-label">Address Name</label>
                    <input type="text" class="form-control" id="address_name" name="address_name" placeholder="Give your address an easy to remember name!" required>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Street Address</label>
                    <input type="text" class="form-control" id="address" name="address" required>
                </div>
                <div class="mb-3">
                    <label for="unit_number" class="form-label">Unit Number</label>
                    <input type="text" class="form-control" id="unit_number" name="unit_number">
                </div>
                <div class="mb-3">
                    <label for="postal_code" class="form-label">Postal Code</label>
                    <input type="text" class="form-control" id="postal_code" name="postal_code" required pattern="\d{6}" maxlength="6" title="Postal code must be exactly 6 digits">
                </div>
                <input type="hidden" name="csrf_token" id="ashipping_csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
            </div>
            <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save Address</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
        </form>
    </div>
</div>

<!-- Edit Shipping Modal -->
<div class="modal fade" id="editAddressModal" tabindex="-1" aria-labelledby="editAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form onsubmit="submitEditAddress(event)">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editAddressModalLabel">Edit Shipping Address</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="edit_address_id">
                <div class="mb-3">
                    <label for="edit_address_name" class="form-label">Address Name</label>
                    <input type="text" class="form-control" id="edit_address_name" required>
                </div>
                <div class="mb-3">
                    <label for="edit_address" class="form-label">Street Address</label>
                    <input type="text" class="form-control" id="edit_address" required>
                </div>
                <div class="mb-3">
                    <label for="edit_unit_number" class="form-label">Unit Number</label>
                    <input type="text" class="form-control" id="edit_unit_number">
                </div>
                <div class="mb-3">
                    <label for="edit_postal_code" class="form-label">Postal Code</label>
                    <input type="text" class="form-control" id="edit_postal_code" required pattern="\d{6}" maxlength="6" title="Postal code must be exactly 6 digits">
                </div>
                <input type="hidden" name="csrf_token" id="eshipping_csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
        </form>
    </div>
</div>