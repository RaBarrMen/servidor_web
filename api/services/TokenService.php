<?php
class TokenService {
    private const TTL_MINUTES = 60;

    public static function issue(PDO $pdo, int $userId): array {
        // invalidar tokens previos del usuario
        $stmt = $pdo->prepare("UPDATE api_tokens SET revoked = 1 WHERE user_id = ? AND revoked = 0");
        $stmt->execute([$userId]);

        $raw = bin2hex(random_bytes(32)); // 64 chars hex, 256 bits
        $hash = hash('sha256', $raw);
        $expiresAt = (new DateTime())->modify('+' . self::TTL_MINUTES . ' minutes')->format('Y-m-d H:i:s');

        $stmt = $pdo->prepare(
            "INSERT INTO api_tokens (user_id, token_hash, expires_at) VALUES (?, ?, ?)"
        );
        $stmt->execute([$userId, $hash, $expiresAt]);

        return ['token' => $raw, 'expires_at' => $expiresAt, 'ttl' => self::TTL_MINUTES * 60];
    }

    public static function validate(PDO $pdo, string $rawToken): ?array {
        $hash = hash('sha256', $rawToken);
        $stmt = $pdo->prepare(
            "SELECT u.id, u.username, u.email
             FROM api_tokens t
             JOIN api_users u ON u.id = t.user_id
             WHERE t.token_hash = ? AND t.revoked = 0 AND t.expires_at > NOW()"
        );
        $stmt->execute([$hash]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }

    public static function revoke(PDO $pdo, string $rawToken): bool {
        $hash = hash('sha256', $rawToken);
        $stmt = $pdo->prepare("UPDATE api_tokens SET revoked = 1 WHERE token_hash = ?");
        $stmt->execute([$hash]);
        return $stmt->rowCount() > 0;
    }
}