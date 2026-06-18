<?php
require 'config/config.php';

if (!isset($_GET['id'])) {
    die("ID manquant.");
}

$id = $_GET['id'];

// Supprimer le partenaire
$stmt = $pdo->prepare("DELETE FROM partenaires WHERE id = ?");
$stmt->execute([$id]);

header("Location: liste_partenaires.php");
exit;
?>
