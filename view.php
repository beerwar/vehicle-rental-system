<?php
require_once 'config.php';

$id = validId($_GET['id'] ?? null);

if ($id === false) {
    notFound();
}

$stmt = $pdo->prepare('SELECT * FROM rentals WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    notFound();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Details | Vehicle Rental Information System</title>
</head>
<body>
    <h1>Record Details</h1>
    <dl>
        <dt>ID</dt>
        <dd><?= e($record['id']) ?></dd>
        <dt>Customer Name</dt>
        <dd><?= e($record['customer_name']) ?></dd>
        <dt>Vehicle Plate</dt>
        <dd><?= e($record['vehicle_plate']) ?></dd>
        <dt>Rental Start</dt>
        <dd><?= e($record['rental_start']) ?></dd>
        <dt>Return Date</dt>
        <dd><?= e($record['return_date']) ?></dd>
    </dl>
    <p><a href="index.php">Back</a></p>
</body>
</html>
