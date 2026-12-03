<?php
$titulo = 'Novo plano';
$pagina = 'planos.php';
require __DIR__ . '/includes/autenticacao.php';
exigirLogin();
require __DIR__ . '/includes/conexao.php';
$nome = $valor = $duracao = $descricao = $beneficios = '';
$erro = '';

// Cadastro de planos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = campoPost('nome');
    $valor = str_replace(',', '.', campoPost('valor'));
    $duracao = campoPost('duracao_meses');
    $descricao = campoPost('descricao');
    $beneficios = campoPost('beneficios');
    $beneficios = str_replace(["\r\n", "\r"], "\n", $beneficios);
    $linhas = array_filter(array_map('trim', explode("\n", $beneficios)), 'strlen');
    $beneficios = implode("\n", $linhas);

    if (!tokenValido()) {
        $erro = 'Atualize a página e tente novamente.';
    } elseif (!preg_match('/^.{2,60}$/u', $nome)) {
        $erro = 'Informe um nome válido para o plano.';
    } elseif (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $valor) || (float) $valor <= 0) {
        $erro = 'Informe um valor válido.';
    } elseif (!ctype_digit($duracao) || (int) $duracao < 1 || (int) $duracao > 120) {
        $erro = 'Informe a duração em meses (de 1 a 120).';
    } elseif (!preg_match('/^.{1,200}$/u', $descricao) || !$linhas || !preg_match('/^[\s\S]{1,500}$/u', $beneficios)) {
        $erro = 'Preencha a descrição e os benefícios do plano.';
    } else {
        try {
            $stmt = mysqli_prepare($conexao, 'INSERT INTO planos (nome, valor, duracao_meses, descricao, beneficios) VALUES (?, ?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'sdiss', $nome, $valor, $duracao, $descricao, $beneficios);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $_SESSION['mensagem_plano'] = 'Plano cadastrado com sucesso.';
            header('Location: planos.php');
            exit;
        } catch (mysqli_sql_exception $excecao) {
            if ($excecao->getCode() === 1062) {
                $erro = 'Já existe um plano com esse nome.';
            } else {
                error_log($excecao->getMessage());
                $erro = 'Não foi possível cadastrar o plano.';
            }
        }
    }
}
require __DIR__ . '/includes/cabecalho.php';
?>
<main class="container secao pagina">
    <div class="introducao">
        <h1>Novo plano</h1>
    </div>
    <div class="card painel-formulario">
        <form class="formulario" method="post" action="cadastro-plano.php">
            <input type="hidden" name="token" value="<?= escapar($_SESSION['token']) ?>">
            <div class="campos">
                <div class="campo campo-inteiro">
                    <label for="nome">Nome do plano</label>
                    <input type="text" id="nome" name="nome" value="<?= escapar($nome) ?>" required minlength="2" maxlength="60">
                </div>
                <div class="campo">
                    <label for="valor">Valor total (R$)</label>
                    <input type="number" id="valor" name="valor" value="<?= escapar($valor) ?>" required min="0.01" max="99999999.99" step="0.01">
                </div>
                <div class="campo">
                    <label for="duracao_meses">Duração em meses</label>
                    <input type="number" id="duracao_meses" name="duracao_meses" value="<?= escapar($duracao) ?>" required min="1" max="120" step="1">
                </div>
                <div class="campo campo-inteiro">
                    <label for="descricao">Descrição</label>
                    <input type="text" id="descricao" name="descricao" value="<?= escapar($descricao) ?>" required maxlength="200">
                </div>
                <div class="campo campo-inteiro">
                    <label for="beneficios">Benefícios (um por linha)</label>
                    <textarea id="beneficios" name="beneficios" rows="4" required maxlength="500"><?= escapar($beneficios) ?></textarea>
                </div>
            </div>
            <p class="mensagem erro" aria-live="polite" <?= $erro === '' ? 'hidden' : '' ?>><?= escapar($erro) ?></p>
            <div class="acoes">
                <button type="submit" class="botao">Cadastrar plano</button>
                <a class="botao botao-secundario" href="planos.php">Voltar</a>
            </div>
        </form>
    </div>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
