<?php
session_start();

$host     = "localhost";
$db_user  = "root";
$db_pass  = "";
$db_name  = "tawi system"; 
$message  = "";
$msg_type = ""; 

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $username  = trim($_POST['username']);
    $email     = trim($_POST['email']);
    $role      = $_POST['role']; 
    $password  = $_POST['password'];
    $confirm   = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $message = "Passwords do not match!";
        $msg_type = "danger";
    } else {
        try {
            $check = $conn->prepare("SELECT username FROM users WHERE username = ? OR email = ?");
            $check->execute([$username, $email]);
            
            if ($check->rowCount() > 0) {
                $message = "Username or Email already registered!";
                $msg_type = "danger";
            } else {
                // Hashing password for security
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $sql = "INSERT INTO users (full_name, username, email, role, password_hash) 
                        VALUES (:full_name, :username, :email, :role, :password_hash)";
                
                $stmt = $conn->prepare($sql);
                $success = $stmt->execute([
                    ':full_name'     => $full_name,
                    ':username'      => $username,
                    ':email'         => $email,
                    ':role'          => $role,
                    ':password_hash' => $hashed_password
                ]);

                if ($success) {
                    header("Location: login.php?signup=success");
                    exit();
                }
            }
        } catch(PDOException $e) {
            $message = "Error: " . $e->getMessage();
            $msg_type = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tawi Digital | Join Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --forest: #1b4332; --emerald: #2d6a4f; }
        body { background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1600&q=80'); background-size: cover; background-attachment: fixed; font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; align-items: center; }
        .glass-card { background: rgba(255, 255, 255, 0.95); border-radius: 24px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
        .sidebar-brand { background: var(--forest); color: white; padding: 40px; min-height: 100vh; display: flex; flex-direction: column; justify-content: center; }
        .btn-signup { background: var(--emerald); color: white; border-radius: 12px; padding: 12px; font-weight: 600; border: none; width: 100%; transition: 0.3s; }
        .btn-signup:hover { background: var(--forest); transform: translateY(-2px); }
        input, select { border-radius: 10px !important; background: #f8fafc !important; }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0">
        <nav class="col-md-4 d-none d-md-flex sidebar-brand">
            <div class="text-center w-100">
                <i class="bi bi-tree fs-1 text-success mb-3"></i>
                <h1 class="fw-bold">TAWI DIGITAL</h1>
                <p class="opacity-75">Secure reforestation management.</p>
            </div>
        </nav>
        <main class="col-md-8 d-flex align-items-center justify-content-center p-5">
            <div class="glass-card w-100" style="max-width: 600px;">
                <h2 class="fw-bold mb-4">Create Account</h2>
                <?php if($message): ?>
                    <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="row mb-3">
                        <div class="col"><label class="small fw-bold">Full Name</label><input type="text" name="full_name" class="form-control" required></div>
                        <div class="col"><label class="small fw-bold">Username</label><input type="text" name="username" class="form-control" required></div>
                    </div>
                    <div class="mb-3"><label class="small fw-bold">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-3">
                        <label class="small fw-bold">Designated Role</label>
                        <select name="role" class="form-select" required>
                            <option value="beneficiary">Beneficiary</option>
                            <option value="officer">Field Officer</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="row mb-4">
                        <div class="col"><label class="small fw-bold">Password</label><input type="password" name="password" class="form-control" required></div>
                        <div class="col"><label class="small fw-bold">Confirm</label><input type="password" name="confirm_password" class="form-control" required></div>
                    </div>
                    <button type="submit" class="btn-signup">Create Account</button>
                </form>
                <p class="mt-4 text-center small">Already have an account? <a href="login.php" class="text-success fw-bold text-decoration-none">Log In</a></p>
            </div>
        </main>
    </div>
</div>
</body>
</html>