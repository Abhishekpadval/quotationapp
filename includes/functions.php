<?php

function sanitize(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function baseUrl(): string
{
    return rtrim(BASE_URL, '/');
}

function url(string $path = '/'): string
{
    // Preserve full URLs (e.g. external redirects)
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }

    $normalizedPath = '/' . ltrim($path, '/');
    return baseUrl() === '' ? $normalizedPath : baseUrl() . $normalizedPath;
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function setFlash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function getFlash(string $key): ?string
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }

    $message = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $message;
}

function old(string $key, string $default = ''): string
{
    return $_POST[$key] ?? $default;
}

function calculateFine(?string $expectedReturnDate, ?string $actualReturnDate): float
{
    if (!$expectedReturnDate || !$actualReturnDate) {
        return 0;
    }

    $due = new DateTime($expectedReturnDate);
    $actual = new DateTime($actualReturnDate);

    if ($actual <= $due) {
        return 0;
    }

    $days = $due->diff($actual)->days;
    return $days * FINE_PER_DAY;
}
