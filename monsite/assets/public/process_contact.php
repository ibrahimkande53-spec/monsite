<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name !== '' && $email !== '' && $message !== '') {
        $pdo = getPDO();
        $stmt = $pdo->prepare('INSERT INTO messages (nom, email, message) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $message]);
    }
}

header('Location: ../../contact.html');
exit;

