<?php

function generateCsrfToken(): string
{
    return bin2hex(random_bytes(32));
}

function storeCsrfTokenInSession(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = generateCsrfToken();
    }

    return $_SESSION['csrf_token'];
}

function csrfField(): void
{
    $token = htmlspecialchars(storeCsrfTokenInSession(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

function csrfIsValid(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
