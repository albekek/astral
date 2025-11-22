<?php
session_start();
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    $user_id = $_SESSION['user_id'];

    $conn->begin_transaction();

    try {
        $stmt = $conn->prepare("UPDATE pesanan SET status = 'dibayar' WHERE id_pesanan = ? AND id_user = ?");
        $stmt->bind_param("ii", $order_id, $user_id);

        if ($stmt->execute()) {
            $conn->commit();
            $message = "Payment successful! Your order status has been updated.";
        } else {
            $conn->rollback();
            $message = "Failed to update order status. Please try again.";
        }

        $stmt->close();
    } catch (Exception $e) {
        $conn->rollback();
        $message = "An error occurred: " . $e->getMessage();
    }
} else {
    header("Location: orders.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Payment Confirmation - Astral</title>
<link rel="stylesheet" href="pay.css"/>
</head>
<body>
  <div class="message-container">
    <p class="<?= isset($message) && strpos($message, 'successful') !== false ? 'success' : 'error' ?>">
      <?= htmlspecialchars($message) ?>
    </p>
    <a href="orders.php" class="button">View My Orders</a>
  </div>
</body>
</html>
