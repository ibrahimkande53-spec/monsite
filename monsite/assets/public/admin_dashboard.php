<?php
require_once __DIR__ . '/../config/db.php';
if (empty($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

$pdo = getPDO();
$users = $pdo->query('SELECT id, nom, email, role FROM users ORDER BY id DESC')->fetchAll();
$products = $pdo->query('SELECT p.*, u.nom AS vendeur_nom FROM produits p LEFT JOIN users u ON p.vendeur_id = u.id ORDER BY p.id DESC')->fetchAll();
$messages = $pdo->query('SELECT * FROM messages ORDER BY id DESC')->fetchAll();
$vehicles = $pdo->query('SELECT * FROM vehicules ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kandé Smart Group</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<main style="padding:3rem 5vw;">
    <section class="section">
        <h1>Dashboard admin</h1>
        <p>Vue d'ensemble des utilisateurs, produits, messages et véhicules.</p>
        <p><a href="logout.php">Se déconnecter</a></p>
    </section>

    <section class="section">
        <h2>Utilisateurs</h2>
        <div class="grid-3">
            <?php foreach ($users as $u): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($u['nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p>Rôle : <?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section">
        <h2>Produits</h2>
        <div class="grid-3">
            <?php foreach ($products as $p): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($p['nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($p['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong><?= number_format((float) $p['prix'], 2, ',', ' ') ?> GNF</strong></p>
                    <p>Vendeur : <?= htmlspecialchars($p['vendeur_nom'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section">
        <h2>Messages</h2>
        <div class="grid-3">
            <?php foreach ($messages as $m): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($m['nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($m['email'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><?= nl2br(htmlspecialchars($m['message'], ENT_QUOTES, 'UTF-8')) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section">
        <h2>Véhicules</h2>
        <div class="grid-3">
            <?php foreach ($vehicles as $v): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($v['nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p>Position : <?= htmlspecialchars($v['position'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p>Statut : <?= htmlspecialchars($v['statut'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>
</body>
</html>

