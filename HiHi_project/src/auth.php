<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const ROLE_USER = 1;
const ROLE_ADMIN = 2;


function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return ($_SESSION['role'] ?? null) === ROLE_ADMIN;
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function requireGuest(): void {
    if (isLoggedIn()) {
        header('Location: index.php');
        exit();
    }
}

function requireAdmin(): void {
    requireLogin();

    if (!isAdmin()) {
        http_response_code(403);
        exit('403 - Accès refusé');
    }
}
