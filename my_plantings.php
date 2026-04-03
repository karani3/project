<?php
session_start();
include('db_connect.php'); // Ensure your DB connection is included

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// FETCH ALL TREES FOR THIS BENEFICIARY
$query = "SELECT s.id, s.tree_type, s.status, s.created_at, r.region_name 
          FROM seedlings s 
          LEFT JOIN regions r ON s.region_id = r.id 
          WHERE s.beneficiary_id = :uid 
          ORDER BY s.created_at DESC";

$stmt = $conn->prepare($query);
$stmt->execute(['uid' => $user_id]);
$plantings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Plantings | Tawi Impact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --tawi-dark: #1b4332; }
        body { background: #f8fafc; display: flex; }
        .sidebar { width: 280px; height: 100vh; background: var(--tawi-dark); position: fixed; color: white; padding: 40px 20px; }
        .main-content { margin-left: 280px; width: 100%; padding: 40px; }
        .table-card { background: white; border-radius: 20px; padding: 30px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .status-badge { padding: 6px 16px; border-radius: 50px; font-weight: bold; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 class="fw-bold">TAWI</h2>
    <p class="text-success fw-bold small mb-5">IMPACT</p>
    <nav class="nav flex-column">
        <a href="beneficiary_dashboard.php" class="nav-link text-white opacity-50 mb-3"><i class="bi bi-grid me-2"></i> Overview</a>
        <a href="my_plantings.php" class="nav-link text-white active bg-white bg-opacity-10 rounded-3 mb-3"><i class="bi bi-tree-fill me-2"></i> My Plantings</a>
        <a href="#" class="nav-link text-white opacity-50"><i class="bi bi-wallet2 me-3"></i> Wallet</a>
    </nav>
</div>

<div class="main-content">
    <h2 class="fw-bold mb-4">My Reforestation Progress</h2>

    <div class="table-card">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tree ID</th>
                    <th>Species</th>
                    <th>Location</th>
                    <th>Date Planted</th>
                    <th>Health Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($plantings)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-tree fs-1 d-block mb-3"></i>
                            No trees recorded yet.
                        </td>
                    </tr>
                <?php else: foreach ($plantings as $tree): ?>
                    <tr>
                        <td class="text-muted small">#<?php echo $tree['id']; ?></td>
                        <td class="fw-bold"><?php echo htmlspecialchars($tree['tree_type']); ?></td>
                        <td><i class="bi bi-geo-alt me-1 text-danger"></i><?php echo htmlspecialchars($tree['region_name'] ?? 'Unknown'); ?></td>
                        <td><?php echo date('M d, Y', strtotime($tree['created_at'])); ?></td>
                        <td>
                            <?php 
                                $status_class = ($tree['status'] == 'Healthy') ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning';
                            ?>
                            <span class="status-badge <?php echo $status_class; ?>">
                                <i class="bi bi-heart-pulse-fill me-1"></i> <?php echo strtoupper($tree['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>