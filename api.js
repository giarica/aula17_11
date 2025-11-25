<script>
    fetch('api/produtos.php')
        .then(response => response.json())
        .then(data => {
            let table = "<table><tr><th>Nome</th><th>Quantidade</th><th>Validade</th></tr>";
            data.forEach(produto => {
                let cor = produto.quantidade < produto.estoque_minimo ? "style='background-color:red'" : "";
                table += `<tr ${cor}><td>${produto.nome}</td><td>${produto.quantidade}</td><td>${produto.validade}</td></tr>`;
            });
            table += "</table>";
            document.body.innerHTML = table; // Exibe a tabela na página
        })
        .catch(error => console.error('Erro ao carregar dados: ', error));
</script>
