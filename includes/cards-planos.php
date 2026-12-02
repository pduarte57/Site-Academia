<?php if (!$planos): ?>
    <p class="suave">Nenhum plano disponível.</p>
<?php endif; ?>
<div class="grade-planos">
    <?php foreach ($planos as $plano): ?>
        <article class="card plano">
            <h3><?= htmlspecialchars($plano['nome']) ?></h3>
            <p class="suave descricao-plano"><?= escapar($plano['descricao']) ?></p>
            <p class="preco">R$ <?= number_format($plano['valor'], 2, ',', '.') ?></p>
            <p class="suave periodo">por <?= $plano['duracao_meses'] ?> <?= $plano['duracao_meses'] === 1 ? 'mês' : 'meses' ?></p>
            <ul class="beneficios">
                <?php foreach ($plano['beneficios'] as $beneficio): ?>
                    <li><?= htmlspecialchars($beneficio) ?></li>
                <?php endforeach; ?>
            </ul>
            <a class="botao botao-secundario" href="cadastro.php?plano=<?= $plano['id'] ?>">Selecionar plano</a>
        </article>
    <?php endforeach; ?>
</div>
