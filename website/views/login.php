<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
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
                    <h4 class="mb-0">Login to Your Account</h4>
                </div>

                <div class="card-body">
                    <form method="post" action="/login">

                        <!-- Username -->
                        <div class="mb-3">
                            <label for="user_name" class="form-label"><strong>Username</strong></label>
                            <input type="text" class="form-control" name="user_name" placeholder="Enter username" required>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label"><strong>Password</strong></label>
                            <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                        </div>

                        <!-- Submit button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Login</button>
                        </div>
                    </form>
                </div>

                <div class="card-footer text-center bg-light">
                    <span>New here? <a href="/register">Create an account</a></span>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
