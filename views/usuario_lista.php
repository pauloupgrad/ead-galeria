<?php
/** @var array<int, array<string, mixed>> $usuarios */
$tituloPagina = 'Gerenciar Usuários';
?>
<div class="container py-5" style="max-width: 960px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Usuários Cadastrados</h1>
        <div>
            <a href="index.php?acao=usuario_criar" class="btn btn-primary"><i class="bi bi-check-circle"></i> Novo Usuário</a>
            <a href="index.php?acao=logout" class="btn btn-outline-danger ms-2"><i class="bi bi-box-arrow-right"></i> Sair</a>
        </div>
    </div>

    <?php require __DIR__ . '/_flash.php'; ?>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Nível</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($usuarios)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Nenhum usuário cadastrado ainda.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $u): ?>
                            <tr>
                                <td><?= (int)$u['id'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($u['nome']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td>
                                    <span class="badge <?= $u['nivel'] === 'Administrador' ? 'bg-primary' : 'bg-secondary' ?>">
                                        <?= htmlspecialchars($u['nivel']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="index.php?acao=usuario_editar&id=<?= (int)$u['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil-square"></i> Editar</a>
                                    <form action="index.php?acao=usuario_excluir&id=<?= (int)$u['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Excluir este usuário permanentemente?');">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
