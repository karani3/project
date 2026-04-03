<?php
session_start();

// 1. SECURITY & DATABASE
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') {
    header("Location: login.php");
    exit();
}

$host = "localhost"; $db_name = "tawi system"; $db_user = "root"; $db_pass = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $officer_id = $_SESSION['user_id'];

    // 2. FETCH METRICS
    $tree_count = $conn->query("SELECT COUNT(*) FROM seedlings WHERE officer_id = $officer_id")->fetchColumn();
    $report_count = $conn->query("SELECT COUNT(*) FROM reports WHERE officer_id = $officer_id")->fetchColumn();

    // 3. FETCH RECENT SEEDLINGS
    $s_query = "SELECT s.id, s.tree_type, r.region_name, s.status 
                FROM seedlings s JOIN regions r ON s.region_id = r.id 
                WHERE s.officer_id = :oid ORDER BY s.id DESC LIMIT 5";
    $s_stmt = $conn->prepare($s_query);
    $s_stmt->execute(['oid' => $officer_id]);
    $seedlings = $s_stmt->fetchAll(PDO::FETCH_ASSOC);

    // 4. FETCH RECENT INCIDENT REPORTS
    $r_query = "SELECT r.id, s.tree_type, r.issue_type, r.description 
                FROM reports r JOIN seedlings s ON r.seedling_id = s.id 
                WHERE r.officer_id = :oid ORDER BY r.id DESC LIMIT 5";
    $r_stmt = $conn->prepare($r_query);
    $r_stmt->execute(['oid' => $officer_id]);
    $reports = $r_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) { $error = $e->getMessage(); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Field Ops | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --tawi-forest: #1b4332; --tawi-emerald: #2d6a4f; }
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; display: flex; margin: 0; }
        .sidebar { width: 280px; height: 100vh; background: var(--tawi-forest); position: fixed; color: white; padding: 30px 20px; }
        .main-content { margin-left: 280px; width: calc(100% - 280px); padding: 40px; }
        .nav-link { color: #b7e4c7; padding: 12px 15px; border-radius: 12px; text-decoration: none; display: flex; align-items: center; margin-bottom: 8px; }
        .nav-link.active { background: var(--tawi-emerald); color: white; }
        .data-card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); margin-bottom: 30px; border: none; }
        .stat-card { background: white; border-radius: 20px; padding: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); display: flex; align-items: center; }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <h4 class="fw-bold mb-5 border-bottom pb-3 border-white border-opacity-10">FIELD OPS</h4>
    <nav>
        <a href="officer_dashboard.php" class="nav-link active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="register_seedling.php" class="nav-link"><i class="bi bi-plus-circle me-2"></i> New Seedling</a>
        <a href="file_incident.php" class="nav-link"><i class="bi bi-exclamation-triangle me-2"></i> Report Incident</a>
    </nav>
    <a href="logout.php" class="mt-auto text-danger text-decoration-none small text-center p-3 rounded-3 bg-white bg-opacity-10"><i class="bi bi-box-arrow-left me-2"></i> Exit System</a>
</div>

<div class="main-content">
    <h2 class="fw-bold text-dark mb-4">Field Activity</h2>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="bg-success-subtle p-3 rounded-4 me-3"><i class="bi bi-tree-fill text-success fs-3"></i></div>
                <div><h3 class="fw-bold mb-0"><?php echo $tree_count; ?></h3><p class="text-muted small text-uppercase mb-0">Trees Registered</p></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <div class="bg-warning-subtle p-3 rounded-4 me-3"><i class="bi bi-file-earmark-text text-warning fs-3"></i></div>
                <div><h3 class="fw-bold mb-0"><?php echo $report_count; ?></h3><p class="text-muted small text-uppercase mb-0">Field Reports</p></div>
            </div>
        </div>
    </div>

    <div class="data-card">
        <h5 class="fw-bold mb-4">Recent Seedling Entries</h5>
        <table class="table table-hover align-middle">
            <thead class="table-light"><tr><th>Species</th><th>Region</th><th class="text-center">Status</th></tr></thead>
            <tbody>
                <?php foreach($seedlings as $s): ?>
                <tr>
                    <td class="fw-bold"><?php echo htmlspecialchars($s['tree_type']); ?></td>
                    <td><i class="bi bi-geo-alt text-success me-1"></i><?php echo htmlspecialchars($s['region_name']); ?></td>
                    <td class="text-center"><span class="badge bg-success-subtle text-success rounded-pill px-3"><?php echo $s['status'] ?? 'Healthy'; ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="data-card">
        <h5 class="fw-bold mb-4">Incident Log</h5>
        <table class="table table-hover align-middle">
            <thead class="table-light"><tr><th>Target Tree</th><th>Issue Type</th><th>Description</th></tr></thead>
            <tbody>
                <?php foreach($reports as $r): ?>
                <tr>
                    <td>Tree #<?php echo $r['id']; ?> (<?php echo htmlspecialchars($r['tree_type']); ?>)</td>
                    <td><span class="badge bg-danger-subtle text-danger"><?php echo htmlspecialchars($r['issue_type']); ?></span></td>
                    <td class="text-muted small"><?php echo htmlspecialchars($r['description']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>