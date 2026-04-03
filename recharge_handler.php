<?php
session_start();
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $amount = filter_var($_POST['amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

    if ($amount > 0) {
        try {
            $conn->beginTransaction();

            // 1. Update the wallet_balance column in the users table
            $stmt = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?");
            $stmt->execute([$amount, $user_id]);

            // 2. Commit the transaction
            $conn->commit();

            // 3. Update the session so the change is immediate on the dashboard
            $_SESSION['wallet_balance'] = ($user['wallet_balance'] ?? 0) + $amount;

            header("Location: beneficiary_dashboard.php?success=Recharged%20KES%20" . number_format($amount, 2));
            exit();

        } catch (Exception $e) {
            $conn->rollBack();
            header("Location: beneficiary_dashboard.php?error=Unable%20to%20process%20recharge");
            exit();
        }
    }
}
header("Location: beneficiary_dashboard.php");
?>