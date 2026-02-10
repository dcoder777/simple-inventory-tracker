<?php

/**
 * Escapes output safely for HTML.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Returns request value trimmed.
 */
function input(string $key, string $default = ''): string
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}

/**
 * Validates positive decimal values.
 */
function decimal_or_zero(string $value): float
{
    if ($value === '' || !is_numeric($value)) {
        return 0.0;
    }

    return max(0, (float) $value);
}

/**
 * Validates integer values.
 */
function int_or_zero(string $value): int
{
    if ($value === '' || filter_var($value, FILTER_VALIDATE_INT) === false) {
        return 0;
    }

    return max(0, (int) $value);
}

/**
 * Flash messaging helpers.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

/**
 * Redirect helper.
 */
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . ltrim($path, '/'));
    exit;
}
