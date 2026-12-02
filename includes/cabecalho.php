<?php
require_once __DIR__ . '/autenticacao.php';
$pagina = $pagina ?? '';
$titulo = $titulo ?? 'Smart-Inf';
$links = [
    'index.php' => 'Início',
    'planos.php' => 'Planos',
    'cadastro.php' => 'Cadastrar aluno',
    'listar.php' => 'Alunos'
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?> | Smart-Inf</title>
    <link rel="icon" href="imagens/logo.png" type="image/png">
    <link rel="stylesheet" href="css/estilo.css">
    <script src="js/script.js" defer></script>
</head>
<body>
    <header class="cabecalho">
        <div class="container barra">
            <a class="marca" href="index.php">
                <img src="imagens/logo.png" alt="" width="38" height="38">
                <span>Smart<span class="destaque">-Inf</span></span>
            </a>
            <button class="menu-botao" id="menu-botao" type="button" aria-controls="menu" aria-expanded="false" aria-label="Abrir menu">☰</button>
            <nav id="menu" class="menu" aria-label="Menu principal">
                <?php foreach ($links as $arquivo => $texto): ?>
                    <a href="<?= $arquivo ?>" <?= $pagina === $arquivo ? 'class="ativo" aria-current="page"' : '' ?>><?= $texto ?></a>
                <?php endforeach; ?>
                <?php if (logado()): ?>
                    <form action="logout.php" method="post">
                        <input type="hidden" name="token" value="<?= escapar($_SESSION['token']) ?>">
                        <button class="botao botao-pequeno botao-secundario" type="submit">Sair</button>
                    </form>
                <?php else: ?>
                    <a href="login.php" class="botao botao-pequeno" <?= $pagina === 'login.php' ? 'aria-current="page"' : '' ?>>Entrar</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
