<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$page_title = "My Profile";
$uid = current_user_id();
$success = "";
$errors = [];

// Handle profile info update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $city      = trim($_POST['city']);
    $bio       = trim($_POST['bio']);

    $stmt = mysqli_prepare($conn, "UPDATE users SET full_name=?, city=?, bio=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $full_name, $city, $bio, $uid);
    mysqli_stmt_execute($stmt);
    $_SESSION['full_name'] = $full_name;
    $success = "Profile updated successfully.";
}

// Handle adding an offered skill
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_offered'])) {
    $skill_id = (int)$_POST['skill_id_offered'];
    $prof     = $_POST['proficiency'];
    if ($skill_id > 0) {
        $stmt = mysqli_prepare($conn, "INSERT IGNORE INTO user_skills_offered (user_id, skill_id, proficiency) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iis", $uid, $skill_id, $prof);
        mysqli_stmt_execute($stmt);
    }
}

// Handle adding a wanted skill
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_wanted'])) {
    $skill_id = (int)$_POST['skill_id_wanted'];
    if ($skill_id > 0) {
        $stmt = mysqli_prepare($conn, "INSERT IGNORE INTO user_skills_wanted (user_id, skill_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ii", $uid, $skill_id);
        mysqli_stmt_execute($stmt);
    }
}

// Handle removal
if (isset($_GET['remove_offered'])) {
    $id = (int)$_GET['remove_offered'];
    $stmt = mysqli_prepare($conn, "DELETE FROM user_skills_offered WHERE id=? AND user_id=?");
    mysqli_stmt_bind_param($stmt, "ii", $id, $uid);
    mysqli_stmt_execute($stmt);
    header("Location: edit_profile.php"); exit;
}
if (isset($_GET['remove_wanted'])) {
    $id = (int)$_GET['remove_wanted'];
    $stmt = mysqli_prepare($conn, "DELETE FROM user_skills_wanted WHERE id=? AND user_id=?");
    mysqli_stmt_bind_param($stmt, "ii", $id, $uid);
    mysqli_stmt_execute($stmt);
    header("Location: edit_profile.php"); exit;
}

// Fetch current user
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$uid"));

// Fetch all skills for dropdowns
$all_skills = mysqli_query($conn, "SELECT * FROM skills ORDER BY skill_name");

// Fetch offered & wanted skills
$offered = mysqli_query($conn, "SELECT uso.id, s.skill_name, uso.proficiency FROM user_skills_offered uso JOIN skills s ON uso.skill_id = s.id WHERE uso.user_id = $uid");
$wanted  = mysqli_query($conn, "SELECT usw.id, s.skill_name FROM user_skills_wanted usw JOIN skills s ON usw.skill_id = s.id WHERE usw.user_id = $uid");

include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <?php if (isset($_GET['welcome'])): ?>
        <div class="alert alert-success">Welcome to SkillSwap! Complete your profile by adding skills you can teach and skills you'd like to learn.</div>
    <?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

    <div class="row g-4">
        <!-- Basic Info -->
        <div class="col-md-6">
            <div class="card card-brand">
                <div class="card-header card-header-brand"><h5 class="mb-0"><i class="bi bi-person-badge"></i> Basic Information</h5></div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bio</label>
                            <textarea name="bio" class="form-control" rows="3"><?php echo htmlspecialchars($user['bio']); ?></textarea>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-brand">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Skills -->
        <div class="col-md-6">
            <!-- Offered -->
            <div class="card card-brand mb-4">
                <div class="card-header card-header-brand"><h5 class="mb-0"><i class="bi bi-mortarboard"></i> Skills I Can Teach</h5></div>
                <div class="card-body">
                    <form method="POST" class="row g-2 mb-3">
                        <div class="col-6">
                            <select name="skill_id_offered" class="form-select" required>
                                <option value="">Select skill...</option>
                                <?php mysqli_data_seek($all_skills, 0); while ($s = mysqli_fetch_assoc($all_skills)): ?>
                                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['skill_name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-4">
                            <select name="proficiency" class="form-select">
                                <option>Beginner</option>
                                <option selected>Intermediate</option>
                                <option>Expert</option>
                            </select>
                        </div>
                        <div class="col-2">
                            <button type="submit" name="add_offered" class="btn btn-brand w-100"><i class="bi bi-plus"></i></button>
                        </div>
                    </form>
                    <?php mysqli_data_seek($offered, 0); if (mysqli_num_rows($offered) === 0): ?>
                        <p class="text-muted">No offered skills yet.</p>
                    <?php else: while ($o = mysqli_fetch_assoc($offered)): ?>
                        <span class="badge badge-offered p-2 mb-2 me-1">
                            <?php echo htmlspecialchars($o['skill_name']) . " (" . $o['proficiency'] . ")"; ?>
                            <a href="?remove_offered=<?php echo $o['id']; ?>" class="text-white ms-1" onclick="return confirm('Remove this skill?')"><i class="bi bi-x-circle"></i></a>
                        </span>
                    <?php endwhile; endif; ?>
                </div>
            </div>

            <!-- Wanted -->
            <div class="card card-brand">
                <div class="card-header card-header-brand"><h5 class="mb-0"><i class="bi bi-book"></i> Skills I Want to Learn</h5></div>
                <div class="card-body">
                    <form method="POST" class="row g-2 mb-3">
                        <div class="col-10">
                            <select name="skill_id_wanted" class="form-select" required>
                                <option value="">Select skill...</option>
                                <?php mysqli_data_seek($all_skills, 0); while ($s = mysqli_fetch_assoc($all_skills)): ?>
                                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['skill_name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-2">
                            <button type="submit" name="add_wanted" class="btn btn-brand w-100"><i class="bi bi-plus"></i></button>
                        </div>
                    </form>
                    <?php mysqli_data_seek($wanted, 0); if (mysqli_num_rows($wanted) === 0): ?>
                        <p class="text-muted">No wanted skills yet.</p>
                    <?php else: while ($w = mysqli_fetch_assoc($wanted)): ?>
                        <span class="badge badge-wanted p-2 mb-2 me-1">
                            <?php echo htmlspecialchars($w['skill_name']); ?>
                            <a href="?remove_wanted=<?php echo $w['id']; ?>" class="text-dark ms-1" onclick="return confirm('Remove this skill?')"><i class="bi bi-x-circle"></i></a>
                        </span>
                    <?php endwhile; endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
