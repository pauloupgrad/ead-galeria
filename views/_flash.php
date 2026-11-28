<?php
$flash = \Helpers\Flash::get();
if ($flash !== null):
    $classeAlerta = $flash['tipo'] === 'sucesso' ? 'alert-success' : 'alert-danger';
?>
    <div class="alert <?= $classeAlerta ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($flash['mensagem']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
    </div>
<?php endif; ?>

