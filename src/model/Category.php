<?php
namespace Wallet\Model;

use Config\Database;
use Exception;

class Category {
    private $db;
    private int $id;
    private string $name;
    private int $user_id;

    public function __construct($id = 0, $name = '', $user_id = 0) {
        $this->db = Database::getInstance();
        $this->id = $id;
        $this->name = $name;
        $this->user_id = $user_id;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getUserId(): int {
        return $this->user_id;
    }

    public function setName(string $name): void {
        $this->name = trim($name);
    }

    public function setUserId(int $user_id): void {
        $this->user_id = $user_id;
    }

    public function create(string $name, int $user_id): bool {
        if (empty($name) || $user_id <= 0) {
            return false;
        }

        $sql = "INSERT INTO categories (name, user_id, created_at) VALUES (?, ?, NOW())";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$name, $user_id]);
            return true;
        } catch (Exception $e) {
            error_log("Category creation error: " . $e->getMessage());
            return false;
        }
    }

    public function getAllByUser(int $user_id): array {
        $sql = "SELECT * FROM categories WHERE user_id = ? AND deleted_at IS NULL ORDER BY name";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id]);
            $categories = [];
            while ($row = $stmt->fetch()) {
                $categories[] = new Category($row['id'], $row['name'], $row['user_id']);
            }
            return $categories;
        } catch (Exception $e) {
            error_log("Category fetch error: " . $e->getMessage());
            return [];
        }
    }

    public function getById(int $id): ?Category {
        $sql = "SELECT * FROM categories WHERE id = ? AND deleted_at IS NULL";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if ($row) {
                return new Category($row['id'], $row['name'], $row['user_id']);
            }
            return null;
        } catch (Exception $e) {
            error_log("Category fetch error: " . $e->getMessage());
            return null;
        }
    }

    public function update(int $id, string $name): bool {
        if (empty($name)) {
            return false;
        }

        $sql = "UPDATE categories SET name = ? WHERE id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$name, $id]);
            return true;
        } catch (Exception $e) {
            error_log("Category update error: " . $e->getMessage());
            return false;
        }
    }

    public function createDefaultCategories(int $user_id): bool {
        $defaultCategories = [
            'Alimentation',
            'Transport', 
            'Logement',
            'Loisirs',
            'Autre'
        ];

        $sql = "INSERT INTO categories (name, user_id, created_at) VALUES (?, ?, NOW())";
        try {
            $stmt = $this->db->prepare($sql);
            foreach ($defaultCategories as $category) {
                $stmt->execute([$category, $user_id]);
            }
            return true;
        } catch (Exception $e) {
            error_log("Default categories creation error: " . $e->getMessage());
            return false;
        }
    }

    public function hasCategories(int $user_id): bool {
        $sql = "SELECT COUNT(*) as count FROM categories WHERE user_id = ? AND deleted_at IS NULL";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id]);
            $result = $stmt->fetch();
            return (int) $result['count'] > 0;
        } catch (Exception $e) {
            error_log("Category check error: " . $e->getMessage());
            return false;
        }
    }

    public function softDelete(int $id): bool {
        $sql = "UPDATE categories SET deleted_at = NOW() WHERE id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            return true;
        } catch (Exception $e) {
            error_log("Category delete error: " . $e->getMessage());
            return false;
        }
    }
}
