<?php
session_start();

// 1. SECURITY: Only logged-in Officers can file reports
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') {
    header("Location: login.php");
    exit();
}

// 2. DATABASE CONFIGURATION
$host = "localhost";
$db_name = "tawi system";
$db_user = "root";
$db_pass = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 3. FETCH SEEDLINGS ASSIGNED TO THIS OFFICER
    $officer_id = $_SESSION['user_id'];
    $seedling_query = "SELECT id, tree_type FROM seedlings WHERE officer_id = :oid ORDER BY id DESC";
    $stmt = $conn->prepare($seedling_query);
    $stmt->execute(['oid' => $officer_id]);
    $seedlings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 4. HANDLE FORM SUBMISSION
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $seedling_id = $_POST['seedling_id'];
        $issue_type = $_POST['issue_type'];
        $description = $_POST['description'];

        // Insert into the reports table
        $sql = "INSERT INTO reports (seedling_id, officer_id, issue_type, description) 
                VALUES (:sid, :oid, :itype, :desc)";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':sid' => $seedling_id,
            ':oid' => $officer_id,
            ':itype' => $issue_type,
            ':desc' => $description
        ]);

        header("Location: officer_dashboard.php?msg=Incident Report Filed Successfully");
        exit();
    }
} catch(PDOException $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Field Ops | File Incident Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #1b4332; font-family: 'Inter', sans-serif; color: white; }
        .form-container { background: white; border-radius: 30px; padding: 30px; color: #333; margin-top: 20px; }
        .btn-report { background: #ffb703; border: none; padding: 15px; border-radius: 15px; font-weight: 700; width: 100%; color: #1b4332; }
        .form-control, .form-select { background: #f1f5f9; border: none; padding: 12px; border-radius: 12px; }
        .back-link { color: #80ed99; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="officer_dashboard.php" class="back-link"><i class="bi bi-arrow-left me-1"></i> Back to Ops</a>
        <span class="badge bg-warning text-dark">Urgent Report</span>
    </div>

    <h2 class="fw-bold mb-1">Incident Report</h2>
    <p class="opacity-75 small">Report health issues or hazards in the field.</p>

    <div class="form-container shadow-lg">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">AFFECTED SEEDLING</label>
                <select name="seedling_id" class="form-select" required>
                    <option value="">Select the tree...</option>
                    <?php foreach($seedlings as $s): ?>
                        <option value="<?php echo $s['id']; ?>">Tree #<?php echo $s['id']; ?> (<?php echo htmlspecialchars($s['tree_type']); ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">ISSUE CATEGORY</label>
                <select name="issue_type" class="form-select" required>
                    <option value="Pest Infestation">Pest Infestation</option>
                    <option value="Drought/Dehydration">Drought/Dehydration</option>
                    <option value="Physical Damage">Physical Damage</option>
                    <option value="Disease">Disease</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">DETAILED DESCRIPTION</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Describe the symptoms or damage observed..." required></textarea>
            </div>

            <button type="submit" class="btn btn-report shadow-sm">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> File Field Report
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>