<?php
require_once 'config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit();
}

$error = '';

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_type'] = $user['user_type'];
        $_SESSION['email'] = $user['email'];
        
        if ($user['user_type'] == 'admin') {
            header("Location: userdashboard.php");
        } else {
            header("Location: user_dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JJCET Admin | Neumorphism Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #07072cff;
            --primary-dark: #d99d4aff;
            --primary-light: #ffc485ff;
            --accent: #471ecdff;
            --success: #4CAF50;
            --warning: #FF9800;
            --error: #f44336;
            --bg-color: #E6E9F0;
            --bg-light: #F0F2F5;
            --bg-dark: #D1D9E6;
            --text-dark: #2D3748;
            --text-light: #718096;
            --text-white: #FFFFFF;
            --shadow-light: 8px 8px 16px #163b77ff;
            --shadow-dark: -8px -8px 16px #d48c4dff;
            --shadow-inset: inset 2px 2px 5px #6c3e10ff, inset -3px -3px 7px #ffffff;
            --shadow-inset-light: inset 1px 1px 2px #d1d9e6, inset -1px -1px 2px #ffffff;
            --border-radius: 20px;
            --border-radius-small: 12px;
            --transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: var(--bg-color);
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Background Effects */
        .background-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: var(--bg-light);
            box-shadow: var(--shadow-light), var(--shadow-dark);
            animation: float 15s infinite ease-in-out;
        }

        .floating-shape:nth-child(1) {
            width: 150px;
            height: 150px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .floating-shape:nth-child(2) {
            width: 100px;
            height: 100px;
            top: 70%;
            left: 80%;
            animation-delay: 5s;
        }

        .floating-shape:nth-child(3) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 85%;
            animation-delay: 10s;
        }

        .floating-shape:nth-child(4) {
            width: 120px;
            height: 120px;
            top: 80%;
            left: 10%;
            animation-delay: 10s;
        }

        @keyframes float {
            0%, 100% { 
                transform: translateY(0px) rotate(0deg); 
            }
            33% { 
                transform: translateY(-20px) rotate(120deg); 
            }
            66% { 
                transform: translateY(10px) rotate(240deg); 
            }
        }

        /* Main Container */
        .login-container {
            width: 100%;
            max-width: 420px;
            background: var(--bg-color);
            border-radius: var(--border-radius);
            padding: 40px 35px;
            position: relative;
            box-shadow: var(--shadow-light), var(--shadow-dark);
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .login-container:hover {
            transform: translateY(-5px);
            box-shadow: 12px 12px 24px #28508fff, -12px -12px 24px #e5e4e3ff;
        }

        /* Header Section */
        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: var(--bg-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-light), var(--shadow-dark);
            position: relative;
            transition: var(--transition);
        }

        .logo:hover {
            box-shadow: var(--shadow-inset-light);
            transform: scale(0.95);
        }

        .logo i {
            font-size: 32px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .title {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .subtitle {
            font-size: 14px;
            color: var(--text-light);
            font-weight: 400;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: var(--text-dark);
            font-size: 14px;
            padding-left: 8px;
        }

        .input-container {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 18px 50px 18px 20px;
            background: var(--bg-color);
            border: none;
            border-radius: var(--border-radius-small);
            color: var(--text-dark);
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: var(--transition);
            outline: none;
            box-shadow: var(--shadow-inset-light);
            caret-color: var(--primary);
        }

        .form-input:focus {
            box-shadow: var(--shadow-inset);
            transform: translateY(-2px);
        }

        .form-input::placeholder {
            color: var(--text-light);
            font-weight: 300;
        }

        .input-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 16px;
            transition: var(--transition);
        }

        .form-input:focus + .input-icon {
            color: var(--primary);
        }

        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            padding: 5px;
            border-radius: 50%;
            transition: var(--transition);
            z-index: 2;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover {
            color: var(--primary);
            background: var(--bg-light);
            box-shadow: var(--shadow-inset-light);
        }

        /* Button Styles */
        .login-button {
            width: 100%;
            padding: 18px 24px;
            background: var(--bg-color);
            border: none;
            border-radius: var(--border-radius-small);
            color: var(--primary);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: var(--shadow-light), var(--shadow-dark);
            margin-top: 10px;
        }

        .login-button:hover {
            box-shadow: var(--shadow-inset-light);
            transform: translateY(-2px);
            color: var(--primary-dark);
        }

        .login-button:active {
            box-shadow: var(--shadow-inset);
            transform: translateY(0);
        }

        .login-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
            box-shadow: var(--shadow-inset-light);
        }

        .button-icon {
            font-size: 16px;
            transition: var(--transition);
        }

        .login-button:hover .button-icon {
            transform: scale(1.1);
        }

        /* Alert Styles */
        .alert {
            display: <?php echo $error ? 'flex' : 'none'; ?>;
            align-items: center;
            gap: 12px;
            background: var(--bg-color);
            border-radius: var(--border-radius-small);
            padding: 16px 20px;
            margin-bottom: 25px;
            animation: slideIn 0.4s ease-out;
            box-shadow: var(--shadow-inset-light);
            border-left: 4px solid var(--error);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-icon {
            color: var(--error);
            font-size: 18px;
            flex-shrink: 0;
        }

        .alert-content {
            flex: 1;
        }

        .alert-title {
            font-weight: 600;
            color: var(--error);
            margin-bottom: 2px;
            font-size: 14px;
        }

        .alert-message {
            font-size: 13px;
            color: var(--text-dark);
            line-height: 1.4;
        }

        /* Footer */
        .footer {
            margin-top: 30px;
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid var(--bg-dark);
        }

        .system-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 11px;
            color: var(--text-light);
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 8px;
            background: var(--bg-light);
            box-shadow: var(--shadow-inset-light);
        }

        .info-item i {
            font-size: 10px;
            color: var(--primary);
        }

        .copyright {
            font-size: 11px;
            color: var(--text-light);
        }

        /* Checkbox Style */
        .remember-me {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .checkbox-container {
            position: relative;
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .checkbox-input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
        }

        .checkmark {
            width: 18px;
            height: 18px;
            background: var(--bg-color);
            border-radius: 4px;
            box-shadow: var(--shadow-inset-light);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .checkbox-input:checked + .checkmark {
            background: var(--primary);
            box-shadow: var(--shadow-inset);
        }

        .checkbox-input:checked + .checkmark::after {
            content: '✓';
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .checkbox-label {
            font-size: 14px;
            color: var(--text-dark);
        }

        /* Forgot Password */
        .forgot-password {
            text-align: right;
            margin-top: -10px;
            margin-bottom: 20px;
        }

        .forgot-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 13px;
            transition: var(--transition);
            padding: 5px 10px;
            border-radius: 6px;
        }

        .forgot-link:hover {
            background: var(--bg-light);
            box-shadow: var(--shadow-inset-light);
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 25px;
            }
            
            .title {
                font-size: 24px;
            }
            
            .system-info {
                flex-direction: column;
                gap: 8px;
            }
            
            .info-item {
                width: 100%;
                justify-content: center;
            }
        }

        /* Loading Animation */
        .button-loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .button-loading .button-icon {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Success State */
        .success-state {
            box-shadow: inset 2px 2px 5px #d1d9e6, inset -3px -3px 7px #ffffff, 0 0 0 2px var(--success);
        }

        /* Pulse Animation */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }
    </style>
</head>
<body>
    <!-- Background Effects -->
    <div class="background-container">
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
    </div>

    <!-- Login Container -->
    <div class="login-container">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h1 class="title">Admin Portal</h1>
            <p class="subtitle">J.J. College of Engineering & Technology</p>
        </div>

        <!-- Alert -->
        <?php if ($error): ?>
        <div class="alert" id="errorAlert">
            <i class="fas fa-exclamation-triangle alert-icon"></i>
            <div class="alert-content">
                <div class="alert-title">Authentication Required</div>
                <div class="alert-message"><?= htmlspecialchars($error) ?></div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" id="loginForm">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <div class="input-container">
                    <input type="text" id="username" name="username" class="form-input" 
                           placeholder="Enter your username"
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                           required>
                    <i class="fas fa-user input-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-container">
                    <input type="password" id="password" name="password" class="form-input" 
                           placeholder="Enter your password" required>
                    <i class=""></i>
                    <button type="button" class="password-toggle" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="remember-me">
                <label class="checkbox-container">
                    <input type="checkbox" class="checkbox-input" id="rememberMe">
                    <span class="checkmark"></span>
                    <span class="checkbox-label">Remember me</span>
                </label>
            </div>

            <button type="submit" class="login-button" id="loginButton">
                <i class="fas fa-sign-in-alt button-icon"></i>
                <span>Sign In</span>
            </button>
        </form>

        <!-- Footer -->
        <div class="footer">
            <div class="system-info">
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <span><?= date("H:i:s") ?> IST</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-network-wired"></i>
                    <span>Secure Connection</span>
                </div>
            </div>
            <div class="copyright">
                &copy; 2025 JJCET Admin System. All rights reserved.
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password Toggle
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const passwordIcon = togglePassword.querySelector('i');

            togglePassword.addEventListener('click', function() {
                const type = passwordInput.type === 'password' ? 'text' : 'password';
                passwordInput.type = type;
                
                // Update icon with smooth transition
                passwordIcon.style.transform = 'scale(0.8)';
                setTimeout(() => {
                    passwordIcon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
                    passwordIcon.style.transform = 'scale(1)';
                }, 150);
                
                // Add subtle animation to the toggle button
                this.style.boxShadow = 'var(--shadow-inset)';
                setTimeout(() => {
                    this.style.boxShadow = '';
                }, 300);
            });

            // Form Submission
            const loginForm = document.getElementById('loginForm');
            const loginButton = document.getElementById('loginButton');

            loginForm.addEventListener('submit', function(e) {
                const button = loginButton;
                const originalHTML = button.innerHTML;
                
                // Show loading state
                button.innerHTML = '<i class="fas fa-spinner button-icon"></i><span>Authenticating...</span>';
                button.classList.add('button-loading');
                button.disabled = true;
                
                // Add visual feedback to inputs
                const inputs = this.querySelectorAll('.form-input');
                inputs.forEach(input => {
                    input.style.boxShadow = 'var(--shadow-inset)';
                });
            });

            // Input Focus Effects
            const inputs = document.querySelectorAll('.form-input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.style.boxShadow = 'var(--shadow-inset)';
                    this.style.transform = 'translateY(-2px)';
                });
                
                input.addEventListener('blur', function() {
                    this.style.boxShadow = 'var(--shadow-inset-light)';
                    this.style.transform = 'translateY(0)';
                });

                // Real-time validation feedback
                input.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.style.boxShadow = 'inset 2px 2px 5px #d1d9e6, inset -3px -3px 7px #ffffff, 0 0 0 2px var(--primary)';
                    } else {
                        this.style.boxShadow = 'var(--shadow-inset-light)';
                    }
                });
            });

            // Error Alert Animation
            const errorAlert = document.getElementById('errorAlert');
            if (errorAlert) {
                // Add shake animation
                errorAlert.style.animation = 'slideIn 0.4s ease-out';
                
                // Auto-hide after 8 seconds
                setTimeout(() => {
                    if (errorAlert) {
                        errorAlert.style.opacity = '0';
                        errorAlert.style.transform = 'translateY(-10px)';
                        setTimeout(() => {
                            errorAlert.style.display = 'none';
                        }, 300);
                    }
                }, 8000);
            }

            // Auto-focus username field
            setTimeout(() => {
                const usernameField = document.getElementById('username');
                if (usernameField && !usernameField.value) {
                    usernameField.focus();
                }
            }, 500);

            // Add subtle hover effects to interactive elements
            const interactiveElements = document.querySelectorAll('button, .form-input, .logo, .info-item');
            interactiveElements.forEach(el => {
                el.addEventListener('mouseenter', function() {
                    this.style.transition = 'var(--transition)';
                });
            });

            // Real-time clock update
            function updateClock() {
                const now = new Date();
                const time = now.toLocaleTimeString('en-US', { 
                    hour12: false,
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
                
                const timeElement = document.querySelector('.info-item span');
                if (timeElement) {
                    timeElement.textContent = time + ' IST';
                }
            }

            // Update clock every second
            setInterval(updateClock, 1000);

            // Prevent form resubmission on page refresh
            if (window.history.replaceState) {
                window.history.replaceState(null, null, window.location.href);
            }

            // Add keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // Ctrl+Enter to submit form
                if (e.ctrlKey && e.key === 'Enter') {
                    loginForm.requestSubmit();
                }
                
                // Escape to clear form
                if (e.key === 'Escape') {
                    loginForm.reset();
                    document.getElementById('username').focus();
                }
            });

            // Enhanced input validation with visual feedback
            loginForm.addEventListener('input', function(e) {
                const target = e.target;
                if (target.tagName === 'INPUT') {
                    if (target.value.trim() === '') {
                        target.style.boxShadow = 'var(--shadow-inset-light)';
                    } else if (target.type === 'password' && target.value.length < 3) {
                        target.style.boxShadow = 'inset 2px 2px 5px #d1d9e6, inset -3px -3px 7px #ffffff, 0 0 0 2px var(--warning)';
                    } else {
                        target.style.boxShadow = 'inset 2px 2px 5px #d1d9e6, inset -3px -3px 7px #ffffff, 0 0 0 2px var(--success)';
                    }
                }
            });

            // Logo animation on hover
            const logo = document.querySelector('.logo');
            if (logo) {
                logo.addEventListener('mouseenter', function() {
                    this.style.animation = 'pulse 2s infinite';
                });
                
                logo.addEventListener('mouseleave', function() {
                    this.style.animation = '';
                });
            }
        });

        // Handle page visibility changes
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                // Refresh animations when page becomes visible again
                const logo = document.querySelector('.logo');
                if (logo) {
                    logo.style.animation = 'pulse 2s 1';
                    setTimeout(() => {
                        logo.style.animation = '';
                    }, 2000);
                }
            }
        });
    </script>
</body>
</html>