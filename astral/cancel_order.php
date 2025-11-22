<?php
session_start();
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    $user_id = $_SESSION['user_id'];

    $conn->begin_transaction();

    try {
        $stmt = $conn->prepare("UPDATE pesanan SET status = 'dibatalkan' WHERE id_pesanan = ? AND id_user = ? AND status != 'dibayar'");
        $stmt->bind_param("ii", $order_id, $user_id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $conn->commit();
                $message = "Order cancelled successfully.";
            } else {
                $conn->rollback();
                $message = "Failed to cancel order. It may already be processed or paid.";
            }
        } else {
            $conn->rollback();
            $message = "Failed to cancel order. Please try again.";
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
<title>Cancel Order - Astral</title>
<link rel="stylesheet" href="cancel_order.css" />
</head>
<body>
  <div class="message-container">
    <?php if (isset($message)): ?>
      <p class="success"><?=htmlspecialchars($message)?></p>
    <?php else: ?>
      <p class="error"><?=htmlspecialchars($error)?></p>
    <?php endif; ?>
    <a href="orders.php" class="button">Back to My Orders</a>
  </div>
</body>
</html>
