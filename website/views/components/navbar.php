<?php
use Alimama\Models\Session;
?>

<!-- <nav>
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
</nav> -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="/index">Alimama</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
        <li class="nav-item">
            <a class="nav-link" href="/index">Home <span class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/products">Products</a>
        </li>
        <?php if (Session::isLoggedIn()): ?>
        <li class="nav-item">
            <a class="nav-link" href="/cart">Cart</a>
        <?php else: ?>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle active" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Account
            </a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
            <a class="dropdown-item" href="/login">Login</a>
            <a class="dropdown-item" href="/register">Create Account</a>
            </div>
        </li>
        <?php endif; ?>
        </ul>
    </div>
    </nav>