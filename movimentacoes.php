<form action="registrar_movimentacao.php" method="POST">
    Produto: 
    <select name="produto_id">
        <?php
        $conn = new mysqli('localhost', 'root', '', 'estoque');
        if ($conn->connect_error) {
            die("Conexão falhou: " . $conn->connect_error);
        }

        $result = $conn->query("SELECT id, nome FROM produtos");
        while ($produto = $result->fetch_assoc()) {
            echo "<option value='{$produto['id']}'>{$produto['nome']}</option>";
        }

        $conn->close();
        ?>
    </select><br>
    Tipo de Movimentação: 
    <select name="tipo_movimentacao">
        <option value="entrada">Entrada</option>
        <option value="saida">Saída</option>
    </select><br>
    Quantidade: <input type="number" name="quantidade" required><br>
    Novo Preço (opcional): <input type="number" step="0.01" name="novo_preco"><br>
    Nova Validade (opcional): <input type="date" name="nova_validade"><br>
    <input type="submit" value="Registrar Movimentação">
</form>
