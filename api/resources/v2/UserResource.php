<?php
class UserResource {
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function me(): void {
        // $GLOBALS['auth_user'] lo puso AuthMiddleware, ya sin password_hash
        http_response_code(200);
        echo json_encode($GLOBALS['auth_user']);
    }
}