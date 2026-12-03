<?php
session_start();
date_default_timezone_set('America/Sao_Paulo');

function logado() {
    return isset($_SESSION['usuario_id']);
}

function exigirLogin() {
    if (!logado()) {
        $pagina = basename($_SERVER['SCRIPT_NAME']);
        $plano = filter_input(INPUT_GET, 'plano', FILTER_VALIDATE_INT);
        $_SESSION['destino'] = 'listar.php';
        if (in_array($pagina, ['cadastro.php', 'listar.php', 'cadastro-plano.php'], true)) {
            $_SESSION['destino'] = $pagina;
            if ($pagina === 'cadastro.php' && $plano > 0) {
                $_SESSION['destino'] .= '?plano=' . $plano;
            }
        }
        header('Location: login.php');
        exit;
    }
    header('Cache-Control: no-store');
}

// Proteção dos formulários
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

function tokenValido() {
    return isset($_POST['token']) && is_string($_POST['token']) && hash_equals($_SESSION['token'], $_POST['token']);
}

function escapar($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function campoPost($nome) {
    return isset($_POST[$nome]) && is_string($_POST[$nome]) ? trim($_POST[$nome]) : '';
}
