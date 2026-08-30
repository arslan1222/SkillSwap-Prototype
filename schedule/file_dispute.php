<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$page_title = "Report an Issue";
$uid = current_user_id();
$errors = [];
$success = "";

// Get sessions this user participated in, to optionally link a dispute to one
$sessions_sql = "
SELECT ses.id, ses.session_date, er.sender_id, er.receiver_id, su.full_name AS sender_name, ru.full_name AS receiver_name
FROM sessions ses
JOIN exchange_requests er ON ses.request_id = er.id
JOIN users su ON er.sender_id = su.id
JOIN users ru ON er.receiver_id = ru.id
WHERE er.sender_id=$uid OR er.receiver_id=$uid
ORDER BY ses.session_date DESC
";
$my_sessions = mysqli_query($conn, $sessions_sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $against_user = (int)$_POST['against_user'];
    $session_id   = !empty($_POST['session_id']) ? (int)$_POST['session_id'] : null;
    $subject      = trim($_POST['subject']);
    $description  = trim($_POST['description']);

    if ($against_user <= 0 || $subject === '' || $description === '') {
        $errors[] = "Please fill in all required fields.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO disputes (reported_by, against_user, session_id, subject, description) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiiss", $uid, $against_user, $session_id, $subject, $description);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Your report has been submitted. Our admin team will review it shortly.";
        } else {
            $errors[] = "Could not submit report. Please try again.";
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card card-brand">
                <div class="card-header card-header-brand"><h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Report an Issue / Dispute</h5></div>
                <div class="card-body">
                    <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger"><?php foreach ($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Related Session (optional)</label>
                            <select name="session_id" id="session_select" class="form-select" onchange="autoFillUser()">
                                <option value="">-- Not related to a specific session --</option>
                                <?php mysqli_data_seek($my_sessions,0); while ($s = mysqli_fetch_assoc($my_sessions)):
                                    $other_id = $s['sender_id']==$uid ? $s['receiver_id'] : $s['sender_id'];
                                    $other_name = $s['sender_id']==$uid ? $s['receiver_name'] : $s['sender_name'];
                                ?>
                                    <option value="<?php echo $s['id']; ?>" data-user="<?php echo $other_id; ?>">
                                        <?php echo date('M j, Y', strtotime($s['session_date'])) . ' with ' . htmlspecialchars($other_name); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">User being reported (ID)</label>
                            <input type="number" name="against_user" id="against_user" class="form-control" required>
                            <small class="text-muted">Selecting a session above will auto-fill this.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" required placeholder="Brief summary of the issue">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4" required placeholder="Describe what happened..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-brand">Submit Report</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function autoFillUser() {
    const sel = document.getElementById('session_select');
    const opt = sel.options[sel.selectedIndex];
    const userId = opt.getAttribute('data-user');
    if (userId) document.getElementById('against_user').value = userId;
}
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
