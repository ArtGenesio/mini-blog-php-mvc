<?php

namespace Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;

    public static function connect(): PDO
    {
        if (self::$pdo === null) {
            try {
                // Cofamy się dwa katalogi w górę z /public/core/
                $dbPath = dirname(__DIR__, 2) . '/database/miniblogmvc.sqlite';
                self::$pdo = new PDO('sqlite:' . $dbPath);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $error) {
                die("Błąd połączenia z bazą danych: " . $error->getMessage());
            }
        }

        return self::$pdo;
    }
}
