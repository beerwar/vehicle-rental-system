<?php
require_once 'config.php';

$id = validId($_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));

if ($id === false) {
    notFound();
}

$stmt = $pdo->prepare('SELECT * FROM rentals WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    notFound();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    if (($_POST['confirm'] ?? '') !== '1') {
        http_response_code(400);
        exit('Deletion must be confirmed.');
    }

    $stmt = $pdo->prepare('DELETE FROM rentals WHERE id = :id');
    $stmt->execute(['id' => $id]);
    redirectToList();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Record | Vehicle Rental Information System</title>
</head>
<body>
    <h1>Confirm Deletion</h1>
    <p>Are you sure you want to delete this record?</p>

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

    <form method="post" action="delete.php">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <input type="hidden" name="confirm" value="1">
        <button type="submit">Confirm Delete</button>
    </form>

    <p><a href="index.php">Cancel</a></p>
</body>
</html>
