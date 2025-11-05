<?php
require_once 'config.php';

// Redirect if not logged in
redirectIfNotLogged();

// Get user info
$username = htmlspecialchars($_SESSION['username']);
$user_type = htmlspecialchars($_SESSION['user_type']);
$full_name = isset($_SESSION['full_name']) ? htmlspecialchars($_SESSION['full_name']) : $username;

// Get user stats
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT COUNT(*) as file_count, COALESCE(SUM(file_size), 0) as total_size FROM pdf_files WHERE assigned_to = ?");
$stmt->execute([$user_id]);
$stats = $stmt->fetch();

$file_count = $stats['file_count'];
$total_size = round($stats['total_size'] / (1024*1024), 2); // Convert to MB
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | JJCET</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Your existing CSS styles remain the same */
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
            --border-radius: 20px;
            --border-radius-small: 12px;
            --transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: var(--bg-color);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
        }

        /* Your existing CSS styles continue... */
        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: var(--bg-color);
            padding: 25px 0;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-light), var(--shadow-dark);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            padding: 0 25px 25px;
            border-bottom: 1px solid var(--bg-dark);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: var(--bg-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-light), var(--shadow-dark);
        }

        .logo-icon i {
            font-size: 20px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo h1 {
            font-size: 20px;
            color: var(--text-dark);
            font-weight: 700;
        }

        .sidebar-menu {
            list-style: none;
            flex: 1;
        }

        .sidebar-menu li {
            padding: 16px 25px;
            border-left: 4px solid transparent;
            transition: var(--transition);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 8px 15px;
            border-radius: var(--border-radius-small);
            background: var(--bg-color);
            box-shadow: var(--shadow-inset-light);
        }

        .sidebar-menu li:hover {
            box-shadow: var(--shadow-inset);
            border-left: 4px solid var(--primary);
        }

        .sidebar-menu li.active {
            background: var(--bg-color);
            box-shadow: var(--shadow-inset);
            border-left: 4px solid var(--primary);
            font-weight: 600;
            color: var(--primary);
        }

        .sidebar-menu li i {
            width: 20px;
            text-align: center;
            color: inherit;
        }

        .sidebar-footer {
            padding: 20px 25px;
            border-top: 1px solid var(--bg-dark);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: var(--bg-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-light), var(--shadow-dark);
            font-weight: bold;
            font-size: 16px;
            color: var(--primary);
        }

        .user-info {
            flex: 1;
        }

        .user-info .name {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 14px;
        }

        .user-info .role {
            font-size: 12px;
            color: var(--text-light);
        }

        .logout-btn {
            background: var(--bg-color);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-light), var(--shadow-dark);
            color: var(--text-light);
            cursor: pointer;
            transition: var(--transition);
        }

        .logout-btn:hover {
            box-shadow: var(--shadow-inset);
            color: var(--primary);
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 30px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 10px;
        }

        .header h1 {
            color: var(--text-dark);
            font-size: 28px;
            font-weight: 700;
        }

        .date-display {
            background: var(--bg-color);
            color: var(--text-dark);
            padding: 12px 20px;
            border-radius: var(--border-radius-small);
            box-shadow: var(--shadow-light), var(--shadow-dark);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        /* Welcome Card */
        .welcome-card {
            background: var(--bg-color);
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow-light), var(--shadow-dark);
            display: flex;
            align-items: center;
            gap: 25px;
            transition: var(--transition);
        }

        .welcome-card:hover {
            box-shadow: var(--shadow-inset-light);
        }

        .welcome-icon {
            width: 80px;
            height: 80px;
            background: var(--bg-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-light), var(--shadow-dark);
        }

        .welcome-icon i {
            font-size: 32px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .welcome-text h2 {
            color: var(--text-dark);
            margin-bottom: 10px;
            font-size: 24px;
        }

        .welcome-text p {
            color: var(--text-light);
            line-height: 1.6;
        }

        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }

        .stat-card {
            background: var(--bg-color);
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--shadow-light), var(--shadow-dark);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: var(--transition);
        }

        .stat-card:hover {
            box-shadow: var(--shadow-inset-light);
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: var(--border-radius-small);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-light), var(--shadow-dark);
            font-size: 28px;
        }

        .stat-1 .stat-icon {
            background: var(--bg-color);
            color: var(--primary);
        }

        .stat-2 .stat-icon {
            background: var(--bg-color);
            color: var(--accent);
        }

        .stat-3 .stat-icon {
            background: var(--bg-color);
            color: var(--success);
        }

        .stat-info h3 {
            font-size: 28px;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .stat-info p {
            color: var(--text-light);
            font-size: 14px;
        }

        /* Quick Actions Section */
        .quick-actions-section {
            background: var(--bg-color);
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow-light), var(--shadow-dark);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .section-header h2 {
            color: var(--text-dark);
            font-size: 22px;
            font-weight: 700;
        }

        .view-all-btn {
            background: var(--bg-color);
            color: var(--primary);
            border: none;
            padding: 10px 20px;
            border-radius: var(--border-radius-small);
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: var(--shadow-light), var(--shadow-dark);
            font-size: 14px;
        }

        .view-all-btn:hover {
            box-shadow: var(--shadow-inset);
            color: var(--primary-dark);
        }

        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .quick-action-card {
            background: var(--bg-color);
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--shadow-light), var(--shadow-dark);
            transition: var(--transition);
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .quick-action-card:hover {
            box-shadow: var(--shadow-inset-light);
            transform: translateY(-5px);
        }

        .quick-action-icon {
            width: 70px;
            height: 70px;
            margin-bottom: 20px;
            background: var(--bg-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-light), var(--shadow-dark);
        }

        .quick-action-icon i {
            font-size: 28px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .quick-action-card h3 {
            color: var(--text-dark);
            margin-bottom: 10px;
            font-size: 18px;
        }

        .quick-action-card p {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .quick-action-btn {
            background: var(--bg-color);
            color: var(--primary);
            border: none;
            padding: 12px 24px;
            border-radius: var(--border-radius-small);
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            width: 100%;
            box-shadow: var(--shadow-light), var(--shadow-dark);
        }

        .quick-action-btn:hover {
            box-shadow: var(--shadow-inset);
            color: var(--primary-dark);
        }

        /* Actions Grid */
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .action-card {
            background: var(--bg-color);
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow-light), var(--shadow-dark);
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
        }

        .action-card:hover {
            box-shadow: var(--shadow-inset-light);
            transform: translateY(-5px);
        }

        .action-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: var(--bg-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-light), var(--shadow-dark);
        }

        .action-icon i {
            font-size: 32px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .action-card h3 {
            color: var(--text-dark);
            margin-bottom: 12px;
            font-size: 20px;
        }

        .action-card p {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .action-btn {
            background: var(--bg-color);
            color: var(--primary);
            border: none;
            padding: 14px 24px;
            border-radius: var(--border-radius-small);
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            width: 100%;
            box-shadow: var(--shadow-light), var(--shadow-dark);
        }

        .action-btn:hover {
            box-shadow: var(--shadow-inset);
            color: var(--primary-dark);
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 25px;
            margin-top: 20px;
            color: var(--text-light);
            font-size: 14px;
            border-top: 1px solid var(--bg-dark);
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .sidebar {
                width: 240px;
            }
        }

        @media (max-width: 992px) {
            body {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                padding: 15px 0;
            }
            
            .sidebar-menu {
                display: flex;
                overflow-x: auto;
                padding: 0 10px;
            }
            
            .sidebar-menu li {
                border-left: none;
                border-bottom: 3px solid transparent;
                flex-shrink: 0;
                min-width: 160px;
            }
            
            .sidebar-menu li.active,
            .sidebar-menu li:hover {
                border-left: none;
                border-bottom: 3px solid var(--primary);
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }
            
            .stats-cards, .actions-grid, .quick-actions-grid {
                grid-template-columns: 1fr;
            }
            
            .welcome-card {
                flex-direction: column;
                text-align: center;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .date-display {
                align-self: stretch;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 15px;
                gap: 20px;
            }
            
            .welcome-card, .stat-card, .action-card, .quick-action-card {
                padding: 20px;
            }
            
            .sidebar-menu li {
                min-width: 140px;
                padding: 12px 20px;
            }
        }

        /* Animation Styles */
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

        .animate-card {
            animation: fadeInUp 0.6s ease-out;
        }

        /* JJCET Branding */
        .jjcet-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .jjcet-logo {
            width: 50px;
            height: 50px;
            background: var(--bg-color);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-light), var(--shadow-dark);
        }

        .jjcet-text {
            font-size: 30px;
            font-weight: 600;
            color: var(--primary);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <div class="jjcet-brand">
                <div class="jjcet-logo">
                    <i class="fas fa-university"></i>
                </div>
                <div class="jjcet-text">JJCET</div>
            </div>
        </div>
        
        <ul class="sidebar-menu">
            <li class="active"><i class="fas fa-home"></i> Dashboard</li>
            <li><i class="fas fa-bullhorn"></i> Circulars</li>
            <li><i class="fas fa-file-invoice-dollar"></i> Pay Slips</li>
            <li><i class="fas fa-chart-bar"></i> Reports</li>
            <li><i class="fas fa-users"></i> Students manage</li>
            <li><i class="fas fa-cog"></i> Settings</li>
        </ul>
        
        <!-- Fixed Sidebar Footer - Removed duplicate logout button -->
        <div class="sidebar-footer">
            <div class="user-avatar"><?php echo strtoupper(substr($full_name, 0, 1)); ?></div>
            <div class="user-info">
                <div class="name"><?php echo $full_name; ?></div>
                <div class="role"><?php echo ucfirst($user_type); ?></div>
            </div>
            <a href="logout.php" class="logout-btn" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Dashboard Overview</h1>
            <div class="date-display">
                <i class="far fa-calendar-alt"></i>
                <span id="current-date"></span>
            </div>
        </div>

        <!-- Fixed Welcome Card - Added complete welcome message -->
        <div class="welcome-card animate-card">
            <div class="welcome-icon">
                <i class="fas fa-crown"></i>
            </div>
            <div class="welcome-text">
                <h2>Welcome, <?php echo $full_name; ?>!</h2>
                <p>Here's your administrative dashboard where you can manage circulars, generate pay slips, and view system reports.</p>
            </div>
        </div>

        <!-- Quick Actions Section -->
        <div class="quick-actions-section animate-card">
            <div class="section-header">
                <h2>Quick Actions</h2>
                <button class="view-all-btn">View All Actions</button>
            </div>
            <div class="quick-actions-grid">
                <div class="action-card animate-card" onclick="window.location.href='admin_dashboard.php'">
                    <div class="action-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <h3>Pay Slip Generator</h3>
                    <p>Generate and manage employee pay slips efficiently</p>
                    <button class="action-btn">Generate Pay Slips</button>
                </div>
                <div class="quick-action-card" onclick="window.location.href='admin_dashboard.php'">
                    <div class="quick-action-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3>Circular Management</h3>
                    <p>Create, edit, and manage circulars for announcements and notifications</p>
                    <button class="quick-action-btn">Manage Circulars</button>
                </div>
                <div class="quick-action-card" onclick="window.location.href='student_management.php'">
                    <div class="quick-action-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Student Management</h3>
                    <p>Manage student records, enrollments, and academic information</p>
                    <button class="quick-action-btn">Manage Students</button>
                </div>
            </div>
        </div>

        <!-- Action Cards -->
        <div class="actions-grid">
            <div class="action-card animate-card" onclick="window.location.href='register.php'">
                <div class="action-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h3>Faculty Registration Manage</h3>
                <p>Register new faculty for your organization</p>
                <button class="action-btn">Manage Circulars</button>
            </div>
            <div class="action-card animate-card" onclick="window.location.href='circular.php'">
                <div class="action-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <h3>Pay Slip Generator</h3>
                <p>Generate and manage employee pay slips efficiently</p>
                <button class="action-btn">Generate Pay Slips</button>
            </div>
            <div class="action-card animate-card" onclick="window.location.href='view_reports.php'">
                <div class="action-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h3>View Reports</h3>
                <p>Access detailed reports and analytics for your system</p>
                <button class="action-btn">View Reports</button>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; 2025 JJCET - J.J. College of Engineering & Technology. All Rights Reserved.</p>
        </div>
    </div>

    <script>
        // Set current date
        const now = new Date();
        const options = { year: 'numeric', month: 'long', day: 'numeric', weekday: 'long' };
        document.getElementById('current-date').textContent = now.toLocaleDateString('en-US', options);
        
        // Add active class to sidebar items on click
        document.querySelectorAll('.sidebar-menu li').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.sidebar-menu li').forEach(li => {
                    li.classList.remove('active');
                });
                this.classList.add('active');
            });
        });
        
        // Add hover effects to cards
        document.querySelectorAll('.stat-card, .action-card, .quick-action-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Add loading animation to cards
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        // Apply initial styles for animation
        document.querySelectorAll('.stat-card, .action-card, .quick-action-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease, box-shadow 0.3s ease';
            observer.observe(card);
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
            
            // Update date every minute (time is static in this example)
            const dateElement = document.getElementById('current-date');
            if (dateElement) {
                dateElement.innerHTML = `<i class="far fa-calendar-alt"></i> ${now.toLocaleDateString('en-US', options)}`;
            }
        }

        // Update clock every minute
        setInterval(updateClock, 60000);

        // Quick action button functionality
        document.querySelectorAll('.quick-action-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                const card = this.closest('.quick-action-card');
                card.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    card.style.transform = 'translateY(-5px)';
                }, 150);
            });
        });

        // View All Actions button
        document.querySelector('.view-all-btn').addEventListener('click', function() {
            alert('Opening all available actions...');
            // In a real application, this would navigate to a comprehensive actions page
        });
    </script>
</body>
</html>