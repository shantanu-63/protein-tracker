<?php
require_once 'auth_check.php';
require_once 'nav_helper.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal Plans - ProFit</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php echo getNavigation('meal-plans'); ?>

    <div class="page-header">
        <div class="container">
            <h1>🍽️ High-Protein Meal Plans</h1>
            <p>Delicious, nutritious meals designed for your fitness goals</p>
        </div>
    </div>

    <section class="meal-plans-section">
        <div class="container">
            <div class="filter-bar">
                <button class="filter-btn active" onclick="filterMeals('all')">All Meals</button>
                <button class="filter-btn" onclick="filterMeals('breakfast')">Breakfast</button>
                <button class="filter-btn" onclick="filterMeals('lunch')">Lunch</button>
                <button class="filter-btn" onclick="filterMeals('dinner')">Dinner</button>
                <button class="filter-btn" onclick="filterMeals('snack')">Snacks</button>
            </div>

            <div class="meals-grid" id="mealsGrid">
                <!-- Breakfast -->
                <div class="meal-card" data-category="breakfast">
                    <div class="meal-image">🍳</div>
                    <div class="meal-badge">Breakfast</div>
                    <h3>Protein Power Scramble</h3>
                    <div class="meal-stats">
                        <span class="stat-item"><strong>42g</strong> protein</span>
                        <span class="stat-item"><strong>380</strong> cal</span>
                        <span class="stat-item"><strong>15min</strong></span>
                    </div>
                    <ul class="ingredients-list">
                        <li>4 whole eggs</li>
                        <li>100g turkey breast</li>
                        <li>Spinach & tomatoes</li>
                        <li>1 slice whole wheat toast</li>
                    </ul>
                    <button onclick="addToTracker('Protein Power Scramble', 42)" class="btn-add">Add to Tracker</button>
                </div>

                <div class="meal-card" data-category="breakfast">
                    <div class="meal-image">🥞</div>
                    <div class="meal-badge">Breakfast</div>
                    <h3>Greek Yogurt Protein Bowl</h3>
                    <div class="meal-stats">
                        <span class="stat-item"><strong>38g</strong> protein</span>
                        <span class="stat-item"><strong>420</strong> cal</span>
                        <span class="stat-item"><strong>5min</strong></span>
                    </div>
                    <ul class="ingredients-list">
                        <li>300g Greek yogurt</li>
                        <li>1 scoop protein powder</li>
                        <li>Granola & berries</li>
                        <li>Honey & almonds</li>
                    </ul>
                    <button onclick="addToTracker('Greek Yogurt Protein Bowl', 38)" class="btn-add">Add to Tracker</button>
                </div>

                <div class="meal-card" data-category="breakfast">
                    <div class="meal-image">🥐</div>
                    <div class="meal-badge">Breakfast</div>
                    <h3>Protein Pancake Stack</h3>
                    <div class="meal-stats">
                        <span class="stat-item"><strong>35g</strong> protein</span>
                        <span class="stat-item"><strong>450</strong> cal</span>
                        <span class="stat-item"><strong>20min</strong></span>
                    </div>
                    <ul class="ingredients-list">
                        <li>Protein pancake mix</li>
                        <li>2 eggs</li>
                        <li>Banana slices</li>
                        <li>Peanut butter</li>
                    </ul>
                    <button onclick="addToTracker('Protein Pancake Stack', 35)" class="btn-add">Add to Tracker</button>
                </div>

                <!-- Lunch -->
                <div class="meal-card" data-category="lunch">
                    <div class="meal-image">🥗</div>
                    <div class="meal-badge">Lunch</div>
                    <h3>Grilled Chicken Caesar</h3>
                    <div class="meal-stats">
                        <span class="stat-item"><strong>48g</strong> protein</span>
                        <span class="stat-item"><strong>520</strong> cal</span>
                        <span class="stat-item"><strong>25min</strong></span>
                    </div>
                    <ul class="ingredients-list">
                        <li>250g chicken breast</li>
                        <li>Romaine lettuce</li>
                        <li>Parmesan cheese</li>
                        <li>Caesar dressing</li>
                    </ul>
                    <button onclick="addToTracker('Grilled Chicken Caesar', 48)" class="btn-add">Add to Tracker</button>
                </div>

                <div class="meal-card" data-category="lunch">
                    <div class="meal-image">🌯</div>
                    <div class="meal-badge">Lunch</div>
                    <h3>Tuna Protein Wrap</h3>
                    <div class="meal-stats">
                        <span class="stat-item"><strong>45g</strong> protein</span>
                        <span class="stat-item"><strong>480</strong> cal</span>
                        <span class="stat-item"><strong>10min</strong></span>
                    </div>
                    <ul class="ingredients-list">
                        <li>200g tuna in water</li>
                        <li>Whole wheat wrap</li>
                        <li>Avocado & veggies</li>
                        <li>Greek yogurt sauce</li>
                    </ul>
                    <button onclick="addToTracker('Tuna Protein Wrap', 45)" class="btn-add">Add to Tracker</button>
                </div>

                <div class="meal-card" data-category="lunch">
                    <div class="meal-image">🍜</div>
                    <div class="meal-badge">Lunch</div>
                    <h3>Turkey & Quinoa Bowl</h3>
                    <div class="meal-stats">
                        <span class="stat-item"><strong>50g</strong> protein</span>
                        <span class="stat-item"><strong>560</strong> cal</span>
                        <span class="stat-item"><strong>30min</strong></span>
                    </div>
                    <ul class="ingredients-list">
                        <li>200g ground turkey</li>
                        <li>1 cup cooked quinoa</li>
                        <li>Black beans</li>
                        <li>Veggies & salsa</li>
                    </ul>
                    <button onclick="addToTracker('Turkey & Quinoa Bowl', 50)" class="btn-add">Add to Tracker</button>
                </div>

                <!-- Dinner -->
                <div class="meal-card" data-category="dinner">
                    <div class="meal-image">🥩</div>
                    <div class="meal-badge">Dinner</div>
                    <h3>Grilled Steak & Veggies</h3>
                    <div class="meal-stats">
                        <span class="stat-item"><strong>52g</strong> protein</span>
                        <span class="stat-item"><strong>620</strong> cal</span>
                        <span class="stat-item"><strong>35min</strong></span>
                    </div>
                    <ul class="ingredients-list">
                        <li>200g sirloin steak</li>
                        <li>Sweet potato</li>
                        <li>Broccoli & asparagus</li>
                        <li>Olive oil</li>
                    </ul>
                    <button onclick="addToTracker('Grilled Steak & Veggies', 52)" class="btn-add">Add to Tracker</button>
                </div>

                <div class="meal-card" data-category="dinner">
                    <div class="meal-image">🐟</div>
                    <div class="meal-badge">Dinner</div>
                    <h3>Baked Salmon & Rice</h3>
                    <div class="meal-stats">
                        <span class="stat-item"><strong>46g</strong> protein</span>
                        <span class="stat-item"><strong>580</strong> cal</span>
                        <span class="stat-item"><strong>30min</strong></span>
                    </div>
                    <ul class="ingredients-list">
                        <li>220g salmon fillet</li>
                        <li>Brown rice</li>
                        <li>Green beans</li>
                        <li>Lemon butter sauce</li>
                    </ul>
                    <button onclick="addToTracker('Baked Salmon & Rice', 46)" class="btn-add">Add to Tracker</button>
                </div>

                <div class="meal-card" data-category="dinner">
                    <div class="meal-image">🍝</div>
                    <div class="meal-badge">Dinner</div>
                    <h3>Chicken Pasta Primavera</h3>
                    <div class="meal-stats">
                        <span class="stat-item"><strong>44g</strong> protein</span>
                        <span class="stat-item"><strong>540</strong> cal</span>
                        <span class="stat-item"><strong>25min</strong></span>
                    </div>
                    <ul class="ingredients-list">
                        <li>200g chicken breast</li>
                        <li>Whole wheat pasta</li>
                        <li>Mixed vegetables</li>
                        <li>Light cream sauce</li>
                    </ul>
                    <button onclick="addToTracker('Chicken Pasta Primavera', 44)" class="btn-add">Add to Tracker</button>
                </div>

                <!-- Snacks -->
                <div class="meal-card" data-category="snack">
                    <div class="meal-image">🥤</div>
                    <div class="meal-badge">Snack</div>
                    <h3>Protein Smoothie</h3>
                    <div class="meal-stats">
                        <span class="stat-item"><strong>32g</strong> protein</span>
                        <span class="stat-item"><strong>280</strong> cal</span>
                        <span class="stat-item"><strong>5min</strong></span>
                    </div>
                    <ul class="ingredients-list">
                        <li>2 scoops whey protein</li>
                        <li>Banana</li>
                        <li>Almond milk</li>
                        <li>Spinach & berries</li>
                    </ul>
                    <button onclick="addToTracker('Protein Smoothie', 32)" class="btn-add">Add to Tracker</button>
                </div>

                <div class="meal-card" data-category="snack">
                    <div class="meal-image">🧀</div>
                    <div class="meal-badge">Snack</div>
                    <h3>Cottage Cheese Bowl</h3>
                    <div class="meal-stats">
                        <span class="stat-item"><strong>28g</strong> protein</span>
                        <span class="stat-item"><strong>240</strong> cal</span>
                        <span class="stat-item"><strong>5min</strong></span>
                    </div>
                    <ul class="ingredients-list">
                        <li>250g cottage cheese</li>
                        <li>Cherry tomatoes</li>
                        <li>Cucumber slices</li>
                        <li>Herbs & pepper</li>
                    </ul>
                    <button onclick="addToTracker('Cottage Cheese Bowl', 28)" class="btn-add">Add to Tracker</button>
                </div>

                <div class="meal-card" data-category="snack">
                    <div class="meal-image">🥜</div>
                    <div class="meal-badge">Snack</div>
                    <h3>Protein Energy Balls</h3>
                    <div class="meal-stats">
                        <span class="stat-item"><strong>24g</strong> protein</span>
                        <span class="stat-item"><strong>320</strong> cal</span>
                        <span class="stat-item"><strong>15min</strong></span>
                    </div>
                    <ul class="ingredients-list">
                        <li>Protein powder</li>
                        <li>Oats & dates</li>
                        <li>Peanut butter</li>
                        <li>Dark chocolate chips</li>
                    </ul>
                    <button onclick="addToTracker('Protein Energy Balls', 24)" class="btn-add">Add to Tracker</button>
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
