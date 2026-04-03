<?php
session_start();

$host = "localhost";
$db_name = "tawi system";
$db_user = "root";
$db_pass = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch Regions for the dropdown
    $regions = $conn->query("SELECT id, region_name FROM regions")->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // These names must match your <select> and <input> 'name' attributes
        $rid = $_POST['region_id'];
        $ttype = $_POST['tree_type'];
        $oid = $_SESSION['user_id'] ?? 1; 

        // The column names in ( ) must match phpMyAdmin EXACTLY
        $sql = "INSERT INTO seedlings (region_id, officer_id, tree_type) VALUES (:rid, :oid, :ttype)";
        $stmt = $conn->prepare($sql);
        
        $stmt->execute([
            ':rid'   => $rid,
            ':oid'   => $oid,
            ':ttype' => $ttype
        ]);

        header("Location: officer_dashboard.php?msg=Seedling Added!");
        exit();
    }
} catch(PDOException $e) {
    // This will print the specific error so you know if it's still a column issue
    $error = "Database Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Seedling | Tawi OS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #1b4332; font-family: 'Inter', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .form-card { background: white; border-radius: 25px; padding: 40px; width: 100%; max-width: 500px; }
    </style>
</head>
<body>
    <div class="form-card shadow-lg text-center">
        <h2 class="fw-bold mb-4" style="color: #1b4332;">Register Seedling</h2>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold">Select Region</label>
                <select name="region_id" class="form-select" required>
                    <option value="">-- Choose a Region --</option>
                    <?php foreach($regions as $r): ?>
                        <option value="<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['region_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4 text-start">
                <label class="form-label small fw-bold">Tree Species</label>
                <input type="text" name="tree_type" class="form-control" placeholder="e.g. Cypress, Bamboo" required>
            </div>

            <button type="submit" class="btn btn-success w-100 fw-bold py-3" style="background: #2d6a4f; border-radius: 12px;">Confirm Registration</button>
            <a href="officer_dashboard.php" class="d-block mt-3 text-muted text-decoration-none small">Cancel and Return</a>
        </form>
    </div>
</body>
</html>