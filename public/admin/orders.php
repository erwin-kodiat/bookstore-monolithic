<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
Auth::requireAdmin();

// Handle status update (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $status  = $_POST['status'] ?? '';
    if ($orderId > 0 && $status !== '') {
        try {
            Order::updateStatus($orderId, $status);
            flash('success', 'Order #' . $orderId . ' status updated to "' . $status . '".');
        } catch (InvalidArgumentException $e) {
            flash('error', $e->getMessage());
        }
    }
    redirect('admin/orders.php');
}

$orders = Order::all();

$pageTitle = 'Admin — Orders';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-nav">
    <a href="<?= BASE_URL ?>admin/">Dashboard</a>
    <a href="<?= BASE_URL ?>admin/books.php">Books</a>
    <a href="<?= BASE_URL ?>admin/orders.php" class="active">Orders</a>
    <a href="<?= BASE_URL ?>admin/users.php">Users</a>
</div>

<h1 class="page-title">Orders</h1>

<?php if (empty($orders)): ?>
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
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
        <tr>
            <td><strong>#<?= (int)$order['id'] ?></strong></td>
            <td>
                <?= e($order['user_name']) ?>
                <div style="font-size:.8rem;color:var(--text-muted)"><?= e($order['user_email']) ?></div>
            </td>
            <td><?= money((float)$order['total_price']) ?></td>
            <td>
                <form method="POST" action="<?= BASE_URL ?>admin/orders.php" class="flex gap-1">
                    <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
                    <select name="status" class="form-control" style="width:auto;padding:.3rem .5rem;font-size:.85rem">
                        <?php foreach (['pending','paid','shipped','cancelled'] as $s): ?>
                            <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>>
                                <?= ucfirst($s) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-outline btn-sm">Save</button>
                </form>
            </td>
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
