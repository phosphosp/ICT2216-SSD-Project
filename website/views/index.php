<?php
require_once __DIR__ . '/../models/DB.php';
require_once __DIR__ . '/../models/Session.php';
Session::start(); # start session
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Alimama</title>
</head>
<body>

<?php include __DIR__ . '/components/navbar.php'; ?>

<h1>Welcome to Alimama</h1>

<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
