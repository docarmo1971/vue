<?php
include "conexion.php";

$data = json_decode(file_get_contents("php://input"), true);

$sql = "DELETE FROM articulos WHERE id=?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $data['id']);

$stmt->execute();

echo json_encode(["ok" => true]);
