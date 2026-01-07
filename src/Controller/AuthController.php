<?php

namespace Wallet\Controller;

use Wallet\Model\User;
use Wallet\Model\Security;
use Wallet\Repository\AuthRepository;
use Exception;

class AuthController
{
    private AuthRepository $authRepository;
    private User $user;

    public function __construct()
    {
        $this->authRepository = new AuthRepository();
        $this->user = new User();
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Display login page
     */
    public function showLogin(): void
    {
        // If already logged in, redirect to dashboard
        if (Security::isLoggedIn()) {
            $this->redirect('/wallet/dashboard');
        }

        // Generate CSRF token
        $csrf_token = Security::generateCSRFToken();

        // Include login view
        require_once __DIR__ . '/../View/auth/login.php';
    }

    /**
     * Display registration page
     */
    public function showRegister(): void
    {
        // If already logged in, redirect to dashboard
        if (Security::isLoggedIn()) {
            $this->redirect('/wallet/dashboard');
        }

        // Generate CSRF token
        $csrf_token = Security::generateCSRFToken();

        // Include registration view
        require_once __DIR__ . '/../View/auth/sign_up.php';
    }

    /**
     * Process login
     */
    public function login(): void
    {
        // Verify CSRF token
        if (!$this->validateCSRF()) {
            $this->setError('login_error', 'Token de sécurité invalide.');
            $this->redirect('/wallet/login');
        }

        $email = Security::clean($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validate input
        if (empty($email) || empty($password)) {
            $this->setError('login_error', 'Veuillez remplir tous les champs.');
            $this->redirect('/wallet/login');
        }

        if (!Security::validateEmail($email)) {
            $this->setError('login_error', 'Adresse email invalide.');
            $this->redirect('/wallet/login');
        }

        try {
            // Attempt login
            $userData = $this->user->login($email, $password);

            if ($userData) {
                // Update last login
                $this->authRepository->updateLastLogin($userData['id']);
                
                // Redirect to dashboard
                $this->redirect('/wallet/dashboard');
            } else {
                $this->setError('login_error', 'Email ou mot de passe incorrect.');
                $this->redirect('/wallet/login');
            }
        } catch (Exception $e) {
            error_log('Erreur de connexion: ' . $e->getMessage());
            $this->setError('login_error', 'Une erreur est survenue. Veuillez réessayer.');
            $this->redirect('/wallet/login');
        }
    }

    /**
     * Process registration
     */
    public function register(): void
    {
        // Verify CSRF token
        if (!$this->validateCSRF()) {
            $this->setError('register_error', 'Token de sécurité invalide.');
            $this->redirect('/wallet/register');
        }

        $name = Security::clean($_POST['name'] ?? '');
        $email = Security::clean($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validate input
        if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
            $this->setError('register_error', 'Veuillez remplir tous les champs.');
            $this->redirect('/wallet/register');
        }

        if (!Security::validateEmail($email)) {
            $this->setError('register_error', 'Adresse email invalide.');
            $this->redirect('/wallet/register');
        }

        if (!Security::validatePassword($password)) {
            $this->setError('register_error', 'Le mot de passe doit contenir au moins 8 caractères.');
            $this->redirect('/wallet/register');
        }

        if ($password !== $confirmPassword) {
            $this->setError('register_error', 'Les mots de passe ne correspondent pas.');
            $this->redirect('/wallet/register');
        }

        // Check if email already exists
        if ($this->authRepository->emailExists($email)) {
            $this->setError('register_error', 'Cette adresse email est déjà utilisée.');
            $this->redirect('/wallet/register');
        }

        try {
            // Create user
            $passwordHash = Security::hashPassword($password);
            $result = $this->authRepository->createUser($name, $email, $passwordHash);

            if ($result) {
                $this->setSuccess('register_success', 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.');
                $this->redirect('/wallet/login');
            } else {
                $this->setError('register_error', 'Erreur lors de la création du compte.');
                $this->redirect('/wallet/register');
            }
        } catch (Exception $e) {
            error_log('Erreur d\'inscription: ' . $e->getMessage());
            $this->setError('register_error', 'Une erreur est survenue. Veuillez réessayer.');
            $this->redirect('/wallet/register');
        }
    }

    /**
     * Logout
     */
    public function logout(): void
    {
        $this->user->logout();
        $this->redirect('/wallet/login');
    }

    /**
     * Require authentication middleware
     */
    public function requireAuth(): void
    {
        if (!Security::isLoggedIn()) {
            $this->redirect('/wallet/login');
        }
    }

    /**
     * Helper: Validate CSRF token
     */
    private function validateCSRF(): bool
    {
        return isset($_POST['csrf_token']) && Security::verifyCSRFToken($_POST['csrf_token']);
    }

    /**
     * Helper: Set error message
     */
    private function setError(string $key, string $message): void
    {
        $_SESSION[$key] = $message;
    }

    /**
     * Helper: Set success message
     */
    private function setSuccess(string $key, string $message): void
    {
        $_SESSION[$key] = $message;
    }

    /**
     * Helper: Redirect
     */
    private function redirect(string $url): void
    {
        header("Location: $url");
        exit();
    }
}