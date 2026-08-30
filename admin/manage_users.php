<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$page_title = "Manage Users";

// Ban / Unban toggle
if (isset($_GET['toggle_status'])) {
    $target_id = (int)$_GET['toggle_status'];
    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM users WHERE id=$target_id AND role='user'"));
    if ($user) {
        $new_status = $user['status'] === 'active' ? 'banned' : 'active';
        $stmt = mysqli_prepare($conn, "UPDATE users SET status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $new_status, $target_id);
        mysqli_stmt_execute($stmt);
    }
    header("Location: manage_users.php");
    exit;
}

$search = trim($_GET['search'] ?? '');
$where = "role='user'";
if ($search !== '') {
    $search_esc = mysqli_real_escape_string($conn, $search);
    $where .= " AND (full_name LIKE '%$search_esc%' OR email LIKE '%$search_esc%')";
}
$users = mysqli_query($conn, "SELECT * FROM users WHERE $where ORDER BY created_at DESC");

include __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid">
<div class="row">
    <div class="col-md-2 sidebar-admin p-0">
        <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="manage_users.php" class="active"><i class="bi bi-people"></i> Manage Users</a>
        <a href="disputes.php"><i class="bi bi-exclamation-triangle"></i> Disputes</a>
    </div>
    <div class="col-md-10 py-4">
        <h3>Manage Users</h3>
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by name or email" value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-2">
                <button class="btn btn-brand w-100">Search</button>
            </div>
        </form>

        <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead style="background-color:#610505;color:#fff;">
                <tr><th>Name</th><th>Email</th><th>City</th><th>Joined</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php while ($u = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><?php echo htmlspecialchars($u['city'] ?: '-'); ?></td>
                    <td><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
                    <td><span class="badge <?php echo $u['status']==='active' ? 'bg-success' : 'bg-danger'; ?>"><?php echo ucfirst($u['status']); ?></span></td>
                    <td>
                        <a href="?toggle_status=<?php echo $u['id']; ?>" class="btn btn-sm <?php echo $u['status']==='active' ? 'btn-outline-danger' : 'btn-outline-success'; ?>"
                           onclick="return confirm('<?php echo $u['status']==='active' ? 'Ban' : 'Unban'; ?> this user?')">
                           <?php echo $u['status']==='active' ? 'Ban' : 'Unban'; ?>
                        </a>
                        <a href="/skillsharing/profile/view_profile.php?id=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline-brand">View</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
