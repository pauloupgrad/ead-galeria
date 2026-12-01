<?php
/** @var ?array<string, mixed> $curso */
$tituloPagina = $curso ? 'Editar Curso' : 'Cadastrar Novo Curso';
$tituloBtn = $curso ? 'Atualizar Curso' : 'Cadastrar Curso';
?>
<div class="container py-5" style="max-width: 650px;">
    <div class="mb-3">
        <a href="index.php" class="text-decoration-none"><i class="bi bi-arrow-left-circle"></i> Voltar para a lista</a>
    </div>

    <?php require __DIR__ . '/_flash.php'; ?>

    <div class="card shadow-sm">
        <div class="card-header  py-3">
            <h1 class="h4 mb-0"><?= $tituloPagina ?></h1>
        </div>
        <div class="card-body">
            <form action="index.php?acao=salvar" method="POST">
                <?php if ($curso): ?>
                    <input type="hidden" name="id" value="<?= (int)$curso['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Título do Curso</label>
                    <input type="text" name="titulo" class="form-control" required value="<?= htmlspecialchars($curso['titulo'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Instrutor</label>
                    <input type="text" name="instrutor" class="form-control" required value="<?= htmlspecialchars($curso['instrutor'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Descrição</label>
                    <textarea name="descricao" class="form-control" rows="4"><?= htmlspecialchars($curso['descricao'] ?? '') ?></textarea>
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="ativo" id="ativoSwitch" <?= ($curso['ativo'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="ativoSwitch">Curso Ativo</label>
                </div>

                <button type="submit" class="btn btn-primary w-100"><?= $tituloBtn ?></button>
            </form>
        </div>
    </div>
</div>
