<?php
/**
 * docker/seed.php
 * Runs once at container startup (before Apache) to seed user accounts.
 * Uses password_hash() so bcrypt hashes are generated at runtime — no hardcoded hashes needed.
 */

$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: 3306;
$name = getenv('DB_NAME') ?: 'bookstore';
$user = getenv('DB_USER') ?: 'bookstore';
$pass = getenv('DB_PASS') ?: 'secret';

$pdo = null;
for ($i = 0; $i < 20; $i++) {
    try {
        $pdo = new PDO(
            "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",
            $user,
            $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        // Confirm schema is ready (init scripts may still be running)
        $pdo->query('SELECT 1 FROM users LIMIT 1');
        break;
    } catch (PDOException $e) {
        echo "Waiting for DB... (attempt $i)\n";
        sleep(2);
        $pdo = null;
    }
}

if (!$pdo) {
    echo "Could not connect to database after retries. Skipping user seed.\n";
    exit(0); // Non-fatal — Apache will still start
}

$check = $pdo->prepare('SELECT id FROM users WHERE email = ?');

// Admin user
$check->execute(['admin@bookstore.com']);
if (!$check->fetch()) {
    $hash = password_hash('admin123', PASSWORD_BCRYPT, ['cost' => 10]);
    $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)')
        ->execute(['Admin User', 'admin@bookstore.com', $hash, 'admin']);
    echo "Created admin: admin@bookstore.com / admin123\n";
} else {
    echo "Admin user already exists.\n";
}

// Sample customer
$check->execute(['jane@example.com']);
if (!$check->fetch()) {
    $hash = password_hash('password', PASSWORD_BCRYPT, ['cost' => 10]);
    $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)')
        ->execute(['Jane Reader', 'jane@example.com', $hash, 'customer']);
    echo "Created customer: jane@example.com / password\n";
} else {
    echo "Sample customer already exists.\n";
}

echo "Seed complete.\n";
