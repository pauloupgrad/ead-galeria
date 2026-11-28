<?php

/**
 * @var string $conteudo
 * @var ?string $tituloPagina
 * @var ?bool $temaEscuro
 */
$temaEscuro = true;
?>
<!DOCTYPE html>
<html lang="pt-BR" <?= ($temaEscuro ?? false) ? 'data-bs-theme="dark"' : '' ?>>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="assets/images/favicon.ico" type="image/x-icon">
    <title><?= htmlspecialchars($tituloPagina ?? 'Plataforma de Cursos') ?></title>
    <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css">
</head>

<body class="<?= ($temaEscuro ?? false) ? 'bg-body-tertiary' : 'bg-light' ?>">
    <?php if (isset($_SESSION['usuario_id'])): ?>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="index.php?acao=index">
                    <img src="assets/images/logo.png" alt="Logomarca" style="width: 150px;">
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSistema">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSistema">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?acao=index">Cursos</a>
                        </li>
                        <?php if (($_SESSION['usuario_nivel'] ?? '') === 'Administrador'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?acao=usuarios">Usuários</a>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <div class="d-flex align-items-center gap-3">
                        <span class="text-light small">
                            Olá, <strong><?= htmlspecialchars($_SESSION['usuario_nome'] ?? '') ?></strong>
                            <span class="badge bg-secondary ms-1"><?= htmlspecialchars($_SESSION['usuario_nivel'] ?? '') ?></span>
                        </span>
                        <a href="index.php?acao=logout" class="btn btn-sm btn-outline-danger">Sair</a>
                    </div>
                </div>
            </div>
        </nav>
    <?php endif; ?>

    <?= $conteudo ?>
    <script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
</body>

</html>