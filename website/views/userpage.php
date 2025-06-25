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
    <title>Alimama</title>
    <script>

    function decodeHtml(html) {
        const txt = document.createElement('textarea');
        txt.innerHTML = html;
        return txt.value;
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

    function openEditModal(id, name, address, unit, postal) {
        document.getElementById('edit_address_id').value = decodeHtml(id);
        document.getElementById('edit_address_name').value = decodeHtml(name);
        document.getElementById('edit_address').value = decodeHtml(address);
        document.getElementById('edit_unit_number').value = decodeHtml(unit);
        document.getElementById('edit_postal_code').value = decodeHtml(postal);
        new bootstrap.Modal(document.getElementById('editAddressModal')).show();
    }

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

    document.getElementById('editAddressModal').addEventListener('hide.bs.modal', () => {
        const focused = document.querySelector('#editAddressModal :focus');
        if (focused) focused.blur();
    });
    </script>
</head>

<body>
<?php include __DIR__ . '/components/navbar.php'; ?>

<div class="row">
  <div class="leftcolumn">
    <div class="card">
      <h5><a href="changepwform.php" style="color: rgb(1, 1, 1)">Change Password</a></h5>
      <h5><a href="paymentmethod.php" style="color: rgb(1, 1, 1)">Payment Methods</a></h5>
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
                        <?php foreach ($shippingEntities as $shipping): ?>
                            <div class="card mb-3">
                                <div class="card-body py-2 d-flex justify-content-between align-items-center">
                                    <span><?= htmlspecialchars($shipping->getAddressName()) ?></span>
                                    <div>
                                        <a href="#" class="btn btn-sm btn-outline-primary"
                                            onclick="openEditModal(
                                                <?= $shipping->getAddressId() ?>,
                                                '<?= htmlspecialchars($shipping->getAddressName(), ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($shipping->getAddress(), ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($shipping->getUnitNumber(), ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($shipping->getPostalCode(), ENT_QUOTES) ?>'
                                            )">
                                            Edit
                                        </a>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="deleteAddress(<?= $shipping->getAddressId() ?>)">
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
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

        <!-- Add Address Modal -->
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
                        <input type="text" class="form-control" id="postal_code" name="postal_code" required>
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

        <!-- Edit Address Modal -->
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
                        <input type="text" class="form-control" id="edit_postal_code" required>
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

    </div>
  </div>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
