<?php 
require 'config/config.php';

$message = null;
$type = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_ecole    = $_POST['nom_ecole'] ?? null;
    $email_ecole  = $_POST['email_ecole'] ?? null;
    $commune      = $_POST['commune'] ?? null;
    $quartier     = $_POST['quartier'] ?? null;
    $effectif     = $_POST['effectif'] ?? null;
    $telephone    = $_POST['telephone'] ?? null;
    $fondateur    = $_POST['fondateur'] ?? null;
    $site_web     = $_POST['site_web'] ?? null;
    $mot_de_passe = $_POST['mot_de_passe'] ?? null;

    // Upload image si fournie
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "uploads/partenaires/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $filename = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = $filename;
        }
    }

    // Hashage du mot de passe
    $hash_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    try {
        // 🔴 Vérifier si l'email existe déjà dans TOUTES les tables
        $emailExiste = false;
        $tablesEmail = ['admin' => 'email', 'eleves' => 'email', 'formateurs' => 'email', 'partenaires' => 'email_ecole'];
        
        foreach ($tablesEmail as $table => $colonne) {
            $checkEmail = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE $colonne = ?");
            $checkEmail->execute([$email_ecole]);
            if ($checkEmail->fetchColumn() > 0) {
                $emailExiste = true;
                break;
            }
        }
        
        if ($emailExiste) {
            $message = "❌ Cet email est déjà utilisé par un autre compte (admin, élève, formateur ou partenaire).";
            $type = "danger";
        } 
        // 🔴 Vérifier si le téléphone existe déjà dans TOUTES les tables
        else {
            $telephoneExiste = false;
            $tablesTel = ['eleves' => 'telephone', 'formateurs' => 'telephone', 'partenaires' => 'telephone'];
            
            foreach ($tablesTel as $table => $colonne) {
                $checkPhone = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE $colonne = ?");
                $checkPhone->execute([$telephone]);
                if ($checkPhone->fetchColumn() > 0) {
                    $telephoneExiste = true;
                    break;
                }
            }
            
            if ($telephoneExiste) {
                $message = "❌ Ce numéro de téléphone est déjà utilisé par un autre compte.";
                $type = "danger";
            } else {
                // Insertion avec compte non validé (valide='en_attente')
                $sql = "INSERT INTO partenaires 
                (nom_ecole, email_ecole, commune, quartier, effectif, telephone, fondateur, mot_de_passe, site_web, image, valide, date_inscription, role) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'en_attente', NOW(), 'partenaire')";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $nom_ecole, $email_ecole, $commune, $quartier,
                    $effectif, $telephone, $fondateur, $hash_password,
                    $site_web, $image
                ]);

                $message = "✅ Inscription réussie ! Merci <b>" . htmlspecialchars($nom_ecole) . "</b>.<br>
                            Votre demande a été enregistrée et est <b>en attente de validation</b> par un administrateur.<br>
                            ⚠️ Vous recevrez un email dès que votre compte sera activé.";
                $type = "info";
            }
        }
    } catch (PDOException $e) {
        $message = "Erreur technique : " . $e->getMessage();
        $type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Résultat Inscription Partenaire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php if ($message): ?>
<div class="modal fade" id="resultModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-<?= $type ?>">
      <div class="modal-header bg-<?= $type ?> text-white">
        <h5 class="modal-title"><?= ($type === 'info') ? "Information" : "Erreur" ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?= $message ?>
      </div>
      <div class="modal-footer">
        <?php if ($type === 'info'): ?>
          <a href="login.php" class="btn btn-info text-white">Retour à la connexion</a>
        <?php else: ?>
          <a href="inscription_parte.php" class="btn btn-danger">Réessayer</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  <?php if ($message): ?>
    var resultModal = new bootstrap.Modal(document.getElementById('resultModal'));
    resultModal.show();
  <?php endif; ?>
</script>
</body>
</html>