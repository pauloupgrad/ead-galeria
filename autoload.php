<?php

declare(strict_types=1);

spl_autoload_register(function (string $classe): void {
    // Converte as barras invertidas do namespace (\) para barras de diretório (/)
    $caminhoRelativo = str_replace('\\', DIRECTORY_SEPARATOR, $classe) . '.php';
    $arquivo = __DIR__ . DIRECTORY_SEPARATOR . $caminhoRelativo;
    
    if (file_exists($arquivo)) {
        require_once $arquivo;
    }
});
