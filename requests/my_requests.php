<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$page_title = "My Requests";
$uid = current_user_id();

// Received requests (pending action)
$received_sql = "
SELECT er.*, u.full_name AS sender_name, s1.skill_name AS offered_skill, s2.skill_name AS wanted_skill
FROM exchange_requests er
JOIN users u ON er.sender_id = u.id
JOIN skills s1 ON er.offered_skill_id = s1.id
JOIN skills s2 ON er.wanted_skill_id = s2.id
WHERE er.receiver_id = $uid
ORDER BY er.created_at DESC";
$received = mysqli_query($conn, $received_sql);

// Sent requests
$sent_sql = "
SELECT er.*, u.full_name AS receiver_name, s1.skill_name AS offered_skill, s2.skill_name AS wanted_skill
FROM exchange_requests er
JOIN users u ON er.receiver_id = u.id
JOIN skills s1 ON er.offered_skill_id = s1.id
JOIN skills s2 ON er.wanted_skill_id = s2.id
WHERE er.sender_id = $uid
ORDER BY er.created_at DESC";
$sent = mysqli_query($conn, $sent_sql);

include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <?php if (isset($_GET['sent'])): ?>
        <div class="alert alert-success">Request sent successfully!</div>
    <?php endif; ?>
    <?php if (isset($_GET['action'])): ?>
        <div class="alert alert-success">Request <?php echo htmlspecialchars($_GET['action']); ?> successfully.</div>
    <?php endif; ?>

    <ul class="nav nav-tabs" id="reqTabs">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#received">Received (<?php echo mysqli_num_rows($received); ?>)</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#sent">Sent (<?php echo mysqli_num_rows($sent); ?>)</button></li>
    </ul>

    <div class="tab-content mt-4">
        <!-- Received -->
        <div class="tab-pane fade show active" id="received">
            <?php if (mysqli_num_rows($received) === 0): ?>
                <p class="text-muted">No requests received yet.</p>
            <?php else: while ($r = mysqli_fetch_assoc($received)): ?>
                <div class="card card-brand mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6><?php echo htmlspecialchars($r['sender_name']); ?> wants to swap skills with you</h6>
                                <p class="mb-1"><span class="badge badge-offered">They teach: <?php echo htmlspecialchars($r['offered_skill']); ?></span>
                                &rarr; <span class="badge badge-wanted">You teach: <?php echo htmlspecialchars($r['wanted_skill']); ?></span></p>
                                <?php if ($r['message']): ?><p class="small text-muted">"<?php echo htmlspecialchars($r['message']); ?>"</p><?php endif; ?>
                                <small class="text-muted">Sent <?php echo date('M j, Y g:i A', strtotime($r['created_at'])); ?></small>
                            </div>
                            <div class="text-end">
                                <span class="badge status-<?php echo $r['status']; ?> mb-2 d-block"><?php echo ucfirst($r['status']); ?></span>
                                <?php if ($r['status'] === 'pending'): ?>
                                    <a href="respond_request.php?id=<?php echo $r['id']; ?>&action=accepted" class="btn btn-sm btn-success">Accept</a>
                                    <a href="respond_request.php?id=<?php echo $r['id']; ?>&action=rejected" class="btn btn-sm btn-outline-danger">Reject</a>
                                <?php elseif ($r['status'] === 'accepted'): ?>
                                    <a href="/skillsharing/schedule/schedule_session.php?request_id=<?php echo $r['id']; ?>" class="btn btn-sm btn-brand">Schedule Session</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; endif; ?>
        </div>

        <!-- Sent -->
        <div class="tab-pane fade" id="sent">
            <?php if (mysqli_num_rows($sent) === 0): ?>
                <p class="text-muted">You haven't sent any requests yet.</p>
            <?php else: while ($r = mysqli_fetch_assoc($sent)): ?>
                <div class="card card-brand mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6>Request to <?php echo htmlspecialchars($r['receiver_name']); ?></h6>
                                <p class="mb-1"><span class="badge badge-offered">You teach: <?php echo htmlspecialchars($r['offered_skill']); ?></span>
                                &rarr; <span class="badge badge-wanted">They teach: <?php echo htmlspecialchars($r['wanted_skill']); ?></span></p>
                                <small class="text-muted">Sent <?php echo date('M j, Y g:i A', strtotime($r['created_at'])); ?></small>
                            </div>
                            <div class="text-end">
                                <span class="badge status-<?php echo $r['status']; ?> mb-2 d-block"><?php echo ucfirst($r['status']); ?></span>
                                <?php if ($r['status'] === 'accepted'): ?>
                                    <a href="/skillsharing/schedule/schedule_session.php?request_id=<?php echo $r['id']; ?>" class="btn btn-sm btn-brand">Schedule Session</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
