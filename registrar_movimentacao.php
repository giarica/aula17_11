<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produto_id = $_POST['produto_id'];
    $tipo_movimentacao = $_POST['tipo_movimentacao'];
    $quantidade = $_POST['quantidade'];
    $novo_preco = $_POST['novo_preco'] ?: null;
    $nova_validade = $_POST['nova_validade'] ?: null;
    $id_usuario = 1; // ID do usuário (pode ser dinâmico com sistema de login)

    $conn = new mysqli('localhost', 'root', '', 'estoque');
    if ($conn->connect_error) {
        die("Conexão falhou: " . $conn->connect_error);
    }

    // Primeiro, verifica se o produto existe
    $result = $conn->query("SELECT quantidade FROM produtos WHERE id = $produto_id");
    $produto = $result->fetch_assoc();
    if (!$produto) {
        die("Produto não encontrado!");
    }

    // Se for uma saída, verifica se há estoque suficiente
    if ($tipo_movimentacao == 'saida' && $produto['quantidade'] < $quantidade) {
        die("Estoque insuficiente para a saída!");
    }

    // Atualiza a quantidade no estoque
    if ($tipo_movimentacao == 'entrada') {
        $conn->query("UPDATE produtos SET quantidade = quantidade + $quantidade WHERE id = $produto_id");
    } else {
        $conn->query("UPDATE produtos SET quantidade = quantidade - $quantidade WHERE id = $produto_id");
    }

    // Registra a alteração
    $stmt = $conn->prepare("INSERT INTO alteracoes (id_produto, id_usuario, tipo_movimentacao, quantidade, novo_preco, nova_validade) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisds", $produto_id, $id_usuario, $tipo_movimentacao, $quantidade, $novo_preco, $nova_validade);
    $stmt->execute();

    echo "Movimentação registrada com sucesso!";
    $stmt->close();
    $conn->close();
}
?>
