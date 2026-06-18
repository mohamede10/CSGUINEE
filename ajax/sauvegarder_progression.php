<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['eleve_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$lecon_id = $data['lecon_id'] ?? 0;
$temps = $data['temps'] ?? 0;

$id_eleve = $_SESSION['eleve_id'];

// Sauvegarder la progression (temps visionnage)
$stmt = $pdo->prepare("
    INSERT INTO progres_eleves (id_eleve, id_lecon, temps_visionnage, derniere_position)
    VALUES (?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE 
    temps_visionnage = temps_visionnage + VALUES(temps_visionnage),
    derniere_position = VALUES(derniere_position),
    date_modification = NOW()
");

$success = $stmt->execute([$id_eleve, $lecon_id, $temps, $temps]);

echo json_encode(['success' => $success]);
?>