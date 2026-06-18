<?php
// inscription_cours_secure.php - Vérifie la connexion avant l'inscription
session_start();

$cours_id = $_GET['cours_id'] ?? 0;

if (!$cours_id) {
    header("Location: elearning/index.php");
    exit;
}

// Si l'utilisateur n'est pas connecté
if (!isset($_SESSION['eleve_id'])) {
    // Rediriger vers login avec l'URL de retour
    header("Location: login.php?redirect=elearning/inscription_cours.php&cours_id=" . $cours_id);
    exit;
}

// Si l'utilisateur est connecté mais n'est pas un élève
// 🔴 CORRECTION : "eleves" au lieu de "eleve"
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] !== 'eleves') {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: dashboard_admin.php");
    } elseif ($_SESSION['user_role'] === 'formateurs') {
        header("Location: dashboard_formateurs.php");
    } elseif ($_SESSION['user_role'] === 'partenaires') {
        header("Location: dashboard_partenaires.php");
    } else {
        header("Location: login.php");
    }
    exit;
}

// Tout est bon, rediriger vers l'inscription
header("Location: elearning/inscription_cours.php?cours_id=" . $cours_id);
exit;
?>