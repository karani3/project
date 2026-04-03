<?php
session_start();
require 'config.php'; // Resolves image_fed1cb.png

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];

// Fetch the user's specific trees
try {
    $stmt = $conn->prepare("SELECT tree_name, status FROM seedlings WHERE owner_id = ?");
    $stmt->execute([$user_id]);
    $my_trees = $stmt->fetchAll();
} catch (PDOException $e) {
    $my_trees = []; // Fallback if table is empty
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Portfolio | Tawi Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --forest: #1b4332; --mint: #2d6a4f; --glass: rgba(255, 255, 255, 0.9); }
        body { background: #f0f4f2; font-family: 'Inter', sans-serif; }
        
        /* Sidebar */
        .sidebar { background: var(--forest); min-height: 100vh; padding: 40px 20px; color: white; position: fixed; width: 250px; }
        .sidebar .nav-link { color: rgba(255,255,255,0.6); padding: 15px; border-radius: 15px; margin-bottom: 10px; transition: 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
        
        /* Glass Cards */
        .tree-card { background: white; border-radius: 25px; padding: 25px; border: 1px solid rgba(0,0,0,0.05); transition: 0.3s; height: 100%; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .tree-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.06); }
        
        .tree-icon { width: 50px; height: 50px; background: #e8f5e9; color: var(--forest); border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 20px; }
        .progress { height: 8px; border-radius: 10px; background: #eee; }
        .progress-bar { background: var(--mint); }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 class="fw-bold mb-5 px-3">TAWI</h2>
    <nav class="nav flex-column">
        <a class="nav-link" href="beneficiary_dashboard.php"><i class="bi bi-grid-fill me-3"></i> Overview</a>
        <a class="nav-link" href="buy_seedlings.php"><i class="bi bi-shop me-3"></i> Marketplace</a>
        <a class="nav-link active" href="my_portfolio.php"><i class="bi bi-tree-fill me-3"></i> My Forest</a>
        <hr class="my-4 opacity-25">
        <a class="nav-link text-danger" href="logout.php"><i class="bi bi-power me-3"></i> Logout</a>
    </nav>
</div>

<div class="main-content" style="margin-left: 250px; padding: 60px;">
    <header class="mb-5">
        <h1 class="fw-bold text-dark">My Reforestation Impact</h1>
        <p class="text-muted">Tracking the growth and CO2 contribution of your trees.</p>
    </header>

    <div class="row g-4">
        <?php if (empty($my_trees)): ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-tree text-muted display-1"></i>
                <p class="mt-3 text-muted">You haven't planted any trees yet. Visit the Marketplace to start!</p>
                <a href="buy_seedlings.php" class="btn btn-success rounded-pill px-4 mt-2">Browse Seedlings</a>
            </div>
        <?php else: ?>
            <?php foreach ($my_trees as $tree): ?>
                <div class="col-md-4">
                    <div class="tree-card">
                        <div class="tree-icon"><i class="bi bi-tree"></i></div>
                        <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($tree['tree_name']); ?></h4>
                        <p class="text-muted small">Growth Status: <?php echo $tree['status']; ?>%</p>
                        
                        <div class="progress mt-4 mb-2">
                            <div class="progress-bar" style="width: <?php echo $tree['status']; ?>%"></div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="badge bg-light text-success rounded-pill px-3">Healthy</span>
                            <small class="text-muted"><?php echo ($tree['status'] >= 100) ? 'Fully Grown' : 'Growing'; ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>