<?php
/**
 * User Registration Handler
 * ProFit Protein Meal Planning
 */

require_once 'db_config.php';

// Start session
session_start();

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize input
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validate input
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        header('Location: register.html?error=empty');
        exit();
    }
    
    // Validate username format
    if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
        header('Location: register.html?error=invalid');
        exit();
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: register.html?error=invalid');
        exit();
    }
    
    // Check if passwords match
    if ($password !== $confirm_password) {
        header('Location: register.html?error=password');
        exit();
    }
    
    // Check password length
    if (strlen($password) < 6) {
        header('Location: register.html?error=invalid');
        exit();
    }
    
    try {
        $pdo = getDBConnection();
        
        // Check if username already exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            header('Location: register.html?error=username');
            exit();
        }
        
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            header('Location: register.html?error=email');
            exit();
        }
        
        // Hash password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user
        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password_hash, created_at, is_active) 
            VALUES (?, ?, ?, NOW(), 1)
        ");
        
        if ($stmt->execute([$username, $email, $password_hash])) {
            $user_id = $pdo->lastInsertId();
            
            // Create default user profile
            $stmt = $pdo->prepare("
                INSERT INTO user_profiles (user_id, daily_protein_goal, daily_calorie_goal) 
                VALUES (?, 100, 2000)
            ");
            $stmt->execute([$user_id]);
            
            // Redirect to login page with success message
            header('Location: login.html?success=registered');
            exit();
        } else {
            header('Location: register.html?error=database');
            exit();
        }
        
    } catch (PDOException $e) {
        error_log("Registration error: " . $e->getMessage());
        header('Location: register.html?error=database');
        exit();
    }
    
} else {
    // If not POST request, redirect to registration page
    header('Location: register.html');
    exit();
}
?>
