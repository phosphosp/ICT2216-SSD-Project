<?php
use Alimama\Models\Session;
Session::start();
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand ms-3" href="/index">Alimama</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <!-- Left-aligned menu -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="/index">Home</a>
            </li>
            <?php if (Session::isLoggedIn()): ?>
            <li class="nav-item">
                <a class="nav-link" href="/products">My Products</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/orders">My Orders</a>
            </li>
            <?php endif; ?>
        </ul>

        <?php if (isset($_SESSION['flash_success'])): ?>
            <script>
                setTimeout(() => {
                    const alert = document.querySelector('.alert');
                    if (alert) {
                        alert.classList.remove('show');
                        alert.classList.add('fade');
                    }
                }, 3000);
            </script>
            <div class="ms-3 d-flex align-items-center">
                <div class="alert alert-success alert-dismissible py-1 px-3 mb-0 small d-flex align-items-center" 
                    role="alert" style="height: 100%;">
                    <?= htmlspecialchars($_SESSION['flash_success']) ?>
                </div>
            </div>
        <?php unset($_SESSION['flash_success']); endif; ?>


        <!-- Right-aligned menu -->
        <ul class="navbar-nav ms-auto">
            <!-- Search form -->
            <form class="d-flex mx-auto me-3" action="/search" method="GET">
                <div class="input-group">
                    <input class="form-control" type="search" name="search_query" placeholder="Search products..." aria-label="Search" value="<?= htmlspecialchars(isset($_GET['search_query']) && is_string($_GET['search_query']) ? $_GET['search_query'] : '') ?>">
                    <button class="btn btn-outline-light" type="submit">Search</button>
                </div>
            </form>
            <?php if (Session::isLoggedIn()): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?= Session::get('profile_pic') ? : "https://www.w3schools.com/howto/img_avatar.png" ?>" alt="Avatar"
                        class="rounded-circle mb-1 me-1" style="width: 24px; height: 24px; object-fit: cover;">
                        Account
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="/userpage">My Account</a></li>
                        <li><a class="dropdown-item" href="/logout">Logout</a></li>
                    </ul>
                </li>
                <li class="nav-item me-3">
                    <a class="nav-link" href="/cart">Cart</a>
                </li>
            <?php else: ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Account
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="/login">Login</a></li>
                        <li><a class="dropdown-item" href="/register">Create Account</a></li>
                    </ul>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
