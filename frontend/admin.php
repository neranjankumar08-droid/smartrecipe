<?php
session_start();
// Generate a fresh one-time token on each page load
$_SESSION['add_dish_token'] = bin2hex(random_bytes(16));
include "../backend/db.php";

// Enforce admin-only access by verifying current session user against DB
// Prefer checking the database rather than trusting a session flag set elsewhere.
if (empty($_SESSION['user']) && empty($_SESSION['user_id'])) {
    header("Location: ../frontend/index.php?tab=admin&error=not_authorized");
    exit;
}

$checkUser = '';
if (!empty($_SESSION['user_id'])) {
    $checkUser = (int)$_SESSION['user_id'];
} else {
    $checkUser = mysqli_real_escape_string($conn, $_SESSION['user']);
}

$isAdmin = false;
if (!empty($checkUser)) {
    // Check whether the users table has an is_admin column to avoid SQL errors
    $colChk = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'is_admin'");
    if ($colChk && mysqli_num_rows($colChk) > 0) {
        if (is_int($checkUser) || ctype_digit((string)$checkUser)) {
            $q = mysqli_query($conn, "SELECT COALESCE(is_admin,0) AS is_admin FROM users WHERE id='" . (int)$checkUser . "' LIMIT 1");
        } else {
            $q = mysqli_query($conn, "SELECT COALESCE(is_admin,0) AS is_admin FROM users WHERE email='" . mysqli_real_escape_string($conn, $checkUser) . "' LIMIT 1");
        }
        if ($q && mysqli_num_rows($q) > 0) {
            $row = mysqli_fetch_assoc($q);
            $isAdmin = !empty($row['is_admin']);
        }
    } else {
        // If the column doesn't exist, fall back to any session flag set during admin login
        if (!empty($_SESSION['is_admin'])) $isAdmin = true;
    }
}

if (!$isAdmin) {
    header("Location: ../frontend/index.php?tab=admin&error=not_authorized");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Add New Dish</title>
    <style>
        :root {
            --bg-1: #ffeaa7;
            --bg-2: #fab1a0;
            --bg-3: #fd79a8;
            --bg-4: #e17055;
            --text-1: #2d3436;
            --text-2: #636e72;
            --accent-1: #e17055;
            --accent-2: #fdcb6e;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--bg-1) 0%, var(--bg-2) 100%);
            min-height: 100vh;
            padding: 20px;
            color: var(--text-1);
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: var(--bg-4);
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            color: var(--text-2);
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-1);
            font-weight: 600;
            font-size: 14px;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"],
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus,
        input[type="file"]:focus,
        select:focus {
            outline: none;
            border-color: var(--bg-4);
            box-shadow: 0 0 0 3px rgba(225, 112, 85, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }
.header {
            background: linear-gradient(135deg, var(--accent-1) 0%, var(--accent-2) 100%);
            color: white;
            padding: 34px 26px;
            text-align: center;
            border-radius: 18px;
            margin-bottom: 28px;
            box-shadow: 0 18px 40px rgba(225,112,85,0.12);
            position: relative;
            overflow: hidden;
            z-index:1;
            animation: headerSlideIn 0.8s ease-out;
        }

        @keyframes headerSlideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header::before{
            content:'';
            position:absolute;
            width:220px;height:220px;
            right:-60px;top:-60px;
            background:radial-gradient(circle at 30% 30%, rgba(255,255,255,0.18), transparent 40%);
            transform: rotate(20deg);
            opacity:0.6;
        }

        .site-title {
            margin: 0;
            font-size: 44px;
            font-weight: 800;
            color: #fff;
            text-shadow: 0 6px 18px rgba(0,0,0,0.28);
            letter-spacing: 0.6px;
            z-index:2;
        }

        /* User menu / logout in header */
        .user-menu {
            position: absolute;
            top: 12px;
            right: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 3;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid rgba(255,255,255,0.15);
            background: rgba(255,255,255,0.06);
        }

        .user-avatar svg { display:block; width:100%; height:100%; }

        .user-menu .dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 48px;
            background: #fff;
            color: #333;
            border-radius: 10px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            min-width: 140px;
            overflow: hidden;
        }

        .user-menu.open .dropdown { display: block; }

        .logout-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: var(--accent-1);
            text-decoration: none;
            font-weight: 600;
        }

        .logout-link svg { opacity: 0.9; }

        /* Ensure the site title inside the header is always white */
        .header .site-title { color: #fff !important; }

        .box-header {
            background: linear-gradient(135deg, var(--accent-1) 0%, var(--accent-2) 100%);
            color: white;
            padding: 18px 16px;
            text-align: center;
            border-radius: 12px;
            margin-bottom: 24px;
            box-shadow: 0 12px 30px rgba(225,112,85,0.08);
        }

        .box-header h1 {
            color: #fff !important;
            font-size: 24px;
            margin: 6px 0;
        }

        .box-header p {
            color: rgba(255,255,255,0.9);
            font-size: 13px;
            margin: 0;
        }

        h1{
            text-align: center;
            color: var(--accent-1);
            font-size: 30px;
            font-weight: 700;
            margin: 18px 0 26px;
            position: relative;
            letter-spacing: 0.5px;
           
        }

        h1::after {
            content: '';
            display: block;
            width: 90px;
            height: 5px;
            background: linear-gradient(90deg,var(--accent-1),var(--accent-2));
            margin: 10px auto 0;
            border-radius: 4px;
            box-shadow: 0 4px 12px rgba(225,112,85,0.12);
        }
.right-actions {
      margin-top: 10px;
    }
    .right-actions a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: 500;
      transition: color 0.3s ease, transform 0.2s ease;
      position: relative;
    }
    .right-actions a::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 2px;
      background: rgba(255,255,255,0.8);
      transition: width 0.3s ease;
    }
    .right-actions a:hover::after {
      width: 100%;
    }
    .right-actions a:hover {
      color: #e1e5e9;
    }
    
        .section-title {
            background: linear-gradient(135deg, var(--bg-4) 0%, var(--bg-2) 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 25px;
            margin-bottom: 15px;
            font-size: 16px;
            font-weight: 600;
        }

        .ingredient-group,
        .step-group {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid var(--bg-4);
        }

        .remove-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin-top: 10px;
            transition: background 0.3s;
        }

        .remove-btn:hover {
            background: #c82333;
        }

        .add-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
            transition: background 0.3s;
        }

        .add-btn:hover {
            background: #218838;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            justify-content: center;
        }

        .submit-btn,
        .reset-btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            flex: 1;
        }

        .submit-btn {
            background: linear-gradient(135deg, var(--bg-4) 0%, #fd79a8 100%);
            color: white;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(225, 112, 85, 0.4);
        }

        .reset-btn {
            background: #e0e0e0;
            color: var(--text-1);
        }

        .reset-btn:hover {
            background: #d0d0d0;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-label {
            display: block;
            padding: 12px;
            background: #f0f0f0;
            border: 2px dashed #ccc;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-input-label:hover {
            background: #e8e8e8;
            border-color: var(--bg-4);
        }

        .file-input-wrapper input[type="file"] {
            display: none;
        }

        .image-preview {
            margin-top: 10px;
            text-align: center;
        }

        .image-preview img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .dish-type-group {
            display: flex;
            gap: 20px;
            margin-top: 8px;
        }

        .dish-type-group label {
            display: flex;
            align-items: center;
            margin: 0;
            font-weight: 400;
        }

        .dish-type-group input[type="radio"] {
            width: auto;
            margin-right: 8px;
            cursor: pointer;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            .header h1 {
                font-size: 22px;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="header">
            <h1 class="site-title">Smart Recipe Explore</h1>

    <div class="right-actions">
      <a href="home.php">Home</a>
    <a href="history.php">Historys</a>
    <a href="favourite.php">Favourite</a>
        <a href="index.php" class="login-btn">Login</a>
       <a href="contact.php" class="contact-link">Contact Us</a>
       
             <a href="comment.php">Comments</a>
             <a href="#" id="userRequestsBtn">User Requests</a>
       <a href="review.php">review&rating</a>
    </div>

    <!-- User menu (avatar + logout) -->
    <div class="user-menu" id="userMenu">
        <div class="user-avatar" id="userAvatar" title="Account">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="g1" x1="0" x2="1" y1="0" y2="1">
                        <stop offset="0" stop-color="#fdcb6e"/>
                        <stop offset="1" stop-color="#e17055"/>
                    </linearGradient>
                </defs>
                <rect width="24" height="24" rx="12" fill="url(#g1)"/>
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zM4 20c0-2.67 4.03-4 8-4s8 1.33 8 4v0H4z" fill="#fff" opacity="0.95"/>
            </svg>
        </div>

        <div class="dropdown" id="userDropdown" aria-hidden="true">
            <a class="logout-link" href="logout.php">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 17l5-5-5-5v3H9v4h7v3z" fill="currentColor"/></svg>
                <span>Logout</span>
            </a>
        </div>
    </div>
    </div>

    <div class="container">
        <div class="box-header">
            <h1>🍳 Add New Dish</h1>
            <p>Create a new recipe for users to enjoy</p>
        </div>

        <div id="formMessage"></div>

        <form id="addDishForm" action="javascript:void(0)" data-action="../backend/add_dish.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="form_token" value="<?php echo htmlspecialchars($_SESSION['add_dish_token']); ?>">
            <input type="hidden" id="from_request_id" name="from_request_id" value="">
            <input type="hidden" id="request_image" name="request_image" value="">
            <!-- Basic Information -->
            <div class="form-group">
                <label for="dish_name">Dish Name *</label>
                <input type="text" id="dish_name" name="dish_name" required placeholder="e.g., Butter Chicken">
            </div>

            <div class="form-group">
                <label>Dish Type *</label>
                <div class="dish-type-group">
                    <label>
                        <input type="radio" name="dish_type" value="veg" required> Vegetarian
                    </label>
                    <label>
                        <input type="radio" name="dish_type" value="nonveg"> Non-Vegetarian
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Brief description of the dish..."></textarea>
            </div>

            <div class="form-group">
                <label for="origin">Origin *</label>
                <input type="text" id="origin" name="origin" required placeholder="e.g., India, Italy, Thailand...">
            </div>

            <div class="form-group">
                <label for="about">About (Dish Name) *</label>
                <textarea id="about" name="about" required placeholder="More details about this dish..."></textarea>
            </div>

            <!-- Image Upload -->
            <div class="form-group">
                <label for="dish_image">Dish Image *</label>
                <div class="file-input-wrapper">
                    <label for="dish_image" class="file-input-label">
                        📷 Click to upload image or drag and drop
                    </label>
                    <input type="file" id="dish_image" name="dish_image" accept="image/*" required>
                </div>
                <div id="imagePreview" class="image-preview"></div>
            </div>

            <!-- Servings -->
            <div class="form-group">
                <label for="servings">Servings (number of persons) *</label>
                <input type="number" id="servings" name="servings" required placeholder="e.g., 4" min="1">
            </div>

           

            <!-- Ingredients Section -->
            <div class="section-title">📝 Add Ingredients</div>

            <div id="ingredientsContainer">
                <div class="ingredient-group">
                    <div class="form-group">
                        <label>Ingredient Name *</label>
                        <input type="text" name="ingredient_name[]" required placeholder="e.g., Chicken">
                    </div>
                    <div class="form-group">
                        <label>Quantity *</label>
                        <input type="text" name="ingredient_quantity[]" required placeholder="e.g., 500g">
                    </div>
                    <button type="button" class="remove-btn" onclick="removeIngredient(this)">Remove</button>
                </div>
            </div>

            <button type="button" class="add-btn" onclick="addIngredient()">+ Add Ingredient</button>

            <!-- Cooking Steps Section -->
            <div class="section-title">👨‍🍳 Cooking Steps</div>

            <div id="stepsContainer">
                <div class="step-group">
                    <div class="form-group">
                        <label>Step <span class="step-number">1</span> *</label>
                        <textarea name="step_description[]" required placeholder="Describe this cooking step..."></textarea>
                    </div>
                    <button type="button" class="remove-btn" onclick="removeStep(this)">Remove</button>
                </div>
            </div>

            <button type="button" class="add-btn" onclick="addStep()">+ Add Step</button>

            <!-- Buttons -->
            <div class="button-group">
                <button type="button" id="addDishBtn" class="submit-btn">✨ Add Dish</button>
                <button type="reset" class="reset-btn">Clear</button>
            </div>
        </form>
    </div>

    <!-- Confirmation removed: submissions happen immediately via AJAX -->

    <script>
        // Toggle user dropdown
        (function(){
            const avatar = document.getElementById('userAvatar');
            const menu = document.getElementById('userMenu');
            const dropdown = document.getElementById('userDropdown');

            if (avatar && menu) {
                avatar.addEventListener('click', function(e){
                    e.stopPropagation();
                    menu.classList.toggle('open');
                    const isOpen = menu.classList.contains('open');
                    dropdown.setAttribute('aria-hidden', !isOpen);
                });

                // Close when clicking outside
                document.addEventListener('click', function(){
                    if (menu.classList.contains('open')) {
                        menu.classList.remove('open');
                        dropdown.setAttribute('aria-hidden', 'true');
                    }
                });
            }
        })();
        // Image preview
        document.getElementById('dish_image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('imagePreview');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = '';
            }
        });

        // Add ingredient
        function addIngredient() {
            const container = document.getElementById('ingredientsContainer');
            const newIngredient = document.createElement('div');
            newIngredient.className = 'ingredient-group';
            newIngredient.innerHTML = `
                <div class="form-group">
                    <label>Ingredient Name *</label>
                    <input type="text" name="ingredient_name[]" required placeholder="e.g., Chicken">
                </div>
                <div class="form-group">
                    <label>Quantity *</label>
                    <input type="text" name="ingredient_quantity[]" required placeholder="e.g., 500g">
                </div>
                <button type="button" class="remove-btn" onclick="removeIngredient(this)">Remove</button>
            `;
            container.appendChild(newIngredient);
            updateIngredientsList();
        }

        // Remove ingredient (safe DOM traversal)
        function removeIngredient(btn) {
            const container = document.getElementById('ingredientsContainer');
            const group = btn.closest('.ingredient-group');
            if (!group) return;
            if (container.children.length > 1) {
                group.remove();
                updateIngredientsList();
            } else {
                alert('You must have at least one ingredient!');
            }
        }

        // Update ingredients list display
        function updateIngredientsList() {
            const ingredientGroups = document.querySelectorAll('.ingredient-group');
            const tbody = document.getElementById('ingredientsTableBody');
            const noMsg = document.getElementById('noIngredientsMsg');
            
            tbody.innerHTML = '';
            
            ingredientGroups.forEach((group, index) => {
                const nameInput = group.querySelector('input[name="ingredient_name[]"]');
                const qtyInput = group.querySelector('input[name="ingredient_quantity[]"]');
                
                if (nameInput && qtyInput && nameInput.value.trim() && qtyInput.value.trim()) {
                    const row = document.createElement('tr');
                    row.style.borderBottom = '1px solid #e0e0e0';
                    row.innerHTML = `
                        <td style="padding: 10px; border: 1px solid #e0e0e0;">${nameInput.value}</td>
                        <td style="padding: 10px; border: 1px solid #e0e0e0;">${qtyInput.value}</td>
                    `;
                    tbody.appendChild(row);
                }
            });
            
            // Show "no ingredients" message if empty
            if (tbody.children.length === 0) {
                const row = document.createElement('tr');
                row.id = 'noIngredientsMsg';
                row.style.textAlign = 'center';
                row.innerHTML = '<td colspan="2" style="padding: 15px; color: #636e72;">No ingredients added yet</td>';
                tbody.appendChild(row);
            }
        }

        // Add event listeners to ingredient inputs to update the list dynamically
        document.addEventListener('input', function(e) {
            if (e.target.name === 'ingredient_name[]' || e.target.name === 'ingredient_quantity[]') {
                updateIngredientsList();
            }
        });

        // Add step
        function addStep() {
            const container = document.getElementById('stepsContainer');
            const stepCount = container.children.length + 1;
            const newStep = document.createElement('div');
            newStep.className = 'step-group';
            newStep.innerHTML = `
                <div class="form-group">
                    <label>Step <span class="step-number">${stepCount}</span> *</label>
                    <textarea name="step_description[]" required placeholder="Describe this cooking step..."></textarea>
                </div>
                <button type="button" class="remove-btn" onclick="removeStep(this)">Remove</button>
            `;
            container.appendChild(newStep);
            updateStepNumbers();
        }

        // Remove step
        function removeStep(btn) {
            const container = document.getElementById('stepsContainer');
            const group = btn.closest('.step-group');
            if (!group) return;
            if (container.children.length > 1) {
                group.remove();
                updateStepNumbers();
            } else {
                alert('You must have at least one step!');
            }
        }

        // Update step numbers
        function updateStepNumbers() {
            const steps = document.querySelectorAll('.step-group');
            steps.forEach((step, index) => {
                const el = step.querySelector('.step-number');
                if (el) el.textContent = index + 1;
            });
        }

        // Initialize ingredients list on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateIngredientsList();
        });

        // Drag and drop for file input
        const fileInput = document.getElementById('dish_image');
        const fileLabel = document.querySelector('.file-input-label');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileLabel.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            fileLabel.addEventListener(eventName, () => {
                fileLabel.style.borderColor = '#e17055';
                fileLabel.style.background = '#fff5f5';
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            fileLabel.addEventListener(eventName, () => {
                fileLabel.style.borderColor = '#ccc';
                fileLabel.style.background = '#f0f0f0';
            });
        });

        fileLabel.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            fileInput.dispatchEvent(new Event('change'));
        });

        // AJAX submit triggered from the Add Dish button; shows a popup and prevents native navigation
        (function() {
            const form = document.querySelector('form');
            const messageEl = document.getElementById('formMessage');
            const submitBtn = document.getElementById('addDishBtn');

            function showMessage(type, text) {
                messageEl.className = type === 'success' ? 'success-message' : 'error-message';
                messageEl.textContent = text;
            }

            // Ensure the real action URL is only in data-action; remove any native action to avoid accidental navigation
            const backendUrl = form.dataset.action || form.getAttribute('data-action') || '';
            try { form.removeAttribute('action'); } catch(e) {}
            form.setAttribute('data-action', backendUrl);

            // Prevent Enter key from triggering a native submit
            document.addEventListener('keydown', function(ev) {
                if (ev.key === 'Enter') {
                    const target = ev.target;
                    if (target && (target.tagName === 'INPUT' || target.tagName === 'TEXTAREA')) {
                        // If focus is inside the form, prevent Enter from submitting
                        if (form.contains(target)) {
                            ev.preventDefault();
                            return false;
                        }
                    }
                }
            }, true);

            async function doSubmit() {
                console.log('doSubmit: starting');
                messageEl.textContent = '';
                messageEl.className = '';

                const fd = new FormData(form);

                submitBtn.disabled = true;
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'Adding...';

                try {
                    // Use manual redirect handling to prevent automatic navigation to login.php
                    console.log('doSubmit: POST to', backendUrl);
                    // Debug: log FormData contents to verify request_image / dish_image
                    try { for (const ent of fd.entries()) console.log('FormData', ent[0], ent[1]); } catch(e) { console.warn('FormData logging failed', e); }
                    const resp = await fetch(backendUrl, {
                        method: 'POST',
                        body: fd,
                        credentials: 'same-origin',
                        redirect: 'manual'
                    });

                    // If the response indicates a redirect to a login page, show an in-page message instead
                    if (resp.type === 'opaqueredirect' || resp.status === 302 || resp.status === 301 || resp.redirected || (resp.url && resp.url.includes('login.php'))) {
                        console.warn('doSubmit: detected redirect or login requirement', resp);
                        showMessage('error', 'You must be logged in to add a dish. Please log in and try again.');
                        return;
                    }

                    // Check if response is JSON
                    const contentType = resp.headers.get('content-type');
                    console.log('Response status:', resp.status, 'Content-Type:', contentType);
                    
                    let responseText = '';
                    if (contentType && contentType.includes('application/json')) {
                        let data;
                        try {
                            responseText = await resp.text();
                            console.log('Response text:', responseText);
                            data = JSON.parse(responseText);
                        } catch (parseErr) {
                            console.error('JSON parse error:', parseErr, 'Text was:', responseText);
                            showMessage('error', 'Server error: ' + responseText.substring(0, 100));
                            return;
                        }
                        if (data.status === 'success') {
                            // Show success message and reset form (no navigation)
                            showMessage('success', 'Dish added successfully!');
                            try { form.reset(); } catch(e) {}
                        } else {
                            showMessage('error', data.message || 'Failed to add dish');
                        }
                    } else {
                        const text = await resp.text();
                        console.error('Non-JSON response. Status:', resp.status, 'Text:', text.substring(0, 500));
                        showMessage('error', `Server returned non-JSON response (HTTP ${resp.status})`);
                    }
                } catch (err) {
                    console.error('Fetch error:', err);
                    showMessage('error', 'Network error: ' + err.message);
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            }

            // Prevent any native form submission (e.g. pressing Enter or other handlers)
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                e.stopImmediatePropagation();
                return false;
            }, {capture: true});

            // Override native submit as extra protection
            form.submit = function() { return false; };

            // On click of Add Dish button, immediately submit via AJAX
            submitBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Add Dish button clicked');
                doSubmit();
            });
        })();
    </script>
    <!-- Requests modal -->
    <div id="requestsModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;z-index:9999"> 
        <div style="background:#fff;max-width:900px;width:94%;margin:auto;border-radius:12px;padding:18px;box-shadow:0 20px 60px rgba(0,0,0,0.3);max-height:80vh;overflow:auto;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                <h3 style="margin:0">User Requests</h3>
                <button id="closeRequestsModal" style="background:#e17055;color:#fff;border:none;padding:8px 12px;border-radius:8px;cursor:pointer">Close</button>
            </div>
            <div id="requestsList" style="margin-bottom:14px"></div>
            <div id="requestView" style="display:none;border-top:1px solid #eee;padding-top:12px"></div>
        </div>
    </div>

    <script>
        // Global escape helper
        function escapeHtml(str){ if(!str) return ''; return String(str).replace(/[&<>\"']/g, function(ch){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]; }); }

        // Fetch and show user requests in modal
        (function(){
            const btn = document.getElementById('userRequestsBtn');
            const modal = document.getElementById('requestsModal');
            const closeBtn = document.getElementById('closeRequestsModal');
            const listEl = document.getElementById('requestsList');
            const viewEl = document.getElementById('requestView');

            if (btn) btn.addEventListener('click', async function(e){
                e.preventDefault();
                listEl.innerHTML = 'Loading...'; viewEl.style.display='none';
                modal.style.display = 'flex';
                try {
                    const resp = await fetch('../backend/get_requests.php', {credentials:'same-origin'});
                    const respTxt = await resp.text();
                    if (!resp.ok) {
                        listEl.innerHTML = `<div style="color:red">Server error ${resp.status}: ${escapeHtml(respTxt.substring(0,200))}</div>`;
                        return;
                    }
                    let data;
                    try { data = JSON.parse(respTxt); } catch(err) {
                        listEl.innerHTML = `<div style="color:red">Invalid JSON from server: ${escapeHtml(respTxt.substring(0,200))}</div>`;
                        return;
                    }
                    if (data.status !== 'success') { listEl.innerHTML = `<div style="color:red">${escapeHtml(data.message||'Failed to load requests')}</div>`; return; }
                    const rows = data.requests || [];
                    if (rows.length === 0) { listEl.innerHTML = '<div style="color:#636e72;padding:12px">No user requests</div>'; return; }
                    listEl.innerHTML = '';
                    rows.forEach(r => {
                        const wrapper = document.createElement('div');
                        wrapper.setAttribute('data-request-id', r.id || '');
                        wrapper.style.borderBottom = '1px solid #eee'; wrapper.style.padding = '10px 0';
                        wrapper.innerHTML = `<div style="display:flex;justify-content:space-between;align-items:center">
                            <div><strong>${escapeHtml(r.dish_name)}</strong><div style="color:#636e72">Requested by ${escapeHtml(r.user_name||'Anonymous')} · ${escapeHtml(r.created_at||'')}</div></div>
                            <div style="display:flex;gap:8px"><button data-id="${r.id}" class="viewReqBtn" style="padding:8px 10px;border-radius:8px;border:none;background:#3498db;color:#fff;cursor:pointer">View</button><button data-id="${r.id}" class="clearReqBtn" style="padding:8px 10px;border-radius:8px;border:none;background:#e74c3c;color:#fff;cursor:pointer">Clear</button></div>
                        </div>`;
                        listEl.appendChild(wrapper);
                    });

                    // attach view handlers
                    document.querySelectorAll('.viewReqBtn').forEach(b=>b.addEventListener('click', async function(){
                        const id = this.getAttribute('data-id');
                        viewEl.style.display = 'block'; viewEl.innerHTML = 'Loading...';
                        try {
                            const resp2 = await fetch('../backend/allow_request.php', {method:'POST', credentials:'same-origin', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'id='+encodeURIComponent(id)});
                            const resp2Txt = await resp2.text();
                            if (!resp2.ok) {
                                viewEl.innerHTML = `<div style="color:red">Server error ${resp2.status}: ${escapeHtml(resp2Txt.substring(0,200))}</div>`;
                                return;
                            }
                            let d2;
                            try { d2 = JSON.parse(resp2Txt); } catch(err) { viewEl.innerHTML = `<div style="color:red">Invalid JSON: ${escapeHtml(resp2Txt.substring(0,200))}</div>`; return; }
                            if (d2.status !== 'success') { viewEl.innerHTML = `<div style="color:red">${escapeHtml(d2.message||'Failed to load request')}</div>`; return; }
                            const r = d2.request;
                            console.log('Request data from allow_request:', r);
                            console.log('Image field value:', r.image);
                            if (d2.debug) {
                                console.log('DEBUG - DB image value:', d2.debug.db_image_value);
                                console.log('DEBUG - Image exists in DB:', d2.debug.image_exists);
                                console.log('DEBUG - All row keys:', d2.debug.row_keys);
                            }
                            // render details with Allow button
                            const imgHtml = (r.image || r.image_base64) ? `<div style="margin-bottom:8px"><img id="reqImgPreview" src="${r.image_base64 ? r.image_base64 : ('../images/'+escapeHtml(r.image))}" alt="Dish" style="max-width:200px;max-height:200px;border-radius:8px;box-shadow:0 3px 10px rgba(0,0,0,0.1)"></div>` : '';
                            viewEl.innerHTML = `<h4 style="margin:0 0 8px">${escapeHtml(r.dish_name)}</h4>
                                ${imgHtml}
                                ${r.image || r.image_base64 ? '<div style="margin-bottom:8px"><button id="saveImageBtn" style="background:#f39c12;color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer">Save Image</button></div>' : ''}
                                <div style="margin-bottom:8px"><strong>About:</strong> ${escapeHtml(r.about || '')}</div>
                                <div style="margin-bottom:8px"><strong>Description:</strong> ${escapeHtml(r.description || '')}</div>
                                <div style="margin-bottom:8px"><strong>Origin:</strong> ${escapeHtml(r.origin||'')}</div>
                                <div style="margin-bottom:8px"><strong>Servings:</strong> ${escapeHtml(r.servings||'1')}</div>
                                <div style="margin-bottom:8px"><strong>Ingredients:</strong><ul id="rv_ing">${(r.ingredients||[]).map(i=>'<li>'+escapeHtml(i.ingredient)+' — '+escapeHtml(i.quantity)+'</li>').join('')}</ul></div>
                                <div style="margin-bottom:8px"><strong>Steps:</strong><ol id="rv_steps">${(r.steps||[]).map(s=>'<li>'+escapeHtml(s)+'</li>').join('')}</ol></div>
                                <div style="display:flex;gap:8px;margin-top:12px"><button id="allowReqBtn" style="background:#28a745;color:#fff;border:none;padding:8px 12px;border-radius:8px;cursor:pointer">Allow</button><button id="declineReqBtn" style="background:#ccc;color:#222;border:none;padding:8px 12px;border-radius:8px;cursor:pointer">Decline</button></div>`;

                            document.getElementById('allowReqBtn').addEventListener('click', function(){
                                fillAdminFormFromRequest(r);
                                modal.style.display='none';
                            });

                            // Save image handler (supports base64 or image filename)
                            const saveBtn = document.getElementById('saveImageBtn');
                            if (saveBtn) {
                                saveBtn.addEventListener('click', async function(){
                                    try {
                                        if (r.image_base64) {
                                            const a = document.createElement('a');
                                            a.href = r.image_base64;
                                            a.download = r.image || ('request_' + (r.id||'img') + '.png');
                                            document.body.appendChild(a); a.click(); a.remove();
                                            return;
                                        }
                                        if (r.image) {
                                            const path = '../images/' + r.image;
                                            const resp = await fetch(path, {credentials:'same-origin'});
                                            if (!resp.ok) throw new Error('Failed to fetch image: ' + resp.status);
                                            const blob = await resp.blob();
                                            const url = URL.createObjectURL(blob);
                                            const a = document.createElement('a');
                                            a.href = url; a.download = r.image;
                                            document.body.appendChild(a); a.click(); a.remove();
                                            URL.revokeObjectURL(url);
                                            return;
                                        }
                                        alert('No image available to save');
                                    } catch (err) { console.error('Save image error', err); alert('Failed to save image: ' + (err.message||err)); }
                                });
                            }

                            document.getElementById('declineReqBtn').addEventListener('click', async function(){
                                // mark declined
                                try {
                                    await fetch('../backend/allow_request.php', {method:'POST', credentials:'same-origin', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'id='+encodeURIComponent(r.id)+'&decline=1'});
                                } catch(e){}
                                modal.style.display='none';
                            });

                        } catch(e) { viewEl.innerHTML = `<div style="color:red">Network error: ${escapeHtml(String(e).substring(0,300))}</div>`; }
                    }));

                    // attach clear handlers (remove request)
                    document.querySelectorAll('.clearReqBtn').forEach(b=>b.addEventListener('click', async function(){
                        const id = this.getAttribute('data-id');
                        if (!id) return;
                        if (!confirm('Are you sure you want to remove this user request?')) return;
                        try {
                            const resp = await fetch('../backend/allow_request.php', {method:'POST', credentials:'same-origin', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'id='+encodeURIComponent(id)+'&decline=1'});
                            const text = await resp.text();
                            let data = {};
                            try { data = JSON.parse(text); } catch(e) { alert('Server error: '+text); return; }
                            if (data.status === 'success') {
                                // remove from DOM
                                const wr = document.querySelector('[data-request-id="'+id+'"]'); if (wr) wr.remove();
                            } else {
                                alert(data.message || 'Failed to remove request');
                            }
                        } catch(err) { alert('Network error: '+err.message); }
                    }));

                } catch(e) { listEl.innerHTML = `<div style="color:red">Network error: ${escapeHtml(String(e).substring(0,300))}</div>`; }
            });

            if (closeBtn) closeBtn.addEventListener('click', function(){ modal.style.display='none'; });

            // Fill admin form fields using existing helper functions on the page
            window.fillAdminFormFromRequest = function(r){
                try {
                    document.getElementById('dish_name').value = r.dish_name || '';
                    // dish type radios
                    if (r.dish_type) {
                        const el = document.querySelector('input[name="dish_type"][value="'+r.dish_type+'"]');
                        if (el) el.checked = true;
                    }
                    // Populate description and about separately (no fallback)
                    document.getElementById('description').value = r.description || '';
                    document.getElementById('origin').value = r.origin || '';
                    document.getElementById('about').value = r.about || '';
                    document.getElementById('servings').value = r.servings || 1;

                    // Clear existing ingredients and steps then populate
                    const ingContainer = document.getElementById('ingredientsContainer');
                    const stepsContainer = document.getElementById('stepsContainer');
                    // remove all children
                    while (ingContainer.firstChild) ingContainer.removeChild(ingContainer.firstChild);
                    while (stepsContainer.firstChild) stepsContainer.removeChild(stepsContainer.firstChild);

                    // populate ingredients
                    (r.ingredients||[]).forEach((it, idx) => {
                        const div = document.createElement('div'); div.className='ingredient-group';
                        div.innerHTML = `<div class="form-group"><label>Ingredient Name *</label><input type="text" name="ingredient_name[]" required placeholder="e.g., Chicken" value="${escapeHtml(it.ingredient||'')}"></div><div class="form-group"><label>Quantity *</label><input type="text" name="ingredient_quantity[]" required placeholder="e.g., 500g" value="${escapeHtml(it.quantity||'')}"></div><button type="button" class="remove-btn" onclick="removeIngredient(this)">Remove</button>`;
                        ingContainer.appendChild(div);
                    });

                    // populate steps
                    (r.steps||[]).forEach((s, idx) => {
                        const div = document.createElement('div'); div.className='step-group';
                        div.innerHTML = `<div class="form-group"><label>Step <span class="step-number">${idx+1}</span> *</label><textarea name="step_description[]" required placeholder="Describe this cooking step...">${escapeHtml(s)}</textarea></div><button type="button" class="remove-btn" onclick="removeStep(this)">Remove</button>`;
                        stepsContainer.appendChild(div);
                    });

                    updateIngredientsList(); updateStepNumbers();

                    // Display image preview if exists (prefer base64 provided by backend)
                    const preview = document.getElementById('imagePreview');
                    const imgSrc = (r.image_base64 && r.image_base64.length) ? r.image_base64 : (r.image ? ('../images/' + r.image + '?t=' + Date.now()) : '');
                    if (imgSrc) {
                        console.log('Request image source:', imgSrc);
                        if (preview) {
                            preview.innerHTML = '<img src="' + imgSrc + '" alt="Preview" style="max-width:200px;max-height:200px;border-radius:8px;box-shadow:0 3px 10px rgba(0,0,0,0.1)" onerror="console.log(\'Image failed to load from: ' + imgSrc + '\')">';
                        }
                    } else {
                        console.log('No image in request object:', r);
                        if (preview) preview.innerHTML = '<div style="color:#ccc;padding:20px">No image provided</div>';
                    }

                    // set hidden request id and image path
                    const rid = document.getElementById('from_request_id'); if (rid) rid.value = r.id || '';
                    const rimgEl = document.getElementById('request_image'); if (rimgEl) rimgEl.value = r.image || '';
                    // If the request provided an image, make the file input optional so admin doesn't have to re-upload
                    try {
                        const fileInput = document.getElementById('dish_image');
                        if (fileInput) {
                            if (r.image || r.image_base64) {
                                fileInput.required = false;
                                fileInput.value = '';
                            } else {
                                fileInput.required = true;
                            }
                        }
                    } catch (e) { console.warn('Could not update file input required flag', e); }
                    // If base64 image was provided by the backend, convert it to a File and set it on the file input
                    if (r.image_base64) {
                        try {
                            const dataUri = r.image_base64;
                            const mimeMatch = dataUri.match(/^data:([^;]+);base64,/);
                            const mime = mimeMatch ? mimeMatch[1] : 'image/png';
                            const b64 = dataUri.split(',')[1] || '';
                            const byteStr = atob(b64);
                            const len = byteStr.length;
                            const u8 = new Uint8Array(len);
                            for (let i = 0; i < len; i++) u8[i] = byteStr.charCodeAt(i);
                            const blob = new Blob([u8], { type: mime });
                            const filename = r.image || ('request_image_' + Date.now() + '.' + (mime.split('/')[1] || 'png'));
                            const file = new File([blob], filename, { type: mime });
                            // Use DataTransfer to populate input.files
                            const dt = new DataTransfer();
                            dt.items.add(file);
                            const fileInput = document.getElementById('dish_image');
                            if (fileInput) {
                                fileInput.files = dt.files;
                                console.log('Auto-filled dish_image with File from base64:', filename, mime);
                            }
                        } catch (err) {
                            console.warn('Failed to auto-fill file input from base64 image', err);
                        }
                    }
                    // scroll to form
                    window.scrollTo({top:0,behavior:'smooth'});
                } catch(e){ console.error('fill error', e); }
            };
        })();
    </script>
</body>
</html>
