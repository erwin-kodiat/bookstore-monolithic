<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// ── POST handlers (PRG pattern — always redirect after mutation) ──────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action   = $_POST['action']   ?? '';
    $bookId   = (int)($_POST['book_id']  ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 1);

    switch ($action) {
        case 'add':
            if ($bookId > 0) {
                Cart::add($bookId, max(1, $quantity));
            }
            break;
        case 'update':
            if ($bookId > 0) {
                Cart::update($bookId, $quantity); // removes if qty <= 0
            }
            break;
        case 'remove':
            if ($bookId > 0) {
                Cart::remove($bookId);
            }
            break;
    }

    redirect('cart.php');
}

// ── GET — render cart ─────────────────────────────────────────────────────
$items = Cart::enriched();
$total = Cart::total();

$pageTitle = 'Shopping Cart';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">🛒 Shopping Cart</h1>

<?php if (empty($items)): ?>
<div class="empty-state">
    <div class="empty-icon">🛒</div>
    <p>Your cart is empty.</p>
    <a href="<?= BASE_URL ?>" class="btn btn-primary">Browse Books</a>
</div>
<?php else: ?>

<table class="cart-table">
    <thead>
        <tr>
            <th>Book</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $item): ?>
        <tr>
            <td>
                <div class="flex gap-1">
                    <?php if (!empty($item['cover_url'])): ?>
                        <img class="cart-cover" src="<?= e($item['cover_url']) ?>"
                             alt="<?= e($item['title']) ?>"
                             onerror="this.style.display='none'">
                    <?php endif; ?>
                    <div>
                        <a href="<?= BASE_URL ?>book.php?id=<?= $item['id'] ?>">
                            <?= e($item['title']) ?>
                        </a>
                        <div class="text-muted" style="font-size:.85rem">
                            <?= e($item['author']) ?>
                        </div>
                    </div>
                </div>
            </td>
            <td><?= money((float)$item['price']) ?></td>
            <td>
                <form method="POST" action="<?= BASE_URL ?>cart.php" class="flex gap-1">
                    <input type="hidden" name="action"  value="update">
                    <input type="hidden" name="book_id" value="<?= $item['id'] ?>">
                    <input type="number" name="quantity" class="qty-input"
                           value="<?= (int)$item['quantity'] ?>" min="0" max="<?= (int)$item['stock'] ?>">
                    <button type="submit" class="btn btn-outline btn-sm">Update</button>
                </form>
            </td>
            <td><?= money($item['line_total']) ?></td>
            <td>
                <form method="POST" action="<?= BASE_URL ?>cart.php">
                    <input type="hidden" name="action"  value="remove">
                    <input type="hidden" name="book_id" value="<?= $item['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm"
                            data-confirm="Remove this item from your cart?">✕</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="cart-total-row">
    <div>
        <span class="cart-total-label">Total</span>
        <span class="cart-total-amount" style="margin-left:1rem"><?= money($total) ?></span>
    </div>
    <div class="flex gap-1">
        <a href="<?= BASE_URL ?>" class="btn btn-outline">Continue Shopping</a>
        <a href="<?= BASE_URL ?>checkout.php" class="btn btn-primary btn-lg">
            Proceed to Checkout &rarr;
        </a>
    </div>
</div>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
