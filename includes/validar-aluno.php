<?php
// Validação dos dados do aluno
function validarAluno($nome, $email, $telefone, $nascimento, $planoSelecionado, $status, $planos) {
    $numeros = preg_replace('/[^0-9]/', '', $telefone);
    $data = preg_match('/^\d{4}-\d{2}-\d{2}$/', $nascimento) ? DateTime::createFromFormat('!Y-m-d', $nascimento) : false;

    if (!preg_match('/^.{3,100}$/u', $nome)) {
        $erro = 'Informe um nome válido.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $erro = 'Informe um e-mail válido.';
    } elseif (!preg_match('/^[0-9() -]+$/', $telefone) || !in_array(strlen($numeros), [10, 11], true)) {
        $erro = 'Informe um telefone válido com DDD.';
    } elseif (!$data || $data->format('Y-m-d') !== $nascimento || $nascimento < '1000-01-01' || $nascimento > date('Y-m-d')) {
        $erro = 'Informe uma data de nascimento válida.';
    } elseif (!in_array($planoSelecionado, array_column($planos, 'id'), true)) {
        $erro = 'Selecione um plano válido.';
    } elseif (!in_array($status, ['Ativo', 'Inativo'], true)) {
        $erro = 'Selecione uma situação válida.';
    } else {
        return '';
    }
    return $erro;
}

function telefoneFormatado($telefone) {
    $numeros = preg_replace('/[^0-9]/', '', $telefone);
    return '(' . substr($numeros, 0, 2) . ') ' . substr($numeros, 2, -4) . '-' . substr($numeros, -4);
}
