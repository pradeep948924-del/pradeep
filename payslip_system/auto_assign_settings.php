<?php
require_once 'config.php';
redirectIfNotLogged();
redirectIfNotAdmin();

// Handle settings update
$message = '';
if ($_POST && isset($_POST['assignment_method'])) {
    $assignment_method = $_POST['assignment_method'];
    $specific_user = $_POST['specific_user'] ?? null;
    
    // In a real application, you would save these settings to the database
    // For now, we'll use session to demonstrate
    $_SESSION['auto_assign_method'] = $assignment_method;
    $_SESSION['auto_assign_user'] = $specific_user;
    
    $message = '<div class="alert alert-success">Auto-assignment settings updated successfully!</div>';
}

// Get current settings (default to first user if not set)
$current_method = $_SESSION['auto_assign_method'] ?? 'first_user';
$current_user = $_SESSION['auto_assign_user'] ?? null;

// Get all users
$users = $pdo->query("SELECT id, username, email FROM users WHERE user_type = 'user'")->fetchAll();

// Get user statistics for smart assignment
$user_stats = $pdo->query("
    SELECT u.id, u.username, u.email, COUNT(pf.id) as file_count, COALESCE(SUM(pf.file_size), 0) as total_size
    FROM users u 
    LEFT JOIN pdf_files pf ON u.id = pf.assigned_to 
    WHERE u.user_type = 'user'
    GROUP BY u.id
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Auto Assign Settings - PDF Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            background: #2c3e50;
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: #bdc3c7;
            padding: 15px 20px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: #34495e;
        }
        .method-card {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            transition: all 0.3s;
            cursor: pointer;
        }
        .method-card:hover {
            border-color: #007bff;
            transform: translateY(-2px);
        }
        .method-card.selected {
            border-color: #007bff;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-4">
                    <h4 class="text-center">PDF Manager</h4>
                    <p class="text-center text-muted">Admin Panel</p>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="admin_dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="auto_assign_settings.php">
                            <i class="fas fa-cogs me-2"></i>Auto Assign Settings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_management.php">
                            <i class="fas fa-users me-2"></i>User Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 ml-sm-auto">
                <!-- Navbar -->
                <nav class="navbar navbar-light bg-light">
                    <div class="container-fluid">
                        <span class="navbar-brand">Auto Assignment Settings</span>
                        <div class="d-flex">
                            <span class="navbar-text me-3">
                                <i class="fas fa-user me-1"></i><?php echo $_SESSION['username']; ?>
                            </span>
                        </div>
                    </div>
                </nav>

                <div class="container-fluid mt-4">
                    <?php echo $message; ?>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="fas fa-robot me-2"></i>Automatic Assignment Configuration</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" id="settingsForm">
                                        <div class="mb-4">
                                            <h6>Select Assignment Method:</h6>
                                            
                                            <!-- Method 1: First User -->
                                            <div class="method-card p-3 mb-3 <?php echo $current_method == 'first_user' ? 'selected' : ''; ?>" onclick="selectMethod('first_user')">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="assignment_method" id="first_user" value="first_user" <?php echo $current_method == 'first_user' ? 'checked' : ''; ?>>
                                                    <label class="form-check-label fw-bold" for="first_user">
                                                        First User in List
                                                    </label>
                                                </div>
                                                <p class="text-muted mb-0 mt-2">
                                                    Always assign to the first user in the system (by registration date).
                                                </p>
                                            </div>

                                            <!-- Method 2: Specific User -->
                                            <div class="method-card p-3 mb-3 <?php echo $current_method == 'specific_user' ? 'selected' : ''; ?>" onclick="selectMethod('specific_user')">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="assignment_method" id="specific_user" value="specific_user" <?php echo $current_method == 'specific_user' ? 'checked' : ''; ?>>
                                                    <label class="form-check-label fw-bold" for="specific_user">
                                                        Specific User
                                                    </label>
                                                </div>
                                                <p class="text-muted mb-2 mt-2">
                                                    Always assign to a specific user of your choice.
                                                </p>
                                                <select name="specific_user" class="form-control mt-2" id="userSelect" <?php echo $current_method != 'specific_user' ? 'disabled' : ''; ?>>
                                                    <option value="">Select User</option>
                                                    <?php foreach ($users as $user): ?>
                                                        <option value="<?php echo $user['id']; ?>" <?php echo $current_user == $user['id'] ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($user['username']); ?> (<?php echo htmlspecialchars($user['email']); ?>)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <!-- Method 3: Least Files -->
                                            <div class="method-card p-3 mb-3 <?php echo $current_method == 'least_files' ? 'selected' : ''; ?>" onclick="selectMethod('least_files')">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="assignment_method" id="least_files" value="least_files" <?php echo $current_method == 'least_files' ? 'checked' : ''; ?>>
                                                    <label class="form-check-label fw-bold" for="least_files">
                                                        User with Least Files
                                                    </label>
                                                </div>
                                                <p class="text-muted mb-0 mt-2">
                                                    Automatically assign to the user who has the fewest PDF files.
                                                </p>
                                            </div>

                                            <!-- Method 4: Round Robin -->
                                            <div class="method-card p-3 mb-3 <?php echo $current_method == 'round_robin' ? 'selected' : ''; ?>" onclick="selectMethod('round_robin')">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="assignment_method" id="round_robin" value="round_robin" <?php echo $current_method == 'round_robin' ? 'checked' : ''; ?>>
                                                    <label class="form-check-label fw-bold" for="round_robin">
                                                        Round Robin
                                                    </label>
                                                </div>
                                                <p class="text-muted mb-0 mt-2">
                                                    Distribute files evenly among all users in sequence.
                                                </p>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i class="fas fa-save me-2"></i>Save Settings
                                        </button>
                                        <a href="admin_dashboard.php" class="btn btn-secondary btn-lg">
                                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                                        </a>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <!-- User Statistics -->
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>User Statistics</h6>
                                </div>
                                <div class="card-body">
                                    <?php if (count($user_stats) > 0): ?>
                                        <?php foreach ($user_stats as $user): ?>
                                            <div class="mb-3 p-2 border rounded">
                                                <div class="fw-bold"><?php echo htmlspecialchars($user['username']); ?></div>
                                                <small class="text-muted">Files: <?php echo $user['file_count']; ?></small><br>
                                                <small class="text-muted">Size: <?php echo round($user['total_size'] / (1024*1024), 2); ?> MB</small>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-muted">No users found.</p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Current Assignment Info -->
                            <div class="card mt-3">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Current Assignment</h6>
                                </div>
                                <div class="card-body">
                                    <?php
                                    $current_assigned_user = null;
                                    if ($current_method == 'first_user' && count($users) > 0) {
                                        $current_assigned_user = $users[0];
                                    } elseif ($current_method == 'specific_user' && $current_user) {
                                        foreach ($users as $user) {
                                            if ($user['id'] == $current_user) {
                                                $current_assigned_user = $user;
                                                break;
                                            }
                                        }
                                    } elseif ($current_method == 'least_files' && count($user_stats) > 0) {
                                        // Find user with least files
                                        usort($user_stats, function($a, $b) {
                                            return $a['file_count'] - $b['file_count'];
                                        });
                                        $current_assigned_user = $user_stats[0];
                                    } elseif ($current_method == 'round_robin' && count($users) > 0) {
                                        // Simple round robin - use first user for demo
                                        $current_assigned_user = $users[0];
                                    }
                                    ?>

                                    <?php if ($current_assigned_user): ?>
                                        <p class="mb-1"><strong>Method:</strong> <?php echo ucfirst(str_replace('_', ' ', $current_method)); ?></p>
                                        <p class="mb-0"><strong>User:</strong> <?php echo htmlspecialchars($current_assigned_user['username']); ?></p>
                                        <p class="mb-0"><strong>Email:</strong> <?php echo htmlspecialchars($current_assigned_user['email']); ?></p>
                                    <?php else: ?>
                                        <p class="text-muted mb-0">No assignment configured.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectMethod(method) {
            // Update radio button
            document.getElementById(method).checked = true;
            
            // Update card styles
            document.querySelectorAll('.method-card').forEach(card => {
                card.classList.remove('selected');
            });
            event.currentTarget.classList.add('selected');
            
            // Enable/disable user select
            const userSelect = document.getElementById('userSelect');
            if (method === 'specific_user') {
                userSelect.disabled = false;
            } else {
                userSelect.disabled = true;
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            const currentMethod = '<?php echo $current_method; ?>';
            if (currentMethod) {
                selectMethod(currentMethod);
            }
        });
    </script>
</body>
</html>