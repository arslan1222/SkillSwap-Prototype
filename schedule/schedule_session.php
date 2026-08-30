<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$page_title = "Schedule Session";
$uid = current_user_id();
$errors = [];

$request_id = (int)($_GET['request_id'] ?? $_POST['request_id'] ?? 0);

// Verify the request belongs to this user (sender or receiver) and is accepted
$stmt = mysqli_prepare($conn, "
    SELECT er.*, s1.skill_name AS offered_skill, s2.skill_name AS wanted_skill,
           su.full_name AS sender_name, ru.full_name AS receiver_name
    FROM exchange_requests er
    JOIN skills s1 ON er.offered_skill_id = s1.id
    JOIN skills s2 ON er.wanted_skill_id = s2.id
    JOIN users su ON er.sender_id = su.id
    JOIN users ru ON er.receiver_id = ru.id
    WHERE er.id = ? AND (er.sender_id = ? OR er.receiver_id = ?) AND er.status = 'accepted'
");
mysqli_stmt_bind_param($stmt, "iii", $request_id, $uid, $uid);
mysqli_stmt_execute($stmt);
$req = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$req) {
    header("Location: /skillsharing/requests/my_requests.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['schedule'])) {
    $date = $_POST['session_date'];
    $time = $_POST['session_time'];
    $duration = (int)$_POST['duration_minutes'];
    $link = trim($_POST['meeting_link']);

    if (empty($date) || empty($time)) {
        $errors[] = "Please choose both a date and a time.";
    } elseif (strtotime($date) < strtotime(date('Y-m-d'))) {
        $errors[] = "Session date cannot be in the past.";
    } else {
        $insert = mysqli_prepare($conn, "INSERT INTO sessions (request_id, session_date, session_time, duration_minutes, meeting_link) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($insert, "issis", $request_id, $date, $time, $duration, $link);
        if (mysqli_stmt_execute($insert)) {
            header("Location: my_sessions.php?scheduled=1");
            exit;
        } else {
            $errors[] = "Could not schedule session.";
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-brand">
                <div class="card-header card-header-brand">
                    <h5 class="mb-0"><i class="bi bi-calendar-plus"></i> Schedule Exchange Session</h5>
                </div>
                <div class="card-body">
                    <p><strong><?php echo htmlspecialchars($req['sender_name']); ?></strong> teaches <em><?php echo htmlspecialchars($req['offered_skill']); ?></em>
                    &harr; <strong><?php echo htmlspecialchars($req['receiver_name']); ?></strong> teaches <em><?php echo htmlspecialchars($req['wanted_skill']); ?></em></p>
                    <hr>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger"><?php foreach ($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date</label>
                                <input type="date" name="session_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Time</label>
                                <input type="time" name="session_time" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Duration (minutes)</label>
                            <select name="duration_minutes" class="form-select">
                                <option value="30">30</option>
                                <option value="60" selected>60</option>
                                <option value="90">90</option>
                                <option value="120">120</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meeting Link (Zoom / Google Meet / etc.)</label>
                            <input type="text" name="meeting_link" class="form-control" placeholder="https://meet.google.com/...">
                        </div>
                        <button type="submit" name="schedule" class="btn btn-brand w-100">Schedule Session</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
