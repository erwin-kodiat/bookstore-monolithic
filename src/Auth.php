<?php
/**
 * src/Auth.php
 *
 * Session-based authentication. All auth logic lives here — no page duplicates it.
 * Session stores: $_SESSION['user'] = ['id', 'name', 'email', 'role']
 * Password hash is never stored in the session.
 */

declare(strict_types=1);

class Auth
{
    private const SESSION_KEY = 'user';

    /** Returns true if a user is currently logged in. */
    public static function check(): bool
    {
        return isset($_SESSION[self::SESSION_KEY]);
    }

    /** Returns the logged-in user array, or null if not logged in. */
    public static function user(): ?array
    {
        return $_SESSION[self::SESSION_KEY] ?? null;
    }

    /** Returns true only if the logged-in user has the admin role. */
    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    /**
     * Attempts login with email + password.
     * On success: writes user to session and returns true.
     * On failure: returns false (caller shows error).
     */
    public static function attempt(string $email, string $password): bool
    {
        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }
        self::login($user);
        return true;
    }

    /**
     * Writes a user array into the session.
     * Called after attempt() succeeds or after successful registration.
     */
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION[self::SESSION_KEY] = [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];
    }

    /** Destroys the session completely and regenerates the session ID. */
    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    /**
     * Guard: redirects to login page if user is not authenticated.
     * Preserves the intended URL so login can redirect back.
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            $intended = urlencode($_SERVER['REQUEST_URI'] ?? '');
            redirect('login.php' . ($intended ? '?intended=' . $intended : ''));
        }
    }

    /**
     * Guard: redirects unauthenticated users to login,
     * and returns HTTP 403 for authenticated non-admins.
     */
    public static function requireAdmin(): void
    {
        if (!self::check()) {
            $intended = urlencode($_SERVER['REQUEST_URI'] ?? '');
            redirect('login.php' . ($intended ? '?intended=' . $intended : ''));
        }
        if (!self::isAdmin()) {
            http_response_code(403);
            echo '<!DOCTYPE html><html><body><h1>403 Forbidden</h1><p>Admin access required.</p>'
               . '<a href="' . BASE_URL . '">Go home</a></body></html>';
            exit;
        }
    }
}
