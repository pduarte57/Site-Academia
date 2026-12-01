<?php
$titulo = 'Login';
$pagina = 'login.php';
require __DIR__ . '/includes/cabecalho.php';
?>
<main class="container secao pagina login-pagina">
    <div class="card login-card">
        <img class="login-logo" src="imagens/logo.png" alt="" width="52" height="52">
        <h1>Entrar</h1>
        <p class="suave">Entre com seu e-mail e senha.</p>
        <form id="form-login" class="formulario" action="login.php" method="post" data-previa>
            <div class="campo">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="seu@email.com" autocomplete="username" required maxlength="150">
            </div>
            <div class="campo">
                <label for="senha">Senha</label>
                <div class="campo-senha">
                    <input type="password" id="senha" name="senha" placeholder="Digite sua senha" autocomplete="current-password" required minlength="6">
                    <button type="button" id="mostrar-senha" aria-controls="senha" aria-pressed="false">Mostrar</button>
                </div>
            </div>
            <p class="mensagem" aria-live="polite" hidden></p>
            <button type="submit" class="botao">Entrar</button>
        </form>
        <p class="observacao">Login em teste. O acesso ainda não está disponível.</p>
        <noscript><p class="observacao">Ative o JavaScript para testar o formulário.</p></noscript>
    </div>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>
