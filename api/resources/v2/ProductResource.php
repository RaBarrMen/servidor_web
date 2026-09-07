<?php
namespace V2;

class ProductResource {
    private \PDO $pdo;

    public function __construct(\PDO $pdo) {
        $this->pdo = $pdo;
    }

    // GET /v2/productos
    public function index(): void {
        $stmt = $this->pdo->query("
            SELECT id, sku, name, description, price, stock, created_at, updated_at
            FROM productos
        ");
        http_response_code(200);
        echo json_encode($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    // GET /v2/productos/{id}
    public function show(array $params): void {
        $id = (int)($params['id'] ?? 0);

        $stmt = $this->pdo->prepare("
            SELECT id, sku, name, description, price, stock, created_at, updated_at
            FROM productos
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->execute([$id]);
        $item = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$item) {
            http_response_code(404);
            echo json_encode(['error' => 'Producto no encontrado']);
            return;
        }

        http_response_code(200);
        echo json_encode($item);
    }

    // POST /v2/productos
    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];

        if (empty($data['sku']) || empty($data['name']) || !isset($data['price'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Datos incompletos: sku, name y price son obligatorios']);
            return;
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO productos (sku, name, description, price, stock, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, NOW(), NOW())
        ");
        $ok = $stmt->execute([
            trim($data['sku']),
            trim($data['name']),
            $data['description'] ?? '',
            (float)$data['price'],
            (int)($data['stock'] ?? 0),
        ]);

        if (!$ok) {
            http_response_code(500);
            echo json_encode(['error' => 'No se pudo crear el producto']);
            return;
        }

        http_response_code(201);
        echo json_encode([
            'message' => 'Producto creado',
            'id' => (int)$this->pdo->lastInsertId(),
        ]);
    }

    // PUT /v2/productos/{id}
    public function update(array $params): void {
        $id = (int)($params['id'] ?? 0);
        $data = json_decode(file_get_contents('php://input'), true) ?? [];

        if (empty($data['sku']) || empty($data['name']) || !isset($data['price'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Datos incompletos: sku, name y price son obligatorios']);
            return;
        }

        $stmt = $this->pdo->prepare("
            UPDATE productos
            SET sku = ?, name = ?, description = ?, price = ?, stock = ?, updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([
            trim($data['sku']),
            trim($data['name']),
            $data['description'] ?? '',
            (float)$data['price'],
            (int)($data['stock'] ?? 0),
            $id,
        ]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Producto no encontrado o sin cambios']);
            return;
        }

        http_response_code(200);
        echo json_encode(['message' => 'Producto actualizado']);
    }

    // DELETE /v2/productos/{id}
    public function destroy(array $params): void {
        $id = (int)($params['id'] ?? 0);

        $stmt = $this->pdo->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Producto no encontrado']);
            return;
        }

        http_response_code(200);
        echo json_encode(['message' => 'Producto eliminado']);
    }
}