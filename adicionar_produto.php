<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $validade = $_POST['validade'];
    $quantidade = $_POST['quantidade'];
    $estoque_minimo = $_POST['estoque_minimo'];
    $ultimo_preco = $_POST['ultimo_preco'];

    $conn = new mysqli('localhost', 'root', '', 'estoque');
    if ($conn->connect_error) {
        die("Conexão falhou: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO produtos (nome, descricao, validade, quantidade, estoque_minimo, ultimo_preco) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiid", $nome, $descricao, $validade, $quantidade, $estoque_minimo, $ultimo_preco);
    $stmt->execute();

    echo "Produto adicionado com sucesso!";
    $stmt->close();
    $conn->close();
}
?>
