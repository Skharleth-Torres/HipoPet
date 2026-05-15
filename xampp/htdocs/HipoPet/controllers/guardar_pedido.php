<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$productos = $data['productos'] ?? [];
$total = $data['total'] ?? 0;
$metodo = $data['metodo_pago'] ?? '';

$idUsuario = $_SESSION['usuario']['id'] ?? null;

try {
    $db->beginTransaction();

    $stmt = $db->prepare("
        INSERT INTO pedido (total, estado, metodoPago, idUsuario)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $total,
        'Pendiente',
        $metodo,
        $idUsuario
    ]);

    $idPedido = $db->lastInsertId();

    foreach ($productos as $producto) {
        $stmt = $db->prepare("
            INSERT INTO detallepedido (idPedido, idProducto, cantidad)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $idPedido,
            $producto['id'],
            $producto['quantity']
        ]);
    }

    $db->commit();

    echo json_encode(["status" => "ok"]);

} catch (PDOException $e) {
    $db->rollBack();

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>