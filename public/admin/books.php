<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
Auth::requireAdmin();

$books = Book::all();

$pageTitle = 'Admin — Books';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-nav">
    <a href="<?= BASE_URL ?>admin/">Dashboard</a>
    <a href="<?= BASE_URL ?>admin/books.php" class="active">Books</a>
    <a href="<?= BASE_URL ?>admin/orders.php">Orders</a>
    <a href="<?= BASE_URL ?>admin/users.php">Users</a>
</div>

<div class="flex" style="justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <h1 class="page-title" style="margin:0">Books</h1>
    <a href="<?= BASE_URL ?>admin/book-form.php" class="btn btn-primary">+ Add Book</a>
</div>

<?php if (empty($books)): ?>
    <p class="text-muted">No books yet. <a href="<?= BASE_URL ?>admin/book-form.php">Add the first one.</a></p>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Cover</th>
            <th>Title</th>
            <th>Author</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($books as $book): ?>
        <tr>
            <td>
                <?php if (!empty($book['cover_url'])): ?>
                    <img src="<?= e($book['cover_url']) ?>" alt=""
                         style="width:40px;height:52px;object-fit:cover;border-radius:3px"
                         onerror="this.style.display='none'">
                <?php else: ?>
                    <span style="font-size:1.5rem">📖</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="<?= BASE_URL ?>book.php?id=<?= (int)$book['id'] ?>">
                    <?= e($book['title']) ?>
                </a>
            </td>
            <td><?= e($book['author']) ?></td>
            <td><?= money((float)$book['price']) ?></td>
            <td><?= (int)$book['stock'] ?></td>
            <td class="flex gap-1">
                <a href="<?= BASE_URL ?>admin/book-form.php?id=<?= (int)$book['id'] ?>"
                   class="btn btn-outline btn-sm">Edit</a>

                <form method="POST" action="<?= BASE_URL ?>admin/book-delete.php">
                    <input type="hidden" name="book_id" value="<?= (int)$book['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm"
                            data-confirm="Delete &quot;<?= e(addslashes($book['title'])) ?>&quot;? This cannot be undone.">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
