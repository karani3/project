<?php
session_start();
require 'config.php'; // Ensure this file exists in your htdocs/TAWI SYSTEM folder

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$balance = $user['wallet_balance'] ?? 0.00;

$trees = [
    ['id' => 1, 'name' => 'Bamboo', 'price' => 150, 'co2' => '0.02t', 'image' => 'https://images.unsplash.com/photo-1591857177580-dc82b9ac4e1e?w=400'],
    ['id' => 2, 'name' => 'Acacia', 'price' => 300, 'co2' => '0.05t', 'image' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?w=400'],
    ['id' => 3, 'name' => 'Moringa', 'price' => 250, 'co2' => '0.03t', 'image' => 'https://images.unsplash.com/photo-1596715611218-9bb215f3c177?w=400']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buy Seedlings | Tawi Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --forest-green: #1b4332; }
        .sidebar { background: var(--forest-green); min-height: 100vh; color: white; padding: 25px; }
        .nav-link { color: rgba(255,255,255,0.7); transition: 0.3s; padding: 10px; border-radius: 10px; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(255,255,255,0.1); }
        .tree-card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden; }
    </style>
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h2 class="fw-bold mb-5 text-uppercase">Tawi</h2>
            <nav class="nav flex-column gap-2">
                <a class="nav-link" href="beneficiary_dashboard.php"><i class="bi bi-grid-fill me-2"></i> Dashboard</a>
                <a class="nav-link active" href="buy_seedlings.php"><i class="bi bi-cart-fill me-2"></i> Buy Seedlings</a>
                <a class="nav-link" href="my_portfolio.php"><i class="bi bi-leaf me-2"></i> My Portfolio</a>
                <hr class="opacity-25 mt-4">
                <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
            </nav>
        </div>

        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Available Seedlings</h2>
                <div class="badge bg-success p-3 rounded-pill fs-6">Wallet: KES <?php echo number_format($balance, 2); ?></div>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger border-0 shadow-sm"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <?php foreach($trees as $tree): ?>
                <div class="col-md-4">
                    <div class="card tree-card h-100">
                        <img src="<?php echo $tree['image']; ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="fw-bold"><?php echo $tree['name']; ?></h5>
                            <p class="text-muted small">CO2 Offset: <?php echo $tree['co2']; ?></p>
                            <form action="purchase_handler.php" method="POST" class="d-flex justify-content-between align-items-center">
                                <input type="hidden" name="tree_name" value="<?php echo $tree['name']; ?>">
                                <input type="hidden" name="price" value="<?php echo $tree['price']; ?>">
                                <span class="fw-bold text-success">KES <?php echo $tree['price']; ?></span>
                                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">Buy Now</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>