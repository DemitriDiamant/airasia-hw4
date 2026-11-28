<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(): void
{
    if (empty($_SESSION['userId'])) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin(): void
{
    requireLogin();

    if ($_SESSION['role'] !== 'Admin') {
        http_response_code(403);
        exit('Access denied.');
    }
}

function requireCustomer(): void
{
    requireLogin();

    if ($_SESSION['role'] !== 'Customer') {
        http_response_code(403);
        exit('Access denied.');
    }
}
