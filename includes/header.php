<?php
/**
 * includes/header.php
 *
 * Shared HTML header + nav bar. Included by every page.
 * Expected variable set by caller: $pageTitle (string)
 *
 * Reads Auth and Cart state — never duplicated in individual pages.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Bookstore') ?> — Bookstore</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/app.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-inner">
        <a href="<?= BASE_URL ?>" class="nav-brand">📚 Bookstore</a>

        <div class="nav-links">
            <a href="<?= BASE_URL ?>">Books</a>

            <?php if (Auth::check()): ?>
                <a href="<?= BASE_URL ?>orders.php">My Orders</a>

                <?php if (Auth::isAdmin()): ?>
                    <a href="<?= BASE_URL ?>admin/" class="nav-admin">Admin</a>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>logout.php" class="logout-form">
                    <button type="submit" class="btn-nav-logout">
                        <?= e(Auth::user()['name']) ?>  &nbsp;·&nbsp; Logout
                    </button>
                </form>

            <?php else: ?>
                <a href="<?= BASE_URL ?>login.php">Login</a>
                <a href="<?= BASE_URL ?>register.php" class="btn-nav-register">Register</a>
            <?php endif; ?>

            <a href="<?= BASE_URL ?>cart.php" class="nav-cart">
                🛒 Cart
                <?php $cartCount = Cart::itemCount(); ?>
                <?php if ($cartCount > 0): ?>
                    <span class="cart-badge"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>
</nav>

<main class="main-content">

<?php
// Render flash messages if any
foreach (['success', 'error', 'info'] as $type):
    $msg = flash($type);
    if ($msg):
?>
<div class="alert alert-<?= $type ?>"><?= e($msg) ?></div>
<?php
    endif;
endforeach;
?>
