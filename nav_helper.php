<?php
/**
 * Navigation Helper
 * ProFit Protein Meal Planning
 * Provides navigation HTML based on login status
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getNavigation($currentPage = '') {
    $isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    $username = $_SESSION['username'] ?? 'User';
    
    $nav = '<nav class="navbar">
        <div class="nav-container">
            <div class="logo">💪 ProFit</div>
            <ul class="nav-menu">';
    
    if ($isLoggedIn) {
        // Logged in navigation
        $nav .= '<li><a href="index.html"' . ($currentPage === 'home' ? ' class="active"' : '') . '>Home</a></li>
                <li><a href="calculator.php"' . ($currentPage === 'calculator' ? ' class="active"' : '') . '>Calculator</a></li>
                <li><a href="meal-plans.php"' . ($currentPage === 'meal-plans' ? ' class="active"' : '') . '>Meal Plans</a></li>
                <li><a href="tracker.php"' . ($currentPage === 'tracker' ? ' class="active"' : '') . '>Tracker</a></li>
                <li><a href="#" class="user-menu">👤 ' . htmlspecialchars($username) . '</a></li>
                <li><a href="logout.php" class="logout-btn">Logout</a></li>';
    } else {
        // Not logged in navigation
        $nav .= '<li><a href="index.html"' . ($currentPage === 'home' ? ' class="active"' : '') . '>Home</a></li>
                <li><a href="login.html"' . ($currentPage === 'login' ? ' class="active"' : '') . '>Login</a></li>
                <li><a href="register.html"' . ($currentPage === 'register' ? ' class="active"' : '') . '>Sign Up</a></li>';
    }
    
    $nav .= '</ul>
            <button class="mobile-toggle" onclick="toggleMobileMenu()">☰</button>
        </div>
    </nav>';
    
    return $nav;
}
?>
