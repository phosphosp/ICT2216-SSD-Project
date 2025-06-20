<?php
require_once __DIR__ . '/../../models/Session.php';
?>

<nav>
    <ul>
        <li><a href="/index">Home</a></li>
        <li><a href="/products">Products</a></li>

        <?php if (Session::isLoggedIn()): ?>
            <li><a href="/cart">Cart</a></li>
            <li><a href="/userpage">Account</a></li>
        <?php else: ?>
            <li><a href="/login">Login</a></li>
            <li><a href="/register">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>