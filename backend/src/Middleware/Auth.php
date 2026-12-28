<?php
declare(strict_types=1);

namespace DrawSpace\Middleware;

use DrawSpace\Helpers\Response;
use PDO;

final class Auth
{
    public static function user(PDO $pdo): ?array
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        if ($header === '' && function_exists('getallheaders')) {
            foreach (getallheaders() as $name => $value) {
                if (strcasecmp($name, 'Authorization') === 0) {
                    $header = $value;
                    break;
                }
            }
        }
        if (!preg_match('/^Bearer\s+(.+)$/i', $header, $matches)) {
            Response::json(401, ['ok' => false, 'error' => 'Authentication required']);
            exit;
        }

        $tokenHash = hash('sha256', $matches[1]);
        $stmt = $pdo->prepare(
            'SELECT u.user_id, u.name, u.email
             FROM auth_tokens t
             JOIN users u ON u.user_id = t.user_id
             WHERE t.token_hash = :hash AND t.expires_at > CURRENT_TIMESTAMP'
        );
        $stmt->execute(['hash' => $tokenHash]);
        $user = $stmt->fetch();
        if (!$user) {
            Response::json(401, ['ok' => false, 'error' => 'Invalid or expired session']);
            exit;
        }
        return $user;
    }
}
