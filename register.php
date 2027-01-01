<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$error = '';
$selectedRole = $_POST['role'] ?? 'Student';
if ($selectedRole !== 'Property Owner') {
    $selectedRole = 'Student';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $role = $selectedRole;
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || $phone === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter your name, phone number, and a valid email address.';
    } elseif (strlen($fullName) > 120 || strlen($email) > 150 || strlen($phone) > 30) {
        $error = 'Name, email, or phone number is too long.';
    } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $error = 'Password must be at least 8 characters with uppercase, lowercase, and a number.';
    } elseif ($password !== $confirm) {
        $error = 'Password and confirm password do not match.';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $check->execute([':email' => $email]);
        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (full_name, email, phone, role, password_hash) VALUES (:name, :email, :phone, :role, :hash)');
            $ins->execute([':name' => $fullName, ':email' => $email, ':phone' => $phone, ':role' => $role, ':hash' => $hash]);
            $_SESSION['user'] = [
                'id' => (int) $pdo->lastInsertId(),
                'name' => $fullName,
                'email' => $email,
                'phone' => $phone,
                'role' => $role,
            ];
            if ($role === 'Property Owner') {
                header('Location: owner-dashboard.php');
            } else {
                header('Location: dashboard.php');
            }
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MyStay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=4">
</head>

<body class="auth-page">
    <header class="auth-topbar">
        <div class="container auth-topbar-inner">
            <a href="index.php" class="logo">MyStay</a>
            <a href="index.php" class="back-link">&larr; Back to home</a>
        </div>
    </header>
    <main class="auth-wrapper">
        <aside class="auth-left-panel">
            <div>
                <h1 class="auth-panel-title">A better place to begin.</h1>
                <p class="auth-panel-subtitle">Your university journey deserves a place that feels like home.</p>
            </div>
            <div class="auth-panel-image">
                <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80" alt="Student Bedroom">
            </div>
            <div class="auth-panel-footer">
                <h3>Find. Compare. Move in.</h3>
                <p>Student-friendly homes. Transparent move-in costs.</p>
            </div>
        </aside>
        <section class="auth-right-panel">
            <div class="auth-form-box">
                <h2 class="auth-heading">Create your account</h2>
                <p class="auth-subheading">Make your next move with MyStay.</p>
                <?php if ($error !== ''): ?><p class="auth-error-msg"><?= htmlspecialchars($error) ?></p><?php endif; ?>
                <form method="POST">
                    <div class="auth-field">
                        <label>I am a</label>
                        <div class="role-selector">
                            <label class="role-option <?= $selectedRole === 'Student' ? 'active' : '' ?>" id="roleStudent"><input type="radio" name="role" value="Student" <?= $selectedRole === 'Student' ? 'checked' : '' ?>><span>Student</span></label>
                            <label class="role-option <?= $selectedRole === 'Property Owner' ? 'active' : '' ?>" id="roleOwner"><input type="radio" name="role" value="Property Owner" <?= $selectedRole === 'Property Owner' ? 'checked' : '' ?>><span>Property Owner</span></label>
                        </div>
                    </div>
                    <div class="auth-field"><label for="full_name">Full name</label><input type="text" id="full_name" name="full_name" class="form-control" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required></div>
                    <div class="auth-field"><label for="email">Email address</label><input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></div>
                    <div class="auth-field"><label for="phone">Phone number</label><input type="tel" id="phone" name="phone" class="form-control" placeholder="+60 12-345 6789" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required></div>
                    <div class="auth-field"><label for="password">Password</label><input type="password" id="password" name="password" class="form-control" required></div>
                    <div class="auth-field"><label for="confirm_password">Confirm password</label><input type="password" id="confirm_password" name="confirm_password" class="form-control" value="" required><small class="auth-hint">Minimum 8 characters with uppercase, lowercase, and a number.</small></div>
                    <button type="submit" class="btn btn-primary auth-submit-btn">Register</button>
                </form>
                <p class="auth-switch-text">Already have an account? <a href="login.php" class="auth-inline-link">Login</a></p>
            </div>
        </section>
    </main>
    <script>
        document.querySelectorAll('input[name="role"]').forEach(r => {
            r.addEventListener('change', () => {
                document.getElementById('roleStudent').classList.toggle('active', r.value === 'Student' && r.checked);
                document.getElementById('roleOwner').classList.toggle('active', r.value === 'Property Owner' && r.checked);
            });
        });
    </script>
</body>

</html>