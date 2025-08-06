<?php 

namespace App\Controller;

use App\Model\User;
use Core\View;

class AuthController {
    public function login() {
        if($_POST) {
            $login = $_POST['login'];
            $password = $_POST['password'];

            $user = User::authenticate($login, $password);

            if ($user) {
                $_SESSION['userId'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header("Location: index.php");
                exit;
            } else {
                $error = "Nieprawidłowy login lub hasło.";
            }
        }

        View::render('Auth/Login', ['error' => $error ?? null]);
    }

    public function logout(): void {
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
}

?>