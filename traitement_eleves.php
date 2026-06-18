<?php 
require 'config/config.php';

$message = null;
$type = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom            = $_POST['nom'] ?? null;
    $prenom         = $_POST['prenom'] ?? null;
    $date_naissance = $_POST['date_naissance'] ?? null;
    $sexe           = $_POST['sexe'] ?? null;
    $telephone      = $_POST['telephone'] ?? null;
    $email          = $_POST['email'] ?? null;
    $adresse        = $_POST['adresse'] ?? null;
    $id_partenaire  = $_POST['id_partenaire'] ?? null;
    $mot_de_passe   = $_POST['mot_de_passe'] ?? null;

    // Hashage du mot de passe
    $hash_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    // Gestion de la photo
    $photo = null;
    if (!empty($_FILES['photo']['name'])) {
        $dir = __DIR__ . "/uploads/eleves/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
        $targetFile = $dir . $fileName;

        $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if (in_array($ext, $allowed)) {
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
                $photo = $fileName;
            }
        }
    }

    try {
        // 🔴 Vérifier si l'email existe déjà dans TOUTES les tables
        $emailExiste = false;
        $tablesEmail = ['admin' => 'email', 'eleves' => 'email', 'formateurs' => 'email', 'partenaires' => 'email_ecole'];
        
        foreach ($tablesEmail as $table => $colonne) {
            $checkEmail = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE $colonne = ?");
            $checkEmail->execute([$email]);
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
        elseif (!empty($telephone)) {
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
                // ✅ Insertion
                $sql = "INSERT INTO eleves 
                        (nom, prenom, date_naissance, sexe, telephone, email, adresse, id_partenaire, mot_de_passe, photo, date_inscription, role) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'eleve')";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $nom, $prenom, $date_naissance, $sexe,
                    $telephone, $email, $adresse,
                    $id_partenaire, $hash_password, $photo
                ]);

                $message = "✅ Inscription réussie ! Bienvenue <b>" . htmlspecialchars($prenom . " " . $nom) . "</b>.";
                $type = "info";
            }
        } else {
            // ✅ Insertion sans téléphone
            $sql = "INSERT INTO eleves 
                    (nom, prenom, date_naissance, sexe, telephone, email, adresse, id_partenaire, mot_de_passe, photo, date_inscription, role) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'eleve')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $nom, $prenom, $date_naissance, $sexe,
                $telephone, $email, $adresse,
                $id_partenaire, $hash_password, $photo
            ]);

            $message = "✅ Inscription réussie ! Bienvenue <b>" . htmlspecialchars($prenom . " " . $nom) . "</b>.";
            $type = "info";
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
  <title>Résultat Inscription Élève</title>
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
          <a href="login.php" class="btn btn-info text-white">Se connecter</a>
        <?php else: ?>
          <a href="inscription_eleve.php" class="btn btn-danger">Réessayer</a>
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