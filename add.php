<?php
require __DIR__ . '/connect.php';

$error = '';
$cityNames = array_fill(0, 5, '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cityNames = $_POST['city_name'] ?? [];

    if (!is_array($cityNames) || count($cityNames) !== 5) {
        $error = 'Please enter all five city names.';
        $cityNames = array_fill(0, 5, '');
    } else {
        $cityNames = array_map('trim', $cityNames);

        foreach ($cityNames as $cityName) {
            if ($cityName === '' || strlen($cityName) > 100) {
                $error = 'Each city name is required and must be 100 characters or fewer.';
                break;
            }
        }

        if ($error === '') {
            try {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare('INSERT INTO city (city_name) VALUES (:city_name)');

                foreach ($cityNames as $cityName) {
                    $stmt->execute(['city_name' => $cityName]);
                }

                $pdo->commit();
                header('Location: add.php?added=1');
                exit;
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log($e->getMessage());
                $error = 'The cities could not be saved. Please check the database and try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add five cities</title>
    <link rel="stylesheet" href="sytle.css">
</head>
<body>
    <h1>Add five cities</h1>

    <?php if (isset($_GET['added'])): ?>
        <p>Five cities were added successfully.</p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="add.php">
        <?php foreach ($cityNames as $index => $cityName): ?>
            <label for="city_name_<?= $index + 1 ?>">City <?= $index + 1 ?></label>
            <input
                type="text"
                id="city_name_<?= $index + 1 ?>"
                name="city_name[]"
                maxlength="100"
                value="<?= htmlspecialchars($cityName) ?>"
                required
            >
        <?php endforeach; ?>
        <button type="submit">Save five cities</button>
    </form>

    <p><a href="index.php">Back to hotels</a></p>
</body>
</html>
