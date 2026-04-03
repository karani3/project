<?php
session_start();
require 'config.php'; // Ensure database connection

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    // 1. Fetch User details (Name and Wallet)
    $stmt = $conn->prepare("SELECT name, wallet_balance FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    $user_name = !empty($user['name']) ? $user['name'] : "Partner";

    // 2. Fetch Tree Stats (Count and Growth)
    $treeStmt = $conn->prepare("SELECT COUNT(*) as total, AVG(status) as avg_growth FROM seedlings WHERE owner_id = ?");
    $treeStmt->execute([$user_id]);
    $stats = $treeStmt->fetch();
    
    $total_trees = $stats['total'] ?? 0;
    $avg_growth = round($stats['avg_growth'] ?? 0);
    $co2_offset = number_format($total_trees * 0.05, 2); // Calculation based on Tawi impact

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Tawi Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --forest: #1b4332; --mint: #2d6a4f; --glass: rgba(255, 255, 255, 0.95); }
        body { background-color: #f4f7f5; font-family: 'Inter', sans-serif; color: #2d3436; }
        
        /* Sidebar Styling */
        .sidebar { background: var(--forest); min-height: 100vh; padding: 40px 20px; color: white; position: fixed; width: inherit; }
        .sidebar .nav-link { color: rgba(255,255,255,0.6); padding: 12px 20px; border-radius: 12px; margin-bottom: 8px; transition: 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
        
        /* Glassmorphism Cards */
        .glass-card { background: var(--glass); border-radius: 25px; border: 1px solid rgba(255,255,255,0.3); padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); height: 100%; transition: 0.3s; }
        .glass-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.06); }
        
        .icon-box { width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 20px; }
        .bg-soft-green { background: #d8f3dc; color: #1b4332; }
        .btn-tawi { background: var(--forest); color: white; border-radius: 12px; padding: 12px; font-weight: 600; border: none; width: 100%; }
        .btn-tawi:hover { background: var(--mint); color: white; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0">
            <div class="sidebar">
                <h2 class="fw-bold mb-5 px-3">TAWI</h2>
                <nav class="nav flex-column">
                    <a class="nav-link active" href="beneficiary_dashboard.php"><i class="bi bi-grid-1x2-fill me-2"></i> Overview</a>
                    <a class="nav-link" href="buy_seedlings.php"><i class="bi bi-shop me-2"></i> Marketplace</a>
                    <a class="nav-link" href="my_portfolio.php"><i class="bi bi-tree-fill me-2"></i> My Forest</a>
                    <hr class="my-4 opacity-25">
                    <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
                </nav>
            </div>
        </div>

        <div class="col-md-10 offset-md-2 p-5">
            <header class="mb-5 d-flex justify-content-between align-items-start">
                <div>
                    <h1 class="fw-bold mb-1">Habari, <?php echo htmlspecialchars($user_name); ?>!</h1>
                    <p class="text-muted d-flex align-items-center">
                        <i class="bi bi-calendar3 me-2"></i> <span id="current-date"></span> 
                        <span class="mx-3 text-opacity-25">|</span>
                        <i class="bi bi-clock me-2"></i> <span id="current-time"></span>
                    </p>
                </div>
                <div class="glass-card py-2 px-4 d-flex align-items-center shadow-sm" style="height: auto; border-radius: 18px;">
                    <div class="text-end me-3">
                        <small class="text-muted d-block">Wallet Balance</small>
                        <span class="fw-bold text-success fs-5">KES <?php echo number_format($user['wallet_balance'], 2); ?></span>
                    </div>
                    <div class="bg-soft-green p-2 rounded-3"><i class="bi bi-wallet2 fs-4"></i></div>
                </div>
            </header>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card">
                        <div class="icon-box bg-soft-green"><i class="bi bi-lightning-charge"></i></div>
                        <h4 class="fw-bold">Quick Recharge</h4>
                        <p class="text-muted small mb-4">Instantly top up your digital wallet to buy more seedlings.</p>
                        <form action="recharge_handler.php" method="POST">
                            <div class="input-group mb-3 border rounded-3 overflow-hidden">
                                <span class="input-group-text border-0 bg-white text-muted">KES</span>
                                <input type="number" name="amount" class="form-control border-0" placeholder="Amount" required>
                            </div>
                            <button class="btn btn-tawi">Top Up Wallet</button>
                        </form>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="glass-card" style="border-top: 5px solid var(--forest);">
                        <div class="icon-box bg-soft-green"><i class="bi bi-tree"></i></div>
                        <h1 class="fw-bold display-5 mb-0"><?php echo $total_trees; ?></h1>
                        <p class="text-muted">Trees in Your Forest</p>
                        <div class="progress mt-4" style="height: 7px; border-radius: 10px;">
                            <div class="progress-bar bg-success" style="width: <?php echo $avg_growth; ?>%"></div>
                        </div>
                        <small class="text-muted mt-2 d-block">Average Growth: <?php echo $avg_growth; ?>%</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="glass-card bg-success text-white">
                        <div class="icon-box bg-white text-success"><i class="bi bi-cloud-check"></i></div>
                        <h1 class="fw-bold display-5 mb-0"><?php echo $co2_offset; ?>t</h1>
                        <p class="opacity-75">Estimated CO2 Offset</p>
                        <hr class="my-4 opacity-25">
                        <p class="small mb-0">You've helped restore <?php echo ($total_trees * 0.1); ?> hectares of land!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateDateTime() {
        const now = new Date();
        const dateOptions = { day: 'numeric', month: 'long', year: 'numeric' };
        const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
        
        document.getElementById('current-date').textContent = now.toLocaleDateString('en-GB', dateOptions);
        document.getElementById('current-time').textContent = now.toLocaleTimeString('en-GB', timeOptions);
    }
    setInterval(updateDateTime, 1000);
    updateDateTime();
</script>

</body>
</html>