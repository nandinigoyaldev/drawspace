<?php
declare(strict_types=1);

namespace DrawSpace\Controllers;

use DrawSpace\Helpers\Response;
use PDO;

final class AuthController
{
    public function __construct(private PDO $pdo) {}

    public function register(array $input): void
    {
        $name = trim((string)($input['name'] ?? ''));
        $email = strtolower(trim((string)($input['email'] ?? '')));
        $password = (string)($input['password'] ?? '');
        $confirm = (string)($input['confirmPassword'] ?? ($input['passwordConfirm'] ?? ''));

        if (strlen($name) < 2 || strlen($name) > 100) {
            Response::json(422, ['ok' => false, 'error' => 'Full name must be between 2 and 100 characters']); return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
            Response::json(422, ['ok' => false, 'error' => 'Enter a valid email address']); return;
        }
        if (strlen($password) < 8) {
            Response::json(422, ['ok' => false, 'error' => 'Password must be at least 8 characters']); return;
        }
        if (!hash_equals($password, $confirm)) {
            Response::json(422, ['ok' => false, 'error' => 'Passwords do not match']); return;
        }

        $check = $this->pdo->prepare('SELECT 1 FROM users WHERE email = :email');
        $check->execute(['email' => $email]);
        if ($check->fetch()) {
            Response::json(409, ['ok' => false, 'error' => 'An account with this email already exists']); return;
        }

        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :hash) RETURNING user_id, name, email, created_at'
            );
            $stmt->execute(['name' => $name, 'email' => $email, 'hash' => password_hash($password, PASSWORD_DEFAULT)]);
            $user = $stmt->fetch();
        } catch (\PDOException $e) {
            if ($e->getCode() === '23505') {
                Response::json(409, ['ok' => false, 'error' => 'An account with this email already exists']);
                return;
            }
            throw $e;
        }
        $this->issueToken($user);
    }

    public function login(array $input): void
    {
        $email = strtolower(trim((string)($input['email'] ?? '')));
        $password = (string)($input['password'] ?? '');
        $stmt = $this->pdo->prepare('SELECT user_id, name, email, password_hash FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            Response::json(401, ['ok' => false, 'error' => 'Invalid email or password']); return;
        }
        $this->issueToken($user);
    }

    private function issueToken(array $user): void
    {
        $cleanup = $this->pdo->prepare(
            'DELETE FROM auth_tokens WHERE expires_at <= CURRENT_TIMESTAMP'
        );
        $cleanup->execute();
        $raw = bin2hex(random_bytes(32));
        $hash = hash('sha256', $raw);
        $hours = max(1, (int)(getenv('TOKEN_TTL_HOURS') ?: 168));
        $stmt = $this->pdo->prepare(
            'INSERT INTO auth_tokens (user_id, token_hash, expires_at)
             VALUES (:user_id, :hash, CURRENT_TIMESTAMP + (:hours * INTERVAL \'1 hour\'))'
        );
        $stmt->execute(['user_id' => $user['user_id'], 'hash' => $hash, 'hours' => $hours]);
        Response::json(200, [
            'ok' => true,
            'token' => $raw,
            'user' => ['id' => (int)$user['user_id'], 'name' => $user['name'], 'email' => $user['email']],
        ]);
    }

    public function logout(array $user): void
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (preg_match('/^Bearer\s+(.+)$/i', $header, $matches)) {
            $stmt = $this->pdo->prepare('DELETE FROM auth_tokens WHERE token_hash = :hash');
            $stmt->execute(['hash' => hash('sha256', $matches[1])]);
        }
        Response::json(200, ['ok' => true, 'message' => 'Logged out']);
    }

    public function me(array $user): void
    {
        Response::json(200, [
            'ok' => true,
            'user' => ['id' => (int)$user['user_id'], 'name' => $user['name'], 'email' => $user['email']],
        ]);
    }

    public function updateProfile(array $user, array $input): void
    {
        $name = trim((string)($input['name'] ?? ''));
        $email = strtolower(trim((string)($input['email'] ?? '')));

        if (strlen($name) < 2 || strlen($name) > 100) {
            Response::json(422, ['ok' => false, 'error' => 'Name must be between 2 and 100 characters']);
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
            Response::json(422, ['ok' => false, 'error' => 'Enter a valid email address']);
            return;
        }
        if ($email !== strtolower((string)$user['email'])) {
            $currentPassword = (string)($input['currentPassword'] ?? '');
            $passwordQuery = $this->pdo->prepare(
                'SELECT password_hash FROM users WHERE user_id = :user_id'
            );
            $passwordQuery->execute(['user_id' => $user['user_id']]);
            $storedHash = $passwordQuery->fetchColumn();
            if ($currentPassword === '' || !$storedHash || !password_verify($currentPassword, $storedHash)) {
                Response::json(422, ['ok' => false, 'error' => 'Enter your current password to change your email']);
                return;
            }
        }

        try {
            $stmt = $this->pdo->prepare(
                'UPDATE users SET name = :name, email = :email
                 WHERE user_id = :user_id
                 RETURNING user_id, name, email'
            );
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'user_id' => $user['user_id'],
            ]);
        } catch (\PDOException $e) {
            if ($e->getCode() === '23505') {
                Response::json(409, ['ok' => false, 'error' => 'An account with this email already exists']);
                return;
            }
            throw $e;
        }

        $updated = $stmt->fetch();
        if (!$updated) {
            Response::json(404, ['ok' => false, 'error' => 'Account not found']);
            return;
        }
        Response::json(200, [
            'ok' => true,
            'user' => ['id' => (int)$updated['user_id'], 'name' => $updated['name'], 'email' => $updated['email']],
        ]);
    }

    public function changePassword(array $user, array $input): void
    {
        $current = (string)($input['currentPassword'] ?? '');
        $new = (string)($input['newPassword'] ?? '');
        $confirm = (string)($input['confirmPassword'] ?? '');

        if ($current === '') {
            Response::json(422, ['ok' => false, 'error' => 'Enter your current password']);
            return;
        }
        if (strlen($new) < 8) {
            Response::json(422, ['ok' => false, 'error' => 'New password must be at least 8 characters']);
            return;
        }
        if (!hash_equals($new, $confirm)) {
            Response::json(422, ['ok' => false, 'error' => 'New passwords do not match']);
            return;
        }

        $stmt = $this->pdo->prepare('SELECT password_hash FROM users WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $user['user_id']]);
        $storedHash = $stmt->fetchColumn();
        if (!$storedHash || !password_verify($current, $storedHash)) {
            Response::json(422, ['ok' => false, 'error' => 'Current password is incorrect']);
            return;
        }
        if (password_verify($new, $storedHash)) {
            Response::json(422, ['ok' => false, 'error' => 'Choose a password different from your current one']);
            return;
        }

        $this->pdo->beginTransaction();
        try {
            $update = $this->pdo->prepare(
                'UPDATE users SET password_hash = :password_hash WHERE user_id = :user_id'
            );
            $update->execute([
                'password_hash' => password_hash($new, PASSWORD_DEFAULT),
                'user_id' => $user['user_id'],
            ]);
            $revoke = $this->pdo->prepare('DELETE FROM auth_tokens WHERE user_id = :user_id');
            $revoke->execute(['user_id' => $user['user_id']]);
            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }

        Response::json(200, [
            'ok' => true,
            'message' => 'Password changed. Please sign in again on your devices.',
        ]);
    }
}
