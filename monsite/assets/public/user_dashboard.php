<?php
require_once __DIR__ . '/../config/db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$pdo = getPDO();
$userId = (int) $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM produits WHERE vendeur_id = ? ORDER BY id DESC');
$stmt->execute([$userId]);
$myProducts = $stmt->fetchAll();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prix = (float) ($_POST['prix'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if ($nom === '' || $prix <= 0) {
        $message = 'Nom et prix sont obligatoires.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO produits (nom, prix, description, vendeur_id) VALUES (?, ?, ?, ?)');
        $stmt->execute([$nom, $prix, $description, $userId]);
        header('Location: user_dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Kandé Smart Group</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<main style="padding:3rem 5vw;">
    <section class="section">
        <h1>Bonjour <?= htmlspecialchars($_SESSION['user_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Tableau de bord utilisateur / vendeur.</p>
        <p><a href="logout.php">Se déconnecter</a></p>
    </section>

    <section class="section split">
        <div class="split-content">
            <h2>Ajouter un produit agricole</h2>
            <?php if ($message): ?>
                <p style="color:#ff8080;"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form class="form-card" method="post">
                <label>Nom du produit
                    <input type="text" name="nom" required>
                </label>
                <label>Prix (GNF)
                    <input type="number" step="0.01" name="prix" required>
                </label>
                <label>Description
                    <textarea name="description" rows="3"></textarea>
                </label>
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </form>
        </div>
        <div class="split-side">
            <h2>Mes produits</h2>
            <?php if (!$myProducts): ?>
                <p>Aucun produit ajouté pour le moment.</p>
            <?php else: ?>
                <div class="grid-3">
                    <?php foreach ($myProducts as $p): ?>
                        <div class="card">
                            <h3><?= htmlspecialchars($p['nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= htmlspecialchars($p['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong><?= number_format((float) $p['prix'], 2, ',', ' ') ?> GNF</strong></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
</body>
</html>

