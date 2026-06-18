<?php 
session_start();
require 'config/config.php';

// Vérifier si l'utilisateur est bien un partenaire
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'partenaires') {
    header('Location: login.php');
    exit;
}

$id = $_SESSION['user_id'];

// Infos du partenaire
$stmt = $pdo->prepare("SELECT * FROM partenaires WHERE id = ?");
$stmt->execute([$id]);
$partenaire = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$partenaire) {
    echo "Partenaire non trouvé.";
    exit;
}

// ─────────────────────────────
// Routing (page)
$section = $_GET['page'] ?? 'stats';

// ─────────────────────────────
// Statistiques
// ─────────────────────────────

// Effectif déclaré par l'école (colonne "effectif" de la table partenaires)
$total_eleves = (int)$partenaire['effectif'];

// Élèves réellement inscrits
$total_inscrits = (int)$pdo->query("SELECT COUNT(*) FROM eleves WHERE id_partenaire=$id")->fetchColumn();

// Répartition par sexe
$total_filles = (int)$pdo->query("SELECT COUNT(*) FROM eleves WHERE id_partenaire=$id AND sexe='F'")->fetchColumn();
$total_garcons = (int)$pdo->query("SELECT COUNT(*) FROM eleves WHERE id_partenaire=$id AND sexe='M'")->fetchColumn();

// Formateurs
$total_formateurs = (int)$pdo->query("SELECT COUNT(*) FROM formateurs WHERE id_partenaire=$id")->fetchColumn();

// Graphiques
$sexe_stats = [
    ["sexe"=>"Filles","total"=>$total_filles],
    ["sexe"=>"Garçons","total"=>$total_garcons]
];

$classe_stats = $pdo->query("
    SELECT YEAR(date_naissance) as annee, COUNT(*) as total
    FROM eleves 
    WHERE id_partenaire=$id
    GROUP BY YEAR(date_naissance)
    ORDER BY annee ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Derniers élèves inscrits
$last_students = $pdo->query("
    SELECT * FROM eleves 
    WHERE id_partenaire=$id 
    ORDER BY date_inscription DESC 
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Liste des formateurs
$formateurs = $pdo->query("
    SELECT * FROM formateurs 
    WHERE id_partenaire=$id 
    ORDER BY date_inscription DESC
")->fetchAll(PDO::FETCH_ASSOC);

// ─────────────────────────────
// Mise à jour du profil
if (isset($_POST['update_profil'])) {
    $nom_ecole   = trim($_POST['nom_ecole']);
    $email_ecole = trim($_POST['email_ecole']);
    $commune     = trim($_POST['commune']);
    $quartier    = trim($_POST['quartier']);
    $telephone   = trim($_POST['telephone']);
    $fondateur   = trim($_POST['fondateur']);

    // Gestion upload logo

$logoPath = $partenaire['logo']; // garder ancien logo
if (!empty($_FILES['logo']['name'])) {
    $uploadDir = __DIR__ . "/uploads/logos/"; 
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $fileName = "logo_".$id."_".time().".".pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
    $targetPath = $uploadDir.$fileName;

    if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)) {
        $logoPath = $fileName; // ✅ seulement nom du fichier
    }
}

$stmt = $pdo->prepare("UPDATE partenaires 
    SET nom_ecole=?, email_ecole=?, commune=?, quartier=?, telephone=?, fondateur=?, logo=? 
    WHERE id=?");
$stmt->execute([$nom_ecole, $email_ecole, $commune, $quartier, $telephone, $fondateur, $logoPath, $id]);

    $_SESSION['message'] = "Profil mis à jour avec succès ✅";
    header("Location: dashboard_partenaires.php?page=profil");
    exit;
}

// ─────────────────────────────
// Mise à jour du profil
if (isset($_POST['update_profil'])) {
    $nom_ecole   = trim($_POST['nom_ecole']);
    $email_ecole = trim($_POST['email_ecole']);
    $commune     = trim($_POST['commune']);
    $quartier    = trim($_POST['quartier']);
    $telephone   = trim($_POST['telephone']);
    $fondateur   = trim($_POST['fondateur']);

    $stmt = $pdo->prepare("UPDATE partenaires 
        SET nom_ecole=?, email_ecole=?, commune=?, quartier=?, telephone=?, fondateur=? 
        WHERE id=?");
    $stmt->execute([$nom_ecole, $email_ecole, $commune, $quartier, $telephone, $fondateur, $id]);

    $_SESSION['message'] = "Profil mis à jour avec succès ✅";
    header("Location: dashboard_partenaires.php?page=profil");
     exit;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Partenaire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="img/favicon/favicon.ico">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { background:#f8f9fa; font-family: Arial, sans-serif; }
    .sidebar {
      width: 230px; height: 100vh; position: fixed; top: 0; left: 0;
      background: #007acc; color: white; padding-top: 20px;
    }
    .sidebar h4 { text-align:center; margin-bottom:30px; }
    .sidebar a { display:block; padding:12px 20px; color:white; text-decoration:none; transition:0.3s; }
    .sidebar a:hover, .sidebar a.active { background:#005fa3; font-weight: bold; }
    .content { margin-left:230px; padding:20px; }
    .card { border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); margin-bottom: 20px; }
    .chart-container { height: 250px; width: 100%; }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4><i class="bi bi-building"></i> <?= htmlspecialchars($partenaire['nom_ecole']) ?></h4>
  <a href="?page=stats" class="<?= $section==='stats'?'active':'' ?>"><i class="bi bi-graph-up"></i> Statistiques</a>
  <a href="?page=eleves" class="<?= $section==='eleves'?'active':'' ?>"><i class="bi bi-mortarboard"></i> Élèves</a>
  <a href="?page=formateurs" class="<?= $section==='formateurs'?'active':'' ?>"><i class="bi bi-person-badge"></i> Formateurs</a>
  <a href="?page=profil" class="<?= $section==='profil'?'active':'' ?>"><i class="bi bi-person"></i> Profil</a>
  <a href="logout.php" class="bg-danger mt-3"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
</div>

<!-- Contenu principal -->
<div class="content">
  <h2 class="mb-3">Bienvenue, <?= htmlspecialchars($partenaire['nom_ecole']) ?></h2>

  <?php if ($section==='stats'): ?>
  <!-- Statistiques -->
  <section class="my-4">
    <div class="row gy-3">
      <div class="col-md-3">
        <div class="card text-center p-3 bg-primary text-white">
          <h6>Élèves (effectif)</h6>
          <h2><i class="bi bi-people"></i> <?= $total_eleves ?></h2>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3 bg-success text-white">
          <h6>Élèves inscrits</h6>
          <h2><i class="bi bi-mortarboard"></i> <?= $total_inscrits ?></h2>
        </div>
      </div>
      <div class="col-md-2">
        <div class="card text-center p-3 bg-info text-white">
          <h6>Filles</h6>
          <h2><i class="bi bi-gender-female"></i> <?= $total_filles ?></h2>
        </div>
      </div>
      <div class="col-md-2">
        <div class="card text-center p-3 bg-warning text-dark">
          <h6>Garçons</h6>
          <h2><i class="bi bi-gender-male"></i> <?= $total_garcons ?></h2>
        </div>
      </div>
      <div class="col-md-2">
        <div class="card text-center p-3 bg-dark text-white">
          <h6>Formateurs</h6>
          <h2><i class="bi bi-person-badge"></i> <?= $total_formateurs ?></h2>
        </div>
      </div>
    </div>
  </section>

  <!-- Graphiques -->
  <section class="my-4">
    <div class="row gy-3">
      <div class="col-md-6">
        <div class="card p-3">
          <h6 class="text-center">Élèves par sexe</h6>
          <div class="chart-container"><canvas id="chartSexe"></canvas></div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card p-3">
          <h6 class="text-center">Élèves par année de naissance</h6>
          <div class="chart-container"><canvas id="chartClasse"></canvas></div>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>


<?php if ($section==='eleves'): ?>
  <section class="my-4">
    <div class="card p-3">
      <h5>Liste des élèves</h5>
      <table class="table table-bordered">
        <thead class="table-light">
          <tr><th>Nom</th><th>Prénom</th><th>Sexe</th><th>Email</th><th>Téléphone</th></tr>
        </thead>
        <tbody>
        <?php foreach ($last_students as $e): ?>
          <tr>
            <td><?= htmlspecialchars($e['nom']) ?></td>
            <td><?= htmlspecialchars($e['prenom']) ?></td>
            <td><?= htmlspecialchars($e['sexe']) ?></td>
            <td><?= htmlspecialchars($e['email']) ?></td>
            <td><?= htmlspecialchars($e['telephone']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($section==='formateurs'): ?>
  <section class="my-4">
    <div class="card p-3">
      <h5>Liste des formateurs</h5>
      <table class="table table-bordered">
        <thead class="table-light">
          <tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th></tr>
        </thead>
        <tbody>
        <?php foreach ($formateurs as $f): ?>
          <tr>
            <td><?= htmlspecialchars($f['nom']) ?></td>
            <td><?= htmlspecialchars($f['prenom']) ?></td>
            <td><?= htmlspecialchars($f['email']) ?></td>
            <td><?= htmlspecialchars($f['telephone']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($section==='profil'): ?>
<section class="my-4">
  <div class="card p-4">
    <h5 class="mb-3">Profil de l'école</h5>

    <?php if (!empty($_SESSION['message'])): ?>
      <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <!-- Affichage du profil -->
   <ul class="list-group mb-3" id="profil-view">
  <li class="list-group-item text-center">
   <?php if (!empty($partenaire['logo'])): ?>
  <img src="uploads/logos/<?= htmlspecialchars($partenaire['logo']) ?>" 
       alt="Logo école" class="img-thumbnail" style="max-height:120px;">
<?php else: ?>
  <span class="text-muted">Aucun logo</span>
<?php endif; ?>

  </li>
  <li class="list-group-item"><strong>Nom école :</strong> <?= htmlspecialchars($partenaire['nom_ecole']) ?></li>
  <li class="list-group-item"><strong>Email :</strong> <?= htmlspecialchars($partenaire['email_ecole']) ?></li>
  <li class="list-group-item"><strong>Commune :</strong> <?= htmlspecialchars($partenaire['commune']) ?></li>
  <li class="list-group-item"><strong>Quartier :</strong> <?= htmlspecialchars($partenaire['quartier']) ?></li>
  <li class="list-group-item"><strong>Téléphone :</strong> <?= htmlspecialchars($partenaire['telephone']) ?></li>
  <li class="list-group-item"><strong>Fondateur :</strong> <?= htmlspecialchars($partenaire['fondateur']) ?></li>
</ul>


    <!-- Bouton Modifier -->
    <button class="btn btn-primary" id="btn-edit">
      <i class="bi bi-pencil"></i> Modifier le profil
    </button>

    <!-- Formulaire de modification (caché par défaut) -->
    <form method="POST" enctype="multipart/form-data" class="row g-3 mt-3 d-none" id="profil-form">
  <div class="col-md-6">
    <label class="form-label">Nom de l'école</label>
    <input type="text" name="nom_ecole" class="form-control" value="<?= htmlspecialchars($partenaire['nom_ecole']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email_ecole" class="form-control" value="<?= htmlspecialchars($partenaire['email_ecole']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Commune</label>
    <input type="text" name="commune" class="form-control" value="<?= htmlspecialchars($partenaire['commune']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Quartier</label>
    <input type="text" name="quartier" class="form-control" value="<?= htmlspecialchars($partenaire['quartier']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Téléphone</label>
    <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($partenaire['telephone']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Fondateur</label>
    <input type="text" name="fondateur" class="form-control" value="<?= htmlspecialchars($partenaire['fondateur']) ?>" required>
  </div>
  <div class="col-md-12">
    <label class="form-label">Logo de l'école (en image)</label>
    <input type="file" name="logo" class="form-control" accept="image/*">
  </div>
  <div class="col-12">
    <button type="submit" name="update_profil" class="btn btn-success">
      <i class="bi bi-save"></i> Enregistrer
    </button>
    <button type="button" class="btn btn-secondary" id="btn-cancel">Annuler</button>
  </div>
</form>

  </div>
</section>

<script>
// Gestion affichage/masquage
document.getElementById('btn-edit').addEventListener('click', function() {
  document.getElementById('profil-view').classList.add('d-none');
  document.getElementById('btn-edit').classList.add('d-none');
  document.getElementById('profil-form').classList.remove('d-none');
});

document.getElementById('btn-cancel').addEventListener('click', function() {
  document.getElementById('profil-form').classList.add('d-none');
  document.getElementById('profil-view').classList.remove('d-none');
  document.getElementById('btn-edit').classList.remove('d-none');
});
</script>
<?php endif; ?>

<?php if ($section==='stats'): ?>
<script>
// Graphique Sexe
new Chart(document.getElementById('chartSexe'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode(array_column($sexe_stats, 'sexe')) ?>,
    datasets: [{
      data: <?= json_encode(array_column($sexe_stats, 'total')) ?>,
      backgroundColor: ['#36A2EB', '#FF6384']
    }]
  },
  options: { responsive: true, maintainAspectRatio: false }
});

// Graphique Classe
new Chart(document.getElementById('chartClasse'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($classe_stats, 'annee')) ?>,
    datasets: [{
      label: "Élèves par année",
      data: <?= json_encode(array_column($classe_stats, 'total')) ?>,
      backgroundColor: '#007acc'
    }]
  },
  options: { responsive:true, maintainAspectRatio:false }
});
</script>
<?php endif; ?>
</body>
</html>
