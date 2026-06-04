<?php
// includes/session.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        $redirect = urlencode($_SERVER['REQUEST_URI']);
        header('Location: /guidini/login.php?redirect=' . $redirect);
        exit;
    }
}

function requireAdmin(): void {
    if (!isLoggedIn() || !isAdmin()) {
        header('Location: /guidini/login.php?mode=admin&msg=admin_only');
        exit;
    }
}

function currentUser(): array {
    return [
        'id'    => $_SESSION['user_id']  ?? null,
        'nom'   => $_SESSION['nom']      ?? 'Visiteur',
        'email' => $_SESSION['email']    ?? '',
        'role'  => $_SESSION['role']     ?? 'guest',
    ];
}

function setSession(array $user): void {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nom']     = $user['nom'];
    $_SESSION['email']   = $user['email'];
    $_SESSION['role']    = $user['role'];
}