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

// 2. Fetch Data using your actual column names (region_name, description)
// We are skipping tree counts for now to prevent the 't.region' Fatal Error.
$sql = "SELECT id, region_name, description FROM regions ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tawi Admin | Data Reports</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; margin: 0; }
        .main-content { margin-left: 280px; padding: 40px; width: calc(100% - 280px); min-height: 100vh; }
        .report-card { background: white; border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 20px; }
        .table thead { background-color: #fdfdfd; color: #adb5bd; text-transform: uppercase; font-size: 12px; letter-spacing: 1px; }
        .table th { border: none; padding: 20px; }
        .table td { padding: 20px; vertical-align: middle; border-top: 1px solid #f8f9fa; }
        .status-badge { background-color: #d8f3dc; color: #2d6a4f; padding: 6px 15px; border-radius: 20px; font-size: 13px; font-weight: 600; }
        .print-btn { border: 1px solid #2d6a4f; color: #2d6a4f; border-radius: 10px; padding: 8px 20px; font-weight: 500; }
        .print-btn:hover { background-color: #2d6a4f; color: white; }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="fw-bold">Data Reports</h1>
                <p class="text-muted m-0">Monitoring reforestation progress across all zones.</p>
            </div>
            <button class="btn print-btn" onclick="window.print()">
                <i class="fas fa-print me-2"></i> Print Report
            </button>
        </div>

        <div class="report-card">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ZONE NAME</th>
                        <th>DESCRIPTION</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($reports) > 0): ?>
                        <?php foreach($reports as $row): ?>
                            <tr>
                                <td class="text-muted">#<?php echo $row['id']; ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['region_name']); ?></td>
                                <td class="text-muted"><?php echo htmlspecialchars($row['description']); ?></td>
                                <td><span class="status-badge">Active</span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">No report data found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>