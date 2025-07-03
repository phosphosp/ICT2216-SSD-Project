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
            postal_code: document.getElementById('edit_postal_code').value,
            csrf_token: document.getElementById('eshipping_csrf_token').value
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
            postal_code: document.getElementById('postal_code').value,
            csrf_token: document.getElementById('ashipping_csrf_token').value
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
    function deleteAddress(addressId, csrf_token) {
        if (!confirm("Delete this address?")) return;

        fetch('/shipping', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ address_id: addressId, csrf_token: csrf_token })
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
            card_name: document.getElementById('card_name').value,
            csrf_token: document.getElementById('apayment_csrf_token').value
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
            card_type: document.getElementById('edit_card_type').value,
            csrf_token: document.getElementById('epayment_csrf_token').value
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
        const csrf_token = document.getElementById('dpayment_csrf_token').value

        fetch('/payment', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ card_id: cardId, csrf_token: csrf_token })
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
            confirm_new_password: document.getElementById('confirmNewPassword').value,
            csrf_token: document.getElementById('cp_csrf_token').value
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

<div class="container py-4">
  <div class="row">
    <!-- Left Section -->
    <div class="col-md-3 mb-4 mt-4">
      <div class="list-group shadow-sm">
        <a href="#" class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#changePasswordModal">Change Password</a>
        <a href="#" class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#paymentMethodModal">Payment Methods</a>
        <a href="#" class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#shippingAddressModal">Shipping Addresses</a>
        <a href="#" class="list-group-item list-group-item-action text-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">Delete Account</a>
      </div>
    </div>

    <!-- Profile Section -->
    <div class="col-md-9">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="card-title mb-4">My Profile</h2>
          <form action="/userpage" method="POST" enctype="multipart/form-data">
            <div class="text-center mb-3">
              <img src="<?= htmlspecialchars($user->getProfilePicUrl() ?: 'https://www.w3schools.com/howto/img_avatar.png') ?>" alt="Profile Picture" class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
              <input type="file" name="pic" id="pic" class="form-control mt-2 w-50 mx-auto" accept="image/*">
            </div>

            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($user->getUsername()) ?>" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($user->getEmail()) ?>" required>
            </div>

            <div class="mb-3">
              <label for="contactnumber" class="form-label">Contact Number</label>
              <input type="text" name="contactnumber" id="contactnumber" class="form-control" value="<?= htmlspecialchars($user->getContactNumber()) ?>">
            </div>

            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
            <button type="submit" class="btn btn-primary">Update Profile</button>
          </form>
        </div>
      </div>
    </div>
    <!-- Modals -->
    <?php
    include __DIR__ . '/components/modals/change_password.php';
    include __DIR__ . '/components/modals/delete_account.php';
    include __DIR__ . '/components/modals/shipping.php';
    include __DIR__ . '/components/modals/payment.php';
    ?>
  </div>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
