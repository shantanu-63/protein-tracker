<?php
require_once 'auth_check.php';
require_once 'nav_helper.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal Tracker - ProFit</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php echo getNavigation('tracker'); ?>

    <div class="page-header">
        <div class="container">
            <h1>📊 Daily Protein Tracker</h1>
            <p>Track your meals and monitor your protein intake</p>
        </div>
    </div>

    <section class="tracker-section">
        <div class="container">
            <div class="tracker-layout">
                <div class="tracker-main">
                    <div class="goal-setter">
                        <h2>Set Your Daily Goal</h2>
                        <div class="goal-input-group">
                            <input type="number" id="dailyGoal" placeholder="150" min="50" max="500">
                            <span class="unit">grams</span>
                            <button onclick="setDailyGoal()" class="btn-set-goal">Set Goal</button>
                        </div>
                    </div>

                    <div class="progress-card">
                        <h2>Today's Progress</h2>
                        <div class="progress-visual">
                            <div class="circular-progress">
                                <svg viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="50" class="progress-bg"></circle>
                                    <circle cx="60" cy="60" r="50" class="progress-bar" id="progressCircle"></circle>
                                </svg>
                                <div class="progress-text">
                                    <span id="currentProtein">0</span>g
                                    <small>of <span id="goalProtein">150</span>g</small>
                                </div>
                            </div>
                        </div>
                        <div class="progress-stats">
                            <div class="stat-box">
                                <span class="stat-label">Remaining</span>
                                <span class="stat-value" id="remainingProtein">150g</span>
                            </div>
                            <div class="stat-box">
                                <span class="stat-label">Percentage</span>
                                <span class="stat-value" id="percentageComplete">0%</span>
                            </div>
                            <div class="stat-box">
                                <span class="stat-label">Meals Logged</span>
                                <span class="stat-value" id="mealsLogged">0</span>
                            </div>
                        </div>
                    </div>

                    <div class="add-meal-card">
                        <h2>Log a Meal</h2>
                        <div class="meal-form">
                            <input type="text" id="mealName" placeholder="Meal name" class="form-input">
                            <input type="number" id="mealProtein" placeholder="Protein (g)" min="1" class="form-input">
                            <button onclick="logMeal()" class="btn-log-meal">Add Meal</button>
                        </div>
                    </div>

                    <div class="meals-history">
                        <h2>Today's Meals</h2>
                        <div id="mealsList" class="meals-list">
                            <p class="empty-state">No meals logged yet. Start tracking your protein!</p>
                        </div>
                        <button onclick="clearToday()" class="btn-clear">Clear Today</button>
                    </div>
                </div>

                <div class="tracker-sidebar">
                    <div class="quick-add-section">
                        <h3>Quick Add</h3>
                        <div class="quick-add-buttons">
                            <button onclick="quickAdd('Protein Shake', 30)" class="quick-btn">Protein Shake<span>30g</span></button>
                            <button onclick="quickAdd('Chicken Breast', 25)" class="quick-btn">Chicken Breast<span>25g</span></button>
                            <button onclick="quickAdd('Greek Yogurt', 15)" class="quick-btn">Greek Yogurt<span>15g</span></button>
                            <button onclick="quickAdd('Eggs (3)', 18)" class="quick-btn">Eggs (3)<span>18g</span></button>
                            <button onclick="quickAdd('Salmon', 22)" class="quick-btn">Salmon<span>22g</span></button>
                            <button onclick="quickAdd('Protein Bar', 20)" class="quick-btn">Protein Bar<span>20g</span></button>
                        </div>
                    </div>

                    <div class="weekly-overview">
                        <h3>7-Day Overview</h3>
                        <div class="week-chart" id="weekChart">
                            <div class="chart-bar" style="height: 75%"><span>Mon</span></div>
                            <div class="chart-bar" style="height: 85%"><span>Tue</span></div>
                            <div class="chart-bar" style="height: 60%"><span>Wed</span></div>
                            <div class="chart-bar" style="height: 90%"><span>Thu</span></div>
                            <div class="chart-bar" style="height: 100%"><span>Fri</span></div>
                            <div class="chart-bar" style="height: 70%"><span>Sat</span></div>
                            <div class="chart-bar active" style="height: 0%"><span>Today</span></div>
                        </div>
                    </div>

                    <div class="tips-card">
                        <h3>💡 Pro Tips</h3>
                        <ul>
                            <li>Spread protein intake evenly throughout the day</li>
                            <li>Aim for 25-40g per meal for optimal absorption</li>
                            <li>Track consistently for best results</li>
                            <li>Don't forget post-workout protein!</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <h3>💪 ProFit</h3>
                    <p>Your trusted protein meal planning partner</p>
                </div>
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="calculator.php">Calculator</a></li>
                        <li><a href="meal-plans.php">Meal Plans</a></li>
                        <li><a href="tracker.php">Tracker</a></li>
                    </ul>
                </div>
                <div class="footer-info">
                    <h4>Resources</h4>
                    <p>Evidence-based nutrition information</p>
                    <p>Free meal planning tools</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 ProFit. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="app.js"></script>
</body>
</html>
