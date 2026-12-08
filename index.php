<?php
require_once 'config.php';

$records = $pdo->query('SELECT * FROM rentals ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Rental Information System</title>
</head>
<body>
    <h1>Vehicle Rental Information System</h1>
    <p><a href="create.php">Add New</a></p>

    <?php if (!$records): ?>
        <p>No records found.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Vehicle Plate</th>
                    <th>Rental Start</th>
                    <th>Return Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?= e($record['id']) ?></td>
                        <td><?= e($record['customer_name']) ?></td>
                        <td><?= e($record['vehicle_plate']) ?></td>
                        <td><?= e($record['rental_start']) ?></td>
                        <td><?= e($record['return_date']) ?></td>
                        <td>
                            <a href="view.php?id=<?= e($record['id']) ?>">View</a>
                            <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a>
                            <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
