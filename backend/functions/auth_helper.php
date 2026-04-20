<?php
/**
 * AUTHENTICATION HELPER FUNCTIONS
 * PT ANGKUTAN ABC
 */

/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Check if email already exists
 */
function emailExists($pdo, $email, $excludeId = null) {
    $sql = "SELECT id FROM users WHERE email = :email";
    
    if ($excludeId) {
        $sql .= " AND id != :id";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email);
    
    if ($excludeId) {
        $stmt->bindParam(':id', $excludeId);
    }
    
    $stmt->execute();
    return $stmt->fetch() !== false;
}

/**
 * Get user by email
 */
function getUserByEmail($pdo, $email) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    return $stmt->fetch();
}

/**
 * Get user by ID
 */
function getUserById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
}

/**
 * Create new user
 */
function createUser($pdo, $data) {
    $sql = "INSERT INTO users (nama, email, password, role) 
            VALUES (:nama, :email, :password, :role) 
            RETURNING id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nama', $data['nama']);
    $stmt->bindParam(':email', $data['email']);
    $stmt->bindParam(':password', $data['password']);
    $stmt->bindParam(':role', $data['role']);
    
    $stmt->execute();
    $result = $stmt->fetch();
    
    return $result['id'];
}

/**
 * Validate role
 */
function isValidRole($role) {
    return in_array($role, [ROLE_ADMIN, ROLE_PELANGGAN]);
}