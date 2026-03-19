<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getPDO();
    $stmt = $pdo->query('SELECT id, nom, position, statut FROM vehicules ORDER BY id DESC');
    $vehicles = $stmt->fetchAll();
    echo json_encode($vehicles, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    echo json_encode([]);
}

