<?php
// elearning/inscription_cours.php - Page d'inscription aux cours
session_start();
require_once '../config/config.php';

$cours_id = $_GET['cours_id'] ?? 0;
$error = '';
$success = '';
$cours = null;

// 🔴 Vérifier si l'utilisateur est connecté SINON REDIRIGER VERS LOGIN
if (!isset($_SESSION['eleve_id'])) {
    header("Location: ../login.php?redirect=elearning/inscription_cours.php&cours_id=" . $cours_id);
    exit;
}

// Récupérer le cours
$stmt = $pdo->prepare("
    SELECT c.*, 
    COUNT(DISTINCT i.id_eleve) as nombre_inscrits,
    (SELECT COUNT(*) FROM lecons WHERE id_cours = c.id) as total_lecons
    FROM cours c
    LEFT JOIN inscriptions_cours i ON c.id = i.id_cours AND i.statut_paiement = 'paye'
    WHERE c.id = ? AND c.statut = 'actif'
    GROUP BY c.id
");
$stmt->execute([$cours_id]);
$cours = $stmt->fetch();

if (!$cours) {
    header("Location: index.php");
    exit;
}

$est_gratuit = ($cours['prix'] == 0);
$id_eleve = $_SESSION['eleve_id'];

// Vérifier si déjà inscrit
$stmt = $pdo->prepare("SELECT COUNT(*) FROM inscriptions_cours WHERE id_eleve = ? AND id_cours = ? AND statut_paiement = 'paye'");
$stmt->execute([$id_eleve, $cours_id]);
$deja_inscrit = $stmt->fetchColumn() > 0;

if ($deja_inscrit) {
    header("Location: cours.php?id=$cours_id");
    exit;
}

// Traitement de l'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($est_gratuit) {
        // 📌 INSCRIPTION GRATUITE
        $reference = 'FREE_' . time() . '_' . $id_eleve;
        $stmt = $pdo->prepare("
            INSERT INTO inscriptions_cours (id_eleve, id_cours, montant_paye, statut_paiement, reference_paiement) 
            VALUES (?, ?, 0, 'paye', ?)
        ");
        if ($stmt->execute([$id_eleve, $cours_id, $reference])) {
            $success = "✅ Inscription réussie ! Redirection vers le cours...";
            header("refresh:2;url=cours.php?id=$cours_id");
        } else {
            $error = "❌ Erreur lors de l'inscription";
        }
    } else {
        // 💰 INSCRIPTION PAYANTE - Redirection vers paiement
        header("Location: paiement_cours.php?cours_id=$cours_id");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - <?= htmlspecialchars($cours['titre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/favicon/favicon.ico">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 40px 0; }
        .card { max-width: 600px; margin: 0 auto; border-radius: 20px; overflow: hidden; }
        .card-header { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 30px; text-align: center; }
        .price { font-size: 36px; font-weight: bold; color: #28a745; }
        .btn-subscribe { background: linear-gradient(135deg, #28a745, #20c997); border: none; padding: 15px; border-radius: 50px; width: 100%; font-weight: 600; }
        .btn-subscribe-payant { background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 15px; border-radius: 50px; width: 100%; font-weight: 600; }
        .btn-subscribe:hover, .btn-subscribe-payant:hover { transform: translateY(-2px); }
        .info-badge { display: inline-block; padding: 5px 12px; border-radius: 20px; font-size: 12px; margin: 0 5px; }
        .stats { display: flex; justify-content: space-around; text-align: center; margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 15px; }
        .stats i { font-size: 24px; color: #667eea; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header">
            <i class="fas fa-graduation-cap fa-3x mb-2"></i>
            <h3>Inscription au cours</h3>
            <p class="mb-0 opacity-75">Rejoignez notre formation et obtenez votre certificat</p>
        </div>
        <div class="card-body p-4">
            <!-- Image -->
            <?php if($cours['image'] && file_exists('../uploads/cours/' . $cours['image'])): ?>
                <img src="../uploads/cours/<?= $cours['image'] ?>" class="w-100 rounded-3 mb-3" style="height: 180px; object-fit: cover;" alt="<?= htmlspecialchars($cours['titre']) ?>">
            <?php else: ?>
                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center mb-3" style="height: 180px;">
                    <i class="fas fa-book-open fa-4x text-muted"></i>
                </div>
            <?php endif; ?>
            
            <!-- Titre -->
            <h2 class="text-center mb-3"><?= htmlspecialchars($cours['titre']) ?></h2>
            <p class="text-muted text-center mb-4"><?= nl2br(htmlspecialchars($cours['description'])) ?></p>
            
            <!-- Badges -->
            <div class="text-center mb-4">
                <span class="info-badge bg-<?= $cours['niveau'] == 'debutant' ? 'success' : ($cours['niveau'] == 'intermediaire' ? 'warning' : 'danger') ?> text-white">
                    <i class="fas fa-signal"></i> <?= ucfirst($cours['niveau']) ?>
                </span>
                <span class="info-badge bg-secondary text-white">
                    <i class="fas fa-clock"></i> <?= $cours['duree'] ?> heures
                </span>
                <span class="info-badge bg-warning text-dark">
                    <i class="fas fa-certificate"></i> Certificat inclus
                </span>
            </div>
            
            <!-- Statistiques -->
            <div class="stats">
                <div><i class="fas fa-users"></i><div class="fw-bold"><?= $cours['nombre_inscrits'] ?? 0 ?></div><small>Élèves</small></div>
                <div><i class="fas fa-list"></i><div class="fw-bold"><?= $cours['total_lecons'] ?? 0 ?></div><small>Leçons</small></div>
                <div><i class="fas fa-tag"></i><div class="fw-bold"><?= $est_gratuit ? 'Gratuit' : 'Certifié' ?></div><small>Type</small></div>
            </div>
            
            <!-- Prix -->
            <div class="text-center my-4">
                <?php if($est_gratuit): ?>
                    <span class="price"><i class="fas fa-gift"></i> GRATUIT</span>
                    <p class="text-muted mt-2">Inscription gratuite, certificat inclus !</p>
                <?php else: ?>
                    <span class="price"><?= number_format($cours['prix'], 0, ',', ' ') ?> GNF</span>
                    <p class="text-muted mt-2">Paiement sécurisé via Mobile Money</p>
                <?php endif; ?>
            </div>
            
            <!-- Messages -->
            <?php if($success): ?>
                <div class="alert alert-success text-center"><?= $success ?></div>
            <?php elseif($error): ?>
                <div class="alert alert-danger text-center"><?= $error ?></div>
            <?php endif; ?>
            
            <!-- Formulaire d'inscription -->
            <?php if(!$deja_inscrit && !$success): ?>
                <form method="POST">
                    <button type="submit" class="<?= $est_gratuit ? 'btn-subscribe' : 'btn-subscribe-payant' ?> text-white w-100">
                        <i class="fas fa-<?= $est_gratuit ? 'download' : 'credit-card' ?> me-2"></i>
                        <?= $est_gratuit ? 'Confirmer mon inscription gratuite' : 'Procéder au paiement' ?>
                    </button>
                </form>
            <?php elseif($deja_inscrit): ?>
                <a href="cours.php?id=<?= $cours_id ?>" class="btn btn-success w-100">
                    <i class="fas fa-play me-2"></i>Accéder au cours
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>