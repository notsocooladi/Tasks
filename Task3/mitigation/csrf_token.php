<?php
declare(strict_types=1);
session_start();
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf_token'];
}
function csrf_validate(?string $t): bool {
    return is_string($t) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $t);
}
function csrf_field(): string {
    return '<input type=\'hidden\' name=\'csrf_token\' value=\'' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '\'>';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate($_POST['csrf_token'] ?? null)) { http_response_code(403); exit('bad token'); }
}
