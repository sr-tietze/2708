<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $quantidade = isset($_POST['quantidade']) ? (int)$_POST['quantidade'] : 0;
    $preco = isset($_POST['preco']) ? (float)$_POST['preco'] : 0;

    // Validação básica
    if (empty($nome) || $quantidade <= 0 || $preco <= 0) {
        header("Location: index.php");
        exit();
    }

    $arquivo = 'estoque.json';
    $produtos = [];

    if (file_exists($arquivo)) {
        $conteudoJson = file_get_contents($arquivo);
        $produtos = json_decode($conteudoJson, true);
    }

    $produtos[] = [
        'nome' => $nome,
        'quantidade' => $quantidade,
        'preco' => $preco
    ];

    $novoJson = json_encode($produtos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($arquivo, $novoJson);

    header("Location: index.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
