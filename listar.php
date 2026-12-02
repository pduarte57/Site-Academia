<?php
$titulo = 'Alunos';
$pagina = 'listar.php';
require __DIR__ . '/includes/autenticacao.php';
exigirLogin();
require __DIR__ . '/includes/conexao.php';

// Consulta os alunos e seus planos
$sql = 'SELECT alunos.*, planos.nome AS plano FROM alunos INNER JOIN planos ON alunos.plano_id = planos.id ORDER BY alunos.nome, alunos.id';
$alunos = mysqli_query($conexao, $sql);
$mensagem = $_SESSION['mensagem'] ?? '';
unset($_SESSION['mensagem']);
require __DIR__ . '/includes/cabecalho.php';
?>
<main class="container secao pagina">
    <div class="secao-titulo introducao">
        <div>
            <h1>Alunos cadastrados</h1>
        </div>
        <a class="botao" href="cadastro.php">Novo aluno</a>
    </div>
    <?php if ($mensagem !== ''): ?>
        <p class="mensagem info mensagem-lista" role="status"><?= escapar($mensagem) ?></p>
    <?php endif; ?>
    <div class="card tabela-card">
        <div class="tabela-container" tabindex="0" role="region" aria-label="Tabela de alunos">
            <table>
                <thead>
                    <tr><th scope="col">Nome</th><th scope="col">E-mail</th><th scope="col">Telefone</th><th scope="col">Nascimento</th><th scope="col">Plano</th><th scope="col">Situação</th></tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($alunos) === 0): ?>
                        <tr><td colspan="6" class="tabela-vazia">Nenhum aluno cadastrado.</td></tr>
                    <?php endif; ?>
                    <?php while ($aluno = mysqli_fetch_assoc($alunos)): ?>
                        <tr>
                            <td><?= escapar($aluno['nome']) ?></td>
                            <td><?= escapar($aluno['email']) ?></td>
                            <td><?= escapar($aluno['telefone']) ?></td>
                            <td><?= date('d/m/Y', strtotime($aluno['data_nascimento'])) ?></td>
                            <td><?= escapar($aluno['plano']) ?></td>
                            <td><?= escapar($aluno['status']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
