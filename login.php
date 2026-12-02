<?php
$titulo = 'Login';
$pagina = 'login.php';
require __DIR__ . '/includes/autenticacao.php';
if (logado()) {
    header('Location: listar.php');
    exit;
}
require __DIR__ . '/includes/conexao.php';
$erro = '';
$email = '';

// Verifica os dados de acesso
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = campoPost('email');
    $senha = isset($_POST['senha']) && is_string($_POST['senha']) ? $_POST['senha'] : '';
    if (!tokenValido()) {
        $erro = 'Atualize a página e tente novamente.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150 || strlen($senha) < 6) {
        $erro = 'Informe um e-mail e uma senha válidos.';
    } else {
        $stmt = mysqli_prepare($conexao, 'SELECT id, nome, senha FROM usuarios WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['token'] = bin2hex(random_bytes(32));
            $destino = $_SESSION['destino'] ?? 'listar.php';
            unset($_SESSION['destino']);
            header('Location: ' . $destino);
            exit;
        }
        $erro = 'E-mail ou senha incorretos.';
    }
}
require __DIR__ . '/includes/cabecalho.php';
?>
<main class="container secao pagina login-pagina">
    <div class="card login-card">
        <img class="login-logo" src="imagens/logo.png" alt="" width="52" height="52">
        <h1>Entrar</h1>
        <p class="suave">Entre com seu e-mail e senha.</p>
        <form id="form-login" class="formulario" action="login.php" method="post">
            <input type="hidden" name="token" value="<?= escapar($_SESSION['token']) ?>">
            <div class="campo">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?= escapar($email) ?>" placeholder="seu@email.com" autocomplete="username" required maxlength="150">
            </div>
            <div class="campo">
                <label for="senha">Senha</label>
                <div class="campo-senha">
                    <input type="password" id="senha" name="senha" placeholder="Digite sua senha" autocomplete="current-password" required minlength="6">
                    <button type="button" id="mostrar-senha" aria-controls="senha" aria-pressed="false">Mostrar</button>
                </div>
            </div>
            <p class="mensagem erro" aria-live="polite" <?= $erro === '' ? 'hidden' : '' ?>><?= escapar($erro) ?></p>
            <button type="submit" class="botao">Entrar</button>
        </form>
    </div>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
