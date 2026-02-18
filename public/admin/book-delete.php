<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
Auth::requireAdmin();

// POST-only handler — ignores GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/books.php');
}

$bookId = (int)($_POST['book_id'] ?? 0);

if ($bookId > 0) {
    try {
        Book::delete($bookId);
        flash('success', 'Book deleted successfully.');
    } catch (PDOException $e) {
        // ON DELETE RESTRICT fires if book has existing order_items
        flash('error', 'Cannot delete this book — it has existing orders referencing it.');
    }
}

redirect('admin/books.php');
