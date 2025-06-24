<?php
use Alimama\Models\DB;
use Alimama\Models\Session;

Session::start(); # start session
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Alimama</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
</head>
<body>

<?php include __DIR__ . '/components/navbar.php'; ?>

<h1>Welcome to Alimama</h1>

<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
