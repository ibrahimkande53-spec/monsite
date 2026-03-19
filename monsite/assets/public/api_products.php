<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getPDO();
    $stmt = $pdo->query('SELECT id, nom, prix, description FROM produits ORDER BY id DESC');
    $products = $stmt->fetchAll();
    echo json_encode($products, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    echo json_encode([]);
}

