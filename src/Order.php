<?php
/**
 * src/Order.php
 *
 * Order persistence. The create() method is the most critical:
 * it wraps inserts into orders + order_items + stock decrement in ONE transaction.
 * If anything fails, the entire operation rolls back.
 */

declare(strict_types=1);

class Order
{
    /**
     * Creates a new order, its items, and decrements book stock — all atomically.
     *
     * @param int    $userId          Logged-in user id
     * @param array  $cartItems       From Cart::enriched() — each item has id, quantity, price, title
     * @param float  $totalPrice      From Cart::total()
     * @param string $shippingName    Recipient name from checkout form
     * @param string $shippingAddress Delivery address from checkout form
     * @return int   The new order id
     * @throws RuntimeException  On insufficient stock (transaction rolled back)
     * @throws PDOException      On DB error (transaction rolled back)
     */
    public static function create(
        int    $userId,
        array  $cartItems,
        float  $totalPrice,
        string $shippingName,
        string $shippingAddress
    ): int {
        $pdo = Database::getInstance();
        $pdo->beginTransaction();

        try {
            // Insert the order header
            $stmt = $pdo->prepare(
                'INSERT INTO orders (user_id, total_price, shipping_name, shipping_address)
                 VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$userId, $totalPrice, $shippingName, $shippingAddress]);
            $orderId = (int) $pdo->lastInsertId();

            // Insert each order line item (unit_price snapshots current price)
            $itemStmt = $pdo->prepare(
                'INSERT INTO order_items (order_id, book_id, quantity, unit_price)
                 VALUES (?, ?, ?, ?)'
            );
            foreach ($cartItems as $item) {
                $itemStmt->execute([
                    $orderId,
                    $item['id'],
                    $item['quantity'],
                    $item['price'],
                ]);
            }

            // Decrement stock — shares the same connection/transaction
            Book::decrementStock($pdo, $cartItems);

            $pdo->commit();
            return $orderId;

        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Returns all orders for a given user, newest first.
     * Each row: id, total_price, status, shipping_name, created_at
     */
    public static function forUser(int $userId): array
    {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /**
     * Returns one order plus its line items, or null if not found.
     * Result shape: ['order' => [...], 'items' => [...]]
     * Items include book title and author via JOIN.
     */
    public static function findWithItems(int $orderId): ?array
    {
        $pdo = Database::getInstance();

        $stmt = $pdo->prepare(
            'SELECT o.*, u.name AS user_name, u.email AS user_email
             FROM orders o
             JOIN users u ON u.id = o.user_id
             WHERE o.id = ?'
        );
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();

        if (!$order) {
            return null;
        }

        $itemStmt = $pdo->prepare(
            'SELECT oi.*, b.title, b.author, b.cover_url
             FROM order_items oi
             JOIN books b ON b.id = oi.book_id
             WHERE oi.order_id = ?'
        );
        $itemStmt->execute([$orderId]);

        return ['order' => $order, 'items' => $itemStmt->fetchAll()];
    }

    /**
     * Returns all orders for the admin view, newest first.
     * Joined with user name + email.
     */
    public static function all(): array
    {
        return Database::getInstance()->query(
            'SELECT o.*, u.name AS user_name, u.email AS user_email
             FROM orders o
             JOIN users u ON u.id = o.user_id
             ORDER BY o.created_at DESC'
        )->fetchAll();
    }

    /** Updates the status of an order (admin action). */
    public static function updateStatus(int $orderId, string $status): void
    {
        $allowed = ['pending', 'paid', 'shipped', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            throw new InvalidArgumentException("Invalid order status: $status");
        }
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$status, $orderId]);
    }
}
