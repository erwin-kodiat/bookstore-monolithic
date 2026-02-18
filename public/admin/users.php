<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
Auth::requireAdmin();

$users = User::all();

$pageTitle = 'Admin — Users';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-nav">
    <a href="<?= BASE_URL ?>admin/">Dashboard</a>
    <a href="<?= BASE_URL ?>admin/books.php">Books</a>
    <a href="<?= BASE_URL ?>admin/orders.php">Orders</a>
    <a href="<?= BASE_URL ?>admin/users.php" class="active">Users</a>
</div>

<h1 class="page-title">Users</h1>

<table class="data-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Registered</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= (int)$user['id'] ?></td>
            <td><?= e($user['name']) ?></td>
            <td><?= e($user['email']) ?></td>
            <td>
                <span class="badge <?= $user['role'] === 'admin' ? 'badge-shipped' : 'badge-pending' ?>">
                    <?= e($user['role']) ?>
                </span>
            </td>
            <td><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
