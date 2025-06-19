<?php
# start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

# check if user is logged in
$loggedin = $_SESSION['loggedin'] ?? null;
?>