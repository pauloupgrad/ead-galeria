<?php
declare(strict_types=1);

namespace Helpers;

class Flash
{
    public static function set(string $tipo, string $mensagem): void
    {
        $_SESSION['flash'] = [
            'tipo' => $tipo, // 'sucesso' ou 'erro'
            'mensagem' => $mensagem
        ];
    }

    public static function get(): ?array
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }

        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']); // Remove após ler para não repetir no F5

        return $flash;
    }
}
