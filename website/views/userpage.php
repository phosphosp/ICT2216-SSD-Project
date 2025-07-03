<?php
use Alimama\Models\DB;
use Alimama\Models\Session;
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="assets/css/alimama.css">
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Alimama</title>
    <script>
    // Fetch functions
    function submitEditAddress(event) {
        event.preventDefault();

        const id = document.getElementById('edit_address_id').value;
        const payload = {
            address_id: id,
            address_name: document.getElementById('edit_address_name').value,
            address: document.getElementById('edit_address').value,
            unit_number: document.getElementById('edit_unit_number').value,
            postal_code: document.getElementById('edit_postal_code').value
        };

        fetch('/shipping', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        }).then(res => {
            if (res.ok) {
                location.reload();
            } else {
                alert('Failed to update address.');
            }
        });
    }
    function submitAddAddress(event) {
        event.preventDefault();

        const data = {
            address_name: document.getElementById('address_name').value,
            address: document.getElementById('address').value,
            unit_number: document.getElementById('unit_number').value,
            postal_code: document.getElementById('postal_code').value
        };

        fetch('/shipping', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        }).then(response => {
            if (response.ok) {
                location.reload();
            } else {
                alert("Failed to add address.");
            }
        });
    }
    function deleteAddress(addressId) {
        if (!confirm("Delete this address?")) return;

        fetch('/shipping', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ address_id: addressId })
        })
        .then(response => {
            if (response.ok) {
                location.reload();
            } else {
                alert("Failed to delete address.");
            }
        });
    }
    function submitAddPayment(event) {
        event.preventDefault();
        const data = {
            card_number: document.getElementById('card_number').value,
            card_expiry: document.getElementById('expiry_month').value + '/' + document.getElementById('expiry_year').value,
            card_type: document.getElementById('card_type').value,
            card_name: document.getElementById('card_name').value
        };

        fetch('/payment', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        }).then(res => {
            if (res.ok) location.reload();
            else alert('Failed to add payment method.');
        });
    }
    function submitEditPayment(event) {
        event.preventDefault();

        const payload = {
            card_id: document.getElementById('edit_card_id').value,
            card_name: document.getElementById('edit_card_name').value,
            card_number: document.getElementById('edit_card_number').value,
            card_expiry: document.getElementById('edit_card_expiry_month').value + '/' + document.getElementById('edit_card_expiry_year').value,
            card_type: document.getElementById('edit_card_type').value
        };

        fetch('/payment', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        }).then(res => {
            if (res.ok) {location.reload()}
            else res.text().then(text => alert('Failed: ' + text));
        });
    }
    function submitDeletePayment(event) {
        event.preventDefault();
        const cardId = document.getElementById('delete_card_id').value;

        fetch('/payment', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ card_id: cardId })
        }).then(res => {
            if (res.ok) {
            location.reload();
            } else {
            res.text().then(msg => alert('Failed to delete card: ' + msg));
            }
        });
    }
    function submitChangePassword(event) {
        event.preventDefault();

        const data = {
            user_id: document.getElementById('user_id').value,
            current_password: document.getElementById('currentPassword').value,
            new_password: document.getElementById('newPassword').value,
            confirm_new_password: document.getElementById('confirmNewPassword').value
        };

        fetch('/changePassword', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        }).then(async res => {
            const contentType = res.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
                const text = await res.text();
                console.error("Non-JSON response:", text); // 🔍 Show raw output
                throw new Error("Expected JSON, got something else.");
            }
            return res.json();
        })
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(err => {
            alert("Unexpected error. Please try again.");
            console.error("Fetch error:", err);
        });
    }
    // Helpers
    function decodeHtml(html) {
        const txt = document.createElement('textarea');
        txt.innerHTML = html;
        return txt.value;
    }
    function detectCardType(number, type_id, img_id) {
        const cleaned = number.replace(/\D/g, '');
        const typeField = document.getElementById(type_id);
        const logoImg = document.getElementById(img_id);

        let type = '';
        let logo = '';

        if (/^4\d{0,15}/.test(cleaned)) {
            type = 'Visa';
            logo = 'assets/card-logos/visa.png';
        } else if (/^5[1-5]\d{0,14}/.test(cleaned)) {
            type = 'MasterCard';
            logo = 'assets/card-logos/mastercard.png';
        } else if (/^3[47]\d{0,13}/.test(cleaned)) {
            type = 'American Express';
            logo = 'assets/card-logos/amex.png';
        } else if (/^6(?:011|5\d{2})\d{0,12}/.test(cleaned)) {
            type = 'Discover';
            logo = 'assets/card-logos/discover.png';
        } else if (cleaned.length >= 12) {
            type = '';
            logo = 'assets/card-logos/invalid.png';
        } else {
            type = '';
            logo = '';
        }

        typeField.value = type;

        if (logo) {
            logoImg.src = logo;
            logoImg.style.display = 'inline';
        } else {
            logoImg.src = '';
            logoImg.style.display = 'none';
        }
    }

    // Event listener for populating modal inputs
    document.addEventListener('DOMContentLoaded', function () {
        const editModal = document.getElementById('editPaymentModal');
        const deleteModal = document.getElementById('deletePaymentModal');
        const editAddressModal = document.getElementById('editAddressModal');

        if (editModal) {
            editModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            // Get data-* values
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            const number = button.getAttribute('data-number');
            const expiry = button.getAttribute('data-expiry');
            const [month, year] = expiry.split('/');
            const type = button.getAttribute('data-type');

            // Populate modal inputs
            document.getElementById('edit_card_id').value = id;
            document.getElementById('edit_card_name').value = name;
            document.getElementById('edit_card_number').value = number;
            document.getElementById('edit_card_expiry_month').value = month;
            document.getElementById('edit_card_expiry_year').value = year;
            document.getElementById('edit_card_type').value = type;
            });
        }

        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');

            document.getElementById('delete_card_id').value = id;
            });
        }

        if (editAddressModal) {
            editAddressModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            document.getElementById('edit_address_id').value = button.getAttribute('data-id');
            document.getElementById('edit_address_name').value = button.getAttribute('data-name');
            document.getElementById('edit_address').value = button.getAttribute('data-address');
            document.getElementById('edit_unit_number').value = button.getAttribute('data-unit');
            document.getElementById('edit_postal_code').value = button.getAttribute('data-postal');
            });
        }

        document.getElementById('editAddressModal').addEventListener('hide.bs.modal', () => {
            const focused = document.querySelector('#editAddressModal :focus');
            if (focused) focused.blur();
        });

        // Card number allow only digits
        const cardNumberInputs = [
            document.getElementById('card_number'),
            document.getElementById('edit_card_number')
        ];
        cardNumberInputs.forEach(input => {
            if (input) {
                input.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, ''); // Digits only
                });
            }
        });

        // Expiry allow only digits and at most one slash
        const expiryInputs = [
            document.getElementById('expiry'),
            document.getElementById('edit_card_expiry')
        ];
        expiryInputs.forEach(input => {
            if (input) {
                input.addEventListener('input', function () {
                    // Keep only digits and slash
                    this.value = this.value.replace(/[^0-9\/]/g, '');
                    // Prevent more than one slash
                    if ((this.value.match(/\//g) || []).length > 1) {
                        this.value = this.value.replace(/\/$/, '');
                    }
                });
            }
        });

        // CVV inputs allow only digits
        const cvvInputs = [
            document.getElementById('cvv'),
            document.getElementById('edit_cvv')
        ];
        cvvInputs.forEach(input => {
            if (input) {
                input.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '');
                });
            }
        });

        // Expiry month automatically move focus to expiry year
        const expiryMonth = document.getElementById('expiry_month');
        const expiryYear = document.getElementById('expiry_year');

        if (expiryMonth && expiryYear) {
            expiryMonth.addEventListener('input', function () {
                if (this.value.length === 2) {
                    expiryYear.focus();
                }
            });
        }

        const editExpiryMonth = document.getElementById('edit_card_expiry_month');
        const editExpiryYear = document.getElementById('edit_card_expiry_year');

        if (editExpiryMonth && editExpiryYear) {
            editExpiryMonth.addEventListener('input', function () {
                if (this.value.length === 2) {
                    editExpiryYear.focus();
                }
            });
        }

        // Postal code only allows 6-digit numericals
        const postalInputs = [
            document.getElementById('postal_code'),
            document.getElementById('edit_postal_code')
        ];
        postalInputs.forEach(input => {
            if (input) {
                input.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, 6); // digits only, max 6
                });
            }
        });
    });
    </script>
</head>

<body>
<?php include __DIR__ . '/components/navbar.php'; ?>

<div class="row">
  <div class="leftcolumn">
    <div class="card">
      <h5><a href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal" style="color: rgb(1, 1, 1)">Change Password</a></h5>
      <h5><a href="#" data-bs-toggle="modal" data-bs-target="#paymentMethodModal" style="color: rgb(1, 1, 1)">Payment Methods</a></h5>
      <h5><a href="#" data-bs-toggle="modal" data-bs-target="#shippingAddressModal" style="color: rgb(1, 1, 1)">Shipping Addresses</a></h5>
      <h5><a href="#" data-bs-toggle="modal" data-bs-target="#deleteAccountModal" style="color: rgb(1, 1, 1)">Delete Account</a></h5>
    </div>
  </div>

  <div class="rightcolumn">
    <div class="card">
      <h2>My Profile</h2>
      <br>

      <form action="/userpage" method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label for="pic" class="form-label">Profile Picture</label><br>
          <img src="<?= htmlspecialchars($user->getProfilePicUrl() ?: 'https://www.w3schools.com/howto/img_avatar.png') ?>"
               alt="Profile Picture"
               class="rounded-circle mb-2"
               style="width: 150px; height: 150px; object-fit: cover;"><br>
          <input type="file" name="pic" id="pic" accept="image/*">
        </div>

        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" name="username" id="username" class="form-control"
                 value="<?= htmlspecialchars($user->getUsername()) ?>" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" name="email" id="email" class="form-control"
                 value="<?= htmlspecialchars($user->getEmail()) ?>" required>
        </div>

        <div class="mb-3">
          <label for="contactnumber" class="form-label">Contact Number</label>
          <input type="text" name="contactnumber" id="contactnumber" class="form-control"
                 value="<?= htmlspecialchars($user->getContactNumber()) ?>">
        </div>

        <button type="submit" class="btn btn-primary">Update Profile</button>
      </form>
        
        <!-- Change Password Modal -->
        <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form onsubmit="submitChangePassword(event)" class="modal-content" id="changePasswordForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="user_id" value="<?= htmlspecialchars($user->getid()) ?>">

                        <div class="mb-3">
                            <label for="currentPassword" class="form-label">Current Password</label>
                            <input type="password" name="current_password" id="currentPassword" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="newPassword" class="form-label">New Password</label>
                            <input type="password" name="new_password" id="newPassword" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="confirmNewPassword" class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_new_password" id="confirmNewPassword" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Delete Account Confirmation Modal -->
        <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form method="post" action="/deleteuser" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteAccountModalLabel">Confirm Account Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Please enter your password to confirm account deletion:</p>
                    <input type="hidden" name="user_id" value="<?= htmlspecialchars($user->getid()) ?>">
                    <div class="mb-3">
                    <label for="confirmPassword" class="form-label">Password</label>
                    <input type="password" name="password" id="confirmPassword" class="form-control" required>
                    </div>
                    <p class="text-danger">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete My Account</button>
                </div>
                </form>
            </div>
        </div>

        <!-- Shipping Address Modal -->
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
                                        onclick="deleteAddress(<?= $shipping->getAddressId() ?>)">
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
                    </div>

                    <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
                </form>
            </div>
        </div>

        <!-- Payment Method Modal -->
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
                    </div>
                    <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
