<?php
session_start();
include("connection.php");

$asal = $tujuan = $tanggal = "";
$searchResults = [];

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['search'])) {
    $asal = trim($_GET['asal']);
    $tujuan = trim($_GET['tujuan']);
    $tanggal = $_GET['tanggal'];

    $sql = "
    SELECT t.id_tiket, p.maskapai, p.kode_penerbangan, p.asal, p.tujuan,
           t.tanggal_berangkat, t.harga, t.kelas, t.kursi_tersedia
    FROM tiket t 
    JOIN penerbangan p ON t.id_penerbangan = p.id_penerbangan
    WHERE p.asal LIKE ? AND p.tujuan LIKE ? AND t.tanggal_berangkat = ? AND t.kursi_tersedia > 0
    ";

    $like_asal = "%$asal%";
    $like_tujuan = "%$tujuan%";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $like_asal, $like_tujuan, $tanggal);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $searchResults[] = $row;
    }
    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Astral - Home</title>
    <link rel="stylesheet" href="index.css"/>
</head>

<body>
    <nav class="top">
        <div class="logo">Astral</div>
        <ul class="top-links">
            <li><a href="index.php">Flights</a></li>
            <li><a href="orders.php">My Orders</a></li>
            <li><a href="logout.php" class="logout-link">Log Out</a></li>
        </ul>
    </nav>

    <div class="user-greet">
        <span>Welcome, <?= htmlspecialchars($_SESSION['first_name']) ?>!</span>
    </div>

    <section class="back">
        <h1>Find your next destination</h1>
        <p>Search deals on places and much more...</p>
        <div class="search-box">
            <form class="search-form" action="index.php" method="GET">
                <input type="text" name="asal" placeholder="Where are you from?" value="<?= htmlspecialchars($asal) ?>" required />
                <input type="text" name="tujuan" placeholder="Where are you going?" value="<?= htmlspecialchars($tujuan) ?>" required />
                <input type="date" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>" required />
                <button type="submit" name="search">Search</button>
            </form>
        </div>
    </section>

    <section class="flights-results">
        <?php if (!empty($searchResults)): ?>
            <h2>Available Flights</h2>
            <?php foreach ($searchResults as $flight): ?>
                <div class="flight-card">
                    <div class="flight-info">
                        <h3><?= htmlspecialchars($flight['maskapai']) ?> (<?= htmlspecialchars($flight['kode_penerbangan']) ?>)</h3>
                        <p>From: <?= htmlspecialchars($flight['asal']) ?></p>
                        <p>To: <?= htmlspecialchars($flight['tujuan']) ?></p>
                        <p>Date: <?= htmlspecialchars($flight['tanggal_berangkat']) ?></p>
                        <p>Class: <?= htmlspecialchars($flight['kelas']) ?></p>
                        <p>Price: $<?= number_format($flight['harga'], 2) ?></p>
                        <p>Seats Available: <?= htmlspecialchars($flight['kursi_tersedia']) ?></p>
                        <form action="book.php" method="POST">
                            <input type="hidden" name="id_tiket" value="<?= htmlspecialchars($flight['id_tiket']) ?>" />
                            <input type="hidden" name="tanggal_berangkat" value="<?= htmlspecialchars($flight['tanggal_berangkat']) ?>" />
                            <label for="jumlah">Qty:</label>
                            <input type="number" name="jumlah_dipesan" min="1" max="<?= htmlspecialchars($flight['kursi_tersedia']) ?>" value="1" required />
                            <button type="submit" class="book-btn" name="book">Book Now</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php elseif (isset($_GET['search'])): ?>
            <p class="empty-message">No flights found for your search criteria.</p>
        <?php else: ?>
            <section class="destinations">
                <h2>Popular Destinations</h2>
                <div class="destination-grid">
                    <div class="destination-card">
                        <img src="varcelona.png" alt="Barcelona" />
                        <div class="card-info">
                            <h3>Varcelona</h3>
                            <p>Spanyol</p>
                        </div>
                    </div>
                    <div class="destination-card">
                        <img src="chureito-pagoda-fuji-mountain-sunset-japan.jpg" alt="Tokyo" />
                        <div class="card-info">
                            <h3>Tokyo</h3>
                            <p>Japan</p>
                        </div>
                    </div>
                    <div class="destination-card">
                        <img src="Gambar Lama.jpg" alt="Madrid" />
                        <div class="card-info">
                            <h3>Madrid</h3>
                            <p>Spanyol</p>
                        </div>
                    </div>
                    <div class="destination-card">
                        <img src="bali-pagoda-sunrise-indonesia.jpg" alt="Bali" />
                        <div class="card-info">
                            <h3>Bali</h3>
                            <p>Indonesia</p>
                        </div>
                    </div>
                    <div class="destination-card">
                        <img src="pexels-pixabay-532826.jpg" alt="Paris" />
                        <div class="card-info">
                            <h3>Paris</h3>
                            <p>France</p>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </section>
    
    <footer class="footer" style="text-align:center; padding:1rem; background:#003366; color:white; margin-top:2rem;">
        <p>&copy; 2025 AstralBase. All rights reserved.</p>
    </footer>

</body>

</html>