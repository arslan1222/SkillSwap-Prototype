<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$page_title = "Disputes";

// Update dispute status / add admin notes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_dispute'])) {
    $dispute_id  = (int)$_POST['dispute_id'];
    $status      = $_POST['status'];
    $admin_notes = trim($_POST['admin_notes']);

    $stmt = mysqli_prepare($conn, "UPDATE disputes SET status=?, admin_notes=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssi", $status, $admin_notes, $dispute_id);
    mysqli_stmt_execute($stmt);
    header("Location: disputes.php?updated=1");
    exit;
}

$sql = "
SELECT d.*, ru.full_name AS reporter_name, au.full_name AS against_name
FROM disputes d
JOIN users ru ON d.reported_by = ru.id
JOIN users au ON d.against_user = au.id
ORDER BY FIELD(d.status,'open','under_review','resolved'), d.created_at DESC
";
$disputes = mysqli_query($conn, $sql);

include __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid">
<div class="row">
    <div class="col-md-2 sidebar-admin p-0">
        <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="manage_users.php"><i class="bi bi-people"></i> Manage Users</a>
        <a href="disputes.php" class="active"><i class="bi bi-exclamation-triangle"></i> Disputes</a>
    </div>
    <div class="col-md-10 py-4">
        <h3>Dispute Resolution</h3>
        <?php if (isset($_GET['updated'])): ?><div class="alert alert-success">Dispute updated.</div><?php endif; ?>

        <?php if (mysqli_num_rows($disputes) === 0): ?>
            <p class="text-muted">No disputes reported.</p>
        <?php else: while ($d = mysqli_fetch_assoc($disputes)): ?>
            <div class="card card-brand mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h6><?php echo htmlspecialchars($d['subject']); ?></h6>
                        <span class="badge status-<?php echo $d['status']; ?>"><?php echo ucfirst(str_replace('_',' ',$d['status'])); ?></span>
                    </div>
                    <p class="mb-1"><strong>Reported by:</strong> <?php echo htmlspecialchars($d['reporter_name']); ?> &nbsp;|&nbsp; <strong>Against:</strong> <?php echo htmlspecialchars($d['against_name']); ?></p>
                    <p><?php echo nl2br(htmlspecialchars($d['description'])); ?></p>
                    <small class="text-muted">Filed <?php echo date('M j, Y g:i A', strtotime($d['created_at'])); ?></small>
                    <hr>
                    <form method="POST" class="row g-2">
                        <input type="hidden" name="dispute_id" value="<?php echo $d['id']; ?>">
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="open" <?php echo $d['status']=='open'?'selected':''; ?>>Open</option>
                                <option value="under_review" <?php echo $d['status']=='under_review'?'selected':''; ?>>Under Review</option>
                                <option value="resolved" <?php echo $d['status']=='resolved'?'selected':''; ?>>Resolved</option>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <input type="text" name="admin_notes" class="form-control" placeholder="Admin resolution notes" value="<?php echo htmlspecialchars($d['admin_notes']); ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" name="update_dispute" class="btn btn-brand w-100">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endwhile; endif; ?>
    </div>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
