<?php
require __DIR__ . '/connect.php';

$error = '';
$hotelName = '';
$price = '';
$cityId = '';

$cityStmt = $pdo->query('SELECT city_id, city_name FROM city ORDER BY city_name');
$cities = $cityStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hotelName = trim($_POST['hotel_name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $cityId = $_POST['city_id'] ?? '';

    if ($hotelName === '' || strlen($hotelName) > 150) {
        $error = 'Enter a hotel name of 1 to 150 characters.';
    } elseif (!is_numeric($price) || (float) $price < 0) {
        $error = 'Enter a valid, non-negative price.';
    } elseif ($cityId === '' || filter_var($cityId, FILTER_VALIDATE_INT) === false) {
        $error = 'Please select a city.';
    } else {
        $checkCity = $pdo->prepare('SELECT COUNT(*) FROM city WHERE city_id = :city_id');
        $checkCity->execute(['city_id' => $cityId]);

        if ((int) $checkCity->fetchColumn() === 0) {
            $error = 'The selected city was not found. Please choose a city again.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO hotel (hotel_name, price, city_id)
                     VALUES (:hotel_name, :price, :city_id)'
                );
                $stmt->execute([
                    'hotel_name' => $hotelName,
                    'price' => $price,
                    'city_id' => $cityId,
                ]);

                header('Location: index.php');
                exit;
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = 'The hotel could not be saved. Please check the database and try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add hotel</title>
    <link rel="stylesheet" href="sytle.css">
</head>
<body>
    <h1>Add hotel</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if (count($cities) === 0): ?>
        <p>Add cities before adding a hotel.</p>
        <p><a href="add.php">Add five cities</a></p>
    <?php else: ?>
        <form method="post" action="add_hotel.php">
            <label for="hotel_name">Hotel name</label>
            <input
                type="text"
                id="hotel_name"
                name="hotel_name"
                maxlength="150"
                value="<?= htmlspecialchars($hotelName) ?>"
                required
            >

            <label for="price">Price</label>
            <input
                type="number"
                id="price"
                name="price"
                min="0"
                step="0.01"
                value="<?= htmlspecialchars($price) ?>"
                required
            >

            <label for="city_id">City</label>
            <select id="city_id" name="city_id" required>
                <option value="">Select a city</option>
                <?php foreach ($cities as $city): ?>
                    <option
                        value="<?= (int) $city['city_id'] ?>"
                        <?= (string) $cityId === (string) $city['city_id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($city['city_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Save hotel</button>
        </form>
    <?php endif; ?>

    <p><a href="index.php">Back to hotels</a></p>
</body>
</html>
