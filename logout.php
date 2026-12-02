<?php
require __DIR__ . '/includes/autenticacao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !tokenValido()) {
    http_response_code(403);
    exit('Operação inválida.');
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
}
session_destroy();
header('Location: login.php');
exit;
