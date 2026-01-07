<?php

namespace Wallet\Model;

use Config\Database;
use Wallet\Repository\AuthRepository;
use PDO;
use Exception;

class User
{
    private PDO $db;
    private ?int $id = null;
    private string $nom = '';
    private string $email = '';
    private string $password = '';
    private ?string $createdAt = null;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ============================================
    // GETTERS
    // ============================================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    // ============================================
    // SETTERS (with validation)
    // ============================================

    public function setNom(string $nom): bool
    {
        if (!empty($nom)) {
            $this->nom = $nom;
            return true;
        }
        return false;
    }

    public function setEmail(string $email): bool
    {
        if (Security::validateEmail($email)) {
            $this->email = $email;
            return true;
        }
        return false;
    }

    public function setPassword(string $password): bool
    {
        if (Security::validatePassword($password)) {
            $this->password = Security::hashPassword($password);
            return true;
        }
        return false;
    }

    // ============================================
    // PRIVATE METHODS
    // ============================================

    private function hydrate(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->nom = $data['name'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->password = $data['password'] ?? '';
        $this->createdAt = $data['created_at'] ?? null;
    }

    // ============================================
    // PUBLIC METHODS (CRUD)
    // ============================================

    /**
     * Create a new user
     */
    public function create(string $nom, string $email, string $password): bool
    {
        // Validation
        if (empty($nom) || empty($email) || empty($password)) {
            return false;
        }

        if (!Security::validateEmail($email)) {
            return false;
        }

        if (!Security::validatePassword($password)) {
            return false;
        }

        // Check if email exists
        if ($this->emailExists($email)) {
            return false;
        }

        // Hash password
        $passwordHash = Security::hashPassword($password);

        // Use repository to create user
        $authRepo = new AuthRepository();
        return $authRepo->createUser($nom, $email, $passwordHash);
    }

    /**
     * Check if email exists
     */
    public function emailExists(string $email): bool
    {
        $sql = "SELECT id FROM users WHERE email = ? AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Login user
     */
    public function login(string $email, string $password): array|false
    {
        $sql = "SELECT * FROM users WHERE email = ? AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && Security::verifyPassword($password, $user['password'])) {
            // Hydrate object properties
            $this->hydrate($user);

            // Initialize session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            // Regenerate session ID for security
            session_regenerate_id(true);

            return $user;
        }

        return false;
    }

    /**
     * Logout user
     */
    public function logout(): void
    {
        session_unset();
        session_destroy();
        session_start();
        session_regenerate_id(true);
    }

    /**
     * Get user by ID
     */
    public function getById(int $id): array|false
    {
        $sql = "SELECT id, name, email, created_at FROM users WHERE id = ? AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            $this->hydrate($data);
            return $data;
        }

        return false;
    }

    /**
     * Update user
     */
    public function update(int $id, string $nom, string $email): bool
    {
        $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$nom, $email, $id]);
        } catch (Exception $e) {
            error_log('Error updating user: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Soft delete user
     */
    public function softDelete(int $id): bool
    {
        $sql = "UPDATE users SET deleted_at = NOW() WHERE id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$id]);
        } catch (Exception $e) {
            error_log('Error deleting user: ' . $e->getMessage());
            return false;
        }
    }
}