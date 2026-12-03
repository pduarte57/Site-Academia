<?php
$titulo = 'Editar aluno';
$pagina = 'listar.php';
require __DIR__ . '/includes/autenticacao.php';
exigirLogin();
require __DIR__ . '/includes/dados.php';
require __DIR__ . '/includes/validar-aluno.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);

// Busca o aluno selecionado
$aluno = null;
if ($id) {
    $stmt = mysqli_prepare($conexao, 'SELECT * FROM alunos WHERE id = ?');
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

$nome = $aluno['nome'];
$email = $aluno['email'];
$telefone = $aluno['telefone'];
$nascimento = $aluno['data_nascimento'];
$planoSelecionado = (int) $aluno['plano_id'];
$status = $aluno['status'];
$erro = '';

// Atualização do cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = campoPost('nome');
    $email = campoPost('email');
    $telefone = campoPost('telefone');
    $nascimento = campoPost('data_nascimento');
    $planoSelecionado = filter_input(INPUT_POST, 'plano_id', FILTER_VALIDATE_INT);
    $status = campoPost('status');
    $erro = tokenValido() ? validarAluno($nome, $email, $telefone, $nascimento, $planoSelecionado, $status, $planos) : 'Atualize a página e tente novamente.';

    if ($erro === '') {
        $telefone = telefoneFormatado($telefone);
        try {
            $stmt = mysqli_prepare($conexao, 'UPDATE alunos SET nome = ?, email = ?, telefone = ?, data_nascimento = ?, plano_id = ?, status = ? WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'ssssisi', $nome, $email, $telefone, $nascimento, $planoSelecionado, $status, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $_SESSION['mensagem'] = 'Aluno atualizado com sucesso.';
            header('Location: listar.php');
            exit;
        } catch (mysqli_sql_exception $excecao) {
            if ($excecao->getCode() === 1062) {
                $erro = 'Já existe um aluno com esse e-mail.';
            } else {
                error_log($excecao->getMessage());
                $erro = 'Não foi possível atualizar o aluno.';
            }
        }
    }
}
require __DIR__ . '/includes/cabecalho.php';
?>
<main class="container secao pagina">
    <div class="introducao">
        <h1>Editar aluno</h1>
        <p>Altere os dados do cadastro.</p>
    </div>
    <?php
    $acaoFormulario = 'editar.php?id=' . $id;
    $textoBotao = 'Salvar alterações';
    $textoVoltar = 'Cancelar';
    require __DIR__ . '/includes/form-aluno.php';
    ?>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
