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
</head>

<body>
<?php include __DIR__ . '/components/navbar.php'; ?>

<div class="row">
  <div class="leftcolumn">
    <div class="card">
      <h5><a href="changepwform.php" style="color: rgb(1, 1, 1)">Change Password</a></h5>
      <h5><a href="paymentmethod.php" style="color: rgb(1, 1, 1)">Payment Methods</a></h5>
      <h5><a href="shippingaddress.php" style="color: rgb(1, 1, 1)">Shipping Addresses</a></h5>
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
    </div>
  </div>
</div>
</body>
</html>
