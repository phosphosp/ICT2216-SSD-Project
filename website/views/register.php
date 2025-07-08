<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign up for Alimama</title>
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <link rel="stylesheet" href="assets/css/alimama.css">
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</head>

<body>
<?php include __DIR__ . '/components/navbar.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Create an Account</h4>
                </div>
                <div class="card-body">
                    <form action="/register" method="post">

                        <!-- Username -->
                        <div class="mb-3">
                            <label for="user_name" class="form-label"><strong>Username</strong></label>
                            <input type="text" class="form-control" name="user_name" placeholder="Enter username" required>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label"><strong>Password</strong></label>
                            <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                            <small class="form-text text-muted">
                                Must be at least 8 characters with at least 1 uppercase and 1 lowercase letter.
                            </small>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label"><strong>Email</strong></label>
                            <input type="email" class="form-control" name="email" placeholder="Enter email" required>
                        </div>

                        <!-- Contact -->
                        <div class="mb-3">
                            <label for="contactnumber" class="form-label"><strong>Contact Number</strong></label>
                            <input type="text" class="form-control" name="contactnumber" placeholder="8-digit phone number" required pattern="\d{8}" title="Must be exactly 8 digits">
                            <small class="form-text text-muted">
                                Singapore numbers only (exactly 8 digits, no space).
                            </small>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Register</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center bg-light">
                    <span>Already a user? <a href="/login">Login here</a></span>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include __DIR__ . '/components/footer.php'; ?>

<!-- Optional JS: (Bootstrap 4 fallback libraries removed to prevent conflicts with Bootstrap 5) -->
</body>
</html>