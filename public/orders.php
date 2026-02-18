<?php
require_once __DIR__ . '/../includes/bootstrap.php';

Auth::requireLogin();

$orders = Order::forUser(Auth::user()['id']);

$pageTitle = 'My Orders';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">My Orders</h1>

<?php if (empty($orders)): ?>
<div class="empty-state">
    <div class="empty-icon">📦</div>
    <p>You haven't placed any orders yet.</p>
    <a href="<?= BASE_URL ?>" class="btn btn-primary">Browse Books</a>
</div>
<?php else: ?>

<table class="data-table">
    <thead>
        <tr>
            <th>Order #</th>
            <th>Date</th>
            <th>Shipping To</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
        <tr>
            <td><strong>#<?= (int)$order['id'] ?></strong></td>
            <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
            <td><?= e($order['shipping_name']) ?></td>
            <td><?= money((float)$order['total_price']) ?></td>
            <td><span class="badge badge-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
