// Mobile menu toggle
function toggleMobileMenu() {
    const navMenu = document.querySelector('.nav-menu');
    if (navMenu.style.display === 'flex') {
        navMenu.style.display = 'none';
    } else {
        navMenu.style.display = 'flex';
        navMenu.style.flexDirection = 'column';
        navMenu.style.position = 'absolute';
        navMenu.style.top = '100%';
        navMenu.style.left = '0';
        navMenu.style.right = '0';
        navMenu.style.background = 'white';
        navMenu.style.padding = '1rem';
        navMenu.style.boxShadow = '0 4px 6px rgba(0,0,0,0.1)';
    }
}

// Advanced Calculator
function calculateAdvanced() {
    const age = parseInt(document.getElementById('age').value);
    const gender = document.getElementById('gender').value;
    const weight = parseFloat(document.getElementById('weight').value);
    const height = parseInt(document.getElementById('height').value);
    const goal = document.getElementById('goal').value;
    const activity = parseFloat(document.getElementById('activity').value);
    const resultsDiv = document.getElementById('results');

    if (!age || !weight || !height) {
        resultsDiv.innerHTML = '<p class="results-placeholder" style="color: #ef4444;">⚠️ Please fill in all fields</p>';
        return;
    }

    // Calculate BMR using Mifflin-St Jeor Equation
    let bmr;
    if (gender === 'male') {
        bmr = (10 * weight) + (6.25 * height) - (5 * age) + 5;
    } else {
        bmr = (10 * weight) + (6.25 * height) - (5 * age) - 161;
    }

    // Calculate TDEE
    const tdee = Math.round(bmr * activity);

    // Calculate protein based on goal
    let proteinPerKg;
    let calorieAdjustment = 1;
    let goalDescription;

    switch(goal) {
        case 'lose':
            proteinPerKg = 2.0;
            calorieAdjustment = 0.85;
            goalDescription = 'Fat Loss';
            break;
        case 'gain':
            proteinPerKg = 1.8;
            calorieAdjustment = 1.15;
            goalDescription = 'Muscle Gain';
            break;
        case 'athlete':
            proteinPerKg = 2.2;
            calorieAdjustment = 1.05;
            goalDescription = 'Athletic Performance';
            break;
        default:
            proteinPerKg = 1.6;
            calorieAdjustment = 1;
            goalDescription = 'Maintenance';
    }

    const proteinGrams = Math.round(weight * proteinPerKg);
    const adjustedCalories = Math.round(tdee * calorieAdjustment);
    const proteinCalories = proteinGrams * 4;
    const perMeal = Math.round(proteinGrams / 4);
    const bmi = (weight / ((height / 100) ** 2)).toFixed(1);

    // Store goal for tracker
    localStorage.setItem('proteinGoal', proteinGrams);

    resultsDiv.innerHTML = `
        <div style="margin-bottom: 2rem;">
            <div style="background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%); color: white; padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem;">
                <h3 style="margin-bottom: 0.5rem;">Daily Protein Goal</h3>
                <div style="font-size: 3rem; font-weight: bold;">${proteinGrams}g</div>
                <div style="opacity: 0.9;">For ${goalDescription}</div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 1rem;">
                <div style="background: #f3f4f6; padding: 1rem; border-radius: 8px;">
                    <div style="color: #6b7280; font-size: 0.9rem;">Daily Calories</div>
                    <div style="font-size: 1.5rem; font-weight: bold; color: #0ea5e9;">${adjustedCalories}</div>
                </div>
                <div style="background: #f3f4f6; padding: 1rem; border-radius: 8px;">
                    <div style="color: #6b7280; font-size: 0.9rem;">Per Meal (4x)</div>
                    <div style="font-size: 1.5rem; font-weight: bold; color: #0ea5e9;">${perMeal}g</div>
                </div>
                <div style="background: #f3f4f6; padding: 1rem; border-radius: 8px;">
                    <div style="color: #6b7280; font-size: 0.9rem;">BMI</div>
                    <div style="font-size: 1.5rem; font-weight: bold; color: #0ea5e9;">${bmi}</div>
                </div>
                <div style="background: #f3f4f6; padding: 1rem; border-radius: 8px;">
                    <div style="color: #6b7280; font-size: 0.9rem;">Protein/kg</div>
                    <div style="font-size: 1.5rem; font-weight: bold; color: #0ea5e9;">${proteinPerKg}g</div>
                </div>
            </div>

            <div style="background: #fef3c7; padding: 1rem; border-radius: 8px; border-left: 4px solid #f59e0b;">
                <strong>💡 Pro Tips:</strong>
                <ul style="margin-top: 0.5rem; padding-left: 1.5rem;">
                    <li>Spread protein intake evenly across meals</li>
                    <li>Consume protein within 2 hours post-workout</li>
                    <li>Include both animal and plant protein sources</li>
                    <li>Stay hydrated - aim for 3L+ water daily</li>
                </ul>
            </div>

            <a href="tracker.php" style="display: block; margin-top: 1rem; padding: 1rem; background: #10b981; color: white; text-align: center; text-decoration: none; border-radius: 8px; font-weight: 600;">
                Start Tracking Now →
            </a>
        </div>
    `;
}

// Meal Filter
function filterMeals(category) {
    const meals = document.querySelectorAll('.meal-card');
    const buttons = document.querySelectorAll('.filter-btn');

    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');

    meals.forEach(meal => {
        if (category === 'all' || meal.dataset.category === category) {
            meal.style.display = 'block';
        } else {
            meal.style.display = 'none';
        }
    });
}

// Add to Tracker
function addToTracker(mealName, protein) {
    localStorage.setItem('pendingMeal', JSON.stringify({ name: mealName, protein: protein }));
    window.location.href = 'tracker.php';
}

// Tracker Functions
let dailyGoal = parseInt(localStorage.getItem('proteinGoal')) || 150;
let currentProtein = parseInt(localStorage.getItem('currentProtein')) || 0;
let meals = JSON.parse(localStorage.getItem('meals')) || [];

function setDailyGoal() {
    const goalInput = document.getElementById('dailyGoal');
    const goal = parseInt(goalInput.value);

    if (goal && goal >= 50 && goal <= 500) {
        dailyGoal = goal;
        localStorage.setItem('proteinGoal', dailyGoal);
        updateTracker();
        alert('✅ Daily goal set to ' + goal + 'g');
    } else {
        alert('⚠️ Please enter a valid goal between 50-500g');
    }
}

function logMeal() {
    const nameInput = document.getElementById('mealName');
    const proteinInput = document.getElementById('mealProtein');
    const name = nameInput.value.trim();
    const protein = parseInt(proteinInput.value);

    if (!name || !protein || protein <= 0) {
        alert('⚠️ Please enter meal name and protein amount');
        return;
    }

    const meal = {
        id: Date.now(),
        name: name,
        protein: protein,
        time: new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
    };

    meals.push(meal);
    currentProtein += protein;
    
    saveMeals();
    updateTracker();

    nameInput.value = '';
    proteinInput.value = '';
}

function quickAdd(name, protein) {
    const meal = {
        id: Date.now(),
        name: name,
        protein: protein,
        time: new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
    };

    meals.push(meal);
    currentProtein += protein;
    
    saveMeals();
    updateTracker();
}

function removeMeal(id) {
    const meal = meals.find(m => m.id === id);
    if (meal) {
        currentProtein -= meal.protein;
        meals = meals.filter(m => m.id !== id);
        saveMeals();
        updateTracker();
    }
}

function clearToday() {
    if (confirm('Are you sure you want to clear all meals today?')) {
        meals = [];
        currentProtein = 0;
        saveMeals();
        updateTracker();
    }
}

function saveMeals() {
    localStorage.setItem('meals', JSON.stringify(meals));
    localStorage.setItem('currentProtein', currentProtein);
}

function updateTracker() {
    document.getElementById('currentProtein').textContent = currentProtein;
    document.getElementById('goalProtein').textContent = dailyGoal;
    document.getElementById('remainingProtein').textContent = Math.max(0, dailyGoal - currentProtein) + 'g';
    
    const percentage = Math.min(100, Math.round((currentProtein / dailyGoal) * 100));
    document.getElementById('percentageComplete').textContent = percentage + '%';
    document.getElementById('mealsLogged').textContent = meals.length;

    // Update circular progress
    const progressCircle = document.getElementById('progressCircle');
    const circumference = 314;
    const offset = circumference - (circumference * percentage / 100);
    progressCircle.style.strokeDashoffset = offset;

    // Update meals list
    const mealsList = document.getElementById('mealsList');
    if (meals.length === 0) {
        mealsList.innerHTML = '<p class="empty-state">No meals logged yet. Start tracking your protein!</p>';
    } else {
        mealsList.innerHTML = meals.map(meal => `
            <div class="meal-item">
                <div class="meal-item-info">
                    <div class="meal-item-name">${meal.name}</div>
                    <div class="meal-item-protein">${meal.protein}g protein • ${meal.time}</div>
                </div>
                <button onclick="removeMeal(${meal.id})" class="btn-remove">Remove</button>
            </div>
        `).join('');
    }

    // Update today's bar in week chart
    const todayBar = document.querySelector('.chart-bar.active');
    if (todayBar) {
        const heightPercent = Math.min(100, (currentProtein / dailyGoal) * 100);
        todayBar.style.height = heightPercent + '%';
    }
}

// Initialize tracker on page load
if (window.location.pathname.includes('tracker.php')) {
    document.addEventListener('DOMContentLoaded', function() {
        // Check for pending meal from meal-plans page
        const pendingMeal = localStorage.getItem('pendingMeal');
        if (pendingMeal) {
            const meal = JSON.parse(pendingMeal);
            meals.push({
                id: Date.now(),
                name: meal.name,
                protein: meal.protein,
                time: new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
            });
            currentProtein += meal.protein;
            saveMeals();
            localStorage.removeItem('pendingMeal');
        }

        // Set goal input value
        document.getElementById('dailyGoal').value = dailyGoal;
        
        // Load and display tracker data
        updateTracker();
    });
}

// Reset tracker at midnight
function checkMidnightReset() {
    const lastReset = localStorage.getItem('lastReset');
    const today = new Date().toDateString();
    
    if (lastReset !== today) {
        // Save yesterday's data for weekly chart
        const weekData = JSON.parse(localStorage.getItem('weekData')) || [];
        weekData.push({
            date: lastReset,
            protein: currentProtein,
            meals: meals.length
        });
        if (weekData.length > 7) weekData.shift();
        localStorage.setItem('weekData', JSON.stringify(weekData));
        
        // Reset today's data
        meals = [];
        currentProtein = 0;
        saveMeals();
        localStorage.setItem('lastReset', today);
        
        if (window.location.pathname.includes('tracker.php')) {
            updateTracker();
        }
    }
}

// Check for midnight reset on page load
checkMidnightReset();
