<?php
$titulo = 'Alunos';
$pagina = 'listar.php';
require __DIR__ . '/includes/cabecalho.php';
?>
<main class="container secao pagina">
    <div class="secao-titulo introducao">
        <div>
            <h1>Alunos cadastrados</h1>
        </div>
        <a class="botao" href="cadastro.php">Novo aluno</a>
    </div>
    <div class="card tabela-card">
        <div class="tabela-container" tabindex="0" role="region" aria-label="Tabela de alunos">
            <table>
                <thead>
                    <tr><th scope="col">Nome</th><th scope="col">E-mail</th><th scope="col">Telefone</th><th scope="col">Plano</th><th scope="col">Situação</th></tr>
                </thead>
                <tbody>
                    <tr><td colspan="5" class="tabela-vazia">Consulta de alunos ainda indisponível.</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
