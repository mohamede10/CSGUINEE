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
    } elseif(strlen($telephone) < 9 || strlen($telephone) > 10) {
        $error = "Numéro de téléphone invalide. Format: 6XX XX XX XX";
    } else {
        try {
            // Générer une référence unique (format: PREFIXE_YYYYMMDD_HHMMSS_IDELEVE_RANDOM)
            $reference = 'PAY_' . date('Ymd_His') . '_' . $_SESSION['eleve_id'] . '_' . rand(1000, 9999);
            
            // Démarrer une transaction SQL pour garantir l'intégrité des données
            $pdo->beginTransaction();
            
            // 1. Créer l'inscription avec statut 'en_attente'
            $stmt = $pdo->prepare("
                INSERT INTO inscriptions_cours (id_eleve, id_cours, montant_paye, statut_paiement, reference_paiement) 
                VALUES (?, ?, ?, 'en_attente', ?)
            ");
            $stmt->execute([$_SESSION['eleve_id'], $cours_id, $cours['prix'], $reference]);
            $id_inscription = $pdo->lastInsertId();
            
            // 2. Enregistrer la transaction avec la même référence
            $stmt = $pdo->prepare("
                INSERT INTO transactions (id_eleve, id_cours, montant, reference, operateur, telephone, statut) 
                VALUES (?, ?, ?, ?, ?, ?, 'en_attente')
            ");
            $stmt->execute([$_SESSION['eleve_id'], $cours_id, $cours['prix'], $reference, $operateur, $telephone]);
            
            // Valider la transaction SQL
            $pdo->commit();
            
            $nom_operateur = $operateur == 'orange' ? 'Orange Money' : 'MTN Mobile Money';
            $success = "✅ Demande de paiement envoyée avec succès !\n\n" .
                       "Opérateur: " . $nom_operateur . "\n" .
                       "Numéro: " . $telephone . "\n" .
                       "Référence: " . $reference . "\n\n" .
                       "⏳ En attente de validation par l'administrateur.\n" .
                       "Vous recevrez une confirmation dès que votre paiement sera validé.";
            
            // Optionnel: Envoyer un email à l'admin pour notifier la nouvelle demande
            // mail($admin_email, "Nouvelle demande de paiement", "Référence: $reference\nÉlève ID: {$_SESSION['eleve_id']}\nCours: {$cours['titre']}\nMontant: {$cours['prix']} GNF");
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Une erreur est survenue lors de l'enregistrement du paiement. Veuillez réessayer.";
            error_log("Erreur paiement: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement - <?= htmlspecialchars($cours['titre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/favicon/favicon.ico">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 40px 0; }
        .card { max-width: 500px; margin: 0 auto; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .card-header { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 30px; text-align: center; }
        .price { font-size: 36px; font-weight: bold; color: #28a745; }
        .btn-pay { background: linear-gradient(135deg, #28a745, #20c997); border: none; padding: 15px; border-radius: 50px; width: 100%; font-weight: 600; transition: transform 0.3s; }
        .btn-pay:hover { transform: translateY(-2px); background: linear-gradient(135deg, #218838, #1aa179); }
        .payment-option { border: 2px solid #e0e0e0; border-radius: 15px; padding: 15px; margin-bottom: 15px; cursor: pointer; transition: 0.3s; }
        .payment-option:hover, .payment-option.active { border-color: #28a745; background: #f0fff4; }
        .btn-annuler { text-decoration: none; color: #666; transition: 0.3s; }
        .btn-annuler:hover { color: #333; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header">
            <i class="fas fa-credit-card fa-3x mb-2"></i>
            <h3>Paiement du cours</h3>
            <p class="mb-0"><?= htmlspecialchars($cours['titre']) ?></p>
        </div>
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <span class="price"><?= number_format($cours['prix'], 0, ',', ' ') ?> GNF</span>
            </div>
            
            <?php if($success): ?>
                <div class="alert alert-success text-center">
                    <i class="fas fa-check-circle fa-2x mb-2 d-block"></i>
                    <?= nl2br($success) ?>
                </div>
                <a href="cours.php?id=<?= $cours_id ?>" class="btn btn-primary w-100 mt-3">Accéder au cours</a>
            <?php elseif($error): ?>
                <div class="alert alert-danger text-center">
                    <i class="fas fa-exclamation-circle fa-2x mb-2 d-block"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>
            
            <?php if(!$success): ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Choisissez votre opérateur</label>
                        <div class="row">
                            <div class="col-6">
                                <div class="payment-option <?= ($_POST['operateur'] ?? '') == 'orange' ? 'active' : '' ?>" onclick="selectOperateur('orange')">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-circle text-<?= ($_POST['operateur'] ?? '') == 'orange' ? 'success' : 'secondary' ?> me-2" style="font-size: 12px;"></i>
                                         <img src="../img/paiement_mobile/orange.png" style="height: 30px;" alt="Orange"> 
                                        <span style="font-weight: 600;">Orange Money</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="payment-option <?= ($_POST['operateur'] ?? '') == 'mtn' ? 'active' : '' ?>" onclick="selectOperateur('mtn')">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-circle text-<?= ($_POST['operateur'] ?? '') == 'mtn' ? 'success' : 'secondary' ?> me-2" style="font-size: 12px;"></i>
                                        <img src="../img/paiement_mobile/mtn.png" style="height: 30px;" alt="MTN"> 
                                        <span style="font-weight: 600;">MTN MoMo</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="operateur" id="operateur" value="<?= htmlspecialchars($_POST['operateur'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Numéro de téléphone</label>
                        <div class="input-group">
                            <span class="input-group-text">+224</span>
                            <input type="tel" name="telephone" class="form-control" placeholder="6XX XX XX XX" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>" required>
                        </div>
                        <small class="text-muted">Entrez le numéro utilisé pour Mobile Money (ex: 622123456)</small>
                    </div>
                    
                    <button type="submit" class="btn-pay text-white">
                        <i class="fas fa-check-circle me-2"></i>Payer maintenant
                    </button>
                </form>
                
                <div class="text-center mt-3">
                    <a href="inscription_cours.php?cours_id=<?= $cours_id ?>" class="btn-annuler">← Annuler</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function selectOperateur(op) {
    document.getElementById('operateur').value = op;
    // Mettre à jour l'apparence
    document.querySelectorAll('.payment-option').forEach(opt => {
        opt.classList.remove('active');
        const icon = opt.querySelector('.fa-circle');
        if(icon) icon.classList.remove('text-success');
        if(icon) icon.classList.add('text-secondary');
    });
    const selected = event.currentTarget;
    selected.classList.add('active');
    const icon = selected.querySelector('.fa-circle');
    if(icon) icon.classList.remove('text-secondary');
    if(icon) icon.classList.add('text-success');
}
</script>
</body>
</html>