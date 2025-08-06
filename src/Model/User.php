<?php

namespace App\Model;

use Core\Database;
use PDO;

class User
{
    public static function authenticate(string $login, string $password): array|null {
        $stmt = Database::connect()->prepare("SELECT * FROM users WHERE username = :login");
        $stmt->execute(['login' => $login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        //skrócona w stosunku bez mvc, aby kontroler zajął się sesją

        return null;
    }

    public static function getUsernameById(int $id): string {
        $stmt = Database::connect()->prepare("SELECT username FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['username'] : 'Nieznany użytkownik';
    }
}
