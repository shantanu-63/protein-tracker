-- ProFit Protein Meal Planning Database Schema
-- MySQL Database

-- Create Database
CREATE DATABASE IF NOT EXISTS protein_meal_planning;
USE protein_meal_planning;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE
);

-- User Profile Table
CREATE TABLE IF NOT EXISTS user_profiles (
    profile_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    age INT,
    gender ENUM('male', 'female', 'other'),
    weight DECIMAL(5,2),
    height INT,
    fitness_goal ENUM('maintain', 'lose', 'gain', 'athlete'),
    activity_level DECIMAL(3,2),
    daily_protein_goal INT,
    daily_calorie_goal INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Meal Categories Table
CREATE TABLE IF NOT EXISTS meal_categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(50) NOT NULL,
    description TEXT
);

-- Meal Plans Table
CREATE TABLE IF NOT EXISTS meal_plans (
    meal_id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    meal_name VARCHAR(100) NOT NULL,
    description TEXT,
    protein_grams INT NOT NULL,
    calories INT NOT NULL,
    prep_time_minutes INT,
    ingredients TEXT,
    instructions TEXT,
    is_vegetarian BOOLEAN DEFAULT FALSE,
    is_vegan BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES meal_categories(category_id)
);

-- User Meal Logs Table
CREATE TABLE IF NOT EXISTS meal_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    meal_id INT NULL,
    custom_meal_name VARCHAR(100),
    protein_grams INT NOT NULL,
    calories INT,
    logged_date DATE NOT NULL,
    logged_time TIME NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (meal_id) REFERENCES meal_plans(meal_id) ON DELETE SET NULL,
    INDEX idx_user_date (user_id, logged_date)
);

-- Daily Summary Table
CREATE TABLE IF NOT EXISTS daily_summaries (
    summary_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    summary_date DATE NOT NULL,
    total_protein INT DEFAULT 0,
    total_calories INT DEFAULT 0,
    meals_count INT DEFAULT 0,
    goal_achieved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_date (user_id, summary_date),
    INDEX idx_user_date (user_id, summary_date)
);

-- User Favorites Table
CREATE TABLE IF NOT EXISTS user_favorites (
    favorite_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    meal_id INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (meal_id) REFERENCES meal_plans(meal_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_meal (user_id, meal_id)
);

-- Weekly Goals Table
CREATE TABLE IF NOT EXISTS weekly_goals (
    goal_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    week_start_date DATE NOT NULL,
    week_end_date DATE NOT NULL,
    target_protein_per_day INT NOT NULL,
    achieved_days INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_week (user_id, week_start_date)
);

-- Insert Default Meal Categories
INSERT INTO meal_categories (category_name, description) VALUES
('Breakfast', 'Morning meals to start your day'),
('Lunch', 'Midday meals for sustained energy'),
('Dinner', 'Evening meals for recovery'),
('Snack', 'Quick protein-rich snacks');

-- Insert Sample Meal Plans
INSERT INTO meal_plans (category_id, meal_name, description, protein_grams, calories, prep_time_minutes, ingredients, instructions, is_vegetarian, is_vegan) VALUES
-- Breakfast
(1, 'Protein Power Scramble', '4 whole eggs with turkey breast and vegetables', 42, 380, 15, '4 whole eggs, 100g turkey breast, Spinach & tomatoes, 1 slice whole wheat toast', 'Scramble eggs with turkey, add vegetables, serve with toast', FALSE, FALSE),
(1, 'Greek Yogurt Protein Bowl', 'Greek yogurt with protein powder and toppings', 38, 420, 5, '300g Greek yogurt, 1 scoop protein powder, Granola & berries, Honey & almonds', 'Mix yogurt with protein powder, top with granola, berries, honey and almonds', TRUE, FALSE),
(1, 'Protein Pancake Stack', 'High-protein pancakes with toppings', 35, 450, 20, 'Protein pancake mix, 2 eggs, Banana slices, Peanut butter', 'Make pancakes according to mix, top with banana and peanut butter', TRUE, FALSE),

-- Lunch
(2, 'Grilled Chicken Caesar', 'Classic Caesar salad with grilled chicken', 48, 520, 25, '250g chicken breast, Romaine lettuce, Parmesan cheese, Caesar dressing', 'Grill chicken, chop lettuce, add cheese and dressing', FALSE, FALSE),
(2, 'Tuna Protein Wrap', 'Tuna wrap with vegetables', 45, 480, 10, '200g tuna in water, Whole wheat wrap, Avocado & veggies, Greek yogurt sauce', 'Mix tuna, spread on wrap, add vegetables and sauce, roll up', FALSE, FALSE),
(2, 'Turkey & Quinoa Bowl', 'Ground turkey with quinoa and vegetables', 50, 560, 30, '200g ground turkey, 1 cup cooked quinoa, Black beans, Veggies & salsa', 'Cook turkey, prepare quinoa, combine with beans and vegetables', FALSE, FALSE),

-- Dinner
(3, 'Grilled Steak & Veggies', 'Sirloin steak with sweet potato and vegetables', 52, 620, 35, '200g sirloin steak, Sweet potato, Broccoli & asparagus, Olive oil', 'Grill steak to desired doneness, roast vegetables with olive oil', FALSE, FALSE),
(3, 'Baked Salmon & Rice', 'Baked salmon with brown rice and green beans', 46, 580, 30, '220g salmon fillet, Brown rice, Green beans, Lemon butter sauce', 'Bake salmon at 400°F for 15-20 minutes, serve with rice and beans', FALSE, FALSE),
(3, 'Chicken Pasta Primavera', 'Chicken breast with whole wheat pasta and vegetables', 44, 540, 25, '200g chicken breast, Whole wheat pasta, Mixed vegetables, Light cream sauce', 'Cook pasta, sauté chicken and vegetables, combine with sauce', FALSE, FALSE),

-- Snacks
(4, 'Protein Smoothie', 'High-protein smoothie with fruits', 32, 280, 5, '2 scoops whey protein, Banana, Almond milk, Spinach & berries', 'Blend all ingredients until smooth', TRUE, FALSE),
(4, 'Cottage Cheese Bowl', 'Cottage cheese with vegetables', 28, 240, 5, '250g cottage cheese, Cherry tomatoes, Cucumber slices, Herbs & pepper', 'Mix cottage cheese with vegetables, season with herbs', TRUE, FALSE),
(4, 'Protein Energy Balls', 'No-bake protein energy balls', 24, 320, 15, 'Protein powder, Oats & dates, Peanut butter, Dark chocolate chips', 'Mix all ingredients, roll into balls, refrigerate', TRUE, FALSE);

-- Create Views for Easy Querying

-- View: User Daily Progress
CREATE OR REPLACE VIEW user_daily_progress AS
SELECT 
    u.user_id,
    u.username,
    ds.summary_date,
    ds.total_protein,
    up.daily_protein_goal,
    ds.meals_count,
    ROUND((ds.total_protein / up.daily_protein_goal) * 100, 2) AS goal_percentage,
    ds.goal_achieved
FROM users u
JOIN user_profiles up ON u.user_id = up.user_id
JOIN daily_summaries ds ON u.user_id = ds.user_id;

-- View: Popular Meals
CREATE OR REPLACE VIEW popular_meals AS
SELECT 
    mp.meal_id,
    mp.meal_name,
    mc.category_name,
    mp.protein_grams,
    mp.calories,
    COUNT(ml.log_id) AS times_logged
FROM meal_plans mp
JOIN meal_categories mc ON mp.category_id = mc.category_id
LEFT JOIN meal_logs ml ON mp.meal_id = ml.meal_id
GROUP BY mp.meal_id
ORDER BY times_logged DESC;

-- View: User Weekly Performance
CREATE OR REPLACE VIEW user_weekly_performance AS
SELECT 
    u.user_id,
    u.username,
    WEEK(ds.summary_date) AS week_number,
    YEAR(ds.summary_date) AS year,
    COUNT(DISTINCT ds.summary_date) AS days_tracked,
    SUM(ds.total_protein) AS total_weekly_protein,
    AVG(ds.total_protein) AS avg_daily_protein,
    COUNT(CASE WHEN ds.goal_achieved = TRUE THEN 1 END) AS goals_achieved
FROM users u
JOIN daily_summaries ds ON u.user_id = ds.user_id
GROUP BY u.user_id, WEEK(ds.summary_date), YEAR(ds.summary_date);

-- Stored Procedures

-- Procedure: Log a meal and update daily summary
DELIMITER //
CREATE PROCEDURE log_meal(
    IN p_user_id INT,
    IN p_meal_id INT,
    IN p_custom_meal_name VARCHAR(100),
    IN p_protein_grams INT,
    IN p_calories INT,
    IN p_logged_date DATE,
    IN p_logged_time TIME
)
BEGIN
    -- Insert meal log
    INSERT INTO meal_logs (user_id, meal_id, custom_meal_name, protein_grams, calories, logged_date, logged_time)
    VALUES (p_user_id, p_meal_id, p_custom_meal_name, p_protein_grams, p_calories, p_logged_date, p_logged_time);
    
    -- Update or create daily summary
    INSERT INTO daily_summaries (user_id, summary_date, total_protein, total_calories, meals_count)
    VALUES (p_user_id, p_logged_date, p_protein_grams, p_calories, 1)
    ON DUPLICATE KEY UPDATE
        total_protein = total_protein + p_protein_grams,
        total_calories = total_calories + p_calories,
        meals_count = meals_count + 1;
    
    -- Check if goal is achieved
    UPDATE daily_summaries ds
    JOIN user_profiles up ON ds.user_id = up.user_id
    SET ds.goal_achieved = (ds.total_protein >= up.daily_protein_goal)
    WHERE ds.user_id = p_user_id AND ds.summary_date = p_logged_date;
END //
DELIMITER ;

-- Procedure: Get user statistics
DELIMITER //
CREATE PROCEDURE get_user_stats(IN p_user_id INT, IN p_days INT)
BEGIN
    SELECT 
        COUNT(DISTINCT summary_date) AS days_tracked,
        SUM(total_protein) AS total_protein,
        AVG(total_protein) AS avg_daily_protein,
        SUM(meals_count) AS total_meals,
        COUNT(CASE WHEN goal_achieved = TRUE THEN 1 END) AS goals_achieved,
        ROUND(COUNT(CASE WHEN goal_achieved = TRUE THEN 1 END) / COUNT(*) * 100, 2) AS success_rate
    FROM daily_summaries
    WHERE user_id = p_user_id 
        AND summary_date >= DATE_SUB(CURDATE(), INTERVAL p_days DAY);
END //
DELIMITER ;

-- Sample Admin User (password: admin123 - hashed with bcrypt)
INSERT INTO users (username, email, password_hash) VALUES
('admin', 'admin@profit.com', '$2y$10$abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTU');

-- Sample User Profile
INSERT INTO user_profiles (user_id, age, gender, weight, height, fitness_goal, activity_level, daily_protein_goal, daily_calorie_goal) VALUES
(1, 28, 'male', 75.5, 178, 'gain', 1.55, 150, 2500);

-- Indexes for Performance
CREATE INDEX idx_meal_category ON meal_plans(category_id);
CREATE INDEX idx_meal_logs_date ON meal_logs(logged_date);
CREATE INDEX idx_user_email ON users(email);
CREATE INDEX idx_daily_summary_date ON daily_summaries(summary_date);

-- End of Schema
