<?php
session_start();
include("connection.php");

$result = $conn->query("SELECT * FROM penerbangan ORDER BY id_penerbangan DESC");
$flights = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $flights[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard - Astral</title>
    <link rel="stylesheet" href="admin_dashboard.css" />
</head>

<body>

    <div class="container">
        <a href="admin_logout.php" class="logout-link">Logout</a>
        <h1>Admin Dashboard</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Flight Code</th>
                        <th>Airline</th>
                        <th>Origin</th>
                        <th>Destination</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($flights as $flight): ?>
                        <tr>
                            <td><?= htmlspecialchars($flight['id_penerbangan']) ?></td>
                            <td><?= htmlspecialchars($flight['kode_penerbangan']) ?></td>
                            <td><?= htmlspecialchars($flight['maskapai']) ?></td>
                            <td><?= htmlspecialchars($flight['asal']) ?></td>
                            <td><?= htmlspecialchars($flight['tujuan']) ?></td>
                            <td>
                                <a class="action" href="delete_flight.php?id=<?= htmlspecialchars($flight['id_penerbangan']) ?>" onclick="return confirm('Are you sure you want to delete this flight?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
    </div>

</body>

</html>