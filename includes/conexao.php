<?php
$servidor = 'localhost';
$usuario = 'root';
$senhaBanco = '';
$banco = 'academia';
$porta = 3306;

if (!extension_loaded('mysqli')) {
    http_response_code(503);
    exit('A extensão MySQLi não está disponível.');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conexao = mysqli_connect($servidor, $usuario, $senhaBanco, $banco, $porta);
    mysqli_set_charset($conexao, 'utf8mb4');
} catch (mysqli_sql_exception $erro) {
    error_log($erro->getMessage());
    http_response_code(503);
    exit('Não foi possível conectar ao banco de dados.');
}
