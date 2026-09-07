<?php
class AuthResource {
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function login(): void {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $username = trim($body['username'] ?? '');
        $password = $body['password'] ?? '';

        if ($username === '' || $password === '') {
            http_response_code(401);
            echo json_encode(['error' => 'Credenciales inválidas']);
            return;
        }

        $stmt = $this->pdo->prepare("SELECT id, password_hash FROM api_users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Mismo mensaje/código si el usuario no existe o la contraseña es incorrecta
        if (!$user || !password_verify($password, $user['password_hash'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Credenciales inválidas']);
            return;
        }

        $token = TokenService::issue($this->pdo, (int)$user['id']);

        http_response_code(200);
        echo json_encode([
            'access_token' => $token['token'],
            'token_type'   => 'Bearer',
            'expires_in'   => $token['ttl'],
        ]);
    }

    public function logout(): void {
        $header = $_SERVER['HTTP_AUTHORIZATION']
            ?? apache_request_headers()['Authorization']
            ?? '';
        preg_match('/^Bearer\s+(.+)$/i', $header, $m);
        $raw = trim($m[1] ?? '');

        TokenService::revoke($this->pdo, $raw);
        http_response_code(200);
        echo json_encode(['message' => 'Sesión cerrada']);
    }
}