<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$page_title = "Find Matches";
$uid = current_user_id();

/*
 * MATCHING LOGIC:
 *
 * 1. They offer a skill that I want
 * 2. I offer a skill that they want
 *
 * Mutual matches are ranked highest.
 */

$sql = "
SELECT
    u.id,
    u.full_name,
    u.city,
    u.bio,

    /* Skills they offer that I want */
    (
        SELECT COUNT(DISTINCT o.skill_id)
        FROM user_skills_offered o
        INNER JOIN user_skills_wanted mw
            ON mw.skill_id = o.skill_id
        WHERE o.user_id = u.id
          AND mw.user_id = ?
    ) AS they_can_teach_me,

    /* Skills I offer that they want */
    (
        SELECT COUNT(DISTINCT w.skill_id)
        FROM user_skills_wanted w
        INNER JOIN user_skills_offered mo
            ON mo.skill_id = w.skill_id
        WHERE w.user_id = u.id
          AND mo.user_id = ?
    ) AS i_can_teach_them

FROM users u

WHERE u.id != ?
  AND u.status = 'active'

HAVING they_can_teach_me > 0
    OR i_can_teach_them > 0

ORDER BY
    (they_can_teach_me + i_can_teach_them) DESC,
    u.full_name ASC
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Prepare Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "iii",
    $uid,
    $uid,
    $uid
);

if (!mysqli_stmt_execute($stmt)) {
    die("SQL Execute Error: " . mysqli_stmt_error($stmt));
}

$matches = mysqli_stmt_get_result($stmt);

include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">

    <h3>
        <i class="bi bi-people-fill"></i>
        Suggested Matches
    </h3>

    <p class="text-muted">
        Based on the skills you offer and want, here are users who complement your profile.
    </p>

    <?php if (mysqli_num_rows($matches) === 0): ?>

        <div class="alert alert-warning">
            No matches found yet.
            Make sure you've added skills you offer and skills you want on your
            <a href="/skillsharing/profile/edit_profile.php">
                profile page
            </a>.
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php while ($m = mysqli_fetch_assoc($matches)): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card card-brand h-100">

                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-start">

                                <h5 class="card-title">
                                    <?= htmlspecialchars($m['full_name']) ?>
                                </h5>

                                <span class="match-score">
                                    <?= (int)$m['they_can_teach_me'] + (int)$m['i_can_teach_them'] ?>
                                </span>

                            </div>

                            <p class="text-muted mb-1">
                                <i class="bi bi-geo-alt"></i>
                                <?= htmlspecialchars($m['city'] ?: 'Location not set') ?>
                            </p>

                            <p class="small">
                                <?= htmlspecialchars(
                                    mb_strimwidth(
                                        $m['bio'] ?: 'No bio provided.',
                                        0,
                                        90,
                                        '...'
                                    )
                                ) ?>
                            </p>

                            <?php if ($m['they_can_teach_me'] > 0): ?>

                                <span class="badge badge-offered mb-1">
                                    Can teach you
                                    <?= (int)$m['they_can_teach_me'] ?>
                                    skill(s) you want
                                </span>

                                <br>

                            <?php endif; ?>

                            <?php if ($m['i_can_teach_them'] > 0): ?>

                                <span class="badge badge-wanted mb-1">
                                    Wants
                                    <?= (int)$m['i_can_teach_them'] ?>
                                    skill(s) you offer
                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="card-footer bg-white border-0 d-flex gap-2">

                            <a
                                href="/skillsharing/profile/view_profile.php?id=<?= (int)$m['id'] ?>"
                                class="btn btn-outline-brand btn-sm flex-fill"
                            >
                                View Profile
                            </a>

                            <a
                                href="/skillsharing/requests/send_request.php?to=<?= (int)$m['id'] ?>"
                                class="btn btn-brand btn-sm flex-fill"
                            >
                                Request
                            </a>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    <?php endif; ?>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>