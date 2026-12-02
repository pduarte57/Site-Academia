<?php
$titulo = 'Início';
$pagina = 'index.php';
require_once __DIR__ . '/includes/autenticacao.php';
require __DIR__ . '/includes/dados.php';
require __DIR__ . '/includes/cabecalho.php';
?>
<main>
    <section class="hero">
        <div class="container hero-conteudo">
            <h1>Academia <span class="destaque">Smart-Inf</span></h1>
            <p>Musculação e cardio com planos mensais, trimestrais e anuais.</p>
            <div class="acoes">
                <a class="botao" href="planos.php">Conhecer planos</a>
                <a class="botao botao-secundario" href="cadastro.php">Cadastrar aluno</a>
            </div>
        </div>
    </section>
    <section class="container secao" aria-labelledby="titulo-planos">
        <div class="secao-titulo">
            <div>
                <h2 id="titulo-planos">Nossos planos</h2>
            </div>
            <a class="link" href="planos.php">Ver planos</a>
        </div>
        <?php require __DIR__ . '/includes/cards-planos.php'; ?>
    </section>
    <section class="container secao sobre" aria-labelledby="titulo-sobre">
        <img src="imagens/treino.png" alt="Ilustração de halteres e equipamentos de musculação" width="640" height="420">
        <div>
            <h2 id="titulo-sobre">Sobre a academia</h2>
            <p>Na Smart-Inf você encontra uma área de musculação com pesos e aparelhos, além de espaço para exercícios aeróbicos. Todos os planos incluem acesso às duas áreas.</p>
            <a class="link" href="planos.php">Ver planos</a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
