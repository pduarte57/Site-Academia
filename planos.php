<?php
$titulo = 'Planos';
$pagina = 'planos.php';
require_once __DIR__ . '/includes/autenticacao.php';
require __DIR__ . '/includes/dados.php';
require __DIR__ . '/includes/cabecalho.php';
?>
<main class="container secao pagina">
    <div class="introducao">
        <h1>Planos da academia</h1>
        <p>Confira os valores de cada plano.</p>
    </div>
    <?php if (isset($_SESSION['mensagem_plano'])): ?>
        <p class="mensagem info mensagem-lista" role="status"><?= escapar($_SESSION['mensagem_plano']) ?></p>
        <?php unset($_SESSION['mensagem_plano']); ?>
    <?php endif; ?>
    <?php if (logado()): ?>
        <div class="acoes acoes-planos">
            <a class="botao" href="cadastro-plano.php">Novo plano</a>
        </div>
    <?php endif; ?>
    <?php require __DIR__ . '/includes/cards-planos.php'; ?>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
