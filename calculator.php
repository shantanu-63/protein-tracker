<?php
require_once 'auth_check.php';
require_once 'nav_helper.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protein Calculator - ProFit</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php echo getNavigation('calculator'); ?>

    <div class="page-header">
        <div class="container">
            <h1>🎯 Protein Calculator</h1>
            <p>Calculate your personalized daily protein requirements</p>
        </div>
    </div>

    <section class="calculator-section">
        <div class="container">
            <div class="calculator-container">
                <div class="calculator-form">
                    <h2>Your Details</h2>
                    
                    <div class="form-group">
                        <label for="age">Age (years)</label>
                        <input type="number" id="age" placeholder="25" min="15" max="100">
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="weight">Weight (kg)</label>
                        <input type="number" id="weight" placeholder="70" min="30" max="200" step="0.1">
                    </div>

                    <div class="form-group">
                        <label for="height">Height (cm)</label>
                        <input type="number" id="height" placeholder="175" min="120" max="250">
                    </div>

                    <div class="form-group">
                        <label for="goal">Fitness Goal</label>
                        <select id="goal">
                            <option value="maintain">Maintain Weight</option>
                            <option value="lose">Lose Weight/Cut</option>
                            <option value="gain">Build Muscle/Bulk</option>
                            <option value="athlete">Athletic Performance</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="activity">Activity Level</label>
                        <select id="activity">
                            <option value="1.2">Sedentary (desk job, minimal exercise)</option>
                            <option value="1.375">Light (exercise 1-2 days/week)</option>
                            <option value="1.55">Moderate (exercise 3-5 days/week)</option>
                            <option value="1.725">Active (exercise 6-7 days/week)</option>
                            <option value="1.9">Very Active (athlete, 2x daily training)</option>
                        </select>
                    </div>

                    <button onclick="calculateAdvanced()" class="btn-calculate">Calculate My Needs</button>
                    <button onclick="saveProfile()" class="btn-save" style="display:none; margin-top: 10px;">Save to My Profile</button>
                </div>

                <div class="calculator-results" id="results">
                    <h2>Your Results</h2>
                    <p class="results-placeholder">Enter your details and click calculate to see your personalized nutrition plan</p>
                </div>
            </div>

            <div class="protein-guide">
                <h2>Protein Intake Guide</h2>
                <div class="guide-grid">
                    <div class="guide-card">
                        <h3>💪 Muscle Building</h3>
                        <p class="guide-amount">1.6-2.2g per kg</p>
                        <p>Optimal for gaining lean muscle mass and strength</p>
                    </div>
                    <div class="guide-card">
                        <h3>⚖️ Weight Maintenance</h3>
                        <p class="guide-amount">1.2-1.6g per kg</p>
                        <p>Perfect for maintaining current muscle and weight</p>
                    </div>
                    <div class="guide-card">
                        <h3>🔥 Fat Loss</h3>
                        <p class="guide-amount">1.8-2.4g per kg</p>
                        <p>Higher protein helps preserve muscle while cutting</p>
                    </div>
                    <div class="guide-card">
                        <h3>🏃 Endurance Athletes</h3>
                        <p class="guide-amount">1.4-1.8g per kg</p>
                        <p>Support recovery and performance in cardio activities</p>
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
