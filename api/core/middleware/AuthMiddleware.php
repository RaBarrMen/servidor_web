<?php
class AuthMiddleware {
    public static function handle(PDO $pdo): bool {
        $header = $_SERVER['HTTP_AUTHORIZATION']
            ?? apache_request_headers()['Authorization']
            ?? '';

        if (!preg_match('/^Bearer\s+(.+)$/i', $header, $m)) {
            self::deny();
            return false;
        }

        $user = TokenService::validate($pdo, trim($m[1]));
        if (!$user) {
            self::deny();
            return false;
        }

        $GLOBALS['auth_user'] = $user; // disponible para el controlador
        return true;
    }

    private static function deny(): void {
        http_response_code(401);
        echo json_encode(['error' => 'No autorizado']);
    }
}