<html>
<head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="css/alimama.css">
    <title>Sign up for Alimama</title>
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