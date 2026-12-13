<?php
// Front controller: every request enters here.
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/core/Auth.php';

try {
    (new Router())->dispatch();
} catch (PDOException $ex) {
    http_response_code(500);
    echo '<h3>Database error</h3><p>Check app/config/config.php and that schema.sql and seed.sql were imported.</p>';
}
