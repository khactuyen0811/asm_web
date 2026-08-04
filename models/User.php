<?php
// models/User.php

require_once __DIR__ . '/../config/database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = db();
    }
    
    public function register($full_name, $email, $password, $phone = '', $address = '') {
        // Kiểm tra email đã tồn tại
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email already exists'];
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user
        $stmt = $this->db->prepare("
            INSERT INTO users (full_name, email, password, phone, address) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $result = $stmt->execute([$full_name, $email, $hashed_password, $phone, $address]);
        
        if ($result) {
            return ['success' => true, 'user_id' => $this->db->lastInsertId()];
        }
        return ['success' => false, 'message' => 'Registration failed'];
    }
    
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Lưu session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            return ['success' => true, 'user' => $user];
        }
        return ['success' => false, 'message' => 'Invalid email or password'];
    }
    
    public function logout() {
        session_destroy();
        return ['success' => true];
    }
    
    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT id, full_name, email, phone, address, dob, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function updateProfile($id, $full_name, $phone, $address, $dob = null) {
        $stmt = $this->db->prepare("
            UPDATE users 
            SET full_name = ?, phone = ?, address = ?, dob = ? 
            WHERE id = ?
        ");
        return $stmt->execute([$full_name, $phone, $address, $dob, $id]);
    }
    
    public function changePassword($id, $old_password, $new_password) {
        $stmt = $this->db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        
        if (!$user || !password_verify($old_password, $user['password'])) {
            return ['success' => false, 'message' => 'Current password is incorrect'];
        }
        
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        return ['success' => $stmt->execute([$hashed, $id])];
    }
}