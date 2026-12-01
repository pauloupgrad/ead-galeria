<?php

/** @var array<string, mixed> $curso */
$tituloPagina = 'Gerenciar: ' . $curso['titulo'];
?>
<div class="container py-5" style="max-width: 1024px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="index.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left-square"></i> Voltar</a>
            <a href="index.php?acao=editar&id=<?= (int)$curso['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Editar Curso</a>
        </div>
        <a href="index.php?acao=assistir&id=<?= (int)$curso['id'] ?>" class="btn btn-success"><i class="bi bi-youtube"></i> Abrir Sala de Aula</a>
    </div>

    <?php require __DIR__ . '/_flash.php'; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h1 class="h3"><?= htmlspecialchars($curso['titulo']) ?></h1>
            <p class="text-muted mb-2"><strong>Instrutor:</strong> <?= htmlspecialchars($curso['instrutor']) ?></p>
            <p class="mb-0"><?= htmlspecialchars($curso['descricao'] ?? '') ?></p>
        </div>
    </div>

    <!-- Novo Módulo -->
    <div class="card shadow-sm mb-4 border-primary">
        <div class="card-body">
            <h2 class="h6 text-primary mb-3"><i class="bi bi-check-circle-fill"></i> Adicionar Novo Módulo</h2>
            <form action="index.php?acao=adicionar_modulo" method="POST" class="row g-2">
                <input type="hidden" name="curso_id" value="<?= (int)$curso['id'] ?>">
                <div class="col-md-2">
                    <input type="number" name="ordem" class="form-control" placeholder="Ordem" value="<?= count($curso['modulos']) + 1 ?>" required>
                </div>
                <div class="col-md-7">
                    <input type="text" name="titulo" class="form-control" placeholder="Título do Módulo" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-grid-1x2"></i> Criar Módulo</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Módulos -->
    <?php foreach ($curso['modulos'] as $modulo): ?>
        <!-- ADICIONADO O ID DO MÓDULO AQUI PARA SERVIR DE ÂNCORA -->
        <div class="card shadow-sm mb-4" id="modulo-<?= (int)$modulo['id'] ?>">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Módulo <?= (int)$modulo['ordem'] ?>: <?= htmlspecialchars($modulo['titulo']) ?></span>
                <form action="index.php?acao=excluir_modulo" method="POST" onsubmit="return confirm('Excluir módulo e seus vídeos?');">
                    <input type="hidden" name="id" value="<?= (int)$modulo['id'] ?>">
                    <input type="hidden" name="curso_id" value="<?= (int)$curso['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Excluir Módulo</button>
                </form>
            </div>

            <ul class="list-group list-group-flush">
                <?php if (empty($modulo['videos'])): ?>
                    <li class="list-group-item text-muted fst-italic">Nenhuma aula cadastrada neste módulo.</li>
                <?php else: ?>
                    <?php foreach ($modulo['videos'] as $video): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-secondary me-2"><?= (int)$video['ordem'] ?></span>
                                <a href="index.php?acao=assistir&id=<?= (int)$curso['id'] ?>&video_id=<?= (int)$video['id'] ?>" class="text-decoration-none fw-medium">
                                    <?= htmlspecialchars($video['titulo']) ?>
                                </a>
                                <small class="text-muted ms-2">(<?= gmdate("H:i:s", (int)$video['duracao']) ?>)</small>
                            </div>
                            <form action="index.php?acao=excluir_video" method="POST">
                                <input type="hidden" name="id" value="<?= (int)$video['id'] ?>">
                                <input type="hidden" name="curso_id" value="<?= (int)$curso['id'] ?>">
                                <!-- ENVIANDO O MODULO_ID PARA VOLTAR AQUI AO EXCLUIR TAMBÉM -->
                                <input type="hidden" name="modulo_id" value="<?= (int)$modulo['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Remover</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>

            <div class="card-footer bg-white">
                <form action="index.php?acao=adicionar_video" method="POST" class="row g-2">
                    <input type="hidden" name="curso_id" value="<?= (int)$curso['id'] ?>">
                    <input type="hidden" name="modulo_id" value="<?= (int)$modulo['id'] ?>">
                    <div class="col-md-1">
                        <input type="number" name="ordem" class="form-control form-control-sm" placeholder="Ord" value="<?= count($modulo['videos']) + 1 ?>" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="titulo" class="form-control form-control-sm" placeholder="Título da Aula" required>
                    </div>
                    <div class="col-md-4">
                        <input type="url" name="url_video" class="form-control form-control-sm" placeholder="URL do YouTube" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="duracao_segundos" class="form-control form-control-sm" placeholder="Segundos" required>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-sm btn-success w-100"><i class="bi bi-check-circle"></i></button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- SCRIPT PARA ROLAR ATÉ O MÓDULO E FOCAR NO INPUT DE TÍTULO -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (window.location.hash && window.location.hash.startsWith('#modulo-')) {
        const moduloCard = document.querySelector(window.location.hash);
        if (moduloCard) {
            // Rola a tela deixando o módulo bem posicionado
            moduloCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Coloca o cursor automaticamente no campo "Título da Aula"
            const inputTitulo = moduloCard.querySelector('input[name="titulo"]');
            if (inputTitulo) {
                inputTitulo.focus();
            }
        }
    }
});
</script>
