<?php
require_once __DIR__ . '/conexao.php';

// Planos disponíveis
$resultado = mysqli_query($conexao, 'SELECT * FROM planos ORDER BY duracao_meses, id');
$planos = [];
while ($plano = mysqli_fetch_assoc($resultado)) {
    $plano['id'] = (int) $plano['id'];
    $plano['duracao_meses'] = (int) $plano['duracao_meses'];
    $plano['beneficios'] = explode("\n", $plano['beneficios']);
    $planos[] = $plano;
}
