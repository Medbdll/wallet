<?php
namespace Wallet\Controller;

use Wallet\Model\Security;
use Wallet\Model\User;

class AuthController {

    public function register() {
        $csrf_token = Security::generateCSRFToken();
        
        if ($_SERVER['REQUEST_METHOD']  === 'POST') {
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['register_error'] = 'Token de sécurité invalide';
                header('Location: index.php?action=register');
                exit;
            }
            
            $name = Security::clean($_POST['name']);
            $email = Security::clean($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'] ?? '';
    
            if ($password !== $confirm_password) {
                $_SESSION['register_error'] = 'Les mots de passe ne correspondent pas';
                header('Location: index.php?action=register');
                exit;
            }

            $newUser = new User();
            // var_dump($newUser);
            if ($newUser->create($name, $email, $password)) {
                $_SESSION['register_success'] = 'Compte créé avec succès! Vous pouvez maintenant vous connecter.';
                header('Location: index.php?action=login');
                exit;
            } 
            else {
                $_SESSION['register_error'] = 'Erreur lors de l\'inscription';
                header('Location: index.php?action=register');
                exit;
            }
        }
        require __DIR__ . '/../view/auth/sign_up.php';
    }

    public function login() {
        $csrf_token = Security::generateCSRFToken();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['login_error'] = 'Token de sécurité invalide';
                header('Location: index.php?action=login');
                exit;
            }
            
            $email = Security::clean($_POST['email']);
            $password = $_POST['password'];

            $newUser = new User();
            $user = $newUser->login($email, $password);

            if ($user) {
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['user_name'] = $user->getName();
                header('Location: index.php?action=dashboard');
                exit;
            } else {
                $_SESSION['login_error'] = 'Email ou mot de passe incorrect';
                header('Location: index.php?action=login');
                exit;
            }
        }
        require __DIR__ . '/../view/auth/login.php';
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
}