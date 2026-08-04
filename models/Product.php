<?php
// models/Product.php

require_once __DIR__ . '/../config/database.php';

class Product {
    private $db;
    
    public function __construct() {
        $this->db = db();
    }
    
    // Lấy tất cả sản phẩm
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM products ORDER BY id DESC");
        return $stmt->fetchAll();
    }
    
    // Lấy sản phẩm theo danh mục
    public function getByCategory($category) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE category = ?");
        $stmt->execute([$category]);
        return $stmt->fetchAll();
    }
    
    // Lấy 1 sản phẩm
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Lấy sản phẩm nổi bật (gợi ý)
    public function getFeatured($limit = 6) {
        $stmt = $this->db->prepare("SELECT * FROM products ORDER BY id DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}