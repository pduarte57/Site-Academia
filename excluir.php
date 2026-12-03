<?php
$titulo = 'Excluir aluno';
$pagina = 'listar.php';
require __DIR__ . '/includes/autenticacao.php';
exigirLogin();
require __DIR__ . '/includes/conexao.php';

// Exclusão somente após confirmação
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    if (!$id || !tokenValido()) {
        http_response_code(403);
        exit('Operação inválida.');
    }
    try {
        $stmt = mysqli_prepare($conexao, 'DELETE FROM alunos WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        if (mysqli_stmt_affected_rows($stmt) === 1) {
            $_SESSION['mensagem'] = 'Aluno excluído com sucesso.';
        } else {
            $_SESSION['erro_lista'] = 'Aluno não encontrado.';
        }
        mysqli_stmt_close($stmt);
    } catch (mysqli_sql_exception $excecao) {
        error_log($excecao->getMessage());
        $_SESSION['erro_lista'] = 'Não foi possível excluir o aluno.';
    }
    header('Location: listar.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit('Operação inválida.');
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
$aluno = null;
if ($id) {
    $stmt = mysqli_prepare($conexao, 'SELECT nome, email FROM alunos WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $aluno = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}
if (!$aluno) {
    $_SESSION['erro_lista'] = 'Aluno não encontrado.';
    header('Location: listar.php');
    exit;
}
require __DIR__ . '/includes/cabecalho.php';
?>
<main class="container secao pagina">
    <div class="introducao">
        <h1>Excluir aluno</h1>
    </div>
    <div class="card painel-formulario">
        <p>Deseja excluir o cadastro de <strong><?= escapar($aluno['nome']) ?></strong>?</p>
        <p class="suave"><?= escapar($aluno['email']) ?></p>
        <p>Os dados desse aluno serão removidos do sistema.</p>
        <form action="excluir.php" method="post" class="acoes">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="token" value="<?= escapar($_SESSION['token']) ?>">
            <button type="submit" class="botao botao-excluir">Excluir aluno</button>
            <a class="botao botao-secundario" href="listar.php">Cancelar</a>
        </form>
    </div>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
