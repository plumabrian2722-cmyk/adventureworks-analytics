<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const ADVENTUREWORKS_USERNAME = 'admin';
const ADVENTUREWORKS_PASSWORD = 'adventureworks';

function adventureworks_is_logged_in(): bool
{
    return !empty($_SESSION['aw_authenticated']);
}

function adventureworks_current_user(): string
{
    return $_SESSION['aw_username'] ?? 'admin';
}

function adventureworks_require_login(): void
{
    if (!adventureworks_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function adventureworks_attempt_login(string $username, string $password): bool
{
    if ($username === ADVENTUREWORKS_USERNAME && $password === ADVENTUREWORKS_PASSWORD) {
        session_regenerate_id(true);
        $_SESSION['aw_authenticated'] = true;
        $_SESSION['aw_username'] = $username;
        return true;
    }

    return false;
}

function adventureworks_logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}
