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
      <h5><a href="deleteaccform.php" style="color: rgb(1, 1, 1)">Delete Account</a></h5>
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
    </div>
  </div>
</div>
</body>
</html>
