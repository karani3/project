<?php
session_start();
// Database Connection
$host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "tawi system";
try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) { die("Connection failed: " . $e->getMessage()); }

// Simplified query: No counts, no survival rates
$sql = "SELECT region_name, description FROM regions";
$regions = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tawi Admin | Field Regions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --forest: #1b4332; --emerald: #2d6a4f; --bg: #f8f9fa; }
        body { background: var(--bg); font-family: 'Segoe UI', sans-serif; display: flex; margin: 0; }
        .sidebar { width: 280px; height: 100vh; background: var(--forest); color: white; padding: 30px; position: fixed; }
        .main-content { margin-left: 280px; padding: 40px; width: calc(100% - 280px); }
        .region-card { background: white; border-radius: 20px; padding: 25px; border: none; box-shadow: 0 10px 20px rgba(0,0,0,0.05); text-align: center; }
        .icon-box { width: 60px; height: 60px; background: #d8f3dc; color: #2d6a4f; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 15px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="mb-5">
        <h2 class="fw-bold m-0 text-white">TAWI</h2>
        <small class="text-success fw-bold">ADMIN PANEL</small>
    </div>
    <div class="nav flex-column">
        <a href="admin_dashboard.php" class="nav-link text-white opacity-75 py-3 text-decoration-none"><i class="fas fa-th-large me-2"></i> Overview</a>
        <a href="user_management.php" class="nav-link text-white opacity-75 py-3 text-decoration-none"><i class="fas fa-users me-2"></i> User Management</a>
        <a href="field_regions.php" class="nav-link text-white fw-bold py-3 text-decoration-none"><i class="fas fa-map-marked-alt me-2"></i> Field Regions</a>
        <a href="logout.php" class="text-danger mt-5 pt-5 text-decoration-none fw-bold"><i class="fas fa-sign-out-alt me-2"></i> Exit System</a>
    </div>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold">Field Regions</h2>
            <p class="text-muted">Active reforestation zones</p>
        </div>
        <button class="btn btn-success rounded-pill px-4"><i class="fas fa-plus me-2"></i>Add New Region</button>
    </div>

    <div class="row g-4">
        <?php foreach($regions as $r): ?>
        <div class="col-md-6 col-lg-4">
            <div class="region-card">
                <div class="icon-box"><i class="fas fa-map-marker-alt"></i></div>
                <h4 class="fw-bold text-capitalize m-0"><?php echo htmlspecialchars($r['region_name']); ?></h4>
                <p class="text-muted small mt-2"><?php echo htmlspecialchars($r['description']); ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>