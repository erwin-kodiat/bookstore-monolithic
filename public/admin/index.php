<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
Auth::requireAdmin();

$pdo = Database::getInstance();

$bookCount  = (int) $pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$orderCount = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$userCount  = (int) $pdo->query('SELECT COUNT(*) FROM users WHERE role = "customer"')->fetchColumn();
$revenue    = (float)($pdo->query('SELECT COALESCE(SUM(total_price),0) FROM orders WHERE status != "cancelled"')->fetchColumn());

$recentOrders = $pdo->query(
    'SELECT o.id, o.total_price, o.status, o.created_at, u.name AS user_name
     FROM orders o JOIN users u ON u.id = o.user_id
     ORDER BY o.created_at DESC LIMIT 5'
)->fetchAll();

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-nav">
    <a href="<?= BASE_URL ?>admin/" class="active">Dashboard</a>
    <a href="<?= BASE_URL ?>admin/books.php">Books</a>
    <a href="<?= BASE_URL ?>admin/orders.php">Orders</a>
    <a href="<?= BASE_URL ?>admin/users.php">Users</a>
</div>

<h1 class="page-title">Dashboard</h1>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number"><?= $bookCount ?></div>
        <div class="stat-label">📚 Books</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $orderCount ?></div>
        <div class="stat-label">📦 Orders</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $userCount ?></div>
        <div class="stat-label">👤 Customers</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= money($revenue) ?></div>
        <div class="stat-label">💰 Revenue</div>
    </div>
</div>

<h2 class="section-title">Recent Orders</h2>
<?php if (empty($recentOrders)): ?>
    <p class="text-muted">No orders yet.</p>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Order #</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($recentOrders as $order): ?>
        <tr>
            <td>#<?= (int)$order['id'] ?></td>
            <td><?= e($order['user_name']) ?></td>
            <td><?= money((float)$order['total_price']) ?></td>
            <td><span class="badge badge-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
            <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
            <td>
                <a href="<?= BASE_URL ?>admin/order-detail.php?id=<?= (int)$order['id'] ?>"
                   class="btn btn-outline btn-sm">View</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
