<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Already logged in — go home
if (Auth::check()) {
    redirect('');
}

$errors   = [];
$formData = ['name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['name']  = trim($_POST['name']     ?? '');
    $formData['email'] = trim($_POST['email']    ?? '');
    $password          = $_POST['password']       ?? '';
    $confirm           = $_POST['password_confirm'] ?? '';

    if ($formData['name'] === '') {
        $errors['name'] = 'Full name is required.';
    }
    if ($formData['email'] === '' || !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'A valid email address is required.';
    }
    if (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirm) {
        $errors['password_confirm'] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        try {
            $userId = User::create($formData['name'], $formData['email'], $password);
            $user   = User::findById($userId);
            Auth::login($user);
            flash('success', 'Welcome, ' . $formData['name'] . '! Your account has been created.');
            redirect('');
        } catch (PDOException $e) {
            // Duplicate email (UNIQUE constraint)
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                $errors['email'] = 'This email address is already registered.';
            } else {
                $errors['general'] = 'Registration failed. Please try again.';
            }
        }
    }
}

$pageTitle = 'Create Account';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="form-card">
    <h1 class="page-title" style="text-align:center">Create Account</h1>

    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-error"><?= e($errors['general']) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>register.php">

        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="<?= e($formData['name']) ?>" required autofocus>
            <?php if (!empty($errors['name'])): ?>
                <div class="form-error"><?= e($errors['name']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="<?= e($formData['email']) ?>" required>
            <?php if (!empty($errors['email'])): ?>
                <div class="form-error"><?= e($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password">Password <span class="text-muted">(min 6 chars)</span></label>
            <input type="password" id="password" name="password" class="form-control" required>
            <?php if (!empty($errors['password'])): ?>
                <div class="form-error"><?= e($errors['password']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password_confirm">Confirm Password</label>
            <input type="password" id="password_confirm" name="password_confirm"
                   class="form-control" required>
            <?php if (!empty($errors['password_confirm'])): ?>
                <div class="form-error"><?= e($errors['password_confirm']) ?></div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%">Create Account</button>
    </form>

    <p class="text-center mt-2" style="font-size:.9rem">
        Already have an account?
        <a href="<?= BASE_URL ?>login.php">Login here</a>
    </p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
