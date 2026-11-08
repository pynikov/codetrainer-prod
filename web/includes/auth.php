<?php
require_once 'config.php';

/**
 * Register a new user
 * 
 * @param string $username Username
 * @param string $email Email address
 * @param string $password Password
 * @return array Result with status and message
 */
function registerUser($username, $email, $password) {
    if (defined('CT_DEMO') && CT_DEMO) return ['status'=>false,'message'=>'Регистрация отключена в демонстрации.'];
    $pdo = getDbConnection();
    
    // Check if username already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        return ['status' => false, 'message' => 'Username already exists'];
    }
    
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['status' => false, 'message' => 'Email already exists'];
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
    $result = $stmt->execute([$username, $email, $hashedPassword]);
    
    if ($result) {
        return ['status' => true, 'message' => 'Registration successful'];
    } else {
        return ['status' => false, 'message' => 'Registration failed'];
    }
}

/**
 * Login a user
 * 
 * @param string $username Username or email
 * @param string $password Password
 * @return array Result with status and message
 */
function loginUser($username, $password) {
    $pdo = getDbConnection();
    
    // Check if input is email or username
    $field = filter_var($username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
    
    // Get user
    $stmt = $pdo->prepare("SELECT id, username, email, password, role FROM users WHERE $field = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if (!$user || !password_verify($password, $user['password'])) {
        return ['status' => false, 'message' => 'Invalid credentials'];
    }
    
    if (!defined('CT_DEMO') || !CT_DEMO) {
    // Update last login time
    $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $stmt->execute([$user['id']]);
    
    }
    session_regenerate_id(true);
    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    
    return ['status' => true, 'message' => 'Login successful'];
}

/**
 * Logout the current user
 */
function logoutUser() {
    // Unset all session variables
    $_SESSION = [];
    
    // Destroy the session
    session_destroy();
    
    // Delete the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
}

/**
 * Get user information
 * 
 * @param int $userId User ID
 * @return array|false User data or false if not found
 */
function getUserInfo($userId) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("SELECT id, username, email, role, created_at, last_login FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

/**
 * Update user password
 * 
 * @param int $userId User ID
 * @param string $currentPassword Current password
 * @param string $newPassword New password
 * @return array Result with status and message
 */
function updatePassword($userId, $currentPassword, $newPassword) {
    if (defined('CT_DEMO') && CT_DEMO) return ['status'=>false,'message'=>'Изменения запрещены в демонстрации.'];
    $pdo = getDbConnection();
    
    // Get current password
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    if (!$user || !password_verify($currentPassword, $user['password'])) {
        return ['status' => false, 'message' => 'Current password is incorrect'];
    }
    
    // Hash new password
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    // Update password
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $result = $stmt->execute([$hashedPassword, $userId]);
    
    if ($result) {
        return ['status' => true, 'message' => 'Password updated successfully'];
    } else {
        return ['status' => false, 'message' => 'Password update failed'];
    }
}

/**
 * Get all users (admin function)
 * 
 * @return array List of users
 */
function getAllUsers() {
    if (!isAdmin()) {
        return [];
    }
    
    $pdo = getDbConnection();
    $stmt = $pdo->query("SELECT id, username, email, role, created_at, last_login FROM users ORDER BY id");
    return $stmt->fetchAll();
}

/**
 * Update user role (admin function)
 * 
 * @param int $userId User ID
 * @param string $role New role ('user' or 'admin')
 * @return bool Success status
 */
function updateUserRole($userId, $role) {
    if ((defined('CT_DEMO') && CT_DEMO) || !isAdmin() || $userId == $_SESSION['user_id']) {
        return false;
    }
    
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
    return $stmt->execute([$role, $userId]);
}

/**
 * Delete user (admin function)
 * 
 * @param int $userId User ID
 * @return bool Success status
 */
function deleteUser($userId) {
    if ((defined('CT_DEMO') && CT_DEMO) || !isAdmin() || $userId == $_SESSION['user_id']) {
        return false;
    }
    
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    return $stmt->execute([$userId]);
}
?>