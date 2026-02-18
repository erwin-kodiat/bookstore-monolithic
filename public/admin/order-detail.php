<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
Auth::requireAdmin();

$id     = (int)($_GET['id'] ?? 0);
$result = $id ? Order::findWithItems($id) : null;

if (!$result) {
    flash('error', 'Order not found.');
    redirect('admin/orders.php');
}

$order = $result['order'];
$items = $result['items'];

// Handle status update inline
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? '';
    if ($status !== '') {
        try {
            Order::updateStatus($id, $status);
            flash('success', 'Status updated.');
        } catch (InvalidArgumentException $e) {
            flash('error', $e->getMessage());
        }
        redirect('admin/order-detail.php?id=' . $id);
    }
}

$pageTitle = 'Order #' . $order['id'];
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-nav">
    <a href="<?= BASE_URL ?>admin/">Dashboard</a>
    <a href="<?= BASE_URL ?>admin/books.php">Books</a>
    <a href="<?= BASE_URL ?>admin/orders.php" class="active">Orders</a>
    <a href="<?= BASE_URL ?>admin/users.php">Users</a>
</div>

<a href="<?= BASE_URL ?>admin/orders.php" class="btn btn-outline btn-sm mb-3">&larr; Back to Orders</a>

<div style="display:grid;grid-template-columns:1fr 300px;gap:2rem;align-items:start">

    <!-- Order items -->
    <div>
        <h1 class="page-title">Order #<?= (int)$order['id'] ?></h1>

        <table class="data-table mb-2">
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Unit Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <div class="flex gap-1">
                            <?php if (!empty($item['cover_url'])): ?>
                                <img src="<?= e($item['cover_url']) ?>" alt=""
                                     style="width:35px;height:46px;object-fit:cover;border-radius:3px"
                                     onerror="this.style.display='none'">
                            <?php endif; ?>
                            <div>
                                <a href="<?= BASE_URL ?>book.php?id=<?= (int)$item['book_id'] ?>">
                                    <?= e($item['title']) ?>
                                </a>
                                <div style="font-size:.82rem;color:var(--text-muted)"><?= e($item['author']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= money((float)$item['unit_price']) ?></td>
                    <td><?= (int)$item['quantity'] ?></td>
                    <td><?= money((float)$item['unit_price'] * (int)$item['quantity']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align:right;font-weight:700;padding:.85rem 1rem">Total</td>
                    <td style="font-weight:700;color:var(--accent);padding:.85rem 1rem">
                        <?= money((float)$order['total_price']) ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Order details sidebar -->
    <div style="background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);padding:1.5rem">
        <h2 class="section-title">Order Details</h2>

        <table style="width:100%;font-size:.9rem;border-collapse:collapse">
            <tr>
                <td style="padding:.5rem 0;color:var(--text-muted);width:50%">Order Date</td>
                <td><?= date('M j, Y g:ia', strtotime($order['created_at'])) ?></td>
            </tr>
            <tr>
                <td style="padding:.5rem 0;color:var(--text-muted)">Customer</td>
                <td><?= e($order['user_name']) ?></td>
            </tr>
            <tr>
                <td style="padding:.5rem 0;color:var(--text-muted)">Email</td>
                <td><?= e($order['user_email']) ?></td>
            </tr>
            <tr>
                <td style="padding:.5rem 0;color:var(--text-muted)">Ship To</td>
                <td><?= e($order['shipping_name']) ?></td>
            </tr>
            <tr>
                <td style="padding:.5rem 0;color:var(--text-muted);vertical-align:top">Address</td>
                <td style="white-space:pre-line"><?= e($order['shipping_address']) ?></td>
            </tr>
        </table>

        <hr style="margin:1rem 0;border:none;border-top:1px solid var(--border)">

        <form method="POST" action="<?= BASE_URL ?>admin/order-detail.php?id=<?= (int)$order['id'] ?>">
            <label class="form-group" style="margin-bottom:0">
                <span style="display:block;font-weight:600;font-size:.9rem;margin-bottom:.4rem">Status</span>
                <select name="status" class="form-control" style="margin-bottom:.75rem">
                    <?php foreach (['pending','paid','shipped','cancelled'] as $s): ?>
                        <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>>
                            <?= ucfirst($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit" class="btn btn-primary" style="width:100%">Update Status</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
