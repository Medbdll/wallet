<?php

namespace Wallet\Model;
use Config\Database;
use Exception;
use Wallet\Model\Security;


class User {
    private $db;
    private int $id;
    private string $name;
    private string $email;
    private string $password;
    private string $created_at;
    
    public function __construct(?int $id = null, ?string $name = null, ?string $email = null, ?string $password = null, ?string $created_at = null) {
        $this->db = Database::getInstance();
        $this->id = $id ?? 0;
        $this->name = $name ?? '';
        $this->email = $email ?? '';
        $this->password = $password ?? '';
        $this->created_at = $created_at ?? '';
    }
    
    public function getId(): int {
        return $this->id;
    }
    public function getName(): string {
        return $this->name;
    }
    public function getEmail(): string {
        return $this->email;
    }
    public function getPassword(): string {
        return $this->password;
    }
    public function getCreatedAt(): string {
        return $this->created_at;
    }
    
    
    public function setName(string $name): void {
        if (!empty($name)) {
            $this->name = $name;
        }
    }
    public function setEmail(string $email): bool {
        if (Security::validateEmail($email)) {
            $this->email = $email;
            return true;
        }
        return false;
    }
    public function setPassword(string $password): void {
        if (!empty($password)) {
            $this->password = $password;
        }
    }
    
    
    
    public function create(string $nom, string $email, string $password): bool {
        if (empty($nom) || empty($email) || empty($password)) {
            return false;
        }
        
        if (!Security::validateEmail($email)) {
            return false;
        }
        
        if (!Security::validatePassword($password)) {
            return false;
        }
        
        if ($this->emailExists($email)) {
            return false;
        }
        
        $passwordHash = Security::hashPassword($password);
        
        $sql = "INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, now())";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$nom, $email, $passwordHash]);
            return true;
        } catch (Exception $e) {
            error_log("User creation error: " . $e->getMessage());
            return false;
        }
    }
    
     
    public function emailExists(string $email): bool {
        $sql = "SELECT id FROM users WHERE email = ? AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $result = $stmt->fetch();
        return $result !== false;
    }
    
     
    public function login(string $email, string $password) {
        $sql = "SELECT * FROM users WHERE email = ? AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && Security::verifyPassword($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            session_regenerate_id(true);
            
            return new User(
                $user['id'],
                $user['name'],
                $user['email'],
                $user['password_hash'],
                $user['created_at']
            );
        }
        
        return false;
    }
    
    public function logout() {
        session_unset();
        session_destroy();
        session_start();
        session_regenerate_id(true);
    }
    
     
    public function getById(int $id) {
        $sql = "SELECT id, name, email, created_at FROM users WHERE id = ? AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        
        if ($data) {
            return new User(
                $data['id'],
                $data['name'],
                $data['email'],
                '',
                $data['created_at']
            );
        }
        
        return null;
    }
    
    public function update(int $id, string $nom, string $email): bool {
        $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$nom, $email, $id]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function softDelete(int $id): bool {
        $sql = "UPDATE users SET deleted_at = NOW() WHERE id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
