<?php
declare(strict_types=1);
// Inicia as Sessões em todo o sistema
session_start();
// Chama as class do sistema
require_once __DIR__ . '/autoload.php';
// Todas as rotas e instanciamento de class do sistema
require_once __DIR__ . '/routes.php';
