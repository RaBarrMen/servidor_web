<?php
namespace V2;
use PDO;

class TareaResource {
    private PDO $pdo;

    public function __construct(PDO $pdo) { 
        $this->pdo = $pdo; 
    }

    public function index(): void {
        $stmt = $this->pdo->query("SELECT id, titulo, completada, fecha_creacion FROM api_tareas");
        $tareas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($tareas as &$tarea) {
            $tarea['completada'] = (bool)$tarea['completada'];
        }

        http_response_code(200);
        echo json_encode($tareas);
    }

    public function show($params): void {
    $id = is_array($params) ? $params['id'] : $params;

    $stmt = $this->pdo->prepare("SELECT id, titulo, completada, fecha_creacion FROM api_tareas WHERE id = ?");
    $stmt->execute([$id]);
    $tarea = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($tarea) {
        $tarea['completada'] = (bool)$tarea['completada'];
        http_response_code(200);
        echo json_encode($tarea);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Recurso no encontrado']);
    }
}

    public function store(): void {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $titulo = trim($body['titulo'] ?? '');
        $completada = isset($body['completada']) && $body['completada'] ? 1 : 0;

        if ($titulo === '') {
            http_response_code(400);
            echo json_encode(['error' => 'El título es requerido']);
            return;
        }

        $stmt = $this->pdo->prepare("INSERT INTO api_tareas (titulo, completada) VALUES (?, ?)");
        $stmt->execute([$titulo, $completada]);
        $id = $this->pdo->lastInsertId();

        http_response_code(201);
        echo json_encode([
            'id' => $id, 
            'fecha_creacion' => date('Y-m-d H:i:s')
        ]);
    }

    public function update($params): void {
    // Extraemos el ID del arreglo que manda el Router
    $id = is_array($params) ? $params['id'] : $params;

    $body = json_decode(file_get_contents('php://input'), true) ?? [];
    
    if (!isset($body['completada'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Se requiere el campo completada']);
        return;
    }

    $completada = $body['completada'] ? 1 : 0;

    $stmt = $this->pdo->prepare("UPDATE api_tareas SET completada = ? WHERE id = ?");
    $stmt->execute([$completada, $id]);

    http_response_code(200);
    echo json_encode([
        'mensaje' => 'Tarea actualizada', 
        'completada' => (bool)$completada
    ]);
}
}
