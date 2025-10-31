<?php
/**
 * Database Configuration File
 * ProFit Protein Meal Planning
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Default XAMPP password is empty
define('DB_NAME', 'protein_meal_planning');
define('DB_CHARSET', 'utf8mb4');

// Create database connection
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Test connection
function testConnection() {
    try {
        $pdo = getDBConnection();
        return [
            'status' => 'success',
            'message' => 'Database connected successfully'
        ];
    } catch (Exception $e) {
        return [
            'status' => 'error',
            'message' => $e->getMessage()
        ];
    }
}

// Helper function to execute queries
function executeQuery($sql, $params = []) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Query error: " . $e->getMessage());
        return false;
    }
}

// Get all meal plans by category
function getMealsByCategory($category_id = null) {
    $pdo = getDBConnection();
    
    if ($category_id) {
        $sql = "SELECT mp.*, mc.category_name 
                FROM meal_plans mp 
                JOIN meal_categories mc ON mp.category_id = mc.category_id 
                WHERE mp.category_id = ?
                ORDER BY mp.meal_name";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$category_id]);
    } else {
        $sql = "SELECT mp.*, mc.category_name 
                FROM meal_plans mp 
                JOIN meal_categories mc ON mp.category_id = mc.category_id 
                ORDER BY mc.category_id, mp.meal_name";
        $stmt = $pdo->query($sql);
    }
    
    return $stmt->fetchAll();
}

// Add meal log
function addMealLog($user_id, $meal_name, $protein_grams, $calories = null) {
    $pdo = getDBConnection();
    
    $sql = "INSERT INTO meal_logs 
            (user_id, custom_meal_name, protein_grams, calories, logged_date, logged_time) 
            VALUES (?, ?, ?, ?, CURDATE(), CURTIME())";
    
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([$user_id, $meal_name, $protein_grams, $calories]);
    
    if ($result) {
        // Update daily summary
        updateDailySummary($user_id, date('Y-m-d'));
        return $pdo->lastInsertId();
    }
    
    return false;
}

// Update daily summary
function updateDailySummary($user_id, $date) {
    $pdo = getDBConnection();
    
    // Calculate totals for the day
    $sql = "SELECT 
            SUM(protein_grams) as total_protein,
            SUM(calories) as total_calories,
            COUNT(*) as meals_count
            FROM meal_logs
            WHERE user_id = ? AND logged_date = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $date]);
    $totals = $stmt->fetch();
    
    // Get user's goal
    $sql = "SELECT daily_protein_goal FROM user_profiles WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $profile = $stmt->fetch();
    
    $goal_achieved = ($totals['total_protein'] >= $profile['daily_protein_goal']) ? 1 : 0;
    
    // Insert or update daily summary
    $sql = "INSERT INTO daily_summaries 
            (user_id, summary_date, total_protein, total_calories, meals_count, goal_achieved)
            VALUES (?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            total_protein = VALUES(total_protein),
            total_calories = VALUES(total_calories),
            meals_count = VALUES(meals_count),
            goal_achieved = VALUES(goal_achieved)";
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $user_id, 
        $date, 
        $totals['total_protein'], 
        $totals['total_calories'], 
        $totals['meals_count'],
        $goal_achieved
    ]);
}

// Get user's daily progress
function getDailyProgress($user_id, $date = null) {
    $pdo = getDBConnection();
    $date = $date ?: date('Y-m-d');
    
    $sql = "SELECT 
            ds.*,
            up.daily_protein_goal,
            up.daily_calorie_goal,
            ROUND((ds.total_protein / up.daily_protein_goal) * 100, 2) as percentage
            FROM daily_summaries ds
            JOIN user_profiles up ON ds.user_id = up.user_id
            WHERE ds.user_id = ? AND ds.summary_date = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $date]);
    return $stmt->fetch();
}

// Get user's meal logs for today
function getTodayMeals($user_id) {
    $pdo = getDBConnection();
    
    $sql = "SELECT * FROM meal_logs 
            WHERE user_id = ? AND logged_date = CURDATE()
            ORDER BY logged_time DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Get weekly overview
function getWeeklyOverview($user_id, $weeks = 1) {
    $pdo = getDBConnection();
    
    $sql = "SELECT 
            summary_date,
            total_protein,
            goal_achieved,
            DAYNAME(summary_date) as day_name
            FROM daily_summaries
            WHERE user_id = ? 
            AND summary_date >= DATE_SUB(CURDATE(), INTERVAL ? WEEK)
            ORDER BY summary_date";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $weeks]);
    return $stmt->fetchAll();
}

?>
