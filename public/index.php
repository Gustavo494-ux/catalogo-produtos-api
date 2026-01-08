<?php
header('Content-Type: application/json; charset=utf-8');

// Dados de teste (simulando um catálogo de produtos)
$produtos = [
    ['id' => 1, 'nome' => 'Notebook Dell', 'preco' => 4500.00, 'estoque' => 10],
    ['id' => 2, 'nome' => 'Mouse Logitech', 'preco' => 89.90, 'estoque' => 50],
    ['id' => 3, 'nome' => 'Teclado Mecânico', 'preco' => 299.00, 'estoque' => 25],
];

// Rota básica por query string (sem framework, puro PHP)
$rota = $_GET['rota'] ?? 'lista';

switch ($rota) {
    case 'produto':
        $id = intval($_GET['id'] ?? 0);
        $produto = array_filter($produtos, fn($p) => $p['id'] === $id);
        echo json_encode(array_pop($produto) ?: ['erro' => 'Produto não encontrado'], JSON_PRETTY_PRINT);
        break;
    
    case 'lista':
    default:
        echo json_encode(['produtos' => $produtos, 'total' => count($produtos)], JSON_PRETTY_PRINT);
        break;
}
