<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$page_title = "View Profile";

$profile_id = (int)($_GET['id'] ?? 0);
if ($profile_id <= 0) { header("Location: /skillsharing/matching/find_matches.php"); exit; }

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$profile_id AND status='active'"));
if (!$user) { header("Location: /skillsharing/matching/find_matches.php"); exit; }

$offered = mysqli_query($conn, "SELECT s.skill_name, uso.proficiency FROM user_skills_offered uso JOIN skills s ON uso.skill_id=s.id WHERE uso.user_id=$profile_id");
$wanted  = mysqli_query($conn, "SELECT s.skill_name FROM user_skills_wanted usw JOIN skills s ON usw.skill_id=s.id WHERE usw.user_id=$profile_id");

include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="card card-brand">
        <div class="card-header card-header-brand d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($user['full_name']); ?></h4>
            <?php if ($profile_id != current_user_id()): ?>
                <a href="/skillsharing/requests/send_request.php?to=<?php echo $profile_id; ?>" class="btn btn-light btn-sm fw-bold">Send Exchange Request</a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <p><strong>City:</strong> <?php echo htmlspecialchars($user['city'] ?: 'Not specified'); ?></p>
            <p><strong>Bio:</strong> <?php echo nl2br(htmlspecialchars($user['bio'] ?: 'No bio provided.')); ?></p>
            <hr>
            <h6>Skills Offered</h6>
            <?php mysqli_data_seek($offered,0); if(mysqli_num_rows($offered)===0): ?>
                <p class="text-muted">None listed.</p>
            <?php else: while($o = mysqli_fetch_assoc($offered)): ?>
                <span class="badge badge-offered p-2 me-1 mb-1"><?php echo htmlspecialchars($o['skill_name'])." (".$o['proficiency'].")"; ?></span>
            <?php endwhile; endif; ?>
            <h6 class="mt-3">Skills Wanted</h6>
            <?php mysqli_data_seek($wanted,0); if(mysqli_num_rows($wanted)===0): ?>
                <p class="text-muted">None listed.</p>
            <?php else: while($w = mysqli_fetch_assoc($wanted)): ?>
                <span class="badge badge-wanted p-2 me-1 mb-1"><?php echo htmlspecialchars($w['skill_name']); ?></span>
            <?php endwhile; endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
