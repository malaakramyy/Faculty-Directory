<?php
// Small helper functions used by the views and controllers.

/** Escape text before printing it in HTML (prevents XSS - NFR-04). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Build an internal link, e.g. url('faculty/edit', ['id' => 3]) */
function url(string $route, array $params = []): string
{
    $params = array_merge(['r' => $route], $params);
    return 'index.php?' . http_build_query($params);
}
