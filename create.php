<?php
require_once 'config.php';

$values = [
    'customer_name' => '',
    'vehicle_plate' => '',
    'rental_start' => '',
    'return_date' => ''
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    $values['customer_name'] = input('customer_name');
    $values['vehicle_plate'] = input('vehicle_plate');
    $values['rental_start'] = input('rental_start');
    $values['return_date'] = input('return_date');

    $errors = validateInput($values);

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO rentals (customer_name, vehicle_plate, rental_start, return_date) VALUES (:customer_name, :vehicle_plate, :rental_start, :return_date)');
        $stmt->execute($values);
        redirectToList();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Record | Vehicle Rental Information System</title>
</head>
<body>
    <h1>Create Record</h1>

    <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="create.php">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <p>
            <label for="customer_name">Customer Name</label><br>
            <input id="customer_name" name="customer_name" type="text" maxlength="100" required
                value="<?= e($values['customer_name']) ?>">
        </p>

        <p>
            <label for="vehicle_plate">Vehicle Plate</label><br>
            <input id="vehicle_plate" name="vehicle_plate" type="text" maxlength="20" required
                value="<?= e($values['vehicle_plate']) ?>">
        </p>

        <p>
            <label for="rental_start">Rental Start</label><br>
            <input id="rental_start" name="rental_start" type="date" required
                value="<?= e($values['rental_start']) ?>">
        </p>

        <p>
            <label for="return_date">Return Date</label><br>
            <input id="return_date" name="return_date" type="date" required
                value="<?= e($values['return_date']) ?>">
        </p>

        <button type="submit">Create Record</button>
    </form>

    <p><a href="index.php">Cancel</a></p>
</body>
</html>
