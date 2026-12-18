<?php
declare(strict_types=1);

function require_login(): array {
    if (empty($_SESSION['user'])) {
        redirect('../login.php');
    }
    return $_SESSION['user'];
}

function require_role(array $roles): array {
    $user = require_login();
    if (!in_array($user['role'], $roles, true)) {
        http_response_code(403);
        exit('Anda tidak memiliki akses ke halaman ini.');
    }
    return $user;
}
