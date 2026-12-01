<?php

/**
 * @var string $conteudo
 * @var ?string $tituloPagina
 * @var ?bool $temaEscuro
 */
$temaEscuro = $_SESSION['tema_escuro'] ?? true;
?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="<?= $temaEscuro ? 'dark' : 'light' ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="assets/images/favicon.ico" type="image/x-icon">
    <title><?= htmlspecialchars($tituloPagina ?? 'Plataforma de Cursos') ?></title>
    <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
</head>

<body class="<?= $temaEscuro ? 'bg-body-tertiary' : 'bg-light' ?>">
    <?php if (isset($_SESSION['usuario_id'])): ?>
        <!-- Barra Superior para Usuários Logados -->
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
                            <a class="nav-link" href="index.php?acao=index"><i class="bi bi-book"></i> Cursos</a>
                        </li>
                        <?php if (($_SESSION['usuario_nivel'] ?? '') === 'Administrador'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?acao=usuarios"><i class="bi bi-person"></i> Usuários</a>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <div class="d-flex align-items-center gap-3">
                        <span class="text-light small">
                            Olá, <strong><?= htmlspecialchars($_SESSION['usuario_nome'] ?? '') ?></strong>
                            <span class="badge bg-secondary ms-1"><?= htmlspecialchars($_SESSION['usuario_nivel'] ?? '') ?></span>
                        </span>
                        <a href="index.php?acao=logout" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Sair</a>
                        <!-- Switch de Tema na Barra -->
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="temaSwitch"
                                style="cursor: pointer;"
                                onchange="window.location.href='index.php?acao=alternar_tema'"
                                <?= $temaEscuro ? 'checked' : '' ?>>
                            <label class="form-check-label text-light small" for="temaSwitch" style="cursor: pointer;">
                                <?= $temaEscuro ? '🌙 Escuro' : '☀️ Claro' ?>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    <?php else: ?>
        <!-- Switch Flutuante nas Telas Públicas (Login e Cadastro) -->
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 1030;">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" role="switch" id="temaSwitchPublico"
                    style="cursor: pointer;"
                    onchange="window.location.href='index.php?acao=alternar_tema'"
                    <?= $temaEscuro ? 'checked' : '' ?>>
                <label class="form-check-label small fw-semibold" for="temaSwitchPublico" style="cursor: pointer;">
                    <?= $temaEscuro ? '🌙 Escuro' : '☀️ Claro' ?>
                </label>
            </div>
        </div>
    <?php endif; ?>

    <?= $conteudo ?>
    <script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
</body>

</html>