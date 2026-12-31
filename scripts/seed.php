<?php

// ********************************************************************
// This fills the database with made-up data:
//      1 staff account,
//      10 customers and
//      25 requests with their status history.
// ********************************************************************

if (PHP_SAPI != 'cli') {
    exit('Run this script from the command line.');
}

require __DIR__ . '/../src/db.php';

if ($pdo->query("select count(*) from $tbl_customers")->fetchColumn() > 0) {
    exit("Data already exists. Nothing added.\n");
}

$names = ['Ali Raza', 'Sara Khan', 'Bilal Ahmed', 'Ayesha Malik', 'Usman Tariq', 'Hania Shah', 'Kamran Iqbal', 'Nida Yousaf', 'Faisal Mehmood', 'Zainab Noor'];
$categories = ['Panel fault', 'Inverter issue', 'Cleaning', 'Billing'];
$statuses = ['Open', 'In Progress', 'Resolved', 'Closed'];
$hash = password_hash('Test@1234', PASSWORD_DEFAULT);

$pdo->beginTransaction();
$stmt = $pdo->prepare("INSERT INTO $tbl_staff (username, password_hash) VALUES (?, ?)");
$stmt->execute(['admin', $hash]);
$staffId = $pdo->lastInsertId();

$stmt = $pdo->prepare("INSERT INTO $tbl_customers
    (full_name, email, password_hash, phone, address) VALUES (?, ?, ?, ?, ?)");
$rows = [];
foreach ($names as $i => $name) {
    $address = 'House ' . ($i + 1) . ', Satellite Town, Rawalpindi';
    $stmt->execute([$name, 'customer' . ($i + 1) . '@example.com', $hash,
                    '0300-00000' . str_pad($i, 2, '0', STR_PAD_LEFT), $address]);
    $rows[] = ['id' => $pdo->lastInsertId(), 'address' => $address];
}

$requestStmt = $pdo->prepare("INSERT INTO $tbl_requests
    (customer_id, category, description, address, status, created_at, updated_at)
    VALUES (?, ?, ?, ?, ?, ?, ?)");
$historyStmt = $pdo->prepare("INSERT INTO $tbl_status_history
    (request_id, status, note, changed_by, created_at) VALUES (?, ?, ?, ?, ?)");

for ($i = 0; $i < 25; $i++) {
    $row = $rows[$i % count($rows)];
    $category = $categories[$i % 4];
    $last = ($i + intdiv($i, 4)) % 4;   // how far this request has got
    $start = strtotime('-' . (30 - $i) . ' days');
    $created = date('Y-m-d H:i:s', $start);
    $updated = date('Y-m-d H:i:s', strtotime("+$last days", $start));

    $requestStmt->execute([$row['id'], $category, "Sample request about: $category",
        $row['address'], $statuses[$last], $created, $updated]);
    $requestId = $pdo->lastInsertId();

    for ($s = 0; $s <= $last; $s++) {
        $historyStmt->execute([$requestId, $statuses[$s], "Status set to {$statuses[$s]}",
            $s === 0 ? null : $staffId,
            date('Y-m-d H:i:s', strtotime("+$s days", $start))]);
    }
}

$pdo->commit();
echo "Added 1 staff, 10 customers and 25 requests.\n";
