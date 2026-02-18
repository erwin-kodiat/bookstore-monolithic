<?php
/**
 * src/Cart.php
 *
 * Session-based shopping cart.
 * Internal storage: $_SESSION['cart'] = [book_id (int) => quantity (int)]
 *
 * No DB writes until checkout — guests can use the cart without an account.
 */

declare(strict_types=1);

class Cart
{
    private const SESSION_KEY = 'cart';

    /** Returns the raw cart array: [book_id => quantity]. */
    public static function all(): array
    {
        return $_SESSION[self::SESSION_KEY] ?? [];
    }

    /**
     * Returns the total number of items in the cart (sum of all quantities).
     * Used by header.php for the nav badge. Called on every page — must be cheap.
     */
    public static function itemCount(): int
    {
        return (int) array_sum(self::all());
    }

    /** Adds $quantity of a book to the cart (creates entry if not present). */
    public static function add(int $bookId, int $quantity = 1): void
    {
        $cart = self::all();
        $cart[$bookId] = ($cart[$bookId] ?? 0) + max(1, $quantity);
        $_SESSION[self::SESSION_KEY] = $cart;
    }

    /**
     * Sets the exact quantity for a book.
     * If $quantity <= 0, the item is removed from the cart.
     */
    public static function update(int $bookId, int $quantity): void
    {
        $cart = self::all();
        if ($quantity <= 0) {
            unset($cart[$bookId]);
        } else {
            $cart[$bookId] = $quantity;
        }
        $_SESSION[self::SESSION_KEY] = $cart;
    }

    /** Removes a single book from the cart entirely. */
    public static function remove(int $bookId): void
    {
        $cart = self::all();
        unset($cart[$bookId]);
        $_SESSION[self::SESSION_KEY] = $cart;
    }

    /** Empties the entire cart. Called after successful checkout. */
    public static function clear(): void
    {
        $_SESSION[self::SESSION_KEY] = [];
    }

    /**
     * Returns enriched cart rows — each has book data + quantity + line_total.
     * Makes ONE database query for all books in the cart.
     *
     * Row shape: id, title, author, price, cover_url, stock, quantity, line_total
     */
    public static function enriched(): array
    {
        $cart = self::all();
        if (empty($cart)) {
            return [];
        }

        // Safe: all keys are cast to int before interpolating
        $ids     = implode(',', array_map('intval', array_keys($cart)));
        $pdo     = Database::getInstance();
        $books   = $pdo->query(
            "SELECT id, title, author, price, cover_url, stock FROM books WHERE id IN ($ids)"
        )->fetchAll();

        $result = [];
        foreach ($books as $book) {
            $qty = $cart[(int)$book['id']] ?? 0;
            if ($qty > 0) {
                $result[] = array_merge($book, [
                    'quantity'   => $qty,
                    'line_total' => round((float)$book['price'] * $qty, 2),
                ]);
            }
        }
        return $result;
    }

    /** Returns the grand total of all line totals. */
    public static function total(): float
    {
        return array_reduce(
            self::enriched(),
            fn (float $sum, array $item) => $sum + $item['line_total'],
            0.0
        );
    }
}
