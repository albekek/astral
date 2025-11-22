<?php
session_start();
include("connection.php");

$id_user = $_SESSION['user_id'];
$orders = [];

$stmt = $conn->prepare("
    SELECT p.id_pesanan, p.jumlah_dipesan, p.total_harga, p.status,
           pn.kode_penerbangan, t.tanggal_berangkat, p.tanggal_pesan
    FROM pesanan p
    JOIN tiket t ON p.id_tiket = t.id_tiket
    JOIN penerbangan pn ON t.id_penerbangan = pn.id_penerbangan
    WHERE p.id_user = ?
    ORDER BY p.tanggal_pesan DESC
");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
  $orders[] = $row;
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Your Orders - Astral</title>
  <link rel="stylesheet" href="orders.css" />
</head>

<body>
  <div class="container">
    <h1>Your Orders</h1>
    <?php if (empty($orders)): ?>
      <p>You have no orders yet.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Flight Code</th>
            <th>Departure Date</th>
            <th>Order Date</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $order): ?>
            <tr>

              <td><?= htmlspecialchars($order['id_pesanan']) ?></td>
              <td><?= htmlspecialchars($order['kode_penerbangan']) ?></td>
              <td><?= htmlspecialchars($order['tanggal_berangkat']) ?></td>
              <td><?= htmlspecialchars($order['tanggal_pesan']) ?></td>
              <td><?= htmlspecialchars($order['jumlah_dipesan']) ?></td>
              <td>$<?= number_format($order['total_harga'], 2) ?></td>
              <td class="status <?= htmlspecialchars($order['status']) ?>">
                <?= htmlspecialchars($order['status']) ?>
              <td>
                <?php if ($order['status'] === 'pending'): ?>
                  <form action="pay.php" method="POST" style="display:inline;">
                    <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id_pesanan']) ?>">
                    <button type="submit" class="pay-button">Pay</button>
                  </form>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($order['status'] === 'pending'): ?>
                  <form action="cancel_order.php" method="POST" style="display:inline;">
                    <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id_pesanan']) ?>">
                    <button type="submit" onclick="return confirm('Are you sure you want to cancel this order?')" style="background:#cc0000; color:#fff; border:none; padding:5px 10px; border-radius:5px; cursor:pointer;">Cancel</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
    <a href="index.php" class="back-link">Back to Home</a>
  </div>
</body>

</html>