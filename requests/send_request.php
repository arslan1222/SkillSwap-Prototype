<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$page_title = "Send Request";
$uid = current_user_id();
$errors = [];

$receiver_id = (int)($_GET['to'] ?? $_POST['receiver_id'] ?? 0);
if ($receiver_id <= 0 || $receiver_id == $uid) {
    header("Location: /skillsharing/matching/find_matches.php");
    exit;
}

$receiver = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$receiver_id AND status='active'"));
if (!$receiver) { header("Location: /skillsharing/matching/find_matches.php"); exit; }

// My offered skills (what I can teach them)
$my_offered = mysqli_query($conn, "SELECT s.id, s.skill_name FROM user_skills_offered uso JOIN skills s ON uso.skill_id=s.id WHERE uso.user_id=$uid");
// Their offered skills (what I want to learn from them)
$their_offered = mysqli_query($conn, "SELECT s.id, s.skill_name FROM user_skills_offered uso JOIN skills s ON uso.skill_id=s.id WHERE uso.user_id=$receiver_id");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
    $offered_skill_id = (int)$_POST['offered_skill_id'];
    $wanted_skill_id  = (int)$_POST['wanted_skill_id'];
    $message = trim($_POST['message']);

    if ($offered_skill_id <= 0 || $wanted_skill_id <= 0) {
        $errors[] = "Please select both a skill you'll teach and a skill you want to learn.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO exchange_requests (sender_id, receiver_id, offered_skill_id, wanted_skill_id, message) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiiis", $uid, $receiver_id, $offered_skill_id, $wanted_skill_id, $message);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: /skillsharing/requests/my_requests.php?sent=1");
            exit;
        } else {
            $errors[] = "Could not send request. Please try again.";
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card card-brand">
                <div class="card-header card-header-brand">
                    <h5 class="mb-0"><i class="bi bi-send"></i> Send Exchange Request to <?php echo htmlspecialchars($receiver['full_name']); ?></h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger"><?php foreach ($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?></div>
                    <?php endif; ?>

                    <?php if (mysqli_num_rows($my_offered) === 0 || mysqli_num_rows($their_offered) === 0): ?>
                        <div class="alert alert-warning">
                            Either you haven't listed any skills you offer, or this user hasn't listed any skills they offer.
                            Please <a href="/skillsharing/profile/edit_profile.php">update your profile</a> first.
                        </div>
                    <?php else: ?>
                    <form method="POST">
                        <input type="hidden" name="receiver_id" value="<?php echo $receiver_id; ?>">
                        <div class="mb-3">
                            <label class="form-label">Skill you will teach <strong><?php echo htmlspecialchars($receiver['full_name']); ?></strong></label>
                            <select name="offered_skill_id" class="form-select" required>
                                <option value="">Select...</option>
                                <?php while ($s = mysqli_fetch_assoc($my_offered)): ?>
                                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['skill_name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Skill you want to learn from them</label>
                            <select name="wanted_skill_id" class="form-select" required>
                                <option value="">Select...</option>
                                <?php while ($s = mysqli_fetch_assoc($their_offered)): ?>
                                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['skill_name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message (optional)</label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Introduce yourself and suggest a plan..."></textarea>
                        </div>
                        <button type="submit" name="send" class="btn btn-brand">Send Request</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
