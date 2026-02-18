<?php
/**
 * src/User.php
 *
 * User model. Handles finding and creating user records.
 * Password hashing lives here so no page ever calls password_hash() directly.
 */

declare(strict_types=1);

class User
{
    /** Find a user by email address. Returns full row (including password hash) or null. */
    public static function findByEmail(string $email): ?array
    {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    /** Find a user by id. Returns full row or null. */
    public static function findById(int $id): ?array
    {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Create a new customer account.
     * Hashes the password with bcrypt internally.
     * Returns the new user id.
     * Throws PDOException on duplicate email (caller catches and shows error).
     */
    public static function create(string $name, string $email, string $password): int
    {
        $pdo  = Database::getInstance();
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$name, $email, $hash, 'customer']);
        return (int) $pdo->lastInsertId();
    }

    /** Returns all users ordered by registration date descending (admin view). */
    public static function all(): array
    {
        return Database::getInstance()
            ->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC')
            ->fetchAll();
    }
}
