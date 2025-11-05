<?php
require_once 'config.php';
redirectIfNotLogged();
redirectIfNotAdmin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf_files'])) {
    $file_count = count($_FILES['pdf_files']['name']);
    $uploaded = 0;
    $errors = [];

    if ($file_count > MAX_FILES_PER_UPLOAD) {
        $message = '<div class="alert alert-danger">You can upload up to '.MAX_FILES_PER_UPLOAD.' files.</div>';
    } else {
        for ($i=0; $i<$file_count; $i++) {
            if ($_FILES['pdf_files']['error'][$i] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['pdf_files']['tmp_name'][$i];
                $name = $_FILES['pdf_files']['name'][$i];
                $type = $_FILES['pdf_files']['type'][$i];
                $size = $_FILES['pdf_files']['size'][$i];

                if (in_array($type, ALLOWED_TYPES) && $size <= MAX_FILE_SIZE) {
                    $username = strtolower(explode('_', $name)[0]);
                    $stmt = $pdo->prepare("SELECT id FROM users WHERE LOWER(username)=?");
                    $stmt->execute([$username]);
                    $user = $stmt->fetch();

                    if (!$user) {
                        $errors[] = "No user found for: $name";
                        continue;
                    }

                    $assigned_to = $user['id'];
                    $ext = pathinfo($name, PATHINFO_EXTENSION);
                    $unique = uniqid().'_'.time().'.'.$ext;
                    $path = UPLOAD_DIR.$unique;
                    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0777, true);

                    if (move_uploaded_file($tmp, $path)) {
                        $stmt = $pdo->prepare("INSERT INTO pdf_files (filename, original_name, file_path, file_size, uploaded_by, assigned_to)
                            VALUES (?,?,?,?,?,?)");
                        $stmt->execute([$unique, $name, $path, $size, $_SESSION['user_id'], $assigned_to]);
                        $uploaded++;
                    } else {
                        $errors[] = "Move failed: $name";
                    }
                } else {
                    $errors[] = "Invalid type/size: $name";
                }
            } else {
                $errors[] = "Upload error for: ".$_FILES['pdf_files']['name'][$i];
            }
        }

        $message = "<div class='alert alert-success'>$uploaded file(s) uploaded.</div>";
        if (!empty($errors))
            $message .= "<div class='alert alert-warning'>".implode('<br>', $errors)."</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pay Slip Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #6c5ce7;
            --primary-dark: #5649c4;
            --secondary-color: #a29bfe;
            --background-color: #ebecf0;
            --text-color: #2d3436;
            --text-light: #636e72;
            --shadow-light: #ffffff;
            --shadow-dark: #b8bec9;
            --success-color: #00b894;
            --warning-color: #fdcb6e;
            --danger-color: #e17055;
            --card-radius: 25px;
            --element-radius: 15px;
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body {
            background-color: var(--background-color);
            color: var(--text-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 20px;
            overflow-x: hidden;
        }

        /* Enhanced Neumorphism Base Styles */
        .neumorphic {
            background: var(--background-color);
            border-radius: var(--card-radius);
            box-shadow: 12px 12px 24px var(--shadow-dark),
                       -12px -12px 24px var(--shadow-light);
            transition: var(--transition);
        }

        .neumorphic:hover {
            box-shadow: 16px 16px 32px var(--shadow-dark),
                       -16px -16px 32px var(--shadow-light);
        }

        .neumorphic-inset {
            background: var(--background-color);
            border-radius: var(--element-radius);
            box-shadow: inset 6px 6px 12px var(--shadow-dark),
                       inset -6px -6px 12px var(--shadow-light);
        }

        .neumorphic-pressed {
            box-shadow: inset 6px 6px 12px var(--shadow-dark),
                       inset -6px -6px 12px var(--shadow-light) !important;
        }

        /* Header Section */
        .header-section {
            background: var(--background-color);
            border-radius: var(--card-radius);
            padding: 35px;
            margin-bottom: 35px;
            position: relative;
            overflow: hidden;
        }

        .header-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: var(--card-radius) var(--card-radius) 0 0;
        }

        /* Enhanced Cards */
        .main-card {
            border-radius: var(--card-radius);
            border: none;
            background: var(--background-color);
            margin-bottom: 35px;
            transition: var(--transition);
            transform: translateY(0);
        }

        .main-card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            background: var(--background-color) !important;
            border-bottom: 2px solid rgba(255,255,255,0.3);
            border-radius: var(--card-radius) var(--card-radius) 0 0 !important;
            padding: 25px 30px;
            position: relative;
        }

        .card-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 30px;
            right: 30px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
        }

        .card-body {
            padding: 35px;
        }

        /* Enhanced Form Controls */
        .form-control, .form-select {
            background: var(--background-color) !important;
            border: none !important;
            border-radius: var(--element-radius) !important;
            box-shadow: inset 4px 4px 8px var(--shadow-dark),
                       inset -4px -4px 8px var(--shadow-light) !important;
            color: var(--text-color) !important;
            padding: 15px 20px !important;
            transition: var(--transition);
            font-size: 15px;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: inset 4px 4px 8px var(--shadow-dark),
                       inset -4px -4px 8px var(--shadow-light),
                       0 0 0 3px rgba(108, 92, 231, 0.2) !important;
            outline: none;
            transform: scale(1.02);
        }

        /* Enhanced Buttons */
        .btn {
            border: none;
            border-radius: var(--element-radius);
            padding: 15px 30px;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            font-size: 15px;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: var(--transition);
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(145deg, var(--primary-color), var(--primary-dark));
            color: white;
            box-shadow: 6px 6px 12px var(--shadow-dark),
                       -6px -6px 12px var(--shadow-light);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 10px 10px 20px var(--shadow-dark),
                       -10px -10px 20px var(--shadow-light);
        }

        .btn-primary:active {
            transform: translateY(-1px);
            box-shadow: inset 4px 4px 8px var(--shadow-dark),
                       inset -4px -4px 8px var(--shadow-light);
        }

        .btn-danger {
            background: linear-gradient(145deg, var(--danger-color), #030441ff);
            color: white;
            box-shadow: 6px 6px 12px var(--shadow-dark),
                       -6px -6px 12px var(--shadow-light);
        }

        .btn-danger:hover {
            transform: translateY(-3px);
            box-shadow: 10px 10px 20px var(--shadow-dark),
                       -10px -10px 20px var(--shadow-light);
        }

        .btn-success {
            background: linear-gradient(145deg, var(--success-color), #00a085);
            color: white;
            box-shadow: 6px 6px 12px var(--shadow-dark),
                       -6px -6px 12px var(--shadow-light);
        }

        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 10px 10px 20px var(--shadow-dark),
                       -10px -10px 20px var(--shadow-light);
        }

        /* Enhanced Table */
        .table {
            background: var(--background-color);
            border-radius: var(--element-radius);
            overflow: hidden;
            margin-bottom: 0;
            box-shadow: inset 4px 4px 8px var(--shadow-dark),
                       inset -4px -4px 8px var(--shadow-light);
        }

        .table th {
            background: linear-gradient(145deg, var(--primary-color), var(--primary-dark));
            border: none;
            font-weight: 600;
            padding: 20px 25px;
            color: white;
            position: relative;
        }

        .table th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 25px;
            right: 25px;
            height: 1px;
            background: rgba(255,255,255,0.3);
        }

        .table td {
            padding: 18px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: var(--background-color);
            transition: var(--transition);
        }

        .table tbody tr:hover td {
            background: rgba(108, 92, 231, 0.05);
            transform: scale(1.01);
            box-shadow: 4px 4px 8px var(--shadow-dark),
                       -4px -4px 8px var(--shadow-light);
        }

        /* Enhanced Alerts */
        .alert {
            border: none;
            border-radius: var(--element-radius);
            box-shadow: 6px 6px 12px var(--shadow-dark),
                       -6px -6px 12px var(--shadow-light);
            padding: 20px 25px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .alert::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: currentColor;
            opacity: 0.6;
        }

        .alert-success {
            background: linear-gradient(145deg, var(--success-color), #00a085);
            color: white;
        }

        .alert-danger {
            background: linear-gradient(145deg, var(--danger-color), #d63031);
            color: white;
        }

        .alert-warning {
            background: linear-gradient(145deg, var(--warning-color), #fdbb43);
            color: var(--text-color);
        }

        /* Enhanced Badge */
        .badge {
            border: none;
            border-radius: 10px;
            padding: 8px 15px;
            font-weight: 600;
            box-shadow: 3px 3px 6px var(--shadow-dark),
                       -3px -3px 6px var(--shadow-light);
        }

        /* Enhanced File Upload Area */
        .file-upload-area {
            border: 3px dashed rgba(108, 92, 231, 0.2);
            border-radius: var(--card-radius);
            padding: 50px;
            text-align: center;
            transition: var(--transition);
            background: var(--background-color);
            box-shadow: inset 6px 6px 12px var(--shadow-dark),
                       inset -6px -6px 12px var(--shadow-light);
            position: relative;
            cursor: pointer;
        }

        .file-upload-area:hover {
            border-color: var(--primary-color);
            box-shadow: inset 6px 6px 12px var(--shadow-dark),
                       inset -6px -6px 12px var(--shadow-light),
                       0 0 0 3px rgba(108, 92, 231, 0.1);
            transform: scale(1.01);
        }

        .file-upload-area.dragover {
            border-color: var(--success-color);
            background: rgba(0, 184, 148, 0.05);
            box-shadow: inset 6px 6px 12px var(--shadow-dark),
                       inset -6px -6px 12px var(--shadow-light),
                       0 0 0 3px rgba(0, 184, 148, 0.2);
        }

        .file-input {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        /* Enhanced Code styling */
        code {
            background: var(--background-color);
            padding: 10px 15px;
            border-radius: var(--element-radius);
            box-shadow: inset 3px 3px 6px var(--shadow-dark),
                       inset -3px -3px 6px var(--shadow-light);
            color: var(--primary-color);
            font-weight: 600;
            font-size: 14px;
        }

        /* Enhanced Admin Badge */
        .admin-badge {
            background: linear-gradient(145deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 10px 20px;
            border-radius: 15px;
            font-size: 0.85em;
            box-shadow: 4px 4px 8px var(--shadow-dark),
                       -4px -4px 8px var(--shadow-light);
            position: relative;
            overflow: hidden;
        }

        .admin-badge::before {
            content: '⚡';
            margin-right: 5px;
            animation: pulse 2s infinite;
        }

        /* Enhanced Icons */
        .fas, .fab {
            filter: drop-shadow(2px 2px 3px rgba(0,0,0,0.1));
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .header-section, .card-body {
                padding: 25px;
            }
            
            .file-upload-area {
                padding: 30px;
            }
            
            .table-responsive {
                border-radius: var(--element-radius);
                box-shadow: inset 4px 4px 8px var(--shadow-dark),
                           inset -4px -4px 8px var(--shadow-light);
            }
        }

        /* Animations */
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

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .animate-fade-in {
            animation: fadeInUp 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        /* Loading state */
        .loading {
            position: relative;
            overflow: hidden;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 1.5s infinite;
        }

        /* Stats Cards */
        .stats-card {
            padding: 25px;
            text-align: center;
            border-radius: var(--card-radius);
            transition: var(--transition);
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-number {
            font-size: 2.5em;
            font-weight: 700;
            margin: 10px 0;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--background-color);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header-section neumorphic animate-fade-in">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="fw-bold mb-3" style="color: var(--primary-color);">
                        <i class="fas fa-file-invoice-dollar"></i>Payslip Dashboard
                    </h1>
                    <p class="lead mb-0 text-muted">Welcome back, <strong class="text-dark"><?php echo $_SESSION['username']; ?></strong> 
                        <span class="admin-badge ms-2">Administrator</span>
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="userdashboard.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <?php echo $message; ?>

        <!-- Stats Section -->
        <div class="row mb-4 animate-fade-in">
            <div class="col-md-3 mb-3">
                <div class="stats-card neumorphic">
                    <i class="fas fa-file-pdf fa-2x mb-2" style="color: var(--primary-color);"></i>
                    <h6 class="text-muted">Total Files</h6>
                    <div class="stats-number">
                        <?php 
                        $total_files = $pdo->query("SELECT COUNT(*) as count FROM pdf_files")->fetch()['count'];
                        echo $total_files;
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card neumorphic">
                    <i class="fas fa-users fa-2x mb-2" style="color: var(--success-color);"></i>
                    <h6 class="text-muted">Total Users</h6>
                    <div class="stats-number">
                        <?php 
                        $total_users = $pdo->query("SELECT COUNT(*) as count FROM users")->fetch()['count'];
                        echo $total_users;
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card neumorphic">
                    <i class="fas fa-database fa-2x mb-2" style="color: var(--warning-color);"></i>
                    <h6 class="text-muted">Storage Used</h6>
                    <div class="stats-number">
                        <?php 
                        $total_size = $pdo->query("SELECT SUM(file_size) as total FROM pdf_files")->fetch()['total'];
                        echo round($total_size / (1024*1024), 2) . ' MB';
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card neumorphic">
                    <i class="fas fa-upload fa-2x mb-2" style="color: var(--danger-color);"></i>
                    <h6 class="text-muted">Today's Uploads</h6>
                    <div class="stats-number">
                        <?php 
                        $today_uploads = $pdo->query("SELECT COUNT(*) as count FROM pdf_files WHERE DATE(upload_date) = CURDATE()")->fetch()['count'];
                        echo $today_uploads;
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Section -->
        <div class="card main-card neumorphic animate-fade-in">
            <div class="card-header">
                <h4 class="mb-0 fw-bold"><i class="fas fa-cloud-upload-alt me-2"></i>Upload PDF Files</h4>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" id="uploadForm">
                    <div class="file-upload-area mb-4" id="fileUploadArea">
                        <i class="fas fa-file-pdf fa-4x mb-3" style="color: var(--primary-color);"></i>
                        <h5 class="fw-bold mb-3">Drag & Drop or Click to Upload</h5>
                        <p class="text-muted mb-3">
                            Upload up to <?php echo MAX_FILES_PER_UPLOAD; ?> PDF files<br>
                            File naming format: <code>username_document.pdf</code>
                        </p>
                        <span class="btn btn-primary mt-2">
                            <i class="fas fa-folder-open me-2"></i>Browse Files
                        </span>
                        <input type="file" name="pdf_files[]" multiple accept=".pdf" class="file-input" id="fileInput" required>
                    </div>
                    <div id="fileList" class="mb-4"></div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg" id="uploadBtn">
                            <i class="fas fa-upload me-2"></i>Upload Files
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Recent Uploads Section -->
        <div class="card main-card neumorphic animate-fade-in">
            <div class="card-header">
                <h4 class="mb-0 fw-bold"><i class="fas fa-history me-2"></i>Recent Uploads</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th><i class="fas fa-file me-2"></i>File Name</th>
                                <th><i class="fas fa-user me-2"></i>Assigned To</th>
                                <th><i class="fas fa-calendar me-2"></i>Upload Date</th>
                                <th><i class="fas fa-weight me-2"></i>Size</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent = $pdo->query("SELECT pf.original_name,u.username,pf.upload_date,pf.file_size FROM pdf_files pf JOIN users u ON pf.assigned_to=u.id ORDER BY pf.upload_date DESC LIMIT 20")->fetchAll();
                            foreach ($recent as $r) {
                                echo "<tr>
                                        <td><i class='fas fa-file-pdf text-danger me-2'></i><strong>{$r['original_name']}</strong></td>
                                        <td><span class='badge bg-secondary'>{$r['username']}</span></td>
                                        <td>" . date('M j, Y g:i A', strtotime($r['upload_date'])) . "</td>
                                        <td><span class='badge bg-primary'>" . round($r['file_size']/1024,2) . " KB</span></td>
                                    </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php if (empty($recent)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                        <h5 class="text-muted">No recent uploads</h5>
                        <p class="text-muted">Uploaded files will appear here</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Enhanced file upload functionality
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('fileInput');
            const uploadArea = document.getElementById('fileUploadArea');
            const fileList = document.getElementById('fileList');
            const uploadBtn = document.getElementById('uploadBtn');
            const uploadForm = document.getElementById('uploadForm');

            // File input change handler
            fileInput.addEventListener('change', function() {
                updateFileList();
                if (this.files.length > 0) {
                    uploadArea.style.borderColor = 'var(--success-color)';
                    uploadArea.innerHTML = `
                        <i class="fas fa-check-circle fa-3x mb-3" style="color: var(--success-color);"></i>
                        <h5 class="fw-bold mb-3 text-success">${this.files.length} file(s) selected</h5>
                        <p class="text-muted mb-3">Click the upload button to proceed</p>
                        <span class="btn btn-primary mt-2">
                            <i class="fas fa-sync me-2"></i>Change Files
                        </span>
                        <input type="file" name="pdf_files[]" multiple accept=".pdf" class="file-input" id="fileInput" required>
                    `;
                    // Re-attach event listeners to the new input
                    document.getElementById('fileInput').addEventListener('change', fileInput.onchange);
                }
            });

            // Drag and drop functionality
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                uploadArea.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, unhighlight, false);
            });

            function highlight() {
                uploadArea.classList.add('dragover');
            }

            function unhighlight() {
                uploadArea.classList.remove('dragover');
            }

            uploadArea.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                fileInput.files = files;
                updateFileList();
            }

            // Update file list display
            function updateFileList() {
                fileList.innerHTML = '';
                if (fileInput.files.length > 0) {
                    const fileCount = document.createElement('div');
                    fileCount.className = 'alert alert-info';
                    fileCount.innerHTML = `<strong>${fileInput.files.length} file(s) selected:</strong>`;
                    fileList.appendChild(fileCount);

                    for (let i = 0; i < fileInput.files.length; i++) {
                        const file = fileInput.files[i];
                        const fileItem = document.createElement('div');
                        fileItem.className = 'd-flex justify-content-between align-items-center p-3 mb-2 neumorphic-inset';
                        fileItem.innerHTML = `
                            <div>
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                <strong>${file.name}</strong>
                                <small class="text-muted ms-2">(${(file.size / 1024).toFixed(2)} KB)</small>
                            </div>
                            <div class="text-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        `;
                        fileList.appendChild(fileItem);
                    }
                }
            }

            // Form submission handler
            uploadForm.addEventListener('submit', function(e) {
                if (fileInput.files.length === 0) {
                    e.preventDefault();
                    alert('Please select at least one file to upload.');
                    return;
                }

                uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Uploading...';
                uploadBtn.disabled = true;
            });

            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
</body>
</html>