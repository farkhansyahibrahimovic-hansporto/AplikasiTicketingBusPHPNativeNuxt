<?php
/**
 * VALIDATION FUNCTIONS
 * PT ANGKUTAN ABC
 */

/**
 * Validate email format
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate required fields
 */
function validateRequired($fields, $data) {
    $errors = [];
    
    foreach ($fields as $field) {
        if (!isset($data[$field]) || trim($data[$field]) === '') {
            $errors[] = ucfirst($field) . " tidak boleh kosong";
        }
    }
    
    return $errors;
}

/**
 * Validate password strength
 */
function validatePassword($password) {
    $errors = [];
    
    if (strlen($password) < 6) {
        $errors[] = "Password minimal 6 karakter";
    }
    
    return $errors;
}

/**
 * Validate nama (min 3 karakter, hanya huruf dan spasi)
 */
function validateNama($nama) {
    $errors = [];
    
    if (strlen($nama) < 3) {
        $errors[] = "Nama minimal 3 karakter";
    }
    
    if (!preg_match("/^[a-zA-Z\s]+$/", $nama)) {
        $errors[] = "Nama hanya boleh berisi huruf dan spasi";
    }
    
    return $errors;
}

/**
 * Sanitize input
 */
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Validate and sanitize array of inputs
 */
function sanitizeInputs($inputs) {
    $sanitized = [];
    
    foreach ($inputs as $key => $value) {
        $sanitized[$key] = sanitizeInput($value);
    }
    
    return $sanitized;
}