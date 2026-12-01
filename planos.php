<?php
$titulo = 'Planos';
$pagina = 'planos.php';
require __DIR__ . '/includes/dados.php';
require __DIR__ . '/includes/cabecalho.php';
?>
<main class="container secao pagina">
    <div class="introducao">
        <h1>Planos da academia</h1>
        <p>Confira os valores de cada plano.</p>
    </div>
    <?php require __DIR__ . '/includes/cards-planos.php'; ?>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
