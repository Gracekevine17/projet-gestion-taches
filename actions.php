<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'] ?? null;

if ($role != 'admin' && $role != 'user') {
    session_destroy();
    header('Location: login.php');
    exit;
}

$mot_cle = isset($_GET['q']) ? trim($_GET['q']) : '';
$filtre_statut = isset($_GET['statut']) ? $_GET['statut'] : '';

$utilisateur_a_modifier = null;
$utilisateurs = [];

if ($role === 'admin') {

    if (isset($_POST['action']) && $_POST['action'] === 'ajouter_user') {
        $login      = trim($_POST['login']);
        $motdepasse = sha1($_POST['motdepasse']);
        $role_user  = $_POST['role'] ?: null;

        $stmt = $pdo->prepare("INSERT INTO utilisateurs (login, motdepasse, role) VALUES (?, ?, ?)");
        $stmt->execute([$login, $motdepasse, $role_user]);
        header('Location: index.php?tab=users');
        exit;
    }

    if (isset($_GET['modifier_user'])) {
        $id_user = (int) $_GET['modifier_user'];
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id_user]);
        $utilisateur_a_modifier = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
    if (isset($_POST['action']) && $_POST['action'] === 'modifier_user') {
        $id_user   = (int) $_POST['id'];
        $login     = trim($_POST['login']);
        $role_user = $_POST['role'] ?: null;

        if (!empty($_POST['motdepasse'])) {
            $motdepasse = sha1($_POST['motdepasse']);
            $stmt = $pdo->prepare("UPDATE utilisateurs SET login = ?, motdepasse = ?, role = ? WHERE id = ?");
            $stmt->execute([$login, $motdepasse, $role_user, $id_user]);
        } else {
            $stmt = $pdo->prepare("UPDATE utilisateurs SET login = ?, role = ? WHERE id = ?");
            $stmt->execute([$login, $role_user, $id_user]);
        }

        header('Location: index.php?tab=users');
        exit;
    }

    
    if (isset($_GET['supprimer_user'])) {
        $id_user = (int) $_GET['supprimer_user'];
        $pdo->prepare("DELETE FROM taches WHERE utilisateur_id = ?")->execute([$id_user]);
        $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?")->execute([$id_user]);
        header('Location: index.php?tab=users');
        exit;
    }

    
    $utilisateurs = $pdo->query("SELECT * FROM utilisateurs ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
}


$tache_a_modifier = null;


if (isset($_POST['action']) && $_POST['action'] === 'ajouter_tache') {
    $titre       = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $statut      = $_POST['statut']; 

    $stmt = $pdo->prepare("INSERT INTO taches (titre, description, statut, utilisateur_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$titre, $description, $statut, $user_id]);

    header('Location: index.php');
    exit;
}


if (isset($_GET['modifier'])) {
    $id = (int) $_GET['modifier'];
    $stmt = $pdo->prepare("SELECT * FROM taches WHERE id = ?");
    $stmt->execute([$id]);
    $tache_a_modifier = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tache_a_modifier || ($role !== 'admin' && $tache_a_modifier['utilisateur_id'] != $user_id)) {
        header('Location: index.php');
        exit;
    }
}


if (isset($_POST['action']) && $_POST['action'] === 'modifier_tache') {
    $id          = (int) $_POST['id'];
    $titre       = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $statut      = $_POST['statut'];

    $stmt = $pdo->prepare("SELECT utilisateur_id FROM taches WHERE id = ?");
    $stmt->execute([$id]);
    $t = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($t && ($role === 'admin' || $t['utilisateur_id'] == $user_id)) {
        $stmt = $pdo->prepare("UPDATE taches SET titre = ?, description = ?, statut = ? WHERE id = ?");
        $stmt->execute([$titre, $description, $statut, $id]);
    }

    header('Location: index.php');
    exit;
}


if (isset($_GET['supprimer'])) {
    $id = (int) $_GET['supprimer'];

    $stmt = $pdo->prepare("SELECT utilisateur_id FROM taches WHERE id = ?");
    $stmt->execute([$id]);
    $t = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($t && ($role === 'admin' || $t['utilisateur_id'] == $user_id)) {
        $stmt = $pdo->prepare("DELETE FROM taches WHERE id = ?");
        $stmt->execute([$id]);
    }

    header('Location: index.php');
    exit;
}


$conditions = [];
$params = [];

if ($role === 'admin') {
    $sql = "SELECT t.*, u.login 
            FROM taches t 
            LEFT JOIN utilisateurs u ON t.utilisateur_id = u.id";
} else {
    $sql = "SELECT t.* FROM taches t";
    $conditions[] = "t.utilisateur_id = ?";
    $params[] = $user_id;
}

if ($mot_cle !== '') {
    $conditions[] = "(t.titre LIKE ? OR t.description LIKE ?)";
    $params[] = "%".$mot_cle."%";
    $params[] = "%".$mot_cle."%";
}

if ($filtre_statut === 'en cours' || $filtre_statut === 'terminée') {
    $conditions[] = "t.statut = ?";
    $params[] = $filtre_statut;
}

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY t.date_creation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$taches = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stats = [];

if ($role === 'admin') {
    $stats['total_taches']           = $pdo->query("SELECT COUNT(*) FROM taches")->fetchColumn();
    $stats['taches_terminees']       = $pdo->query("SELECT COUNT(*) FROM taches WHERE statut = 'terminée'")->fetchColumn();
    $stats['taches_en_cours']        = $pdo->query("SELECT COUNT(*) FROM taches WHERE statut = 'en cours'")->fetchColumn();
    $stats['utilisateurs_avec_role'] = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role IS NOT NULL AND role != ''")->fetchColumn();
    $stats['utilisateurs_simples']   = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'user'")->fetchColumn();
    $stats['admins']                 = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'admin'")->fetchColumn();
}
a
?>
