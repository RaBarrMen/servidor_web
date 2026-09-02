<?php
require_once '../config/database.php';
require_once '../models/Product.php';

class ProductResource {
    private $db;
    private $product;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->product = new Product($this->db);
    }

    // GET /api/v1/productos
    public function index() {
        header("Content-Type: application/json; charset=UTF-8");
        $stmt = $this->product->read();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);
        echo json_encode(["records" => $items], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    // GET /api/v1/productos/{id}
    public function show($id) {
        header("Content-Type: application/json; charset=UTF-8");
        $this->product->id = $id;

        if ($this->product->readOne()) {
            http_response_code(200);
            echo json_encode([
                "id" => $this->product->id,
                "sku" => $this->product->sku,
                "name" => $this->product->name,
                "description" => $this->product->description,
                "price" => $this->product->price,
                "stock" => $this->product->stock,
                "created_at" => $this->product->created_at,
                "updated_at" => $this->product->updated_at
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Producto no encontrado"]);
        }
    }

    // POST /api/v1/productos
    public function store() {
        header("Content-Type: application/json; charset=UTF-8");
        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->sku) && !empty($data->name) && isset($data->price)) {
            $this->product->sku = $data->sku;
            $this->product->name = $data->name;
            $this->product->description = $data->description ?? '';
            $this->product->price = $data->price;
            $this->product->stock = $data->stock ?? 0;

            if ($this->product->create()) {
                http_response_code(201);
                echo json_encode([
                    "message" => "Producto creado exitosamente",
                    "id" => $this->product->id
                ]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "No se pudo crear el producto"]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Datos incompletos. Se requieren sku, name y price"]);
        }
    }

    // PUT /api/v1/productos/{id}
    public function update($id) {
        header("Content-Type: application/json; charset=UTF-8");
        $data = json_decode(file_get_contents("php://input"));
        $this->product->id = $id;

        if (!empty($data->sku) && !empty($data->name) && isset($data->price)) {
            $this->product->sku = $data->sku;
            $this->product->name = $data->name;
            $this->product->description = $data->description ?? '';
            $this->product->price = $data->price;
            $this->product->stock = $data->stock ?? 0;

            if ($this->product->update()) {
                http_response_code(200);
                echo json_encode(["message" => "Producto actualizado exitosamente"]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "No se pudo actualizar el producto"]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Datos incompletos"]);
        }
    }

    // DELETE /api/v1/productos/{id}
    public function destroy($id) {
        header("Content-Type: application/json; charset=UTF-8");
        $this->product->id = $id;

        if ($this->product->delete()) {
            http_response_code(200);
            echo json_encode(["message" => "Producto eliminado exitosamente"]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "No se pudo eliminar el producto"]);
        }
    }
}