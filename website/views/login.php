<html>
<head>
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="assets/css/alimama.css">
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <title>Login</title>
</head>

<body>
    <?php include __DIR__ . '/components/navbar.php'; ?>
        <form method="post" action="login">
            <div class="container" >
                <label for="user_name"><b>Username</b></label>
                <input type="text" placeholder="Enter Username" name="user_name" required>
                <label for="password"><b>Password</b></label>
                <input type="password" placeholder="Enter Password" name="password" required>
                <br> <br>
                <input type="submit" value="Login">
                <label>
                <input type="checkbox" checked="checked" name="remember"> Remember me
                </label>
            </div>
        </form>
</body>
<?php include __DIR__ . '/components/footer.php'; ?>
</html>