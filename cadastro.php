<?php
$titulo = 'Cadastro de alunos';
$pagina = 'cadastro.php';
require __DIR__ . '/includes/autenticacao.php';
exigirLogin();
require __DIR__ . '/includes/dados.php';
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
    $numeros = preg_replace('/[^0-9]/', '', $telefone);
    $data = preg_match('/^\d{4}-\d{2}-\d{2}$/', $nascimento) ? DateTime::createFromFormat('!Y-m-d', $nascimento) : false;

    if (!tokenValido()) {
        $erro = 'Atualize a página e tente novamente.';
    } elseif (!preg_match('/^.{3,100}$/u', $nome)) {
        $erro = 'Informe um nome válido.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $erro = 'Informe um e-mail válido.';
    } elseif (!preg_match('/^[0-9() -]+$/', $telefone) || !in_array(strlen($numeros), [10, 11], true)) {
        $erro = 'Informe um telefone válido com DDD.';
    } elseif (!$data || $data->format('Y-m-d') !== $nascimento || $nascimento < '1000-01-01' || $nascimento > date('Y-m-d')) {
        $erro = 'Informe uma data de nascimento válida.';
    } elseif (!in_array($planoSelecionado, array_column($planos, 'id'), true)) {
        $erro = 'Selecione um plano válido.';
    } elseif (!in_array($status, ['Ativo', 'Inativo'], true)) {
        $erro = 'Selecione uma situação válida.';
    } else {
        $telefone = '(' . substr($numeros, 0, 2) . ') ' . substr($numeros, 2, -4) . '-' . substr($numeros, -4);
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
    <div class="card painel-formulario">
        <form id="form-cadastro" class="formulario" method="post" action="cadastro.php">
            <input type="hidden" name="token" value="<?= escapar($_SESSION['token']) ?>">
            <div class="campos">
                <div class="campo campo-inteiro">
                    <label for="nome">Nome completo</label>
                    <input type="text" id="nome" name="nome" value="<?= escapar($nome) ?>" placeholder="Nome do aluno" autocomplete="name" required maxlength="100" minlength="3">
                </div>
                <div class="campo">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="<?= escapar($email) ?>" placeholder="aluno@email.com" autocomplete="email" required maxlength="150">
                </div>
                <div class="campo">
                    <label for="telefone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone" value="<?= escapar($telefone) ?>" placeholder="(22) 99999-9999" autocomplete="tel" required maxlength="15" inputmode="tel">
                </div>
                <div class="campo">
                    <label for="data_nascimento">Data de nascimento</label>
                    <input type="date" id="data_nascimento" name="data_nascimento" value="<?= escapar($nascimento) ?>" max="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="campo">
                    <label for="plano_id">Plano</label>
                    <select id="plano_id" name="plano_id" required>
                        <option value="">Selecione um plano</option>
                        <?php foreach ($planos as $plano): ?>
                            <option value="<?= $plano['id'] ?>" <?= $planoSelecionado === $plano['id'] ? 'selected' : '' ?>><?= htmlspecialchars($plano['nome']) ?> - R$ <?= number_format($plano['valor'], 2, ',', '.') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo campo-inteiro">
                    <label for="status">Situação</label>
                    <select id="status" name="status" required>
                        <option value="Ativo" <?= $status === 'Ativo' ? 'selected' : '' ?>>Ativo</option>
                        <option value="Inativo" <?= $status === 'Inativo' ? 'selected' : '' ?>>Inativo</option>
                    </select>
                </div>
            </div>
            <p class="mensagem erro" aria-live="polite" <?= $erro === '' ? 'hidden' : '' ?>><?= escapar($erro) ?></p>
            <div class="acoes">
                <button type="submit" class="botao">Cadastrar aluno</button>
                <a class="botao botao-secundario" href="listar.php">Ver alunos</a>
            </div>
        </form>
    </div>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
