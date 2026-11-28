<?php
declare(strict_types=1);
namespace Config;

use PDO;
use PDOException;


class Database
{
    private static ?PDO $instance = null;    

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            try {
                $dsn = 'mysql:host=' . $_ENV['db']['host'] . ';dbname='.$_ENV['db']['dbname'].';charset=utf8mb4';
                self::$instance = new PDO(
                    $dsn, $_ENV['db']['user'], $_ENV['db']['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                die('Erro na conexão com o banco: ' . $e->getMessage());
            }
        }

        return self::$instance;
    }
}
