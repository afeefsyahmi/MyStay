<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/student_layout.php';

$userId = (int) ($activeUser['id'] ?? 0);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $userId > 0) {
    $name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($name !== '') {
        $pdo->prepare('UPDATE users SET full_name = :name, phone = :phone WHERE id = :id')->execute([':name' => $name, ':phone' => $phone, ':id' => $userId]);
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['phone'] = $phone;
        $activeUser = currentUser();
        $msg = 'Profile updated successfully.';
    }
}

renderStudentHeader('My Profile', 'profile.php');
?>
<div class="dash-welcome"><h1>My Profile</h1><p>Manage your personal details and workspace account information.</p></div>
<?php if ($msg !== ''): ?><div class="alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form method="POST" class="dash-user-card" style="max-width:560px;">
    <h3>Account Details</h3>
    <div class="auth-field"><label for="full_name">Full Name</label><input type="text" id="full_name" name="full_name" class="form-control" value="<?= htmlspecialchars($activeUser['name'] ?? '') ?>" required></div>
    <div class="auth-field"><label for="email">Email Address</label><input type="email" id="email" class="form-control" value="<?= htmlspecialchars($activeUser['email'] ?? '') ?>" readonly></div>
    <div class="auth-field"><label for="phone">Phone Number</label><input type="tel" id="phone" name="phone" class="form-control" value="<?= htmlspecialchars($activeUser['phone'] ?? '') ?>" required></div>
    <div class="auth-field"><label for="role">Workspace Role</label><input type="text" id="role" class="form-control" value="<?= htmlspecialchars($activeUser['role'] ?? 'Student') ?>" readonly></div>
    <button type="submit" class="btn btn-primary auth-submit-btn">Save Changes</button>
</form>
<?php renderStudentFooter(); ?>
