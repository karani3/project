<?php
session_start();

// 1. Database Connection
$host = "localhost"; 
$db_user = "root"; 
$db_pass = ""; 
$db_name = "tawi system";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) { 
    die("Connection failed: " . $e->getMessage()); 
}

// 2. Identification (Using ID 1 for Peris)
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;
$name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Peris';

// 3. FETCH LIVE WALLET BALANCE
$stmtBal = $conn->prepare("SELECT balance FROM wallet WHERE user_id = ?");
$stmtBal->execute([$user_id]);
$live_balance = $stmtBal->fetchColumn();

// If no wallet exists yet, default to display 0.00
if ($live_balance === false) { $live_balance = 0.00; }

// 4. Fetch Available Seedlings
$sql = "SELECT id, species, price, quantity FROM seedlings WHERE quantity > 0";
$seedlings = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tawi Impact | Available Seedlings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; display: flex; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .main-content { margin-left: 280px; padding: 40px; width: calc(100% - 280px); min-height: 100vh; }
        .seedling-card { background: white; border-radius: 20px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.05); transition: 0.3s; height: 100%; }
        .seedling-card:hover { transform: translateY(-5px); }
        .price-text { color: #1b4332; font-weight: 800; font-size: 1.4rem; }
        .stock-tag { background: #e8f5e9; color: #2d6a4f; padding: 5px 12px; border-radius: 10px; font-size: 0.8rem; font-weight: 700; }
        .wallet-display { background: #1b4332; color: white; border-radius: 15px; padding: 15px 25px; }
    </style>
</head>
<body>

    <?php include('beneficiary_sidebar.php'); ?>

    <div class="main-content">
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4 border-0 shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> 
                <strong>Planting Successful!</strong> <?php echo htmlspecialchars($_GET['success']); ?> has been added to your portfolio.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4 border-0 shadow-sm" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> 
                <strong>Error:</strong> <?php echo htmlspecialchars($_GET['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold">Available Seedlings</h2>
                <p class="text-muted">Habari, <?php echo htmlspecialchars($name); ?>! Choose a tree to plant today.</p>
            </div>
            <div class="wallet-display text-end">
                <small class="opacity-75">Live Wallet Balance</small>
                <h4 class="fw-bold m-0">KES <?php echo number_format($live_balance, 2); ?></h4>
            </div>
        </div>

        <div class="row g-4">
            <?php if (count($seedlings) > 0): ?>
                <?php foreach($seedlings as $tree): ?>
                <div class="col-md-4">
                    <div class="seedling-card p-4">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="text-success"><i class="fas fa-seedling fa-2x"></i></div>
                            <span class="stock-tag"><?php echo $tree['quantity']; ?> left</span>
                        </div>
                        
                        <h4 class="fw-bold"><?php echo htmlspecialchars($tree['species']); ?></h4>
                        <p class="text-muted small">Quality seedling ready for reforestation.</p>
                        
                        <hr class="opacity-50">
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price-text">KES <?php echo number_format($tree['price'], 2); ?></span>
                            
                            <form action="purchase_action.php" method="POST" class="m-0">
                                <input type="hidden" name="seedling_id" value="<?php echo $tree['id']; ?>">
                                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">
                                    Buy Now
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5 text-muted">No seedlings in stock.</div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>