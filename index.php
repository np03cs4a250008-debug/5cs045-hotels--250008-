<?php
require __DIR__ . '/connect.php';

$sql = "SELECT hotel.hotel_id, hotel.hotel_name, hotel.price, city.city_id
        FROM hotel
        LEFT JOIN city ON hotel.city_id = city.city_id";

$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hotels</title>
    <link rel="stylesheet" href="sytle.css">
</head>
<body>
    <h1>Hotel Management</h1>
    <a href="add.php">Add five cities</a> |
    <a href="city.php">View cities</a>

    <table>
        <tr>
            <th>Hotel name</th>
            <th>Price</th>
            <th>City ID</th>
            <th>Action</th>
        </tr>

        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['hotel_name']) ?></td>
                <td><?= htmlspecialchars((string) $row['price']) ?></td>
                <td>
                    <?= $row['city_id'] === null
                        ? 'Not assigned'
                        : htmlspecialchars((string) $row['city_id']) ?>
                </td>
                <td>
                    <a href="edit.php?id=<?= (int) $row['hotel_id'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $row['hotel_id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>