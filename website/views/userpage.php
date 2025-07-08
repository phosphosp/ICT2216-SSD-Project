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
    <script src="https://js.stripe.com/v3/"></script>
    <title>Alimama</title>
    <script>
    const stripe = Stripe('pk_test_51RhkkmQLo16kaLkig4A9pu0o0xFOvuRTLWHVLvVY1p3WsHE5X9A93yCOBbn77knjFQXs7MYRIPj3DIoKR8EWyFJY00OKLBV9YZ');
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
    function submitAddPayment(event, cardElement) {
        event.preventDefault();

        const cardholderName = document.getElementById('cardholder_name').value;
        const csrf_token = document.getElementById('apayment_csrf_token').value;

        if (!cardholderName) {
            alert("Cardholder name is required.");
            return;
        }

        const clientSecret = "<?= htmlspecialchars($clientSecret) ?>";
        const customerId = "<?= htmlspecialchars($customerId) ?>";

        // Confirm card setup with Stripe
        stripe.confirmCardSetup(clientSecret, {
            payment_method: {
                card: cardElement,
                billing_details: { name: cardholderName }
            }
        }).then(function(result) {
            if (result.error) {
                alert("Failed to save payment method: "+result.error.code);
                location.reload();
                return;
            }
            const paymentMethodId = result.setupIntent.payment_method;
            // POST to backend
            fetch('/payment', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    stripe_payment_method_id: paymentMethodId,
                    stripe_customer_id: customerId,
                    csrf_token: csrf_token
                })
            }).then(async (saveRes) => {
                if (saveRes.ok) {
                    location.reload();
                } else {
                    const msg = await saveRes.text();
                    alert("Failed to save payment method");
                }
            });
        });
    }
    async function submitEditPayment(event, editCardElement) {
        event.preventDefault();

        const csrfToken = document.getElementById('epayment_csrf_token').value;
        const existingCardId = document.getElementById('edit_card_id').value;
        const cardholderName = document.getElementById('edit_card_name').value;

        const clientSecret = "<?= htmlspecialchars($clientSecret) ?>";
        const customerId = "<?= htmlspecialchars($customerId) ?>";

        const result = await stripe.confirmCardSetup(clientSecret, {
            payment_method: {
                card: editCardElement,
                billing_details: { name: cardholderName }
            }
        });

        if (result.error) {
            alert("Failed to save payment method: "+result.error.code);
            location.reload();
            return;
        }

        const newPaymentMethodId = result.setupIntent.payment_method;

        const res = await fetch('/payment', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                card_id: existingCardId,
                stripe_payment_method_id: newPaymentMethodId,
                stripe_customer_id: customerId,
                csrf_token: csrfToken
            })
        });

        if (res.ok) {
            location.reload();
        } else {
            const msg = await res.text();
            alert("Failed to update card");
        }
    }
    function submitDeletePayment(event) {
        event.preventDefault();

        const cardId = document.getElementById('delete_card_id').value;
        const csrfToken = document.getElementById('dpayment_csrf_token').value;

        fetch('/payment', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                card_id: cardId,
                csrf_token: csrfToken
            })
        })
        .then(async (res) => {
            if (res.ok) {
                location.reload();
            } else {
                const msg = await res.text();
                alert('Failed to delete card');
            }
        })
        .catch((err) => {
            alert('Unexpected error: ' + err.message);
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
        });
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

            // Populate modal inputs
            document.getElementById('edit_card_id').value = id;
            document.getElementById('edit_card_name').value = name;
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

        // Mount stripe elements for add payment
        const elements = stripe.elements();
        const cardElement = elements.create('card');
        cardElement.mount('#card-element');
        cardElement.on('change', function(event) {
            const displayError = document.getElementById('card-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
            } else {
                displayError.textContent = '';
            }
        });
        // Attach submit handler
        const form = document.getElementById('add-payment-form');
            form.addEventListener('submit', (event) => submitAddPayment(event, cardElement));
        // Mount stripe elements for edit payment
        const editElements = stripe.elements();
        const editCardElement = editElements.create('card');
        editCardElement.mount('#edit-card-element');
        editCardElement.on('change', function(event) {
            const displayError = document.getElementById('edit-card-errors');
            displayError.textContent = event.error ? event.error.message : '';
        });
        // Bind the submit handler
        document.getElementById('edit-payment-form').addEventListener('submit', (e) => {
            submitEditPayment(e, editCardElement);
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
                <input type="text" name="user_name" id="username" class="form-control" value="<?= htmlspecialchars($user->getUsername()) ?>" required>
                </div>

                <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($user->getEmail()) ?>" required>
                <small class="form-text text-muted">Please enter a valid email address.</small>
                </div>

                <div class="mb-3">
                <label for="contactnumber" class="form-label">Contact Number</label>
                <input type="text"
                        name="contactnumber"
                        id="contactnumber"
                        class="form-control"
                        value="<?= htmlspecialchars($user->getContactNumber()) ?>"
                        pattern="\d{8}"
                        title="Must be exactly 8 digits">
                <small class="form-text text-muted">Enter an 8-digit Singapore phone number (e.g. 91234567).</small>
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
