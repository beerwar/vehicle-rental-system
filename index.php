<?php
require_once 'config.php';

$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);

$records = $pdo->query('SELECT * FROM rentals ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Rental Information System</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3.min.css">
    <link rel="stylesheet" href="css/style.css?v=portfolio-20261209">
    <script src="js/main.js" defer></script>
</head>
<body>
    <header class="topbar">
        <div class="shell">
            <a class="brand" href="https://2450121.techxp.me/"><span>AB.</span> Web Systems Archive</a>
            <nav aria-label="System navigation">
                <a href="https://2450121.techxp.me/#case-studies">All case studies</a>
                <a href="index.php" aria-current="page">Records</a>
                <a href="create.php">Add record</a>
            </nav>
        </div>
    </header>

    <main class="shell">
        <p class="eyebrow">Case study / Vehicle rentals</p>
        <div class="list-heading">
            <div>
                <h1>Vehicle Rental Information System</h1>
                <p class="subtitle">Browse, search and manage sample records.</p>
            </div>
            <a class="btn button" href="create.php">+ Add New</a>
        </div>

        <?php if ($notice !== ''): ?>
            <p class="notice" role="status"><?= e($notice) ?></p>
        <?php endif; ?>

        <?php if (!$records): ?>
            <p class="empty">No records found.</p>
        <?php else: ?>
        <div class="toolbar" id="record-tools" hidden>
            <div class="search-field">
                <label class="form-label" for="record-search">Search records</label>
                <input class="form-control" type="search" id="record-search" placeholder="Search any field">
            </div>
            <button type="button" class="btn clear-button" id="record-clear">Clear</button>
            <p class="record-count" id="record-count" aria-live="polite"></p>
            <p class="hint">Click a column heading to sort.</p>
        </div>
        <div class="table-responsive table-wrap" tabindex="0" role="region" aria-label="Record list, scroll horizontally on small screens">
            <table class="table table-striped table-hover align-middle" id="records">
                <caption>Sample records. Use fictional information in this demo.</caption>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Customer Name</th>
                        <th scope="col">Vehicle Plate</th>
                        <th scope="col">Rental Start</th>
                        <th scope="col">Return Date</th>
                        <th scope="col">Actions</th>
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
                                <a class="btn btn-sm record-action" href="view.php?id=<?= e($record['id']) ?>">View</a>
                                <a class="btn btn-sm record-action" href="edit.php?id=<?= e($record['id']) ?>">Edit</a>
                                <a class="btn btn-sm record-action action-delete" href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="empty" id="no-matches" hidden>No matching records. Try another search.</p>
        <?php endif; ?>
        <details class="switcher">
            <summary>Switch case study</summary>
            <ul>
                <li><a href="https://2450121.techxp.me/case-studies/equipment-system/index.php">Equipment</a></li>
                <li><a href="https://2450121.techxp.me/case-studies/activity-registration-system/index.php">Activities</a></li>
                <li><a href="https://2450121.techxp.me/case-studies/employee-system/index.php">Employees</a></li>
                <li><span aria-current="page">Vehicle rentals</span></li>
                <li><a href="https://2450121.techxp.me/case-studies/service-system/index.php">Services</a></li>
            </ul>
        </details>
    </main>

    <footer>
        <div class="shell">Coursework demo &middot; <a href="https://2450121.techxp.me/">My website</a> &middot; <a href="https://github.com/beerwar/vehicle-rental-system">Source repository</a> &middot; <a href="https://github.com/beerwar">GitHub profile</a></div>
    </footer>
</body>
</html>
