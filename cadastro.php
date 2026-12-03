<?php
$titulo = 'Cadastro de alunos';
$pagina = 'cadastro.php';
require __DIR__ . '/includes/autenticacao.php';
exigirLogin();
require __DIR__ . '/includes/dados.php';
require __DIR__ . '/includes/validar-aluno.php';
$planoSelecionado = filter_input(INPUT_GET, 'plano', FILTER_VALIDATE_INT);
$nome = $email = $telefone = $nascimento = '';
$status = 'Ativo';
$erro = '';

// Cadastro do aluno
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
            $stmt = mysqli_prepare($conexao, 'INSERT INTO alunos (nome, email, telefone, data_nascimento, plano_id, status) VALUES (?, ?, ?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'ssssis', $nome, $email, $telefone, $nascimento, $planoSelecionado, $status);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $_SESSION['mensagem'] = 'Aluno cadastrado com sucesso.';
            header('Location: listar.php');
            exit;
        } catch (mysqli_sql_exception $excecao) {
            if ($excecao->getCode() === 1062) {
                $erro = 'Já existe um aluno com esse e-mail.';
            } else {
                error_log($excecao->getMessage());
                $erro = 'Não foi possível cadastrar o aluno.';
            }
        }
    }
}
require __DIR__ . '/includes/cabecalho.php';
?>
<main class="container secao pagina">
    <div class="introducao">
        <h1>Cadastrar aluno</h1>
        <p>Informe os dados do aluno e o plano escolhido.</p>
    </div>
    <?php
    $acaoFormulario = 'cadastro.php';
    $textoBotao = 'Cadastrar aluno';
    $textoVoltar = 'Ver alunos';
    require __DIR__ . '/includes/form-aluno.php';
    ?>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
