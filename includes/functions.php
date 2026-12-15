<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals((string) $_SESSION['csrf_token'], (string) $_POST['csrf_token']);
}

function flash(string $key, ?string $message = null): ?string {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}

function classify_stress(int $score): array {
    if ($score <= 10) {
        return ['Low', 'Your responses suggest low perceived stress. Keep using healthy routines that support your wellbeing.'];
    }
    if ($score <= 20) {
        return ['Moderate', 'Your responses suggest moderate perceived stress. Consider rest, breathing exercises, regular movement and talking with someone you trust.'];
    }
    return ['High', 'Your responses suggest high perceived stress. Prioritize support and recovery, and consider speaking with a qualified healthcare or mental health professional.'];
}
