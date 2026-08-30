<?php
require_once __DIR__ . '/../config/db.php';
$page_title = "Register";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $password  = $_POST['password'];
    $confirm   = $_POST['confirm_password'];
    $city      = trim($_POST['city']);
    $bio       = trim($_POST['bio']);

    if ($full_name === '' || $email === '' || $password === '') {
        $errors[] = "Full name, email and password are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "An account with this email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password, bio, city) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($insert, "sssss", $full_name, $email, $hashed, $bio, $city);

            if (mysqli_stmt_execute($insert)) {
                $new_id = mysqli_insert_id($conn);
                $_SESSION['user_id']   = $new_id;
                $_SESSION['full_name'] = $full_name;
                $_SESSION['role']      = 'user';
                header("Location: /skillsharing/profile/edit_profile.php?welcome=1");
                exit;
            } else {
                $errors[] = "Registration failed. Please try again.";
            }
            mysqli_stmt_close($insert);
        }
        mysqli_stmt_close($stmt);
    }
}

include __DIR__ . '/../includes/header.php';
?>

<style>
.register-wrapper {
    min-height: 80vh;
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand-dark-soft) 100%);
    padding: 40px 0;
}
.register-card {
    background: var(--brand-card);
    border: 1px solid var(--brand-border);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.5);
}
.register-card .brand-icon {
    width: 70px;
    height: 70px;
    background: rgba(0, 211, 127, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}
.register-card .brand-icon i {
    font-size: 2rem;
    color: var(--brand-primary);
}
.register-card h4 {
    color: var(--brand-white);
    font-weight: 700;
}
.register-card .subtitle {
    color: var(--brand-text-muted);
    font-size: 0.95rem;
    margin-bottom: 30px;
}
.register-card .form-label {
    color: var(--brand-text-muted);
    font-weight: 500;
    font-size: 0.9rem;
}
.register-card .form-control {
    background: var(--brand-dark);
    border: 1px solid var(--brand-border);
    color: var(--brand-white);
    border-radius: 10px;
    padding: 12px 15px;
    transition: 0.3s;
}
.register-card .form-control:focus {
    background: var(--brand-dark);
    border-color: var(--brand-primary);
    color: var(--brand-white);
    box-shadow: 0 0 0 3px rgba(0, 211, 127, 0.1);
}
.register-card .form-control::placeholder {
    color: var(--brand-text-muted);
    opacity: 0.6;
}
.register-card .btn-register {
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
.register-card .btn-register:hover {
    background: var(--brand-primary-light);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 211, 127, 0.2);
}
.register-card .login-link {
    color: var(--brand-text-muted);
    font-size: 0.95rem;
}
.register-card .login-link a {
    color: var(--brand-primary);
    text-decoration: none;
    font-weight: 600;
}
.register-card .login-link a:hover {
    color: var(--brand-primary-light);
    text-decoration: underline;
}
.register-card .alert {
    background: rgba(255, 0, 0, 0.1);
    border: 1px solid rgba(255, 0, 0, 0.2);
    color: #ff6b6b;
    border-radius: 10px;
}
.register-card .alert ul {
    padding-left: 20px;
    margin-bottom: 0;
}
</style>

<div class="register-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="register-card">
                    <div class="text-center">
                        
                        <h4>Create Account</h4>
                        <p class="subtitle">Start swapping skills today</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="alert">
                            <ul>
                                <?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" required value="<?php echo isset($full_name) ? htmlspecialchars($full_name) : ''; ?>" placeholder="Enter your full name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" placeholder="Enter your email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" placeholder="Enter your city" value="<?php echo isset($city) ? htmlspecialchars($city) : ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Short Bio</label>
                            <textarea name="bio" class="form-control" rows="2" placeholder="Tell others about yourself"><?php echo isset($bio) ? htmlspecialchars($bio) : ''; ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required placeholder="Min 6 chars">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm</label>
                                <input type="password" name="confirm_password" class="form-control" required placeholder="Re-enter password">
                            </div>
                        </div>
                        <button type="submit" class="btn-register">Create Account</button>
                    </form>

                    <p class="login-link text-center mt-4">
                        Already have an account? <a href="/skillsharing/auth/login.php">Login here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>