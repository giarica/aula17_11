<?php
header('Content-Type: application/json');

$conn = new mysqli('localhost', 'root', '', 'estoque');
if ($conn->connect_error) {
    die(json_encode(['erro' => "Conexão falhou: " . $conn->connect_error]));
}

$result = $conn->query("SELECT * FROM produtos");
$produtos = [];

while ($produto = $result->fetch_assoc()) {
    $produtos[] = $produto;
}

echo json_encode($produtos);

$conn->close();
?>
