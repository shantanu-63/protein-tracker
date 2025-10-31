<?php
/**
 * User Login Handler
 * ProFit Protein Meal Planning
 */

require_once 'db_config.php';

// Start session
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: calculator.php');
    exit();
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize input
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validate input
    if (empty($username) || empty($password)) {
        header('Location: login.html?error=empty');
        exit();
    }
    
    try {
        $pdo = getDBConnection();
        
        // Get user by username
        $stmt = $pdo->prepare("
            SELECT user_id, username, email, password_hash, is_active 
            FROM users 
            WHERE username = ?
        ");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        // Verify user exists and password is correct
        if ($user && password_verify($password, $user['password_hash'])) {
            // Check if account is active
            if (!$user['is_active']) {
                header('Location: login.html?error=inactive');
                exit();
            }
            
            // Update last login time
            $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
            $stmt->execute([$user['user_id']]);
            
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['logged_in'] = true;
            
            // Redirect to calculator page
            header('Location: calculator.php');
            exit();
        } else {
            // Invalid credentials
            header('Location: login.html?error=invalid');
            exit();
        }
        
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        header('Location: login.html?error=database');
        exit();
    }
    
} else {
    // If not POST request, redirect to login page
    header('Location: login.html');
    exit();
}
?>
