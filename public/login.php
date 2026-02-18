<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Already logged in — go home
if (Auth::check()) {
    redirect('');
}

$error    = '';
$email    = '';
$intended = $_GET['intended'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $intended = trim($_POST['intended'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } elseif (!Auth::attempt($email, $password)) {
        $error = 'Invalid email or password.';
    } else {
        // Redirect to intended page or homepage
        $dest = $intended ? ltrim(urldecode($intended), '/') : '';
        redirect($dest ?: '');
    }
}

$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="form-card">
    <h1 class="page-title" style="text-align:center">Welcome Back</h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>login.php">
        <input type="hidden" name="intended" value="<?= e($intended) ?>">

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="<?= e($email) ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%">Login</button>
    </form>

    <p class="text-center mt-2" style="font-size:.9rem">
        Don't have an account?
        <a href="<?= BASE_URL ?>register.php">Register here</a>
    </p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
