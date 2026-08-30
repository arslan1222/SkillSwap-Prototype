<?php
require_once __DIR__ . '/../config/db.php';
$page_title = "Login";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, full_name, password, role, status FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        if ($user['status'] === 'banned') {
            $errors[] = "Your account has been suspended. Contact admin support.";
        } else {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];
            header("Location: " . ($user['role'] === 'admin' ? "/skillsharing/admin/dashboard.php" : "/skillsharing/dashboard.php"));
            exit;
        }
    } else {
        $errors[] = "Invalid email or password.";
    }
    mysqli_stmt_close($stmt);
}

include __DIR__ . '/../includes/header.php';
?>

<style>
.login-wrapper {
    min-height: 80vh;
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand-dark-soft) 100%);
    padding: 40px 0;
}
.login-card {
    background: var(--brand-card);
    border: 1px solid var(--brand-border);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.5);
}
.login-card .brand-icon {
    width: 70px;
    height: 70px;
    background: rgba(0, 211, 127, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}
.login-card .brand-icon i {
    font-size: 2rem;
    color: var(--brand-primary);
}
.login-card h4 {
    color: var(--brand-white);
    font-weight: 700;
}
.login-card .subtitle {
    color: var(--brand-text-muted);
    font-size: 0.95rem;
    margin-bottom: 30px;
}
.login-card .form-label {
    color: var(--brand-text-muted);
    font-weight: 500;
    font-size: 0.9rem;
}
.login-card .form-control {
    background: var(--brand-dark);
    border: 1px solid var(--brand-border);
    color: var(--brand-white);
    border-radius: 10px;
    padding: 12px 15px;
    transition: 0.3s;
}
.login-card .form-control:focus {
    background: var(--brand-dark);
    border-color: var(--brand-primary);
    color: var(--brand-white);
    box-shadow: 0 0 0 3px rgba(0, 211, 127, 0.1);
}
.login-card .form-control::placeholder {
    color: var(--brand-text-muted);
    opacity: 0.6;
}
.login-card .btn-login {
    background: var(--brand-primary);
    color: var(--brand-dark);
    padding: 14px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 1rem;
    transition: 0.3s;
    border: none;
    width: 100%;
}
.login-card .btn-login:hover {
    background: var(--brand-primary-light);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 211, 127, 0.2);
}
.login-card .register-link {
    color: var(--brand-text-muted);
    font-size: 0.95rem;
}
.login-card .register-link a {
    color: var(--brand-primary);
    text-decoration: none;
    font-weight: 600;
}
.login-card .register-link a:hover {
    color: var(--brand-primary-light);
    text-decoration: underline;
}
.login-card .alert {
    background: rgba(255, 0, 0, 0.1);
    border: 1px solid rgba(255, 0, 0, 0.2);
    color: #ff6b6b;
    border-radius: 10px;
    padding: 12px 15px;
}
</style>

<div class="login-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-5">
                <div class="login-card">
                    <div class="text-center">
                        <h4>Welcome Back</h4>
                        <p class="subtitle">Login to continue swapping skills</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="alert">
                            <?php foreach ($errors as $e) echo "<div>" . htmlspecialchars($e) . "</div>"; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required placeholder="Enter your email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="Enter your password">
                        </div>
                        <button type="submit" class="btn-login">Login</button>
                    </form>

                    <p class="register-link text-center mt-4">
                        New here? <a href="/skillsharing/auth/register.php">Create an account</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>