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

$values = [
    'customer_name' => (string) $record['customer_name'],
    'vehicle_plate' => (string) $record['vehicle_plate'],
    'rental_start' => (string) $record['rental_start'],
    'return_date' => (string) $record['return_date']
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
        $values['id'] = $id;
        $stmt = $pdo->prepare('UPDATE rentals SET customer_name = :customer_name, vehicle_plate = :vehicle_plate, rental_start = :rental_start, return_date = :return_date WHERE id = :id');
        $stmt->execute($values);
        $_SESSION['notice'] = 'Record updated.';
        redirectToList();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record | Vehicle Rental Information System</title>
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
            <h1>Edit Record</h1>
        </div>
        <div class="form-panel">

            <?php if ($errors): ?>
                <ul class="errors" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <p class="hint" id="date-hint" aria-live="polite">Use real calendar dates. The return date must be later.</p>
            <form method="post" action="edit.php">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="id" value="<?= e($id) ?>">
                <p>
                    <label class="form-label" for="customer_name">Customer Name</label>
                    <input class="form-control" id="customer_name" name="customer_name" type="text" maxlength="100" required
                        value="<?= e($values['customer_name']) ?>">
                </p>

                <p>
                    <label class="form-label" for="vehicle_plate">Vehicle Plate</label>
                    <input class="form-control" id="vehicle_plate" name="vehicle_plate" type="text" maxlength="20" required
                        value="<?= e($values['vehicle_plate']) ?>">
                </p>

                <p>
                    <label class="form-label" for="rental_start">Rental Start</label>
                    <input class="form-control" id="rental_start" name="rental_start" type="date" required
                        value="<?= e($values['rental_start']) ?>">
                </p>

                <p>
                    <label class="form-label" for="return_date">Return Date</label>
                    <input class="form-control" id="return_date" name="return_date" type="date" required
                        value="<?= e($values['return_date']) ?>">
                </p>

                <button class="btn" type="submit">Save Changes</button>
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
