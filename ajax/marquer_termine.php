<?php
// ajax/marquer_termine.php
session_start();
header('Content-Type: application/json');

require_once '../config/config.php';

if(!isset($_SESSION['eleve_id'])){
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

$id_eleve = $_SESSION['eleve_id'];
$lecon_id = $_POST['lecon_id'] ?? 0;
$cours_id = $_POST['cours_id'] ?? 0;

if(!$lecon_id || !$cours_id){
    echo json_encode(['success' => false, 'message' => 'Paramètres manquants']);
    exit;
}

// Vérifier que l'élève a accès au cours
$stmt = $pdo->prepare("SELECT COUNT(*) FROM inscriptions_cours WHERE id_eleve = ? AND id_cours = ? AND statut_paiement = 'paye'");
$stmt->execute([$id_eleve, $cours_id]);
if($stmt->fetchColumn() == 0){
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
    exit;
}

// Vérifier si déjà marqué comme terminé
$stmt = $pdo->prepare("SELECT COUNT(*) FROM progres_eleves WHERE id_eleve = ? AND id_lecon = ?");
$stmt->execute([$id_eleve, $lecon_id]);
$existe = $stmt->fetchColumn();

if($existe){
    // Mettre à jour
    $stmt = $pdo->prepare("UPDATE progres_eleves SET termine = 1, date_completion = NOW() WHERE id_eleve = ? AND id_lecon = ?");
    $stmt->execute([$id_eleve, $lecon_id]);
} else {
    // Insérer
    $stmt = $pdo->prepare("INSERT INTO progres_eleves (id_eleve, id_lecon, termine, date_completion) VALUES (?, ?, 1, NOW())");
    $stmt->execute([$id_eleve, $lecon_id]);
}

// Compter le nombre total de leçons terminées
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM progres_eleves p 
    JOIN lecons l ON p.id_lecon = l.id 
    WHERE p.id_eleve = ? AND l.id_cours = ? AND p.termine = 1
");
$stmt->execute([$id_eleve, $cours_id]);
$terminees = $stmt->fetchColumn();

// Compter le nombre total de leçons du cours
$stmt = $pdo->prepare("SELECT COUNT(*) FROM lecons WHERE id_cours = ?");
$stmt->execute([$cours_id]);
$total = $stmt->fetchColumn();

$pourcentage = $total > 0 ? round(($terminees / $total) * 100) : 0;
$certificat_genere = false;

// === NOUVEAU : Vérifier si toutes les leçons sont terminées (100%) ===
if($terminees == $total && $total > 0){
    // Vérifier si le certificat existe déjà
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM certificats WHERE id_eleve = ? AND id_cours = ?");
    $stmt->execute([$id_eleve, $cours_id]);
    $certificat_existe = $stmt->fetchColumn();
    
    if(!$certificat_existe){
        // Générer un code de certificat unique
        $code_certificat = 'CERT-' . strtoupper(uniqid()) . '-' . $id_eleve;
        
        // Récupérer la note moyenne (optionnel)
        $stmt = $pdo->prepare("
            SELECT AVG(p.note_quiz) as note_moyenne 
            FROM progres_eleves p 
            WHERE p.id_eleve = ? AND p.id_lecon IN (SELECT id FROM lecons WHERE id_cours = ?)
        ");
        $stmt->execute([$id_eleve, $cours_id]);
        $note_moyenne = $stmt->fetchColumn();
        
        // Si pas de note, mettre une note par défaut
        if(!$note_moyenne) $note_moyenne = 16;
        
        // Insérer le certificat
        $stmt = $pdo->prepare("
            INSERT INTO certificats (id_eleve, id_cours, code_certificat, date_obtention, note_finale) 
            VALUES (?, ?, ?, NOW(), ?)
        ");
        $stmt->execute([$id_eleve, $cours_id, $code_certificat, $note_moyenne]);
        $certificat_genere = true;
    }
}

echo json_encode([
    'success' => true,
    'terminees' => (int)$terminees,
    'total' => (int)$total,
    'pourcentage' => (int)$pourcentage,
    'certificat_genere' => $certificat_genere
]);
?>