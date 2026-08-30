<?php
// Expects $conn and session already started via config/db.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - SkillSwap' : 'SkillSwap'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/skillsharing/assets/css/style.css" rel="stylesheet">
</head>
<body>

<?php
// Expects $conn and session already started via config/db.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - SkillSwap' : 'SkillSwap'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/skillsharing/assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-brand-custom py-3">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/skillsharing/index.php">
        Skll Sharing
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['user_id'])): ?>
            
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <!-- Admin Menu - Only Admin sections -->
                <li class="nav-item"><a class="nav-link <?php echo $current_page=='dashboard.php'?'active':''; ?>" href="/skillsharing/admin/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                
            <?php elseif ($_SESSION['role'] === 'normal_user'): ?>
                <!-- Normal User Menu -->
                <li class="nav-item"><a class="nav-link <?php echo $current_page=='dashboard.php'?'active':''; ?>" href="/skillsharing/dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="/skillsharing/matching/find_matches.php">Find Matches</a></li>
                <li class="nav-item"><a class="nav-link" href="/skillsharing/requests/my_requests.php">Requests</a></li>
                <li class="nav-item"><a class="nav-link" href="/skillsharing/schedule/my_sessions.php">Sessions</a></li>
                <li class="nav-item"><a class="nav-link" href="/skillsharing/profile/edit_profile.php">My Profile</a></li>
            <?php endif; ?>
            
            <!-- Common for both admin and user -->
            <li class="nav-item"><a class="nav-link" href="/skillsharing/auth/logout.php">Logout</a></li>
            
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="/skillsharing/auth/login.php">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="/skillsharing/auth/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>