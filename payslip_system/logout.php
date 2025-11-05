<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logout | JJCET</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6C63FF;
            --primary-dark: #5a52d5;
            --primary-light: #8b85ff;
            --accent: #FF6584;
            --success: #4CAF50;
            --warning: #FF9800;
            --error: #f44336;
            --bg-color: #E6E9F0;
            --bg-light: #F0F2F5;
            --bg-dark: #D1D9E6;
            --text-dark: #2D3748;
            --text-light: #718096;
            --text-white: #FFFFFF;
            --shadow-light: 8px 8px 16px #d1d9e6;
            --shadow-dark: -8px -8px 16px #ffffff;
            --shadow-inset: inset 2px 2px 5px #d1d9e6, inset -3px -3px 7px #ffffff;
            --shadow-inset-light: inset 1px 1px 2px #d1d9e6, inset -1px -1px 2px #ffffff;
            --border-radius: 25px;
            --border-radius-small: 15px;
            --transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: var(--bg-color);
            color: var(--text-dark);
            text-align: center;
            position: relative;
            overflow: hidden;
            padding: 20px;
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
            animation: float 20s infinite ease-in-out;
        }

        .floating-shape:nth-child(1) {
            width: 200px;
            height: 200px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .floating-shape:nth-child(2) {
            width: 150px;
            height: 150px;
            top: 70%;
            left: 80%;
            animation-delay: 5s;
            background: var(--bg-dark);
        }

        .floating-shape:nth-child(3) {
            width: 100px;
            height: 100px;
            top: 20%;
            left: 85%;
            animation-delay: 10s;
        }

        .floating-shape:nth-child(4) {
            width: 120px;
            height: 120px;
            top: 80%;
            left: 10%;
            animation-delay: 7s;
            background: var(--bg-dark);
        }

        @keyframes float {
            0%, 100% { 
                transform: translateY(0px) rotate(0deg); 
            }
            33% { 
                transform: translateY(-30px) rotate(120deg); 
            }
            66% { 
                transform: translateY(20px) rotate(240deg); 
            }
        }

        /* Main Logout Container */
        .logout-container {
            background: var(--bg-color);
            border-radius: var(--border-radius);
            padding: 60px 50px;
            position: relative;
            box-shadow: var(--shadow-light), var(--shadow-dark);
            transition: var(--transition);
            max-width: 500px;
            width: 90%;
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logout-container:hover {
            box-shadow: var(--shadow-inset-light);
        }

        /* Logo Section */
        .logo {
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 100px;
            height: 100px;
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

        .logo-icon:hover {
            box-shadow: var(--shadow-inset);
            transform: scale(0.98);
        }

        .logo-icon i {
            font-size: 40px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .institution-name {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }

        .institution-sub {
            font-size: 14px;
            color: var(--text-light);
            font-weight: 400;
        }

        /* Content Section */
        .logout-icon {
            font-size: 5rem;
            margin-bottom: 25px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: var(--text-dark);
            font-weight: 700;
        }

        .logout-message {
            font-size: 1.2rem;
            margin-bottom: 40px;
            color: var(--text-light);
            line-height: 1.6;
        }

        .redirect-count {
            font-weight: bold;
            color: var(--primary);
            font-size: 1.4rem;
            background: var(--bg-light);
            padding: 8px 16px;
            border-radius: var(--border-radius-small);
            box-shadow: var(--shadow-inset-light);
            margin: 0 5px;
            border: 2px solid transparent;
            transition: var(--transition);
        }

        .redirect-count:hover {
            box-shadow: var(--shadow-inset);
            border-color: var(--primary);
        }

        /* Button Styles */
        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 16px 32px;
            border-radius: var(--border-radius-small);
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-width: 160px;
        }

        .btn-primary {
            background: var(--bg-color);
            color: var(--primary);
            box-shadow: var(--shadow-light), var(--shadow-dark);
        }

        .btn-primary:hover {
            box-shadow: var(--shadow-inset);
            color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: var(--bg-color);
            color: var(--text-light);
            box-shadow: var(--shadow-light), var(--shadow-dark);
        }

        .btn-secondary:hover {
            box-shadow: var(--shadow-inset);
            color: var(--text-dark);
            transform: translateY(-2px);
        }

        .btn-icon {
            font-size: 18px;
            transition: var(--transition);
        }

        .btn:hover .btn-icon {
            transform: scale(1.1);
        }

        /* Security Badge */
        .security-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-light);
            padding: 10px 20px;
            border-radius: var(--border-radius-small);
            box-shadow: var(--shadow-inset-light);
            margin-top: 30px;
            font-size: 14px;
            color: var(--success);
            font-weight: 500;
        }

        .security-badge i {
            font-size: 16px;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
            padding-top: 25px;
            border-top: 1px solid var(--bg-dark);
            font-size: 14px;
            color: var(--text-light);
        }

        .system-info {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: var(--border-radius-small);
            background: var(--bg-light);
            box-shadow: var(--shadow-inset-light);
        }

        .info-item i {
            font-size: 12px;
            color: var(--primary);
        }

        .copyright {
            font-size: 12px;
            color: var(--text-light);
        }

        /* Scanner Animation */
        .scanner {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            animation: scan 3s ease-in-out infinite;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            opacity: 0.7;
        }

        @keyframes scan {
            0% { top: 0; opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .logout-container {
                padding: 40px 30px;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .logout-message {
                font-size: 1.1rem;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 250px;
            }
            
            .system-info {
                flex-direction: column;
                align-items: center;
                gap: 10px;
            }
        }

        @media (max-width: 480px) {
            .logout-container {
                padding: 30px 20px;
            }
            
            .logo-icon {
                width: 80px;
                height: 80px;
            }
            
            .logo-icon i {
                font-size: 32px;
            }
            
            .institution-name {
                font-size: 20px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            .logout-message {
                font-size: 1rem;
            }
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

    <!-- Scanner Animation -->
   
    <!-- Main Logout Container -->
    <div class="logout-container">
        <!-- Logo Section -->
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-university"></i>
            </div>
            <div class="institution-name">JJCET</div>
            <div class="institution-sub">J.J. College of Engineering & Technology</div>
        </div>

        <!-- Logout Content -->
        <div class="logout-icon">
            <i class="fas fa-lock"></i>
        </div>
        
        <h1></h1>
        
        <p class="logout-message">
            You have been securely logged out. 
            <br>Redirecting in <span id="count" class="redirect-count">10</span> seconds.
        </p>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="admin_login.php" class="btn btn-primary">
                <i class="fas fa-sign-in-alt btn-icon"></i>
                Return to Portel
            </a>
           
            </a>
        </div>

        <!-- Security Badge -->
        <div class="security-badge">
            <i class="fas fa-shield-alt"></i>
            Session Securely Terminated
        </div>

        <!-- Footer -->
        
            <div class="copyright">
                &copy; 2025 JJCET Admin System. All rights reserved.
            </div>
        </div>
    </div>

    <script>
        // Countdown Timer
        let countdown = 3;
        function updateCountdown() {
            const countElement = document.getElementById('count');
            if (countElement) {
                countElement.textContent = countdown;
                countElement.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    countElement.style.transform = 'scale(1)';
                }, 200);
            }
            
            countdown--;
            
            if (countdown < 0) {
                window.location.href = 'index.html';
            } else {
                setTimeout(updateCountdown, 1000);
            }
        }

        // Start countdown when page loads
        window.onload = function() {
            updateCountdown();
            
            // Add floating animation to shapes
            const shapes = document.querySelectorAll('.floating-shape');
            shapes.forEach((shape, index) => {
                shape.style.animationDelay = `${index * 3}s`;
            });
        };

        // Add hover effects to buttons
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Prevent form resubmission
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
    
    <!-- Font Awesome for icons -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>