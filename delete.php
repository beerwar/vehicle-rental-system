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
    $_SESSION['notice'] = 'Record deleted.';
    redirectToList();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Record | Vehicle Rental Information System</title>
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
                <a href="index.php">Records</a>
                <a href="create.php">Add record</a>
            </nav>
        </div>
    </header>

    <main class="shell">
        <p class="eyebrow">Vehicle Rental Information System</p>
        <div class="page-heading">
            <h1>Confirm Deletion</h1>
        </div>
        <div class="form-panel danger">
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
                <button class="btn" type="submit">Confirm Delete</button>
            </form>

            <p><a class="btn btn-outline-secondary" href="index.php">Cancel</a></p>
        </div>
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
