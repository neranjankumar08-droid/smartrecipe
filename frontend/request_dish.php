<?php
// Simple user-facing request form to request a new dish
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Request a Dish</title>
    <style>
        :root{
            --bg-1: #ffeaa7;
            --bg-2: #fab1a0;
            --bg-3: #fd79a8;
            --bg-4: #e17055;
            --text-1: #2d3436;
            --text-2: #636e72;
            --accent-1: #e17055;
            --accent-2: #fdcb6e;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--bg-1) 0%, var(--bg-2) 100%);
            min-height: 100vh;
            padding: 20px;
            color: var(--text-1);
        }

        .header{
            background: linear-gradient(135deg, var(--accent-1) 0%, var(--accent-2) 100%);
            color: #fff;
            padding: 26px 24px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 14px 40px rgba(225,112,85,0.08);
            display:flex;
            flex-direction:column;
            align-items:center;
            text-align:center;
        }

        .site-title{ font-size: 34px; font-weight: 800; text-shadow: 0 6px 18px rgba(0,0,0,0.12); margin-bottom:6px }

        .right-actions { margin-top: 10px; display:flex; gap:18px; flex-wrap:wrap; justify-content:center }
        .right-actions a { color: rgba(255,255,255,0.95); text-decoration:none; font-weight:600; padding:6px 8px; }

        .container{
            max-width: 980px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.06);
        }

        .box-header{ background: linear-gradient(135deg,var(--accent-1),var(--accent-2)); color:#fff; padding:16px; border-radius:8px; margin-bottom:18px; }
        .box-header h1{ margin:0; font-size:20px; }

        .form-group{ margin-bottom:16px; }
        label{ display:block; margin-bottom:8px; font-weight:700; color:var(--text-1); }

        input[type="text"], input[type="email"], input[type="number"], textarea, select {
            width:100%; padding:12px; border:2px solid #eee; border-radius:8px; font-size:14px; transition: border-color .15s;
        }
        input[type="text"]:focus, input[type="email"]:focus, input[type="number"]:focus, textarea:focus, select:focus { outline:none; border-color:var(--bg-4); box-shadow:0 6px 18px rgba(225,112,85,0.06); }

        input[type="file"]{ display:none }
        .file-input-label{ display:block; padding:12px; background:#f7f6f6; border:2px dashed #e6e6e6; border-radius:8px; text-align:center; cursor:pointer; color:var(--text-2); }
        .file-input-label:hover{ border-color:var(--bg-4); background:#fffaf8 }

        .image-preview{ margin-top:10px; text-align:center }
        .image-preview img{ max-width:220px; max-height:220px; border-radius:10px; box-shadow:0 6px 20px rgba(0,0,0,0.08); }

        .list-row{ display:flex; gap:10px }
        .list-row input, .list-row textarea{ flex:1 }

        .add-btn{ background: linear-gradient(135deg,#28a745,#2ecc71); color:#fff; border:none; padding:8px 12px; border-radius:8px; cursor:pointer; font-weight:700 }
        .add-btn:hover{ opacity:0.95 }

        .submit-btn{ background: linear-gradient(135deg,var(--bg-4),#fd79a8); color:#fff; border:none; padding:12px 18px; border-radius:10px; cursor:pointer; font-weight:800 }
        .submit-btn:hover{ transform:translateY(-2px); box-shadow:0 10px 30px rgba(225,112,85,0.12) }

        @media(max-width:700px){ .list-row{ flex-direction:column } .container{ padding:18px } }
    </style>
</head>
<body>
    <div class="header">
        <div class="site-title">Smart Recipe Explore</div>
        <div class="right-actions">
            <a href="home.php">Home</a>
    <a href="history.php">Historys</a>
    <a href="favourite.php">Favourite</a>
        <a href="index.php" class="login-btn">Login</a>
       <a href="request_dish.php" class="login-btn">user request</a> 
       <a href="contact.php" class="contact-link">Contact Us</a>
       
       <a href="comment.php">Comments</a>
       <a href="review.php">review&rating</a>
          
        </div>
    </div>

    <div class="container">
        <div class="box-header"><h1>Request a New Dish</h1></div>
        <div id="message"></div>
        <form id="requestForm" action="javascript:void(0)" method="POST" enctype="multipart/form-data" data-action="../backend/add_request.php">
            <div class="form-group">
                <label>Your Name</label>
                <input type="text" name="user_name" required>
            </div>
            <div class="form-group">
                <label>Your Email</label>
                <input type="email" name="user_email" required>
            </div>

            <div class="form-group">
                <label>Dish Name *</label>
                <input type="text" name="dish_name" required>
            </div>

            <div class="form-group">
                <label>Dish Type</label>
                <select name="dish_type">
                    <option value="veg">Vegetarian</option>
                    <option value="nonveg">Non-Vegetarian</option>
                </select>
            </div>

            <div class="form-group">
                <label>Origin</label>
                <input type="text" name="origin">
            </div>

            <div class="form-group">
                <label>About</label>
                <textarea name="about" required></textarea>
            </div>

            <div class="form-group">
                <label> Description</label>
                <textarea name="description"></textarea>
            </div>

            <div class="form-group">
                <label>Servings</label>
                <input type="number" name="servings" value="1" min="1">
            </div>

            <div class="form-group">
                <label>Dish Image</label>
                <div class="file-input-wrapper">
                    <label for="dish_image" class="file-input-label">📷 Click to upload image or drag and drop</label>
                    <input type="file" id="dish_image" name="dish_image" accept="image/*">
                </div>
                <div id="imagePreview" class="image-preview"></div>
            </div>

            <div class="form-group">
                <label>Ingredients</label>
                <div id="ingredientsContainer">
                    <div class="list-row ingredient-row">
                        <input type="text" name="ingredient_name[]" placeholder="Ingredient" required>
                        <input type="text" name="ingredient_quantity[]" placeholder="Quantity" required>
                        <button type="button" class="add-btn" onclick="removeRow(this)">Remove</button>
                    </div>
                </div>
                <button type="button" class="add-btn" onclick="addIngredientRow()">+ Add Ingredient</button>
            </div>

            <div class="form-group">
                <label>Cooking Steps</label>
                <div id="stepsContainer">
                    <div class="ingredient-row">
                        <textarea name="step_description[]" placeholder="Step description" required></textarea>
                        <button type="button" class="add-btn" onclick="removeRow(this)">Remove</button>
                    </div>
                </div>
                <button type="button" class="add-btn" onclick="addStepRow()">+ Add Step</button>
            </div>

            <button type="button" class="submit-btn" id="submitReq">Submit Request</button>
        </form>
    </div>

    <script>
        // Image preview
        document.getElementById('dish_image')?.addEventListener('change', function(e) {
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

        // Drag and drop for file input
        const fileInput = document.getElementById('dish_image');
        const fileLabel = document.querySelector('.file-input-label');

        if (fileInput && fileLabel) {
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
        }

        function addIngredientRow(){
            const c = document.getElementById('ingredientsContainer');
            const d = document.createElement('div'); d.className='list-row ingredient-row';
            d.innerHTML = '<input type="text" name="ingredient_name[]" placeholder="Ingredient" required> <input type="text" name="ingredient_quantity[]" placeholder="Quantity" required> <button type="button" class="add-btn" onclick="removeRow(this)">Remove</button>';
            c.appendChild(d);
        }
        function addStepRow(){
            const c = document.getElementById('stepsContainer');
            const d = document.createElement('div'); d.className='ingredient-row';
            d.innerHTML = '<textarea name="step_description[]" placeholder="Step description" required></textarea> <button type="button" class="add-btn" onclick="removeRow(this)">Remove</button>';
            c.appendChild(d);
        }
        function removeRow(btn){
            const row = btn.closest('.ingredient-row') || btn.closest('.list-row');
            if(!row) return; row.remove();
        }

        document.getElementById('submitReq').addEventListener('click', async function(){
            const form = document.getElementById('requestForm');
            const url = form.dataset.action;
            const fd = new FormData(form);
            const msg = document.getElementById('message'); msg.textContent='';
            
            // Debug: log all form data
            console.log('FormData contents:');
            for (let pair of fd.entries()) {
                console.log('  ' + pair[0] + ':', pair[1] instanceof File ? 'File: ' + pair[1].name + ' (' + pair[1].size + ' bytes)' : pair[1]);
            }
            
            try{
                const resp = await fetch(url, {method:'POST', body:fd, credentials:'same-origin'});
                const respTxt = await resp.text();
                if (!resp.ok) {
                    msg.style.color='red'; msg.textContent='Server error '+resp.status+': '+respTxt.substring(0,200);
                    return;
                }
                let data;
                try { data = JSON.parse(respTxt); } catch(err) {
                    msg.style.color='red'; msg.textContent='Invalid response from server: '+respTxt.substring(0,200);
                    return;
                }
                if(data.status === 'success'){
                    console.log('Request submitted:', data);
                    console.log('Image saved:', data.image_saved, 'Filename:', data.image_name);
                    msg.style.color='green'; msg.textContent='Your request was submitted to admin. (Image: ' + (data.image_saved ? 'Yes - ' + data.image_name : 'No') + ')'; 
                    form.reset(); 
                    document.getElementById('imagePreview').innerHTML='';
                } else { msg.style.color='red'; msg.textContent = data.message || 'Failed'; }
            } catch(e){ msg.style.color='red'; msg.textContent='Network error: '+String(e).substring(0,200); }
        });
    </script>
</body>
</html>
