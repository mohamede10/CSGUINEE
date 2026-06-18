<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['eleve_id'])) {
    echo json_encode(['total_cours' => 0, 'total_completed' => 0, 'avg_progress' => 0, 'total_certificates' => 0]);
    exit();
}

$id_eleve = $_SESSION['eleve_id'];

// Statistiques
$stats = $pdo->prepare("
    SELECT 
        COUNT(DISTINCT i.id_cours) as total_cours,
        SUM(p.termine) as total_completed,
        (SELECT COUNT(*) FROM certificats WHERE id_eleve = ?) as total_certificates,
        (SELECT COUNT(*) FROM lecons l WHERE l.id_cours IN (SELECT id_cours FROM inscriptions_cours WHERE id_eleve = ? AND statut_paiement = 'paye')) as total_lecons
    FROM inscriptions_cours i
    LEFT JOIN progres_eleves p ON p.id_eleve = i.id_eleve AND p.id_lecon IN (SELECT id FROM lecons WHERE id_cours = i.id_cours)
    WHERE i.id_eleve = ? AND i.statut_paiement = 'paye'
");
$stats->execute([$id_eleve, $id_eleve, $id_eleve]);
$data = $stats->fetch();

$avg_progress = $data['total_lecons'] > 0 ? round(($data['total_completed'] / $data['total_lecons']) * 100) : 0;

echo json_encode([
    'total_cours' => (int)$data['total_cours'],
    'total_completed' => (int)$data['total_completed'],
    'avg_progress' => $avg_progress,
    'total_certificates' => (int)$data['total_certificates']
]);
?>