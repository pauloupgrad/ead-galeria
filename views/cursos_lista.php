<?php

/** @var array<int, array<string, mixed>> $cursos */
$isAdmin      = ($_SESSION['usuario_nivel'] ?? '') === 'Administrador';
$isProfessor      = ($_SESSION['usuario_nivel'] ?? '') === 'Professor';
$isConvidado     = ($_SESSION['usuario_nivel'] ?? '') === 'convidado';
$tituloPagina = $isAdmin || $isProfessor ? 'Gerenciar Cursos' : 'Cursos Disponíveis';
?>
<div class="container py-5" style="max-width: 960px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><?= $isAdmin || $isProfessor ? 'Cursos Cadastrados' : 'Cursos Disponíveis' ?></h1>

        <?php if ($isAdmin || $isProfessor): ?>
            <a href="index.php?acao=criar" class="btn btn-primary"><i class="bi bi-check-circle"></i> Novo Curso</a>
        <?php endif; ?>
    </div>

    <?php require __DIR__ . '/_flash.php'; ?>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Instrutor</th>
                        <th>Status</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($cursos)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Nenhum curso cadastrado ainda.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($cursos as $c): ?>
                            <?php if ($isAdmin || $isProfessor || $c['ativo']): ?>
                                <tr>
                                    <td><?= (int)$c['id'] ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($c['titulo']) ?></td>
                                    <td><?= htmlspecialchars($c['instrutor']) ?></td>
                                    <td>
                                        <span class="badge <?= $c['ativo'] ? 'bg-success' : 'bg-secondary' ?>">
                                            <?= $c['ativo'] ? 'Ativo para todos usuários' : 'Inativo para os convidados' ?>
                                        </span>
                                    </td>

                                    <td class="text-end">
                                        <a href="index.php?acao=assistir&id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-youtube"></i> Assistir</a>

                                        <?php if ($isAdmin): ?>
                                            <a href="index.php?acao=exibir&id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Aulas</a>
                                            <a href="index.php?acao=editar&id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil-square"></i> Editar</a>
                                            <form action="index.php?acao=excluir&id=<?= (int)$c['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Excluir este curso e todas as suas aulas?');">
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Excluir</button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if ($isProfessor): ?>
                                            <a href="index.php?acao=exibir&id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Aulas</a>
                                            <a href="index.php?acao=editar&id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil-square"></i> Editar</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>