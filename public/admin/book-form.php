<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
Auth::requireAdmin();

$id     = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$isEdit = $id > 0;
$errors = [];

// Load existing book for edit mode
$book = $isEdit ? Book::findById($id) : null;
if ($isEdit && !$book) {
    flash('error', 'Book not found.');
    redirect('admin/books.php');
}

// Default form values (pre-fill with existing data when editing)
$formData = [
    'title'       => $book['title']       ?? '',
    'author'      => $book['author']      ?? '',
    'description' => $book['description'] ?? '',
    'price'       => $book['price']       ?? '',
    'stock'       => $book['stock']       ?? 0,
    'cover_url'   => $book['cover_url']   ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'title'       => trim($_POST['title']       ?? ''),
        'author'      => trim($_POST['author']      ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'price'       => trim($_POST['price']       ?? ''),
        'stock'       => (int)($_POST['stock']      ?? 0),
        'cover_url'   => trim($_POST['cover_url']   ?? ''),
    ];

    // Validation
    if ($formData['title'] === '') {
        $errors['title'] = 'Title is required.';
    }
    if ($formData['author'] === '') {
        $errors['author'] = 'Author is required.';
    }
    if (!is_numeric($formData['price']) || (float)$formData['price'] <= 0) {
        $errors['price'] = 'Price must be a positive number.';
    }
    if ($formData['stock'] < 0) {
        $errors['stock'] = 'Stock cannot be negative.';
    }

    if (empty($errors)) {
        $formData['price'] = round((float)$formData['price'], 2);
        if ($isEdit) {
            Book::update($id, $formData);
            flash('success', 'Book updated successfully.');
        } else {
            Book::create($formData);
            flash('success', 'Book added successfully.');
        }
        redirect('admin/books.php');
    }
}

$pageTitle = $isEdit ? 'Edit Book' : 'Add Book';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-nav">
    <a href="<?= BASE_URL ?>admin/">Dashboard</a>
    <a href="<?= BASE_URL ?>admin/books.php">Books</a>
    <a href="<?= BASE_URL ?>admin/orders.php">Orders</a>
    <a href="<?= BASE_URL ?>admin/users.php">Users</a>
</div>

<a href="<?= BASE_URL ?>admin/books.php" class="btn btn-outline btn-sm mb-3">&larr; Back to Books</a>

<div class="form-card" style="max-width:600px">
    <h1 class="page-title"><?= $isEdit ? 'Edit Book' : 'Add New Book' ?></h1>

    <form method="POST" action="<?= BASE_URL ?>admin/book-form.php">
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= $id ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="title">Title <span style="color:var(--danger)">*</span></label>
            <input type="text" id="title" name="title" class="form-control"
                   value="<?= e($formData['title']) ?>" required>
            <?php if (!empty($errors['title'])): ?>
                <div class="form-error"><?= e($errors['title']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="author">Author <span style="color:var(--danger)">*</span></label>
            <input type="text" id="author" name="author" class="form-control"
                   value="<?= e($formData['author']) ?>" required>
            <?php if (!empty($errors['author'])): ?>
                <div class="form-error"><?= e($errors['author']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"
                      class="form-control"><?= e($formData['description']) ?></textarea>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
            <div class="form-group">
                <label for="price">Price ($) <span style="color:var(--danger)">*</span></label>
                <input type="number" id="price" name="price" class="form-control"
                       value="<?= e((string)$formData['price']) ?>"
                       step="0.01" min="0.01" required>
                <?php if (!empty($errors['price'])): ?>
                    <div class="form-error"><?= e($errors['price']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" class="form-control"
                       value="<?= (int)$formData['stock'] ?>" min="0">
                <?php if (!empty($errors['stock'])): ?>
                    <div class="form-error"><?= e($errors['stock']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="cover_url">Cover Image URL</label>
            <input type="url" id="cover_url" name="cover_url" class="form-control"
                   value="<?= e($formData['cover_url']) ?>"
                   placeholder="https://example.com/cover.jpg">
        </div>

        <?php if (!empty($formData['cover_url'])): ?>
        <div class="mb-2">
            <img src="<?= e($formData['cover_url']) ?>" alt="Preview"
                 style="height:100px;object-fit:cover;border-radius:4px"
                 onerror="this.style.display='none'">
        </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary" style="width:100%">
            <?= $isEdit ? 'Save Changes' : 'Add Book' ?>
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
