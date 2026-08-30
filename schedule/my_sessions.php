<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$page_title = "My Sessions";
$uid = current_user_id();

// Handle status changes (mark completed / cancel) - only participants can do this
if (isset($_GET['update_status'])) {
    $session_id = (int)$_GET['update_status'];
    $new_status = $_GET['status'];
    if (in_array($new_status, ['completed', 'cancelled'])) {
        $check = mysqli_query($conn, "
            SELECT ses.id FROM sessions ses
            JOIN exchange_requests er ON ses.request_id = er.id
            WHERE ses.id = $session_id AND (er.sender_id = $uid OR er.receiver_id = $uid)
        ");
        if (mysqli_num_rows($check) === 1) {
            $stmt = mysqli_prepare($conn, "UPDATE sessions SET status=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "si", $new_status, $session_id);
            mysqli_stmt_execute($stmt);
        }
    }
    header("Location: my_sessions.php");
    exit;
}

$sql = "
SELECT ses.*, er.sender_id, er.receiver_id, s1.skill_name AS offered_skill, s2.skill_name AS wanted_skill,
       su.full_name AS sender_name, ru.full_name AS receiver_name
FROM sessions ses
JOIN exchange_requests er ON ses.request_id = er.id
JOIN skills s1 ON er.offered_skill_id = s1.id
JOIN skills s2 ON er.wanted_skill_id = s2.id
JOIN users su ON er.sender_id = su.id
JOIN users ru ON er.receiver_id = ru.id
WHERE er.sender_id = $uid OR er.receiver_id = $uid
ORDER BY ses.session_date ASC, ses.session_time ASC
";
$sessions = mysqli_query($conn, $sql);

include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <?php if (isset($_GET['scheduled'])): ?>
        <div class="alert alert-success">Session scheduled successfully!</div>
    <?php endif; ?>

    <h3><i class="bi bi-calendar-week"></i> My Sessions</h3>

    <?php if (mysqli_num_rows($sessions) === 0): ?>
        <p class="text-muted">No sessions scheduled yet. Accept a request first, then schedule a session.</p>
    <?php else: ?>
        <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead style="background-color:#610505;color:#fff;">
                <tr>
                    <th>Partner</th>
                    <th>Exchange</th>
                    <th>Date & Time</th>
                    <th>Duration</th>
                    <th>Meeting Link</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($s = mysqli_fetch_assoc($sessions)):
                $partner = ($s['sender_id'] == $uid) ? $s['receiver_name'] : $s['sender_name'];
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($partner); ?></td>
                    <td><?php echo htmlspecialchars($s['offered_skill']); ?> &harr; <?php echo htmlspecialchars($s['wanted_skill']); ?></td>
                    <td><?php echo date('M j, Y', strtotime($s['session_date'])) . ' @ ' . date('g:i A', strtotime($s['session_time'])); ?></td>
                    <td><?php echo $s['duration_minutes']; ?> min</td>
                    <td><?php echo $s['meeting_link'] ? '<a href="'.htmlspecialchars($s['meeting_link']).'" target="_blank">Join</a>' : '&mdash;'; ?></td>
                    <td><span class="badge status-<?php echo $s['status']; ?>"><?php echo ucfirst($s['status']); ?></span></td>
                    <td>
                        <?php if ($s['status'] === 'scheduled'): ?>
                            <a href="?update_status=<?php echo $s['id']; ?>&status=completed" class="btn btn-sm btn-success">Mark Done</a>
                            <a href="?update_status=<?php echo $s['id']; ?>&status=cancelled" class="btn btn-sm btn-outline-danger">Cancel</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
