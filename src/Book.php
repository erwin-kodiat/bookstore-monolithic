<?php
/**
 * src/Book.php
 *
 * Book model. All book-related queries live here.
 * The $data array used in create/update uses DB column names:
 *   title, author, description, price, stock, cover_url
 */

declare(strict_types=1);

class Book
{
    /** Find a single book by id. Returns row or null. */
    public static function findById(int $id): ?array
    {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM books WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Returns a paginated slice of books plus the total count.
     * Result: ['books' => array, 'total' => int]
     */
    public static function paginate(int $page, int $perPage): array
    {
        $pdo    = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $stmt = $pdo->prepare(
            'SELECT * FROM books ORDER BY title ASC LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();

        $total = (int) $pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();

        return ['books' => $stmt->fetchAll(), 'total' => $total];
    }

    /** Returns all books ordered by title (admin list — no pagination). */
    public static function all(): array
    {
        return Database::getInstance()
            ->query('SELECT * FROM books ORDER BY title ASC')
            ->fetchAll();
    }

    /**
     * Insert a new book. Returns the new book id.
     * $data keys: title, author, description, price, stock, cover_url
     */
    public static function create(array $data): int
    {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO books (title, author, description, price, stock, cover_url)
             VALUES (:title, :author, :description, :price, :stock, :cover_url)'
        );
        $stmt->execute([
            ':title'       => $data['title'],
            ':author'      => $data['author'],
            ':description' => $data['description'] ?? '',
            ':price'       => $data['price'],
            ':stock'       => $data['stock'] ?? 0,
            ':cover_url'   => $data['cover_url'] ?? '',
        ]);
        return (int) $pdo->lastInsertId();
    }

    /** Update an existing book by id. */
    public static function update(int $id, array $data): void
    {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'UPDATE books
             SET title = :title, author = :author, description = :description,
                 price = :price, stock = :stock, cover_url = :cover_url
             WHERE id = :id'
        );
        $stmt->execute([
            ':title'       => $data['title'],
            ':author'      => $data['author'],
            ':description' => $data['description'] ?? '',
            ':price'       => $data['price'],
            ':stock'       => $data['stock'] ?? 0,
            ':cover_url'   => $data['cover_url'] ?? '',
            ':id'          => $id,
        ]);
    }

    /** Delete a book by id. */
    public static function delete(int $id): void
    {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
        $stmt->execute([$id]);
    }

    /**
     * Decrement stock for multiple books within an existing transaction.
     * Called by Order::create() — uses the same PDO connection to stay in the same transaction.
     * Throws RuntimeException if any book has insufficient stock.
     *
     * @param PDO   $pdo   The active transactional PDO connection
     * @param array $items Items from Cart::enriched() — each must have 'id', 'quantity', 'title'
     */
    public static function decrementStock(PDO $pdo, array $items): void
    {
        $stmt = $pdo->prepare(
            'UPDATE books SET stock = stock - ? WHERE id = ? AND stock >= ?'
        );
        foreach ($items as $item) {
            $stmt->execute([$item['quantity'], $item['id'], $item['quantity']]);
            if ($stmt->rowCount() === 0) {
                throw new RuntimeException(
                    'Insufficient stock for: ' . $item['title']
                );
            }
        }
    }
}
