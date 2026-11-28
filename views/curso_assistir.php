<?php

/**
 * @var array<string, mixed> $curso
 * @var ?array<string, mixed> $videoAtual
 * @var array<int, int> $concluidos
 * @var int $progresso
 */
$tituloPagina = 'Assistindo: ' . $curso['titulo'];
?>

<!-- Barra Superior -->
<nav class="navbar navbar-expand-lg bg-body border-bottom px-3">
    <div class="container">
        <span class="navbar-brand fw-bold mb-0 h1">Bem-vindo ao <span class="text-warning"><?= htmlspecialchars($curso['titulo']) ?></span> Tenha uma ótima aula.</span>
        <div class="d-flex gap-2">
            <a href="index.php?acao=exibir&id=<?= (int)$curso['id'] ?>" class="btn btn-sm btn-outline-secondary">⚙️ Gerenciar Aulas</a>
            <a href="index.php" class="btn btn-sm btn-outline-light">← Todos os Cursos</a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Coluna do Player -->
        <main class="col-lg-8 col-xl-9 p-4">
            <?php require __DIR__ . '/_flash.php'; ?>

            <?php if ($videoAtual): ?>
                <div class="ratio ratio-16x9 bg-black rounded overflow-hidden shadow">
                    <iframe
                        src="<?= htmlspecialchars(\Helpers\Youtube::formatarEmbed($videoAtual['url'])) ?>"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4 pb-3 border-bottom">
                    <div>
                        <h2 class="h4 mb-1"><?= (int)$videoAtual['ordem'] ?>. <?= htmlspecialchars($videoAtual['titulo']) ?></h2>
                        <p class="text-body-secondary mb-0">Instrutor: <?= htmlspecialchars($curso['instrutor']) ?></p>
                    </div>

                    <?php $aulaConcluida = in_array($videoAtual['id'], $concluidos, true); ?>
                    <form action="index.php?acao=concluir_aula" method="POST">
                        <input type="hidden" name="curso_id" value="<?= (int)$curso['id'] ?>">
                        <input type="hidden" name="video_id" value="<?= (int)$videoAtual['id'] ?>">
                        <button type="submit" class="btn <?= $aulaConcluida ? 'btn-outline-success' : 'btn-success' ?> fw-semibold">
                            <?= $aulaConcluida ? '✅ Aula Concluída (Desmarcar)' : '✔ Marcar como Concluída' ?>
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="alert alert-info">Nenhuma aula cadastrada neste curso ainda.</div>
            <?php endif; ?>
        </main>

        <!-- Coluna da Sidebar com Accordion -->
        <aside class="col-lg-4 col-xl-3 bg-body border-start p-0" style="min-height: calc(100vh - 57px);">
            <!-- Barra de Progresso -->
            <div class="p-3 border-bottom bg-body-secondary">
                <div class="d-flex justify-content-between small mb-1">
                    <span class="fw-semibold">Seu Progresso</span>
                    <span class="fw-bold text-success"><?= $progresso ?>%</span>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: <?= $progresso ?>%;"></div>
                </div>
            </div>

            <!-- Accordion de Módulos -->
            <div class="accordion accordion-flush" id="accordionModulos">
                <?php foreach ($curso['modulos'] as $modulo): ?>
                    <?php
                    // Verifica se a aula atual pertence a este módulo para deixá-lo aberto
                    $moduloAberto = false;
                    foreach ($modulo['videos'] as $v) {
                        if ($videoAtual && $v['id'] === $videoAtual['id']) {
                            $moduloAberto = true;
                            break;
                        }
                    }
                    $collapseId = 'moduloCollapse' . (int)$modulo['id'];
                    ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $moduloAberto ? '' : 'collapsed' ?> fw-semibold small"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#<?= $collapseId ?>">
                                Módulo <?= (int)$modulo['ordem'] ?>: <?= htmlspecialchars($modulo['titulo']) ?>
                            </button>
                        </h2>
                        <div id="<?= $collapseId ?>" class="accordion-collapse collapse <?= $moduloAberto ? 'show' : '' ?>">
                            <div class="list-group list-group-flush">
                                <?php foreach ($modulo['videos'] as $video): ?>
                                    <?php
                                    $isAtiva = ($videoAtual && $video['id'] === $videoAtual['id']);
                                    $isConcluida = in_array($video['id'], $concluidos, true);
                                    ?>
                                    <a href="index.php?acao=assistir&id=<?= (int)$curso['id'] ?>&video_id=<?= (int)$video['id'] ?>"
                                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 <?= $isAtiva ? 'active bg-success border-success text-white' : '' ?>">
                                        <span class="small">
                                            <?= $isConcluida ? '✅' : '⬜' ?>
                                            <?= (int)$video['ordem'] ?>. <?= htmlspecialchars($video['titulo']) ?>
                                        </span>
                                        <span class="badge <?= $isAtiva ? 'bg-dark' : 'bg-secondary' ?> ms-2">
                                            <?= gmdate("H:i:s", (int)$video['duracao']) ?>
                                        </span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</div>