<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login() {
    if (empty($_SESSION['user'])) {
        header('Location: /pages/login.php');
        exit;
    }
}

function require_role($role) {
    require_login();
    if (empty($_SESSION['user']['role']) || $_SESSION['user']['role'] !== $role) {
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}

function current_user() {
    return $_SESSION['user'] ?? null;
}
