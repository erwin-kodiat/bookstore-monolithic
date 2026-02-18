<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$page   = max(1, (int)($_GET['page'] ?? 1));
$result = Book::paginate($page, BOOKS_PER_PAGE);
$books  = $result['books'];
$total  = $result['total'];
$pages  = (int) ceil($total / BOOKS_PER_PAGE);

$pageTitle = 'All Books';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Browse Books</h1>

<?php if (empty($books)): ?>
<div class="empty-state">
    <div class="empty-icon">📚</div>
    <p>No books in the store yet.</p>
</div>
<?php else: ?>

<div class="books-grid">
    <?php foreach ($books as $book): ?>
    <div class="book-card">
        <a href="<?= BASE_URL ?>book.php?id=<?= $book['id'] ?>">
            <?php if (!empty($book['cover_url'])): ?>
                <img class="book-cover" src="<?= e($book['cover_url']) ?>"
                     alt="<?= e($book['title']) ?>" loading="lazy"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                <div class="book-cover-placeholder" style="display:none">📖</div>
            <?php else: ?>
                <div class="book-cover-placeholder">📖</div>
            <?php endif; ?>
        </a>

        <div class="book-body">
            <a href="<?= BASE_URL ?>book.php?id=<?= $book['id'] ?>" style="text-decoration:none">
                <div class="book-title"><?= e($book['title']) ?></div>
            </a>
            <div class="book-author"><?= e($book['author']) ?></div>
            <div class="book-price"><?= money((float)$book['price']) ?></div>

            <form method="POST" action="<?= BASE_URL ?>cart.php">
                <input type="hidden" name="action"  value="add">
                <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn btn-primary" style="width:100%"
                    <?= $book['stock'] < 1 ? 'disabled' : '' ?>>
                    <?= $book['stock'] < 1 ? 'Out of Stock' : 'Add to Cart' ?>
                </button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if ($pages > 1): ?>
<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>">&laquo; Prev</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $pages; $i++): ?>
        <?php if ($i === $page): ?>
            <span class="active"><?= $i ?></span>
        <?php else: ?>
            <a href="?page=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($page < $pages): ?>
        <a href="?page=<?= $page + 1 ?>">Next &raquo;</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
