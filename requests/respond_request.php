<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$uid = current_user_id();

$id     = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';

if (!in_array($action, ['accepted', 'rejected']) || $id <= 0) {
    header("Location: my_requests.php");
    exit;
}

// Ensure this request belongs to the logged-in user (as receiver) and is still pending
$stmt = mysqli_prepare($conn, "SELECT id FROM exchange_requests WHERE id=? AND receiver_id=? AND status='pending'");
mysqli_stmt_bind_param($stmt, "ii", $id, $uid);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) === 1) {
    $update = mysqli_prepare($conn, "UPDATE exchange_requests SET status=? WHERE id=?");
    mysqli_stmt_bind_param($update, "si", $action, $id);
    mysqli_stmt_execute($update);
}

header("Location: my_requests.php?action=" . urlencode($action));
exit;
