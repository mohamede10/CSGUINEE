<?php
session_start();
require_once '../config/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['eleve_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté']);
    exit();
}

$cours_id = $_POST['cours_id'] ?? 0;
$id_eleve = $_SESSION['eleve_id'];

// Vérifier si déjà inscrit
$stmt = $pdo->prepare("SELECT COUNT(*) FROM inscriptions_cours WHERE id_eleve = ? AND id_cours = ?");
$stmt->execute([$id_eleve, $cours_id]);
if ($stmt->fetchColumn() > 0) {
    echo json_encode(['success' => false, 'message' => 'Vous êtes déjà inscrit à ce cours']);
    exit();
}

// Vérifier que le cours est bien gratuit
$stmt = $pdo->prepare("SELECT prix FROM cours WHERE id = ?");
$stmt->execute([$cours_id]);
$cours = $stmt->fetch();
if (!$cours || $cours['prix'] > 0) {
    echo json_encode(['success' => false, 'message' => 'Ce cours n\'est pas gratuit']);
    exit();
}

// Inscription gratuite
$stmt = $pdo->prepare("
    INSERT INTO inscriptions_cours (id_eleve, id_cours, montant_paye, statut_paiement, reference_paiement) 
    VALUES (?, ?, 0, 'paye', ?)
");
$reference = 'FREE_' . time() . '_' . $id_eleve;
$success = $stmt->execute([$id_eleve, $cours_id, $reference]);

echo json_encode(['success' => $success]);
?>