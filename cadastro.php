<?php
$titulo = 'Cadastro de alunos';
$pagina = 'cadastro.php';
require __DIR__ . '/includes/dados.php';
$planoSelecionado = filter_input(INPUT_GET, 'plano', FILTER_VALIDATE_INT);
require __DIR__ . '/includes/cabecalho.php';
?>
<main class="container secao pagina">
    <div class="introducao">
        <h1>Cadastrar aluno</h1>
        <p>Informe os dados do aluno e o plano escolhido.</p>
    </div>
    <div class="card painel-formulario">
        <form id="form-cadastro" class="formulario" method="post" action="cadastro.php" data-previa>
            <div class="campos">
                <div class="campo campo-inteiro">
                    <label for="nome">Nome completo</label>
                    <input type="text" id="nome" name="nome" placeholder="Nome do aluno" autocomplete="name" required maxlength="100" minlength="3">
                </div>
                <div class="campo">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="aluno@email.com" autocomplete="email" required maxlength="150">
                </div>
                <div class="campo">
                    <label for="telefone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone" placeholder="(22) 99999-9999" autocomplete="tel" required maxlength="15" inputmode="tel">
                </div>
                <div class="campo">
                    <label for="data_nascimento">Data de nascimento</label>
                    <input type="date" id="data_nascimento" name="data_nascimento" max="<?= date('Y-m-d') ?>" required>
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
                        <option value="Ativo">Ativo</option>
                        <option value="Inativo">Inativo</option>
                    </select>
                </div>
            </div>
            <p class="mensagem" aria-live="polite" hidden></p>
            <div class="acoes">
                <button type="submit" class="botao">Cadastrar aluno</button>
                <a class="botao botao-secundario" href="listar.php">Ver alunos</a>
            </div>
        </form>
        <p class="observacao">Cadastro em teste. Os dados ainda não são salvos.</p>
        <noscript><p class="observacao">Ative o JavaScript para testar o cadastro.</p></noscript>
    </div>
</main>
<?php require __DIR__ . '/includes/rodape.php'; ?>