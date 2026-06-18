<?php
// elearning/paiement_cours.php - Page de paiement pour cours payants
session_start();
require_once '../config/config.php';

if(!isset($_SESSION['eleve_id'])){
    header("Location: ../login.php");
    exit;
}

$cours_id = $_GET['cours_id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM cours WHERE id = ? AND statut = 'actif'");
$stmt->execute([$cours_id]);
$cours = $stmt->fetch();

if(!$cours){
    header("Location: index.php");
    exit;
}

// Vérifier si déjà inscrit
$stmt = $pdo->prepare("SELECT COUNT(*) FROM inscriptions_cours WHERE id_eleve = ? AND id_cours = ? AND statut_paiement = 'paye'");
$stmt->execute([$_SESSION['eleve_id'], $cours_id]);
if($stmt->fetchColumn() > 0){
    header("Location: cours.php?id=$cours_id");
    exit;
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $operateur = $_POST['operateur'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    
    // Nettoyer le numéro de téléphone
    $telephone = preg_replace('/[^0-9]/', '', $telephone);
    if(strlen($telephone) == 9 && substr($telephone, 0, 1) != '6') {
        $telephone = '6' . $telephone;
    }
    
    if(empty($operateur) || empty($telephone)){
        $error = "Veuillez sélectionner un opérateur et saisir votre numéro";
    } elseif(strlen($telephone) != 10 && strlen($telephone) != 9) {
        $error = "Numéro de téléphone invalide. Format: 6XX XX XX XX";
    } else {
        // Générer une référence unique
        $reference = 'PAY_' . date('YmdHis') . '_' . $_SESSION['eleve_id'] . '_' . rand(1000, 9999);
        
        // Créer l'inscription avec statut 'en_attente'
        $stmt = $pdo->prepare("
            INSERT INTO inscriptions_cours (id_eleve, id_cours, montant_paye, statut_paiement, reference_paiement) 
            VALUES (?, ?, ?, 'en_attente', ?)
        ");
        $stmt->execute([$_SESSION['eleve_id'], $cours_id, $cours['prix'], $reference]);
        
        $id_inscription = $pdo->lastInsertId();
        
        // Enregistrer la transaction
        $stmt = $pdo->prepare("
            INSERT INTO transactions (id_eleve, id_cours, montant, reference, operateur, telephone, statut, id_inscription) 
            VALUES (?, ?, ?, ?, ?, ?, 'en_attente', ?)
        ");
        $stmt->execute([$_SESSION['eleve_id'], $cours_id, $cours['prix'], $reference, $operateur, $telephone, $id_inscription]);
        
        // En production, intégrez l'API Mobile Money ici
        // Exemple d'appel API Orange Money ou MTN MoMo
        
        $nom_operateur = $operateur == 'orange' ? 'Orange Money' : 'MTN Mobile Money';
        $success = "✅ Demande de paiement envoyée avec succès !\n\n" .
                   "Opérateur: " . $nom_operateur . "\n" .
                   "Numéro: " . $telephone . "\n" .
                   "Référence: " . $reference . "\n\n" .
                   "⏳ En attente de validation par l'administrateur.\n" .
                   "Vous serez notifié dès que votre paiement sera confirmé.";
        
        // Envoyer un email ou SMS de confirmation à l'admin
        // mail($admin_email, "Nouvelle demande de paiement", "Référence: $reference");
    }
}
?>