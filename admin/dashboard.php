<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$page_title = "Admin Dashboard";

$total_users    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM users WHERE role='user'"))['c'];
$banned_users   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM users WHERE status='banned'"))['c'];
$total_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM exchange_requests"))['c'];
$total_sessions = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM sessions"))['c'];
$open_disputes  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM disputes WHERE status != 'resolved'"))['c'];

include __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid">
<div class="row">
    <div class="col-md-2 sidebar-admin p-0">
        <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="manage_users.php"><i class="bi bi-people"></i> Manage Users</a>
        <a href="disputes.php"><i class="bi bi-exclamation-triangle"></i> Disputes</a>
    </div>
    <div class="col-md-10 py-4">
        <h3>Admin Dashboard</h3>
        <p class="text-muted">Platform monitoring overview.</p>
        <div class="row g-4 mt-2">
            <div class="col-md-3">
                <div class="card card-brand text-center p-3">
                    <h2><?php echo $total_users; ?></h2>
                    <p class="mb-0">Total Users</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-brand text-center p-3">
                    <h2><?php echo $banned_users; ?></h2>
                    <p class="mb-0">Banned Users</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-brand text-center p-3">
                    <h2><?php echo $total_requests; ?></h2>
                    <p class="mb-0">Total Requests</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-brand text-center p-3">
                    <h2><?php echo $total_sessions; ?></h2>
                    <p class="mb-0">Total Sessions</p>
                </div>
            </div>
        </div>
        <div class="row g-4 mt-1">
            <div class="col-md-3">
                <div class="card card-brand text-center p-3">
                    <h2><?php echo $open_disputes; ?></h2>
                    <p class="mb-0">Open Disputes</p>
                    <a href="disputes.php" class="btn btn-sm mt-2 text-light border-light">Review</a>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
