<?php include 'DataBase.php'; ?>

<?php
$statusMsg = '';
$statusType = '';
$userInfo = null;

if (isset($_POST['manual_id'])) {
    $manual_id = trim($_POST['manual_id']);
    $stmt = $pdo->prepare("SELECT id, name, email, event, status, created_at FROM users WHERE qr_code=? OR email=?");
    $stmt->execute([$manual_id, $manual_id]);
    $user = $stmt->fetch();

    if ($user) {
        $userInfo = $user;
        if ($user['status'] == 'approved') {
            $statusMsg = '✅ Access granted for ' . htmlspecialchars($user['name']) . ' (' . htmlspecialchars($user['event']) . ')';
            $statusType = 'success';
        } else {
            $statusMsg = '⛔ Not yet approved by admin. Please wait for approval.';
            $statusType = 'warning';
        }
    } else {
        $statusMsg = '❌ No record found. Please check the QR code and try again.';
        $statusType = 'danger';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Entry Scanner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Lexend', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            background: linear-gradient(90deg, #2c3e50 0%, #34495e 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
        }
        .nav-link:hover {
            color: #ffc107 !important;
        }
        .content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .scanner-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }
        .scanner-title {
            font-size: 2rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        .scanner-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 15px;
            font-size: 1rem;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-scan {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            margin-top: 15px;
            transition: transform 0.2s;
        }
        .btn-scan:hover {
            transform: translateY(-2px);
            color: white;
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
        .alert {
            border-radius: 12px;
            border: none;
            margin-top: 20px;
            font-weight: 500;
        }
        .alert-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }
        .alert-danger {
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
            color: white;
        }
        .alert-warning {
            background: linear-gradient(135deg, #f5a623 0%, #f5a623 100%);
            color: white;
        }
        .user-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
            border-left: 4px solid #667eea;
        }
        .user-info-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .user-info-item:last-child {
            border-bottom: none;
        }
        .user-info-label {
            font-weight: 600;
            color: #666;
        }
        .user-info-value {
            color: #2c3e50;
            font-weight: 500;
        }
        footer {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-dark navbar-expand-lg">
    <div class="container-lg">
        <span class="navbar-brand">
            <i class="bi bi-scanner"></i> Event Entry Scanner
        </span>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="Admin_Control.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Main_page.php">
                        <i class="bi bi-pencil-square"></i> Register
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Admin_Control.php">
                        <i class="bi bi-gear"></i> Admin
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="Scanner.php">
                        <i class="bi bi-scanner"></i> Scanner
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Scanner Content -->
<div class="content">
    <div class="scanner-card">
        <div class="scanner-title">
            <i class="bi bi-qr-code"></i> Scanner
        </div>
        <div class="scanner-subtitle">Scan QR code or enter email to verify entry</div>

        <form method="POST">
            <div class="form-group">
                <label for="manual_id" class="form-label fw-600 mb-2">QR Code or Email</label>
                <input 
                    type="text" 
                    name="manual_id" 
                    id="manual_id"
                    class="form-control" 
                    placeholder="Scan QR code or enter email address" 
                    autofocus
                    required>
            </div>
            <button type="submit" class="btn-scan">
                <i class="bi bi-search"></i> Verify Entry
            </button>
        </form>

        <?php if($statusMsg): ?>
            <div class="alert alert-<?php echo $statusType; ?>" role="alert">
                <?php echo $statusMsg; ?>
            </div>

            <?php if($userInfo && $userInfo['status'] == 'approved'): ?>
                <div class="user-info">
                    <div class="user-info-item">
                        <span class="user-info-label"><i class="bi bi-person"></i> Name:</span>
                        <span class="user-info-value"><?php echo htmlspecialchars($userInfo['name']); ?></span>
                    </div>
                    <div class="user-info-item">
                        <span class="user-info-label"><i class="bi bi-envelope"></i> Email:</span>
                        <span class="user-info-value"><?php echo htmlspecialchars($userInfo['email']); ?></span>
                    </div>
                    <div class="user-info-item">
                        <span class="user-info-label"><i class="bi bi-calendar-event"></i> Event:</span>
                        <span class="user-info-value"><?php echo htmlspecialchars($userInfo['event']); ?></span>
                    </div>
                    <div class="user-info-item">
                        <span class="user-info-label"><i class="bi bi-clock"></i> Registered:</span>
                        <span class="user-info-value"><?php echo date('M d, Y H:i', strtotime($userInfo['created_at'])); ?></span>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<footer>
    <p>&copy; 2025 Event Registration System. Scanner Module.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
