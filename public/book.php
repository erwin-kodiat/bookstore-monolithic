<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$id   = (int)($_GET['id'] ?? 0);
$book = $id ? Book::findById($id) : null;

if (!$book) {
    http_response_code(404);
    $pageTitle = 'Book Not Found';
    require_once __DIR__ . '/../includes/header.php';
    echo '<div class="empty-state"><div class="empty-icon">🔍</div>'
       . '<p>This book could not be found.</p>'
       . '<a href="' . BASE_URL . '" class="btn btn-primary">Browse Books</a></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$pageTitle = $book['title'];
require_once __DIR__ . '/../includes/header.php';
?>

<a href="<?= BASE_URL ?>" class="btn btn-outline btn-sm mb-3">&larr; Back to Books</a>

<div class="book-detail">
    <div>
        <?php if (!empty($book['cover_url'])): ?>
            <img class="book-detail-cover" src="<?= e($book['cover_url']) ?>"
                 alt="<?= e($book['title']) ?>"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            <div class="book-cover-placeholder" style="display:none;height:300px">📖</div>
        <?php else: ?>
            <div class="book-cover-placeholder" style="height:300px">📖</div>
        <?php endif; ?>
    </div>

    <div>
        <h1 class="book-detail-title"><?= e($book['title']) ?></h1>
        <p class="book-detail-author">by <?= e($book['author']) ?></p>
        <p class="book-detail-price"><?= money((float)$book['price']) ?></p>

        <?php if ($book['stock'] > 0): ?>
            <p class="book-stock">✅ In stock (<?= (int)$book['stock'] ?> available)</p>
        <?php else: ?>
            <p class="book-stock" style="color:var(--danger)">❌ Out of stock</p>
        <?php endif; ?>

        <?php if (!empty($book['description'])): ?>
            <p class="book-detail-desc"><?= nl2br(e($book['description'])) ?></p>
        <?php endif; ?>

        <?php if ($book['stock'] > 0): ?>
        <form method="POST" action="<?= BASE_URL ?>cart.php">
            <input type="hidden" name="action"  value="add">
            <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
            <div class="qty-row">
                <label for="quantity" style="font-weight:600">Qty:</label>
                <input type="number" id="quantity" name="quantity"
                       class="qty-input" value="1" min="1" max="<?= (int)$book['stock'] ?>">
                <button type="submit" class="btn btn-primary btn-lg">🛒 Add to Cart</button>
            </div>
        </form>
        <?php else: ?>
            <button class="btn btn-primary btn-lg" disabled>Out of Stock</button>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
