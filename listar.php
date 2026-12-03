<?php
$titulo = 'Alunos';
$pagina = 'listar.php';
require __DIR__ . '/includes/autenticacao.php';
exigirLogin();
require __DIR__ . '/includes/dados.php';

// Pesquisa por nome e plano
$busca = isset($_GET['busca']) && is_string($_GET['busca']) ? trim($_GET['busca']) : '';
if (!preg_match('/^.{0,100}$/u', $busca)) {
    $busca = '';
}
$planoFiltro = filter_input(INPUT_GET, 'plano', FILTER_VALIDATE_INT);
if (!in_array($planoFiltro, array_column($planos, 'id'), true)) {
    $planoFiltro = 0;
}
$sql = 'SELECT alunos.*, planos.nome AS plano FROM alunos INNER JOIN planos ON alunos.plano_id = planos.id WHERE LOCATE(?, alunos.nome) > 0 AND (? = 0 OR alunos.plano_id = ?) ORDER BY alunos.nome, alunos.id';
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, 'sii', $busca, $planoFiltro, $planoFiltro);
mysqli_stmt_execute($stmt);
$alunos = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);
$mensagem = $_SESSION['mensagem'] ?? '';
$erro = $_SESSION['erro_lista'] ?? '';
unset($_SESSION['mensagem'], $_SESSION['erro_lista']);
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
    <?php if ($erro !== ''): ?>
        <p class="mensagem erro mensagem-lista" role="alert"><?= escapar($erro) ?></p>
    <?php endif; ?>
    <form class="filtros" method="get" action="listar.php">
        <div class="campo">
            <label for="busca">Nome do aluno</label>
            <input type="search" id="busca" name="busca" value="<?= escapar($busca) ?>" placeholder="Pesquisar por nome" maxlength="100">
        </div>
        <div class="campo">
            <label for="plano-filtro">Plano</label>
            <select id="plano-filtro" name="plano">
                <option value="0">Todos os planos</option>
                <?php foreach ($planos as $plano): ?>
                    <option value="<?= $plano['id'] ?>" <?= $planoFiltro === $plano['id'] ? 'selected' : '' ?>><?= escapar($plano['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="acoes">
            <button class="botao" type="submit">Pesquisar</button>
            <a class="botao botao-secundario" href="listar.php">Limpar</a>
        </div>
    </form>
    <div class="card tabela-card">
        <div class="tabela-container" tabindex="0" role="region" aria-label="Tabela de alunos">
            <table>
                <thead>
                    <tr><th scope="col">Nome</th><th scope="col">E-mail</th><th scope="col">Telefone</th><th scope="col">Nascimento</th><th scope="col">Plano</th><th scope="col">Situação</th><th scope="col">Ações</th></tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($alunos) === 0): ?>
                        <tr><td colspan="7" class="tabela-vazia"><?= $busca !== '' || $planoFiltro ? 'Nenhum aluno encontrado.' : 'Nenhum aluno cadastrado.' ?></td></tr>
                    <?php endif; ?>
                    <?php while ($aluno = mysqli_fetch_assoc($alunos)): ?>
                        <tr>
                            <td><?= escapar($aluno['nome']) ?></td>
                            <td><?= escapar($aluno['email']) ?></td>
                            <td><?= escapar($aluno['telefone']) ?></td>
                            <td><?= date('d/m/Y', strtotime($aluno['data_nascimento'])) ?></td>
                            <td><?= escapar($aluno['plano']) ?></td>
                            <td><?= escapar($aluno['status']) ?></td>
                            <td>
                                <div class="acoes-tabela">
                                    <a class="botao botao-pequeno botao-secundario" href="editar.php?id=<?= (int) $aluno['id'] ?>">Editar</a>
                                    <a class="botao botao-pequeno botao-excluir" href="excluir.php?id=<?= (int) $aluno['id'] ?>">Excluir</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
