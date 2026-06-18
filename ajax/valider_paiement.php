<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$inscription_id = $data['id'] ?? 0;

// Mettre à jour le statut de paiement
$stmt = $pdo->prepare("UPDATE inscriptions_cours SET statut_paiement = 'paye' WHERE id = ?");
$success = $stmt->execute([$inscription_id]);

if ($success) {
    // Mettre à jour la transaction correspondante
    $stmt = $pdo->prepare("UPDATE transactions SET statut = 'paye' WHERE id_inscription = ?");
    $stmt->execute([$inscription_id]);
}

echo json_encode(['success' => $success]);
?>