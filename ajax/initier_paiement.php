<?php
session_start();
require_once '../config/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['eleve_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté']);
    exit();
}

$cours_id = $_POST['cours_id'] ?? 0;
$montant = $_POST['montant'] ?? 0;
$operateur = $_POST['operateur'] ?? '';
$telephone = $_POST['telephone'] ?? '';
$id_eleve = $_SESSION['eleve_id'];

// Validation des données
if (!$cours_id || !$montant || !$operateur || !$telephone) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis']);
    exit();
}

// Vérifier si déjà inscrit
$stmt = $pdo->prepare("SELECT COUNT(*) FROM inscriptions_cours WHERE id_eleve = ? AND id_cours = ?");
$stmt->execute([$id_eleve, $cours_id]);
if ($stmt->fetchColumn() > 0) {
    echo json_encode(['success' => false, 'message' => 'Vous êtes déjà inscrit à ce cours']);
    exit();
}

// Vérifier que le cours existe et que le prix correspond
$stmt = $pdo->prepare("SELECT prix, titre FROM cours WHERE id = ?");
$stmt->execute([$cours_id]);
$cours = $stmt->fetch();
if (!$cours) {
    echo json_encode(['success' => false, 'message' => 'Cours non trouvé']);
    exit();
}

if ($cours['prix'] != $montant) {
    echo json_encode(['success' => false, 'message' => 'Le montant ne correspond pas au prix du cours']);
    exit();
}

// Générer une référence unique
$reference = 'PAY_' . time() . '_' . $id_eleve . '_' . rand(1000, 9999);

// Insérer l'inscription avec statut 'en_attente'
$stmt = $pdo->prepare("
    INSERT INTO inscriptions_cours (id_eleve, id_cours, montant_paye, statut_paiement, reference_paiement) 
    VALUES (?, ?, ?, 'en_attente', ?)
");
$stmt->execute([$id_eleve, $cours_id, $montant, $reference]);

$inscription_id = $pdo->lastInsertId();

// Insérer la transaction
$stmt = $pdo->prepare("
    INSERT INTO transactions (id_eleve, id_cours, montant, reference, operateur, telephone, statut) 
    VALUES (?, ?, ?, ?, ?, ?, 'en_attente')
");
$stmt->execute([$id_eleve, $cours_id, $montant, $reference, $operateur, $telephone]);

// ============================================
// ICI : Intégration avec l'API Mobile Money
// ============================================
// Selon l'opérateur (Orange Money ou MTN Mobile Money)
// Vous devez appeler l'API de paiement correspondante
// Exemple avec Orange Money (à adapter selon votre intégration)

$paiement_envoye = false;
$message_api = '';

if ($operateur == 'orange') {
    // === Orange Money API ===
    // Documentation: https://developer.orange.com/apis/money
    /*
    $api_url = 'https://api.orange.com/orange-money-webpay/dev/v1/webpayment';
    $headers = [
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json'
    ];
    $data = [
        'merchant_key' => 'VOTRE_CLE_MARCHAND',
        'currency' => 'GNF',
        'order_id' => $reference,
        'amount' => $montant,
        'phone_number' => $telephone,
        'return_url' => 'https://votresite.com/paiement_callback.php',
        'cancel_url' => 'https://votresite.com/paiement_annule.php'
    ];
    // Envoi de la requête...
    */
    $message_api = "Demande de paiement Orange Money envoyée au $telephone";
    $paiement_envoye = true;
    
} elseif ($operateur == 'mtn') {
    // === MTN Mobile Money API ===
    // Documentation: https://www.mtn.ci/mtn-mobile-money/
    /*
    $api_url = 'https://api.mtn.com/v1/payment';
    $headers = [
        'Authorization: Bearer ' . $token,
        'X-Reference-Id: ' . $reference,
        'Content-Type: application/json'
    ];
    $data = [
        'amount' => $montant,
        'currency' => 'GNF',
        'externalId' => $reference,
        'payer' => [
            'partyIdType' => 'MSISDN',
            'partyId' => $telephone
        ],
        'payerMessage' => 'Paiement cours CSGUINEE',
        'payeeNote' => $cours['titre']
    ];
    // Envoi de la requête...
    */
    $message_api = "Demande de paiement MTN Mobile Money envoyée au $telephone";
    $paiement_envoye = true;
}

// En production, vérifiez la réponse de l'API
// Si la demande est acceptée, laissez 'en_attente'
// Sinon, mettez à jour le statut

echo json_encode([
    'success' => true,
    'message' => $message_api,
    'reference' => $reference,
    'inscription_id' => $inscription_id
]);
?>