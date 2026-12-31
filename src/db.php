<?php

require_once __DIR__ . '/config.php';

$tbl_customers      = "tbl_customers";
$tbl_staff          = "tbl_staff";
$tbl_requests       = "tbl_requests";
$tbl_status_history = "tbl_status_history";

$pdo = new PDO(
    "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
    $db_user,
    $db_pass,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
