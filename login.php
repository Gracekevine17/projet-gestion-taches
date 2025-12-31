<?php
session_start();
require 'db.php';


if (isset($_GET['deconnexion'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}


if (isset($_POST['connexion'])) {
    $login = trim($_POST['login']);          
    $motdepasse = sha1($_POST['motdepasse']); 

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE login = ? AND motdepasse = ?");
    $stmt->execute([$login, $motdepasse]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    
    if ($user && !empty($user['role'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['login']   = $user['login'];
        header('Location: index.php');
        exit;
    } else {
        $erreur = "Login, mot de passe ou rôle incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Connexion</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($erreur)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Login</label>
                            <input type="text" name="login" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="motdepasse" class="form-control" required>
                        </div>
                        <button type="submit" name="connexion" class="btn btn-primary w-100">
                            Se connecter
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
