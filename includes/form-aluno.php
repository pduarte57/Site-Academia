    <div class="card painel-formulario">
        <form id="form-cadastro" class="formulario" method="post" action="<?= escapar($acaoFormulario) ?>">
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
                    <input type="date" id="data_nascimento" name="data_nascimento" value="<?= escapar($nascimento) ?>" min="1000-01-01" max="<?= date('Y-m-d') ?>" required>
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
                <button type="submit" class="botao"><?= escapar($textoBotao) ?></button>
                <a class="botao botao-secundario" href="listar.php"><?= escapar($textoVoltar) ?></a>
            </div>
        </form>
    </div>
