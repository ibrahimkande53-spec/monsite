<?php
require_once __DIR__ . '/../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Un compte existe déjà avec cet email.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, $hash, $role]);
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Kandé Smart Group</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<main style="padding:3rem 5vw;">
    <section class="section" style="max-width:480px;margin:0 auto;">
        <h1>Inscription</h1>
        <?php if ($error): ?>
            <p style="color:#ff8080;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form class="form-card" method="post">
            <label>Nom complet
                <input type="text" name="name" required>
            </label>
            <label>Email
                <input type="email" name="email" required>
            </label>
            <label>Mot de passe
                <input type="password" name="password" required>
            </label>
            <label>Type de compte
                <select name="role">
                    <option value="user">Utilisateur</option>
                    <option value="vendeur">Vendeur</option>
                </select>
            </label>
            <button type="submit" class="btn btn-primary">Créer mon compte</button>
            <p style="margin-top:0.8rem;">Déjà un compte ? <a href="login.php">Se connecter</a></p>
        </form>
    </section>
</main>
</body>
</html>

