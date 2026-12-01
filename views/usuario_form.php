<?php
/** @var ?array<string, mixed> $usuario */
$tituloPagina = $usuario ? 'Editar Usuário' : 'Cadastrar Novo Usuário';
$tituloBtn = $usuario ? 'Atualizar Usuário' : 'Cadastrar Usuário';
?>
<div class="container py-5" style="max-width: 680px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><?= $tituloPagina ?></h1>
        <a href="index.php?acao=usuarios" class="btn btn-outline-secondary"><i class="bi bi-arrow-left-circle"></i> Voltar</a>
    </div>

    <?php require __DIR__ . '/_flash.php'; ?>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form action="index.php?acao=usuario_salvar" method="POST">
                <?php if ($usuario): ?>
                    <input type="hidden" name="id" value="<?= (int)$usuario['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label for="nome" class="form-label fw-semibold">Nome Completo</label>
                    <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($usuario['nome'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($usuario['email'] ?? '') ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="senha" class="form-label fw-semibold">
                            <?= $usuario ? 'Nova Senha' : 'Senha' ?>
                        </label>
                        <input type="password" class="form-control" id="senha" name="senha" <?= $usuario ? '' : 'required' ?>>
                        <?php if ($usuario): ?>
                            <div class="form-text">Deixe em branco para manter a senha atual.</div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="confirmar_senha" class="form-label fw-semibold">Confirmar Senha</label>
                        <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" <?= $usuario ? '' : 'required' ?>>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="nivel" class="form-label fw-semibold">Nível de Acesso</label>
                    <select class="form-select" id="nivel" name="nivel">
                        <option value="Convidado" <?= ($usuario['nivel'] ?? '') === 'Convidado' ? 'selected' : '' ?>>Convidado</option>
                        <option value="Professor" <?= ($usuario['nivel'] ?? '') === 'Professor' ? 'selected' : '' ?>>Professor</option>
                        <option value="Administrador" <?= ($usuario['nivel'] ?? '') === 'Administrador' ? 'selected' : '' ?>>Administrador</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php?acao=usuarios" class="btn btn-outline-secondary"><i class="bi bi-arrow-left-circle"></i> Cancelar</a>
                    <button type="submit" class="btn btn-primary"><?= $tituloBtn ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

