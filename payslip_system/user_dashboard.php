<?php
require_once 'config.php';
redirectIfNotLogged();

// Handle PDF deletion
if (isset($_POST['delete_pdf'])) {
    $pdf_id = $_POST['pdf_id'];
    
    // Verify the PDF belongs to the current user
    $check_stmt = $pdo->prepare("SELECT file_path FROM pdf_files WHERE id = ? AND assigned_to = ?");
    $check_stmt->execute([$pdf_id, $_SESSION['user_id']]);
    $pdf = $check_stmt->fetch();
    
    if ($pdf) {
        // Delete the file from server
        if (file_exists($pdf['file_path'])) {
            unlink($pdf['file_path']);
        }
        
        // Delete the record from database
        $delete_stmt = $pdo->prepare("DELETE FROM pdf_files WHERE id = ?");
        $delete_stmt->execute([$pdf_id]);
        
        $_SESSION['success_message'] = "PDF file deleted successfully!";
        header("Location: user_dashboard.php");
        exit();
    } else {
        $_SESSION['error_message'] = "PDF file not found or you don't have permission to delete it!";
    }
}

// Get selected month and year from request
$selected_month = $_GET['month'] ?? '';
$selected_year = $_GET['year'] ?? '';

// Create static years array (2023, 2024, 2025, etc.)
$available_years = [
    ['year' => '2028'],
    ['year' => '2027'],
    ['year' => '2026'],
    ['year' => '2025'],
    ['year' => '2024'],
    ['year' => '2023']
];

// Build query for PDFs with optional month/year filter
$pdf_query = "
    SELECT pf.id, pf.original_name, pf.file_path, pf.upload_date, pf.file_size, u.username as uploaded_by 
    FROM pdf_files pf 
    JOIN users u ON pf.uploaded_by = u.id 
    WHERE pf.assigned_to = ? 
";

$params = [$_SESSION['user_id']];

// Add month/year filter if selected
if (!empty($selected_month) && !empty($selected_year)) {
    $pdf_query .= " AND MONTH(pf.upload_date) = ? AND YEAR(pf.upload_date) = ?";
    $params[] = $selected_month;
    $params[] = $selected_year;
}

$pdf_query .= " ORDER BY pf.upload_date DESC";

// Get user's assigned PDFs
$stmt = $pdo->prepare($pdf_query);
$stmt->execute($params);
$pdfs = $stmt->fetchAll();

// Get user statistics (for selected period)
$stats_query = "
    SELECT COUNT(*) as total_files, SUM(file_size) as total_size 
    FROM pdf_files 
    WHERE assigned_to = ?
";

$stats_params = [$_SESSION['user_id']];

if (!empty($selected_month) && !empty($selected_year)) {
    $stats_query .= " AND MONTH(upload_date) = ? AND YEAR(upload_date) = ?";
    $stats_params[] = $selected_month;
    $stats_params[] = $selected_year;
}

$user_stats = $pdo->prepare($stats_query);
$user_stats->execute($stats_params);
$stats = $user_stats->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard - PDF Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #6c5ce7;
            --secondary-color: #a29bfe;
            --background-color: #e0e5ec;
            --text-color: #2d3436;
            --shadow-light: #ffffff;
            --shadow-dark: #b8bec9;
        }

        body {
            background-color: var(--background-color);
            color: var(--text-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        /* Neumorphism Base Styles */
        .neumorphic {
            background: var(--background-color);
            border-radius: 20px;
            box-shadow: 8px 8px 16px var(--shadow-dark),
                       -8px -8px 16px var(--shadow-light);
        }

        .neumorphic-inset {
            background: var(--background-color);
            border-radius: 15px;
            box-shadow: inset 4px 4px 8px var(--shadow-dark),
                       inset -4px -4px 8px var(--shadow-light);
        }

        .neumorphic-flat {
            background: var(--background-color);
            border-radius: 15px;
            box-shadow: 4px 4px 8px var(--shadow-dark),
                       -4px -4px 8px var(--shadow-light);
        }

        /* Sidebar */
        .sidebar {
            background: var(--background-color);
            min-height: 100vh;
            color: var(--text-color);
            border-right: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar .nav-link {
            color: var(--text-color);
            padding: 15px 20px;
            margin: 5px 10px;
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover {
            background: var(--background-color);
            box-shadow: inset 4px 4px 8px var(--shadow-dark),
                       inset -4px -4px 8px var(--shadow-light);
            color: var(--primary-color);
        }

        .sidebar .nav-link.active {
            background: var(--primary-color);
            color: white;
            box-shadow: 4px 4px 8px var(--shadow-dark),
                       -4px -4px 8px var(--shadow-light);
        }

        /* Navbar */
        .navbar {
            background: var(--background-color) !important;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .navbar-brand, .navbar-text {
            color: var(--text-color) !important;
        }

        /* Cards */
        .stat-card {
            border-radius: 20px;
            transition: all 0.3s ease;
            border: none;
            background: var(--background-color);
            box-shadow: 8px 8px 16px var(--shadow-dark),
                       -8px -8px 16px var(--shadow-light);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 12px 12px 24px var(--shadow-dark),
                       -12px -12px 24px var(--shadow-light);
        }

        .stat-card.bg-primary {
            background: linear-gradient(145deg, var(--primary-color), var(--secondary-color)) !important;
        }

        .stat-card.bg-success {
            background: linear-gradient(145deg, #00b894, #55efc4) !important;
        }

        .main-card {
            border-radius: 25px;
            border: none;
            background: var(--background-color);
            box-shadow: 12px 12px 24px var(--shadow-dark),
                       -12px -12px 24px var(--shadow-light);
        }

        .card-header {
            background: var(--background-color) !important;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            border-radius: 25px 25px 0 0 !important;
            padding: 20px 25px;
        }

        /* Filter Section */
        .filter-section {
            background: var(--background-color);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 8px 8px 16px var(--shadow-dark),
                       -8px -8px 16px var(--shadow-light);
        }

        /* Form Controls */
        .form-select, .form-control {
            background: var(--background-color) !important;
            border: none !important;
            border-radius: 15px !important;
            box-shadow: inset 4px 4px 8px var(--shadow-dark),
                       inset -4px -4px 8px var(--shadow-light) !important;
            color: var(--text-color) !important;
            padding: 12px 20px !important;
        }

        .form-select:focus, .form-control:focus {
            box-shadow: inset 4px 4px 8px var(--shadow-dark),
                       inset -4px -4px 8px var(--shadow-light),
                       0 0 0 2px var(--primary-color) !important;
        }

        /* Buttons */
        .btn {
            border: none;
            border-radius: 15px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(145deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 4px 4px 8px var(--shadow-dark),
                       -4px -4px 8px var(--shadow-light);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 6px 6px 12px var(--shadow-dark),
                       -6px -6px 12px var(--shadow-light);
        }

        .btn-secondary {
            background: var(--background-color);
            color: var(--text-color);
            box-shadow: 4px 4px 8px var(--shadow-dark),
                       -4px -4px 8px var(--shadow-light);
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 6px 6px 12px var(--shadow-dark),
                       -6px -6px 12px var(--shadow-light);
        }

        .btn-info {
            background: linear-gradient(145deg, #00cec9, #00b894);
            color: white;
            box-shadow: 4px 4px 8px var(--shadow-dark),
                       -4px -4px 8px var(--shadow-light);
        }

        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: 6px 6px 12px var(--shadow-dark),
                       -6px -6px 12px var(--shadow-light);
        }

        .btn-danger {
            background: linear-gradient(145deg, #e17055, #d63031);
            color: white;
            box-shadow: 4px 4px 8px var(--shadow-dark),
                       -4px -4px 8px var(--shadow-light);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 6px 6px 12px var(--shadow-dark),
                       -6px -6px 12px var(--shadow-light);
        }

        .btn-sm {
            padding: 8px 15px;
            border-radius: 12px;
        }

        /* Table */
        .table {
            background: var(--background-color);
            border-radius: 15px;
            overflow: hidden;
        }

        .table th {
            background: var(--background-color);
            border-bottom: 2px solid rgba(255,255,255,0.1);
            font-weight: 600;
            padding: 15px;
        }

        .table td {
            padding: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            background: var(--background-color);
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(255,255,255,0.02);
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 15px;
            box-shadow: 4px 4px 8px var(--shadow-dark),
                       -4px -4px 8px var(--shadow-light);
        }

        .alert-success {
            background: linear-gradient(145deg, #00b894, #55efc4);
            color: white;
        }

        .alert-danger {
            background: linear-gradient(145deg, #e17055, #d63031);
            color: white;
        }

        .alert-info {
            background: var(--background-color);
            color: var(--text-color);
            box-shadow: inset 4px 4px 8px var(--shadow-dark),
                       inset -4px -4px 8px var(--shadow-light);
        }

        /* Badge */
        .badge {
            border: none;
            border-radius: 10px;
            padding: 8px 15px;
            font-weight: 600;
        }

        .badge.bg-info {
            background: linear-gradient(145deg, #74b9ff, #0984e3) !important;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        /* Icons */
        .fas, .fab {
            filter: drop-shadow(1px 1px 2px rgba(0,0,0,0.1));
        }

        /* Preview Modal */
        .modal-content {
            background: var(--background-color);
            border-radius: 20px;
            border: none;
            box-shadow: 12px 12px 24px var(--shadow-dark),
                       -12px -12px 24px var(--shadow-light);
        }

        .modal-header {
            background: var(--background-color);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px 20px 0 0;
        }

        .modal-body {
            padding: 0;
        }

        .pdf-preview-container {
            width: 100%;
            height: 70vh;
            border-radius: 0 0 20px 20px;
            overflow: hidden;
        }

        .pdf-preview-iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
            }
            
            .stat-card {
                margin-bottom: 20px;
            }
            
            .action-buttons {
                flex-direction: column;
            }

            .pdf-preview-container {
                height: 50vh;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-4 text-center">
                    <div class="neumorphic-inset p-3 mb-3">
                        <h4 class="mb-1 fw-bold" style="color: var(--primary-color);">Salary Slip Manager</h4>
                        <p class="text-muted mb-0 small">User Panel</p>
                    </div>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="userboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i>Back to Dashboard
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
            <div class="col-md-9 col-lg-10 ml-sm-auto p-0">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg">
                    <div class="container-fluid">
                        <span class="navbar-brand fw-bold">Welcome, <?php echo $_SESSION['username']; ?></span>
                        <div class="d-flex">
                            <span class="navbar-text">
                                <i class="fas fa-user me-2"></i><?php echo $_SESSION['email']; ?>
                            </span>
                        </div>
                    </div>
                </nav>

                <div class="container-fluid mt-4">
                    <!-- Display Messages -->
                    <?php if (isset($_SESSION['success_message'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?php echo $_SESSION['success_message']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['success_message']); ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error_message'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?php echo $_SESSION['error_message']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['error_message']); ?>
                    <?php endif; ?>

                    <!-- Filter Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="filter-section">
                                <h5 class="fw-bold mb-4"><i class="fas fa-filter me-2"></i>Filter Pay Slip </h5>
                                <form method="GET" class="row g-3 align-items-end">
                                    <div class="col-md-3">
                                        <label for="month" class="form-label fw-semibold">Month</label>
                                        <select class="form-select" id="month" name="month">
                                            <option value="">All Months</option>
                                            <option value="01" <?php echo $selected_month == '01' ? 'selected' : ''; ?>>January</option>
                                            <option value="02" <?php echo $selected_month == '02' ? 'selected' : ''; ?>>February</option>
                                            <option value="03" <?php echo $selected_month == '03' ? 'selected' : ''; ?>>March</option>
                                            <option value="04" <?php echo $selected_month == '04' ? 'selected' : ''; ?>>April</option>
                                            <option value="05" <?php echo $selected_month == '05' ? 'selected' : ''; ?>>May</option>
                                            <option value="06" <?php echo $selected_month == '06' ? 'selected' : ''; ?>>June</option>
                                            <option value="07" <?php echo $selected_month == '07' ? 'selected' : ''; ?>>July</option>
                                            <option value="08" <?php echo $selected_month == '08' ? 'selected' : ''; ?>>August</option>
                                            <option value="09" <?php echo $selected_month == '09' ? 'selected' : ''; ?>>September</option>
                                            <option value="10" <?php echo $selected_month == '10' ? 'selected' : ''; ?>>October</option>
                                            <option value="11" <?php echo $selected_month == '11' ? 'selected' : ''; ?>>November</option>
                                            <option value="12" <?php echo $selected_month == '12' ? 'selected' : ''; ?>>December</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="year" class="form-label fw-semibold">Year</label>
                                        <select class="form-select" id="year" name="year">
                                            <option value="">All Years</option>
                                            <?php foreach ($available_years as $year_data): ?>
                                                <option value="<?php echo $year_data['year']; ?>" 
                                                    <?php echo $selected_year == $year_data['year'] ? 'selected' : ''; ?>>
                                                    <?php echo $year_data['year']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search me-2"></i>Apply Filter
                                        </button>
                                        <a href="user_dashboard.php" class="btn btn-secondary">
                                            <i class="fas fa-times me-2"></i>Clear Filter
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card stat-card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h2 class="fw-bold"><?php echo $stats['total_files']; ?></h2>
                                            <p class="mb-0">Assigned Files</p>
                                        </div>
                                        <div class="display-4">
                                            <i class="fas fa-file-pdf"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card stat-card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h2 class="fw-bold"><?php echo round($stats['total_size'] / (1024*1024), 2); ?> MB</h2>
                                            <p class="mb-0">Total Storage Used</p>
                                        </div>
                                        <div class="display-4">
                                            <i class="fas fa-database"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PDF Files Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card main-card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 fw-bold"><i class="fas fa-file-pdf me-2"></i>Payslip PDF Files</h5>
                                    <?php if (!empty($selected_month) && !empty($selected_year)): ?>
                                        <span class="badge bg-info">
                                            <i class="fas fa-calendar me-1"></i>
                                            Showing: <?php echo date('F Y', mktime(0, 0, 0, $selected_month, 1, $selected_year)); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body">
                                    <?php if (count($pdfs) > 0): ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>File Name</th>
                                                        <th>Uploaded By</th>
                                                        <th>Upload Date</th>
                                                        <th>Size</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($pdfs as $pdf): ?>
                                                    <tr>
                                                        <td>
                                                            <i class="fas fa-file-pdf text-danger me-2"></i>
                                                            <strong><?php echo htmlspecialchars($pdf['original_name']); ?></strong>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($pdf['uploaded_by']); ?></td>
                                                        <td><?php echo date('M j, Y g:i A', strtotime($pdf['upload_date'])); ?></td>
                                                        <td><span class="badge bg-secondary"><?php echo round($pdf['file_size'] / 1024, 2); ?> KB</span></td>
                                                        <td>
                                                            <div class="action-buttons">
                                                                <!-- Preview Button -->
                                                                <button type="button" class="btn btn-sm btn-info preview-pdf" 
                                                                        data-pdf-path="<?php echo htmlspecialchars($pdf['file_path']); ?>"
                                                                        data-pdf-name="<?php echo htmlspecialchars($pdf['original_name']); ?>">
                                                                    <i class="fas fa-eye me-1"></i>Preview
                                                                </button>
                                                                <!-- Download Button -->
                                                                <a href="<?php echo $pdf['file_path']; ?>" class="btn btn-sm btn-primary" target="_blank" download="<?php echo htmlspecialchars($pdf['original_name']); ?>">
                                                                    <i class="fas fa-download me-1"></i>Download
                                                                </a>
                                                                <!-- Delete Button -->
                                                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this PDF file? This action cannot be undone.');">
                                                                    <input type="hidden" name="pdf_id" value="<?php echo $pdf['id']; ?>">
                                                                    <button type="submit" name="delete_pdf" class="btn btn-sm btn-danger">
                                                                        <i class="fas fa-trash me-1"></i>Delete
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-info text-center py-5">
                                            <i class="fas fa-info-circle fa-3x mb-3" style="color: var(--primary-color);"></i>
                                            <h4 class="fw-bold">No PDF files found.</h4>
                                            <p class="mb-0">
                                                <?php if (!empty($selected_month) && !empty($selected_year)): ?>
                                                    No PDF files assigned to you for <?php echo date('F Y', mktime(0, 0, 0, $selected_month, 1, $selected_year)); ?>.
                                                <?php else: ?>
                                                    No PDF files assigned to you yet.
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PDF Preview Modal -->
    <div class="modal fade" id="pdfPreviewModal" tabindex="-1" aria-labelledby="pdfPreviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="pdfPreviewModalLabel">
                        <i class="fas fa-file-pdf text-danger me-2"></i>
                        <span id="pdfPreviewTitle">PDF Preview</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="pdf-preview-container">
                        <iframe id="pdfPreviewFrame" class="pdf-preview-iframe" src=""></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Add smooth animations
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.stat-card, .main-card, .filter-section');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // PDF Preview functionality
        document.addEventListener('DOMContentLoaded', function() {
            const previewButtons = document.querySelectorAll('.preview-pdf');
            const pdfPreviewModal = new bootstrap.Modal(document.getElementById('pdfPreviewModal'));
            const pdfPreviewFrame = document.getElementById('pdfPreviewFrame');
            const pdfPreviewTitle = document.getElementById('pdfPreviewTitle');

            previewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const pdfPath = this.getAttribute('data-pdf-path');
                    const pdfName = this.getAttribute('data-pdf-name');
                    
                    // Set the PDF file in the iframe
                    pdfPreviewFrame.src = pdfPath;
                    pdfPreviewTitle.textContent = pdfName;
                    
                    // Show the modal
                    pdfPreviewModal.show();
                });
            });

            // Clear iframe source when modal is hidden to stop PDF rendering
            document.getElementById('pdfPreviewModal').addEventListener('hidden.bs.modal', function () {
                pdfPreviewFrame.src = '';
            });
        });
    </script>
</body>
</html>