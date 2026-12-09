<?php

namespace FootX;

use PDO;
use PDOException;

class Database implements DatabaseInterface {
    private PDO $pdo;

    public function __construct() {
        try {
            $config = parse_ini_file(__DIR__ . '/../config/database.ini', true);

            if ($config === false) {
                throw new PDOException('Fichier de configuration introuvable.');
            }

            $section = getenv('APP_ENV') === 'local' ? 'local' : 'production';
            $c = $config[$section];

            $this->pdo = new PDO(
                "mysql:host={$c['host']};port={$c['port']};dbname={$c['database']};charset=utf8mb4",
                $c['username'],
                $c['password']
            );

            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die('Erreur de connexion à la base de données.');
        }
    }

    public function getPdo(): PDO {
        return $this->pdo;
    }
}
