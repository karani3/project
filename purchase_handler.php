<?php
session_start();
require 'config.php'; // Resolves image_fed1cb.png

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $tree_name = $_POST['tree_name']; // Matches fixed column
    $price = (float)$_POST['price'];

    try {
        $conn->beginTransaction();

        // 1. Check balance
        $stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['wallet_balance'] >= $price) {
            // 2. Deduct money
            $updateW = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance - ? WHERE id = ?");
            $updateW->execute([$price, $user_id]);

            // 3. Add to portfolio
            $addT = $conn->prepare("INSERT INTO seedlings (owner_id, tree_name, status) VALUES (?, ?, 10)");
            $addT->execute([$user_id, $tree_name]);

            $conn->commit();
            header("Location: my_portfolio.php?success=Purchased " . urlencode($tree_name));
        } else {
            header("Location: buy_seedlings.php?error=Insufficient balance.");
        }
    } catch (Exception $e) {
        $conn->rollBack();
        header("Location: buy_seedlings.php?error=Error: " . urlencode($e->getMessage()));
    }
}
?>