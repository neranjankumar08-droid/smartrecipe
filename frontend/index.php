<html>
<head>
  <title>Login</title>
  
  <style>
    :root {
      --bg-1: #ffeaa7;
      --bg-2: #fab1a0;
      --bg-3: #fd79a8;
      --bg-4: #e17055;
      --text-1: #2d3436;
      --text-2: #636e72;
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg-1); 
      background-image:
        radial-gradient(circle at 20% 80%, var(--bg-2) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, var(--bg-3) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, var(--bg-4) 0%, transparent 50%);
      background-size: 100% 100%, 80% 80%, 60% 60%;
      animation: float 20s ease-in-out infinite;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      color: var(--text-1);
      position: relative;
      overflow: hidden;
    }

    body::before {
      
      position: absolute;
      top: 10%;
      left: 10%;
      font-size: 4rem;
      opacity: 0.1;
      animation: float-reverse 15s ease-in-out infinite;
      pointer-events: none;
    }

    body::after {
      content: "🔑";
      position: absolute;
      bottom: 10%;
      right: 10%;
      font-size: 3rem;
      opacity: 0.1;
      animation: float 25s ease-in-out infinite reverse;
      pointer-events: none;
    }

    @keyframes float {
      0%, 100% {
        background-position: 0% 0%, 0% 0%, 0% 0%;
      }
      33% {
        background-position: 100% 100%, 50% 50%, 25% 25%;
      }
      66% {
        background-position: 50% 50%, 100% 100%, 75% 75%;
      }
    }

    @keyframes float-reverse {
      0%, 100% {
        transform: translateY(0px) rotate(0deg);
      }
      50% {
        transform: translateY(-20px) rotate(180deg);
      }
    }

    form {
      background-color: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 40px;
      border-radius: 20px;
      box-shadow:
        0 20px 40px rgba(0, 0, 0, 0.1),
        0 0 0 1px rgba(255, 255, 255, 0.2);
      width: 90%;
      max-width: 400px;
      text-align: center;
      position: relative;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }
    form::before{
        content:'🔐';
        position:absolute;
        top:-20px;left:50%;
        transform:translateX(-50%);
        font-size:40px;
        opacity:0.9;
    }

    h2 {
      margin-bottom: 30px;
      color: var(--text-1);
      font-size: 28px;
      font-weight: 600;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    input {
      width: 100%;
      padding: 15px;
      margin: 15px 0;
      border: 2px solid rgba(255, 255, 255, 0.5);
      border-radius: 12px;
      box-sizing: border-box;
      font-size: 16px;
      font-family: 'Inter', sans-serif;
      background: rgba(243, 128, 128, 0.61);
      transition: all 0.3s ease;
      color: var(--text-1);
    }

    input::placeholder {
      color: var(--text-2);
    }

    input:focus {
      outline: none;
      border-color: var(--bg-4);
      background: rgba(255, 255, 255, 0.95);
      box-shadow:
        0 0 0 3px rgba(225, 112, 85, 0.2),
        0 4px 12px rgba(0, 0, 0, 0.1);
      transform: translateY(-2px);
    }

    button {
      width: 100%;
      padding: 15px;
      background: linear-gradient(135deg, var(--bg-4) 0%, var(--bg-3) 100%);
      color: white;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      margin: 20px 0 10px 0;
      font-size: 16px;
      font-weight: 600;
      font-family: 'Inter', sans-serif;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(225, 112, 85, 0.3);
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    }

    button:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(225, 112, 85, 0.4);
      background: linear-gradient(135deg, var(--bg-3) 0%, var(--bg-4) 100%);
    }

    button:active {
      transform: translateY(-1px);
      box-shadow: 0 2px 10px rgba(225, 112, 85, 0.3);
    }
    a {
      display: block;
      margin-top: 15px;
      color: var(--bg-4);
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .login-tabs {
      display: flex;
      gap: 10px;
      margin-bottom: 40px;
      justify-content: center;
    }

    .tab-btn {
      width: auto;
      padding: 12px 24px;
      margin: 0;
      background: rgba(225, 112, 85, 0.2);
      color: var(--text-1);
      border: 2px solid var(--bg-4);
      border-radius: 12px;
      cursor: pointer;
      font-weight: 600;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    .tab-btn:hover {
      background: var(--bg-4);
      color: white;
      transform: translateY(-2px);
    }

    .tab-btn.active {
      background: linear-gradient(135deg, var(--bg-4) 0%, var(--bg-3) 100%);
      color: white;
      border-color: transparent;
    }

    .login-form {
      display: none;
    }

    .login-form.active {
      display: block;
    }
  </style>
</head>
<body>

<div style="position: relative; width: 90%; max-width: 400px;">
  <!-- Tabs -->
  <div class="login-tabs">
    <button class="tab-btn active" onclick="switchTab('user')">👤 User</button>
    <button class="tab-btn" onclick="switchTab('admin')">🔑 Admin</button>
  </div>

  <!-- User Login -->
  <form class="login-form active" id="userForm" method="post" action="../backend/login.php">
    <h2>User Login</h2>
    <input type="email" name="email" placeholder="Enter your email" required>
    <input type="password" name="password" placeholder="Enter your password" required>
    <button>Login</button>
    <a href="register.html">Create New User</a>
  </form>

  <!-- Admin Login -->
  <form class="login-form" id="adminForm" method="post" action="../backend/admin_login.php">
    <h2>Admin Login</h2>
    <input type="email" name="admin_email" placeholder="Enter admin email" required>
    <input type="password" name="admin_password" placeholder="Enter admin password" required>
    <button>Admin Login</button>
  </form>
</div>

<script>
  function switchTab(tab) {
    // Hide all forms
    document.getElementById('userForm').classList.remove('active');
    document.getElementById('adminForm').classList.remove('active');
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    
    // Show selected form
    if (tab === 'user') {
      document.getElementById('userForm').classList.add('active');
      document.querySelectorAll('.tab-btn')[0].classList.add('active');
    } else {
      document.getElementById('adminForm').classList.add('active');
      document.querySelectorAll('.tab-btn')[1].classList.add('active');
    }
  }

  // Check URL for tab parameter on page load
  document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const tab = urlParams.get('tab');
    const error = urlParams.get('error');
    
    // Check which form should be active
    if (tab === 'admin' || error) {
      switchTab('admin');
      
      // Display error message if present
      if (error) {
        const errorDiv = document.createElement('div');
        errorDiv.style.cssText = 'background-color: #ff6b6b; color: white; padding: 12px; margin-bottom: 20px; border-radius: 8px; text-align: center; font-weight: 500;';
        
        if (error === 'invalid_credentials') {
          errorDiv.textContent = 'Invalid email or password';
        } else if (error === 'admin_not_found') {
          errorDiv.textContent = 'Admin email not found';
        }
        
        const adminForm = document.getElementById('adminForm');
        adminForm.insertBefore(errorDiv, adminForm.firstChild);
      }
    }
  });
</script>
</body>
</html>