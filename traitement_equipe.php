<?php
require 'config/config.php'; // charge $pdo

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom       = htmlspecialchars($_POST['nom']);
    $prenom    = htmlspecialchars($_POST['prenom']);
    $telephone = htmlspecialchars($_POST['telephone']);
    $email     = htmlspecialchars($_POST['email']);
    $fonction  = htmlspecialchars($_POST['fonction']);

    // Gestion de l'upload d'image
    $image = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $dossier = "uploads/";
        if (!is_dir($dossier)) {
            mkdir($dossier, 0777, true);
        }
        $nomImage = time() . "_" . basename($_FILES['image']['name']);
        $cheminImage = $dossier . $nomImage;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $cheminImage)) {
            $image = $cheminImage;
        }
    }

    // Préparer et exécuter la requête avec PDO
    $sql = "INSERT INTO equipe (image, nom, prenom, telephone, email, fonction) 
            VALUES (:image, :nom, :prenom, :telephone, :email, :fonction)";

    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([
        ':image'     => $image,
        ':nom'       => $nom,
        ':prenom'    => $prenom,
        ':telephone' => $telephone,
        ':email'     => $email,
        ':fonction'  => $fonction
    ])) {
        $message = "✅ Membre ajouté avec succès !";
        $success = true;
    } else {
        $message = "❌ Erreur lors de l'enregistrement";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Modal -->
<div class="modal fade show" id="resultModal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true" style="display:block; background:rgba(0,0,0,0.6);">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content <?php echo $success ? 'border-success' : 'border-danger'; ?>">
      <div class="modal-header <?php echo $success ? 'bg-info ' : 'bg-danger'; ?> text-white">
        <h5 class="modal-title" id="resultModalLabel"><?php echo $success ? 'Succès' : 'Erreur'; ?></h5>
      </div>
      <div class="modal-body text-center">
        <p class="fs-5"><?php echo $message; ?></p>
      </div>
      <div class="modal-footer">
        <?php if ($success): ?>
            <a href="team.php" class="btn btn-primary">Voir l'équipe</a>
        <?php endif; ?>
        <a href="javascript:history.back()" class="btn btn-danger">Fermer</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Forcer l’ouverture auto du modal
  var myModal = new bootstrap.Modal(document.getElementById('resultModal'), {
    backdrop: 'static',
    keyboard: false
  });
  myModal.show();
</script>

</body>
</html>
