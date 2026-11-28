<?php
$tituloPagina = 'Acesso ao Sistema';
?>
<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow-sm w-100" style="max-width: 420px;">
        <div class="card-body p-4 p-sm-5">
            <h1 class="h4 text-center fw-bold mb-4">Entrar no Sistema</h1>

            <?php require __DIR__ . '/_flash.php'; ?>

            <form action="index.php?acao=autenticar" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="seu@email.com" required autofocus>
                </div>

                <div class="mb-4">
                    <label for="senha" class="form-label fw-semibold">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha" placeholder="••••••••" required>
                </div>

                  <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg fs-6">Entrar</button>
                </div>

                <div class="text-center">
                    <a href="index.php?acao=usuario_criar" class="text-decoration-none small">Não tem conta? Cadastre-se</a>
                </div>
            </form>
        </div>
    </div>
</div>



