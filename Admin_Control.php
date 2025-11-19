<?php include 'DataBase.php'; ?>

<?php
$message = '';
$message_type = '';

if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    try {
        $pdo->prepare("UPDATE users SET status='approved' WHERE id=?")->execute([$id]);
        $message = 'Registration approved successfully!';
        $message_type = 'success';
    } catch (Exception $e) {
        $message = 'Error approving registration: ' . $e->getMessage();
        $message_type = 'danger';
    }
    header("Location: Admin_Control.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control Panel</title>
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
            padding: 20px 0;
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
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        .table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            border: none;
        }
        .table tbody tr {
            border-bottom: 1px solid #e9ecef;
            transition: background-color 0.2s;
        }
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        .badge-approved {
            background: #d4edda;
            color: #155724;
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 600;
        }
        .badge-pending {
            background: #fff3cd;
            color: #856404;
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-approve {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn-approve:hover {
            transform: translateY(-2px);
            color: white;
            background: linear-gradient(135deg, #38ef7d 0%, #11998e 100%);
            text-decoration: none;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            text-align: center;
            margin-bottom: 20px;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #667eea;
        }
        .stat-label {
            color: #666;
            font-size: 0.95rem;
            margin-top: 10px;
        }
        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-top: 30px;
            margin-bottom: 25px;
            color: #2c3e50;
        }
        .section-title i {
            margin-right: 10px;
            color: #667eea;
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-dark navbar-expand-lg mb-4">
    <div class="container-lg">
        <span class="navbar-brand">
            <i class="bi bi-gear"></i> Admin Control Panel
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
                    <a class="nav-link active" href="Admin_Control.php">
                        <i class="bi bi-gear"></i> Admin
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Scanner.php">
                        <i class="bi bi-scanner"></i> Scanner
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container-lg">
    <h1 class="display-5 fw-bold text-dark mb-4">
        <i class="bi bi-gear"></i> Registration Management
    </h1>

    <!-- Stats Row -->
    <div class="row mb-4">
        <?php
        $totalUsers = $pdo->query("SELECT COUNT(*) as count FROM users")->fetch(PDO::FETCH_ASSOC)['count'];
        $approvedUsers = $pdo->query("SELECT COUNT(*) as count FROM users WHERE status='approved'")->fetch(PDO::FETCH_ASSOC)['count'];
        $pendingUsers = $pdo->query("SELECT COUNT(*) as count FROM users WHERE status='pending'")->fetch(PDO::FETCH_ASSOC)['count'];
        ?>
        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-people-fill" style="font-size: 2rem; color: #667eea;"></i>
                <div class="stat-number"><?php echo $totalUsers; ?></div>
                <div class="stat-label">Total Registrations</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-check-circle-fill" style="font-size: 2rem; color: #11998e;"></i>
                <div class="stat-number"><?php echo $approvedUsers; ?></div>
                <div class="stat-label">Approved</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-hourglass-split" style="font-size: 2rem; color: #f5a623;"></i>
                <div class="stat-number"><?php echo $pendingUsers; ?></div>
                <div class="stat-label">Pending Approval</div>
            </div>
        </div>
    </div>

    <!-- Registrations Table -->
    <div class="table-container">
        <h3 class="section-title mb-4">
            <i class="bi bi-list-check"></i> All Registrations
        </h3>

        <?php
        try {
            $users = $pdo->query("SELECT id, name, email, phone, event, status, created_at FROM users ORDER BY created_at DESC")->fetchAll();
            
            if (empty($users)): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No registrations yet.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Event</th>
                                <th>Status</th>
                                <th>Registered</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td><strong><?php echo $u['id']; ?></strong></td>
                                <td><?php echo htmlspecialchars($u['name']); ?></td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <td><?php echo htmlspecialchars($u['phone']); ?></td>
                                <td><?php echo htmlspecialchars($u['event']); ?></td>
                                <td>
                                    <?php if ($u['status'] == 'approved'): ?>
                                        <span class="badge-approved">✓ Approved</span>
                                    <?php else: ?>
                                        <span class="badge-pending">⏳ Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?php echo date('M d, Y H:i', strtotime($u['created_at'])); ?>
                                    </small>
                                </td>
                                <td>
                                    <?php if ($u['status'] == 'pending'): ?>
                                        <a href="?approve=<?php echo $u['id']; ?>" class="btn-approve">
                                            <i class="bi bi-check-circle"></i> Approve
                                        </a>
                                    <?php else: ?>
                                        <span class="text-success" style="font-weight: 600;">Approved</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php
        } catch (PDOException $e) {
            echo '<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> Error loading registrations: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        ?>
    </div>
</div>

<footer class="text-center py-4 mt-5" style="color: #666;">
    <p>&copy; 2025 Event Registration System. Admin Panel.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
