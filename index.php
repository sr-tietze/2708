<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Sistema de Estoque (JSON)</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <h2>Cadastro de Produtos</h2>

  <form action="salvar_produto.php" method="post">
    <label for="nome">Nome do Produto:</label><br>
    <input type="text" id="nome" name="nome" required><br><br>

    <label for="quantidade">Quantidade:</label><br>
    <input type="number" id="quantidade" name="quantidade" min="1" required><br><br>

    <label for="preco">Preço Unitário:</label><br>
    <input type="number" step="0.01" id="preco" name="preco" min="0.01" required><br><br>

    <button type="submit">Adicionar Produto</button>
  </form>

  <hr>

  <h3>Produtos em Estoque:</h3>

  <table border="1">
    <thead>
      <tr>
        <th>#</th>
        <th>Produto</th>
        <th>Quantidade</th>
        <th>Preço Unitário</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $arquivo = 'estoque.json';
        $valorTotal = 0;

        if (file_exists($arquivo)) {
            $conteudoJson = file_get_contents($arquivo);
            $produtos = json_decode($conteudoJson, true);

            if ($produtos && count($produtos) > 0) {
                foreach ($produtos as $indice => $produto) {
                    $nome = htmlspecialchars($produto['nome']);
                    $quantidade = (int)$produto['quantidade'];
                    $preco = (float)$produto['preco'];

                    $valorTotal += $quantidade * $preco;

                    echo "<tr>
                            <td>" . ($indice + 1) . "</td>
                            <td>$nome</td>
                            <td>$quantidade</td>
                            <td>R$ " . number_format($preco, 2, ',', '.') . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Nenhum produto cadastrado.</td></tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Nenhum produto cadastrado.</td></tr>";
        }
      ?>
    </tbody>
  </table>

  <?php if ($valorTotal > 0): ?>
    <p><strong>Valor Total do Estoque:</strong> R$ <?= number_format($valorTotal, 2, ',', '.') ?></p>
  <?php endif; ?>

</body>
</html>
