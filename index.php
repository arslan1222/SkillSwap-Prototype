<?php
require_once __DIR__ . '/config/db.php';
$page_title = "Home";
include __DIR__ . '/includes/header.php';
?>

<style>

.hero {
    min-height: 85vh;
    display: flex;
    align-items: center;
    background: linear-gradient(rgba(10,10,10,0.7), rgba(10,10,10,0.9)), url('./assets/images/hero.png') center/cover;
    text-align: center;
    padding: 60px 0;
}
.hero h1 {
    font-size: 3.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, var(--brand-white), var(--brand-primary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.hero .lead { color: var(--brand-text-muted); font-size: 1.2rem; margin-bottom: 2rem; }
.btn-primary-custom {
    background: var(--brand-primary);
    color: var(--brand-dark);
    padding: 12px 35px;
    border-radius: 50px;
    font-weight: 600;
    transition: 0.3s;
    border: none;
}
.btn-primary-custom:hover { background: var(--brand-primary-light); transform: translateY(-3px); color: var(--brand-dark); }
.btn-outline-custom {
    background: transparent;
    color: var(--brand-white);
    padding: 12px 35px;
    border-radius: 50px;
    font-weight: 600;
    border: 2px solid var(--brand-border);
    transition: 0.3s;
}
.btn-outline-custom:hover { border-color: var(--brand-primary); color: var(--brand-primary); transform: translateY(-3px); }

.features {
    padding: 60px 0;
    background: var(--brand-dark-soft);
}
.feature-card {
    background: var(--brand-card);
    border: 1px solid var(--brand-border);
    border-radius: 16px;
    padding: 30px 20px;
    text-align: center;
    height: 100%;
    transition: 0.3s;
}
.feature-card:hover { border-color: var(--brand-primary); transform: translateY(-5px); }
.feature-card .icon {
    width: 60px;
    height: 60px;
    background: rgba(0, 211, 127, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}
.feature-card .icon i { font-size: 1.8rem; color: var(--brand-primary); }
.feature-card h5 { font-weight: 700; margin-bottom: 10px; }
.feature-card p { color: var(--brand-text-muted); font-size: 0.95rem; margin-bottom: 0; }

.cta {
    padding: 60px 0;
    text-align: center;
    background: linear-gradient(135deg, var(--brand-dark), var(--brand-card));
    border-top: 1px solid var(--brand-border);
}
.cta h2 { font-weight: 700; }
.cta p { color: var(--brand-text-muted); font-size: 1.1rem; margin-bottom: 2rem; }

@media (max-width: 768px) {
    .hero { min-height: 60vh; }
    .hero h1 { font-size: 2.2rem; }
}
</style>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <h1>Learn. Teach. Swap.</h1>
        <p class="lead">Trade knowledge with your community — completely free.</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="/skillsharing/auth/register.php" class="btn btn-primary-custom me-2">Get Started</a>
            <a href="/skillsharing/auth/login.php" class="btn btn-outline-custom">Login</a>
        <?php else: ?>
            <a href="/skillsharing/dashboard.php" class="btn btn-primary-custom">Go to Dashboard</a>
        <?php endif; ?>
    </div>
</section>

<!-- Features -->
<section class="features">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon"><i class="bi bi-person-plus"></i></div>
                    <h5>Profile</h5>
                    <p>Share what you teach & what you want to learn</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon"><i class="bi bi-people"></i></div>
                    <h5>Match</h5>
                    <p>Connect with people who complement your skills</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon"><i class="bi bi-calendar-check"></i></div>
                    <h5>Exchange</h5>
                    <p>Schedule sessions and start learning today</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="container">
        <h2>Start swapping skills today</h2>
        <p>Join the community of learners and teachers</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="/skillsharing/auth/register.php" class="btn btn-primary-custom">Create Account</a>
        <?php else: ?>
            <a href="/skillsharing/dashboard.php" class="btn btn-primary-custom">Dashboard</a>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>