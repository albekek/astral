<?php
session_start();
include("connection.php");

$booking_msg = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['book'])) {
    $id_tiket = intval($_POST['id_tiket']);
    $jumlah_dipesan = intval($_POST['jumlah_dipesan']);
    $id_user = $_SESSION['user_id'];

    if ($jumlah_dipesan < 1) {
        $error_msg = "Please enter a valid number of tickets.";
    } else {
        $stmt = $conn->prepare("SELECT kursi_tersedia, harga FROM tiket WHERE id_tiket = ?");
        $stmt->bind_param("i", $id_tiket);
        $stmt->execute();
        $stmt->bind_result($kursi_tersedia, $harga);
        if ($stmt->fetch()) {
            if ($jumlah_dipesan > $kursi_tersedia) {
                $error_msg = "Not enough seats available. Seats left: $kursi_tersedia.";
            } else {
                $stmt->close();
                $total_harga = $harga * $jumlah_dipesan;
                $stmt = $conn->prepare("INSERT INTO pesanan (id_user, id_tiket, jumlah_dipesan, total_harga) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiid", $id_user, $id_tiket, $jumlah_dipesan, $total_harga);
                if ($stmt->execute()) {
                    $booking_msg = "Booking successful! You booked $jumlah_dipesan ticket(s).";
                } else {
                    $error_msg = "Failed to book tickets, please try again.";
                }
            }
        } else {
            $error_msg = "Flight ticket not found.";
        }
        $stmt->close();
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Booking Result - Astral</title>
<link rel="stylesheet" href="book.css"/>
</head>
<body>
  <div class="result-container">
    <?php if ($booking_msg): ?>
      <p class="success"><?=htmlspecialchars($booking_msg)?></p>
    <?php else: ?>
      <p class="error"><?=htmlspecialchars($error_msg)?></p>
    <?php endif; ?>
    <a href="orders.php" class="button">View Orders</a>
    <a href="index.php" class="button">Back to Home</a>
  </div>
</body>
</html>
