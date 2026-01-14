<?php
declare(strict_types=1);

class Database
{
    private static ?PDO $pdo = null;


    public static function getConnexion(): PDO
    {
        if (self::$pdo === null) {
            $config = require __DIR__ . '/../../config/config.php';
            $db = $config['db'];

            $dsn = sprintf(
                "pgsql:host=%s;port=%d;dbname=%s",
                $db['host'],
                $db['port'],
                $db['dbname']
            );

            try {
                self::$pdo = new PDO(
                    $dsn,
                    $db['user'],
                    $db['password'],
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
                echo "Connexion";
            } catch (PDOException $e) {
                    'Erreur connexion DB : ' . $e->getMessage();
            
            }
        }

        return self::$pdo;
    }
}
