<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_login();
$page_title = "Dashboard";
$uid = current_user_id();

$offered_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM user_skills_offered WHERE user_id=$uid"))['c'];
$wanted_count  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM user_skills_wanted WHERE user_id=$uid"))['c'];
$pending_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM exchange_requests WHERE receiver_id=$uid AND status='pending'"))['c'];
$upcoming_sql = "SELECT COUNT(*) c FROM sessions ses JOIN exchange_requests er ON ses.request_id=er.id
                  WHERE (er.sender_id=$uid OR er.receiver_id=$uid) AND ses.status='scheduled'";
$upcoming_count = mysqli_fetch_assoc(mysqli_query($conn, $upcoming_sql))['c'];

include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <h3>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?> 👋</h3>
    <p class="text-muted">Here's a quick overview of your SkillSwap activity.</p>

    <div class="row g-4 mt-2">
        <div class="col-md-3">
            <div class="card card-brand text-center p-3">
                <h2 style="color:#610505;"><?php echo $offered_count; ?></h2>
                <p class="mb-0">Skills Offered</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-brand text-center p-3">
                <h2 style="color:#610505;"><?php echo $wanted_count; ?></h2>
                <p class="mb-0">Skills Wanted</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-brand text-center p-3">
                <h2 style="color:#610505;"><?php echo $pending_count; ?></h2>
                <p class="mb-0">Pending Requests</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-brand text-center p-3">
                <h2 style="color:#610505;"><?php echo $upcoming_count; ?></h2>
                <p class="mb-0">Upcoming Sessions</p>
            </div>
        </div>
    </div>

    <div class="row mt-5 g-4">
        <div class="col-md-3"><a href="/skillsharing/profile/edit_profile.php" class="btn btn-outline-brand w-100 py-3"><i class="bi bi-person-badge d-block fs-3 mb-1"></i>My Profile</a></div>
        <div class="col-md-3"><a href="/skillsharing/matching/find_matches.php" class="btn btn-outline-brand w-100 py-3"><i class="bi bi-people d-block fs-3 mb-1"></i>Find Matches</a></div>
        <div class="col-md-3"><a href="/skillsharing/requests/my_requests.php" class="btn btn-outline-brand w-100 py-3"><i class="bi bi-envelope d-block fs-3 mb-1"></i>My Requests</a></div>
        <div class="col-md-3"><a href="/skillsharing/schedule/my_sessions.php" class="btn btn-outline-brand w-100 py-3"><i class="bi bi-calendar-week d-block fs-3 mb-1"></i>My Sessions</a></div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
