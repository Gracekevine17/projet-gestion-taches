<?php
require 'actions.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Tâches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Gestion des tâches</a>
        <div class="navbar-nav ms-auto">
            <span class="navbar-text me-3">
                Connecté : <?= htmlspecialchars($_SESSION['login']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)
            </span>
            <a href="login.php?deconnexion=1" class="btn btn-outline-light">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link <?= (!isset($_GET['tab']) || $_GET['tab'] != 'users') ? 'active' : '' ?>" href="index.php">Tâches</a>
        </li>
        <?php if ($role === 'admin'): ?>
        <li class="nav-item">
            <a class="nav-link <?= (isset($_GET['tab']) && $_GET['tab'] == 'users') ? 'active' : '' ?>" href="index.php?tab=users">Utilisateurs</a>
        </li>
        <?php endif; ?>
    </ul>

    <?php if (!isset($_GET['tab']) || $_GET['tab'] != 'users'): ?>
        

        <?php if ($role === 'admin' && !empty($stats)): ?>
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Total tâches</h6>
                            <p class="fs-4 mb-0"><?= $stats['total_taches'] ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>En cours</h6>
                            <p class="fs-4 mb-0 text-warning"><?= $stats['taches_en_cours'] ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Terminées</h6>
                            <p class="fs-4 mb-0 text-success"><?= $stats['taches_terminees'] ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Utilisateurs</h6>
                            <p class="fs-4 mb-0"><?= $stats['utilisateurs_avec_role'] ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Simples</h6>
                            <p class="fs-4 mb-0"><?= $stats['utilisateurs_simples'] ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Admins</h6>
                            <p class="fs-4 mb-0 text-danger"><?= $stats['admins'] ?></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="row">
        
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <?= $tache_a_modifier ? "Modifier une tâche" : "Ajouter une tâche" ?>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="actions.php">
                            <input type="hidden" name="action"
                                   value="<?= $tache_a_modifier ? 'modifier_tache' : 'ajouter_tache' ?>">
                            <?php if ($tache_a_modifier): ?>
                                <input type="hidden" name="id" value="<?= $tache_a_modifier['id'] ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="form-label">Titre</label>
                                <input type="text" name="titre" class="form-control" required
                                       value="<?= $tache_a_modifier['titre'] ?? '' ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3"><?= $tache_a_modifier['description'] ?? '' ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Statut</label>
                                <select name="statut" class="form-select">
                                    <option value="en cours"   <?= (isset($tache_a_modifier) && $tache_a_modifier['statut'] == 'en cours')   ? 'selected' : '' ?>>En cours</option>
                                    <option value="terminée" <?= (isset($tache_a_modifier) && $tache_a_modifier['statut'] == 'terminée') ? 'selected' : '' ?>>Terminée</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success">
                                <?= $tache_a_modifier ? "Enregistrer les modifications" : "Ajouter la tâche" ?>
                            </button>
                            <?php if ($tache_a_modifier): ?>
                                <a href="index.php" class="btn btn-secondary">Annuler</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

        
            <div class="col-md-6">
                <form method="GET" class="row g-2 mb-3">
                    <div class="col-md-6">
                        <input type="text" name="q" class="form-control"
                               placeholder="Rechercher (titre ou description)"
                               value="<?= htmlspecialchars($mot_cle ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="statut" class="form-select">
                            <option value="">Tous les statuts</option>
                            <option value="en cours"   <?= (isset($filtre_statut) && $filtre_statut == 'en cours')   ? 'selected' : '' ?>>En cours</option>
                            <option value="terminée" <?= (isset($filtre_statut) && $filtre_statut == 'terminée') ? 'selected' : '' ?>>Terminées</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex">
                        <button type="submit" class="btn btn-outline-primary me-2 flex-fill">Filtrer</button>
                        <a href="index.php" class="btn btn-outline-secondary flex-fill">Reset</a>
                    </div>
                </form>

                <h4><?= ($role === 'admin') ? "Toutes les tâches" : "Mes tâches" ?></h4>
                <div class="row">
                    <?php foreach ($taches as $tache): ?>
                        <div class="col-12 mb-3">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($tache['titre']) ?></h5>
                                    <p class="card-text"><?= htmlspecialchars($tache['description']) ?></p>

                                    <p class="mb-1">
                                        Statut :
                                        <span class="badge <?= $tache['statut'] == 'terminée' ? 'bg-success' : 'bg-warning' ?>">
                                            <?= htmlspecialchars($tache['statut']) ?>
                                        </span>
                                    </p>

                                    <?php if ($role === 'admin'): ?>
                                        <small class="d-block text-muted">
                                            Utilisateur : <?= htmlspecialchars($tache['login'] ?? 'N/A') ?>
                                        </small>
                                    <?php endif; ?>
                                    <hr>
                                    <a href="index.php?modifier=<?= $tache['id'] ?>" class="btn btn-sm btn-primary">Modifier</a>
                                    <a href="actions.php?supprimer=<?= $tache['id'] ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Supprimer cette tâche ?')">Supprimer</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($taches)): ?>
                        <p>Aucune tâche à afficher.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    <?php else: ?>
        
        <div class="row">
            <div class="col-md-5">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <?= $utilisateur_a_modifier ? "Modifier un utilisateur" : "Ajouter un utilisateur" ?>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="actions.php">
                            <input type="hidden" name="action"
                                   value="<?= $utilisateur_a_modifier ? 'modifier_user' : 'ajouter_user' ?>">
                            <?php if ($utilisateur_a_modifier): ?>
                                <input type="hidden" name="id" value="<?= $utilisateur_a_modifier['id'] ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="form-label">Login</label>
                                <input type="text" name="login" class="form-control" required
                                       value="<?= $utilisateur_a_modifier['login'] ?? '' ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Mot de passe <?= $utilisateur_a_modifier ? "(laisser vide pour ne pas changer)" : "" ?>
                                </label>
                                <input type="password" name="motdepasse" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Rôle</label>
                                <select name="role" class="form-select">
                                    <option value="">Aucun (pas d'accès)</option>
                                    <option value="user"  <?= (isset($utilisateur_a_modifier) && $utilisateur_a_modifier['role'] == 'user')  ? 'selected' : '' ?>>Utilisateur</option>
                                    <option value="admin" <?= (isset($utilisateur_a_modifier) && $utilisateur_a_modifier['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success">
                                <?= $utilisateur_a_modifier ? "Enregistrer" : "Ajouter" ?>
                            </button>
                            <?php if ($utilisateur_a_modifier): ?>
                                <a href="index.php?tab=users" class="btn btn-secondary">Annuler</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

        
            <div class="col-md-7">
                <h4>Liste des utilisateurs</h4>
                <div class="row">
                    <?php foreach ($utilisateurs as $u): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5>
                                        <?= htmlspecialchars($u['login']) ?>
                                        <span class="badge <?= $u['role'] == 'admin' ? 'bg-danger' : 'bg-secondary' ?>">
                                            <?= $u['role'] ?: 'Aucun rôle' ?>
                                        </span>
                                    </h5>
                                    <small>Créé le : <?= $u['created_at'] ?></small>
                                    <div class="mt-2">
                                        <a href="index.php?tab=users&modifier_user=<?= $u['id'] ?>"
                                           class="btn btn-sm btn-primary">Modifier</a>
                                        <a href="actions.php?supprimer_user=<?= $u['id'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($utilisateurs)): ?>
                        <p>Aucun utilisateur.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
