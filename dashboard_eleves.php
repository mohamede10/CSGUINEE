<?php
session_start();
require 'config/config.php';

// Vérifier si l’utilisateur est bien un élève
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'eleves') {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];

// Charger les infos de l’élève avec son école
$stmt = $pdo->prepare("
    SELECT e.*, p.nom_ecole 
    FROM eleves e
    JOIN partenaires p ON e.id_partenaire = p.id
    WHERE e.id = ?
");
$stmt->execute([$id]);
$eleve = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$eleve) {
    echo "❌ Élève non trouvé.";
    exit;
}

// Routing (page)
$section = $_GET['page'] ?? 'stats';

// Notes de l’élève
$notes = $pdo->prepare("SELECT matiere, note, date_eval FROM notes WHERE id_eleve=? ORDER BY date_eval DESC");
$notes->execute([$id]);
$notes = $notes->fetchAll(PDO::FETCH_ASSOC);

$moyenne = $pdo->prepare("SELECT AVG(note) FROM notes WHERE id_eleve=?");
$moyenne->execute([$id]);
$moyenne = round($moyenne->fetchColumn(), 2);

// Répartition par matière (graphique)
$notes_stats = $pdo->prepare("SELECT matiere, AVG(note) as moyenne FROM notes WHERE id_eleve=? GROUP BY matiere");
$notes_stats->execute([$id]);
$notes_stats = $notes_stats->fetchAll(PDO::FETCH_ASSOC);

// Camarades
$stmt = $pdo->prepare("
    SELECT * FROM eleves 
    WHERE id_partenaire = ? AND id != ?
    ORDER BY date_inscription DESC
");
$stmt->execute([$eleve['id_partenaire'], $id]);
$eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les notes des formateurs (matière, note, date)
$mes_notes = [];
try {
    $stmt = $pdo->prepare("
        SELECT n.matiere, n.note, n.date_eval, f.prenom, f.nom
        FROM notes n
        JOIN formateurs f ON n.id_formateur = f.id
        WHERE n.id_eleve = ?
        ORDER BY n.date_eval DESC
    ");
    $stmt->execute([$id]);
    $mes_notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mes_notes = [];
}

// Fonction pour obtenir la mention
function getMention($note) {
    if ($note >= 18) return ['texte' => 'Excellent', 'icone' => '', 'couleur' => '#ffd700'];
    if ($note >= 16) return ['texte' => 'Très Bien', 'icone' => '', 'couleur' => '#4caf50'];
    if ($note >= 14) return ['texte' => 'Bien', 'icone' => '', 'couleur' => '#2196f3'];
    if ($note >= 12) return ['texte' => 'Assez Bien', 'icone' => '', 'couleur' => '#00bcd4'];
    if ($note >= 10) return ['texte' => 'Passable', 'icone' => '', 'couleur' => '#ff9800'];
    return ['texte' => 'Insuffisant', 'icone' => '', 'couleur' => '#f44336'];
}

// Mise à jour profil
if (isset($_POST['update_profil'])) {
    $telephone   = trim($_POST['telephone']);
    $adresse     = trim($_POST['adresse']);
    $email       = trim($_POST['email']);

    $photoPath = $eleve['photo'];
    if (!empty($_FILES['photo']['name'])) {
        $uploadDir = __DIR__ . "/uploads/eleves/"; 
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = "eleve_".$id."_".time().".".pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $targetPath = $uploadDir.$fileName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
            $photoPath = $fileName;
        }
    }

    $stmt = $pdo->prepare("UPDATE eleves SET telephone=?, adresse=?, email=?, photo=? WHERE id=?");
    $stmt->execute([$telephone, $adresse, $email, $photoPath, $id]);

    $_SESSION['message'] = "Profil mis à jour ✅";
    header("Location: dashboard_eleves.php?page=profil");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Élève - CSGUINEE</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="img/favicon/favicon.ico">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { background:#f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .sidebar {
      width: 260px; height: 100vh; position: fixed; top: 0; left: 0;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white; padding-top: 20px;
    }
    .sidebar h4 { text-align:center; margin-bottom:30px; font-size: 1rem; }
    .sidebar a { display:block; padding:12px 20px; color:white; text-decoration:none; transition:0.3s; margin: 2px 10px; border-radius: 8px; }
    .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); font-weight: bold; }
    .content { margin-left:260px; padding:20px; }
    .card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); margin-bottom: 20px; border: none; }
    .btn-custom { background: linear-gradient(135deg, #667eea, #764ba2); border: none; color: white; }
    .btn-custom:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102,126,234,0.4); }
    .note-badge { font-size: 0.85rem; padding: 5px 10px; border-radius: 20px; }
    .note-excellent { background: #28a745; color: white; }
    .note-bien { background: #17a2b8; color: white; }
    .note-passable { background: #ffc107; color: #333; }
    .note-insuffisant { background: #dc3545; color: white; }
    .mention-badge { display: inline-block; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; margin-left: 8px; }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4><i class="bi bi-person-circle"></i> <?= htmlspecialchars($eleve['prenom']." ".$eleve['nom']) ?></h4>
  <a href="?page=stats" class="<?= $section==='stats'?'active':'' ?>"><i class="bi bi-graph-up"></i> Mes Statistiques</a>
  <a href="?page=camarades" class="<?= $section==='camarades'?'active':'' ?>"><i class="bi bi-people"></i> Camarades</a>
  <a href="?page=eval" class="<?= $section==='eval'?'active':'' ?>"><i class="bi bi-star"></i> Mes Évaluations</a>
  <a href="elearning/mes_cours.php" class=""><i class="bi bi-book"></i> Mes Cours</a>
  <a href="elearning/index.php" class=""><i class="bi bi-mortarboard"></i> Catalogue E-Learning</a>
  <a href="?page=profil" class="<?= $section==='profil'?'active':'' ?>"><i class="bi bi-person"></i> Profil</a>
  <a href="contact.php" class=""><i class="bi bi-phone"></i> Contact</a>
  <a href="logout.php" class="bg-danger mt-3"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
</div>

<!-- Contenu -->
<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="mb-0">Bienvenue, <?= htmlspecialchars($eleve['prenom']) ?> 👋</h2>
      <p class="text-muted mb-0">École : <?= htmlspecialchars($eleve['nom_ecole']) ?></p>
    </div>
    <div>
      <span class="badge bg-primary p-2">Élève depuis le <?= date('d/m/Y', strtotime($eleve['date_inscription'])) ?></span>
    </div>
  </div>

  <?php if ($section==='stats'): ?>
  <!-- Notes & Statistiques -->
  <div class="row mb-4">
    <div class="col-md-4 mb-3">
      <div class="card bg-primary text-white p-3 text-center">
        <h6>Ma moyenne générale</h6>
        <h2 class="mb-0"><?= $moyenne ?: "N/A" ?>/20</h2>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card bg-success text-white p-3 text-center">
        <h6>Notes reçues</h6>
        <h2 class="mb-0"><?= count($notes) ?></h2>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card bg-info text-white p-3 text-center">
        <h6>Matières enseignées</h6>
        <h2 class="mb-0"><?= count($notes_stats) ?></h2>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      <div class="card p-3">
        <h6 class="text-center">Moyennes par matière</h6>
        <canvas id="chartNotes"></canvas>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3">
        <h6 class="text-center">Historique des notes</h6>
        <div class="table-responsive">
          <table class="table table-sm table-bordered">
            <thead class="table-light">
              <tr><th>Matière</th><th>Note</th><th>Date</th></tr>
            </thead>
            <tbody>
              <?php foreach($notes as $n): ?>
              <tr>
                <td><?= htmlspecialchars($n['matiere']) ?></td>
                <td><strong><?= htmlspecialchars($n['note']) ?></strong>/20</span><?php 
                    $mention = getMention($n['note']);
                    echo ' <span class="mention-badge" style="background: ' . $mention['couleur'] . '20; color: ' . $mention['couleur'] . '; border: 1px solid ' . $mention['couleur'] . ';">' . $mention['icone'] . ' ' . $mention['texte'] . '</span>';
                  ?></td>
                <td><?= date('d/m/Y', strtotime($n['date_eval'])) ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if(empty($notes)): ?>
              <tr><td colspan="3" class="text-center">Aucune note disponible</span></td></tr>
              <?php endif; ?>
            </tbody>
           </div>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($section==='camarades'): ?>
  <div class="card p-3">
    <h5><i class="bi bi-people"></i> Camarades de l'école (<?= htmlspecialchars($eleve['nom_ecole']) ?>)</h5>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead class="table-light">
          <tr><th>Nom</th><th>Prénom</th><th>Sexe</th><th>Email</th><th>Téléphone</th><th>Inscrit depuis</th></tr>
        </thead>
        <tbody>
          <?php foreach ($eleves as $e): ?>
          <tr>
            <td><?= htmlspecialchars($e['nom']) ?></td>
            <td><?= htmlspecialchars($e['prenom']) ?></td>
            <td><?= $e['sexe'] == 'M' ? 'Masculin' : 'Féminin' ?></td>
            <td><?= htmlspecialchars($e['email'] ?: 'Non renseigné') ?></td>
            <td><?= htmlspecialchars($e['telephone'] ?: 'Non renseigné') ?></td>
            <td><?= date('d/m/Y', strtotime($e['date_inscription'])) ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($eleves)): ?>
          <tr><td colspan="6" class="text-center">Aucun camarade trouvé</td></tr>
          <?php endif; ?>
        </tbody>
       </div>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($section==='eval'): ?>
  <div class="card p-4">
    <h5><i class="bi bi-star"></i> Mes notes</h5>
    
    <?php if (empty($mes_notes)): ?>
      <div class="alert alert-info text-center">
        <i class="bi bi-info-circle fs-1 d-block mb-3"></i>
        <h5>Aucune note reçue pour le moment</h5>
        <p>Les formateurs ajouteront vos notes ici.</p>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th><i class="bi bi-book"></i> Matière</th>
              <th><i class="bi bi-star-fill"></i> Note</th>
              <th><i class="bi bi-person"></i> Formateur</th>
              <th><i class="bi bi-calendar"></i> Date</th>
              <th><i class="bi bi-mortarboard "></i> Mention</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($mes_notes as $note): 
              $note_value = (float)$note['note'];
              $mention = getMention($note_value);
              
              if($note_value >= 16):
                $note_class = 'note-excellent';
              elseif($note_value >= 14):
                $note_class = 'note-bien';
              elseif($note_value >= 10):
                $note_class = 'note-passable';
              else:
                $note_class = 'note-insuffisant';
              endif;
            ?>
            <tr>
              <td><strong><?= htmlspecialchars($note['matiere']) ?></strong></td>
              <td>
                <span class="badge <?= $note_class ?> note-badge">
                  <?= $note['note'] ?>/20
                </span>
              </td>
              <td><i class="bi bi-person-badge"></i> <?= htmlspecialchars($note['prenom'] . ' ' . $note['nom']) ?></td>
              <td><i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($note['date_eval'])) ?></td>
              <td>
                <span class="mention-badge" style="background: <?= $mention['couleur'] ?>20; color: <?= $mention['couleur'] ?>; border: 1px solid <?= $mention['couleur'] ?>;">
                  <?= $mention['icone'] ?> <?= $mention['texte'] ?>
                </span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
         </div>
      </div>
      
      <!-- Statistique des notes -->
      <?php 
      $notes_array = array_column($mes_notes, 'note');
      $moyenne_notes = round(array_sum($notes_array) / count($notes_array), 1);
      $mention_generale = getMention($moyenne_notes);
      ?>
      <div class="row mt-4">
        <div class="col-md-3">
          <div class="card bg-light text-center p-2">
            <small>Note minimale</small>
            <h4 class="text-danger"><?= min($notes_array) ?>/20</h4>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card bg-light text-center p-2">
            <small>Note maximale</small>
            <h4 class="text-success"><?= max($notes_array) ?>/20</h4>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card bg-light text-center p-2">
            <small>Moyenne générale</small>
            <h4 class="text-primary"><?= $moyenne_notes ?>/20</h4>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card bg-light text-center p-2">
            <small>Mention</small>
            <h4 style="color: <?= $mention_generale['couleur'] ?>"><?= $mention_generale['icone'] ?> <?= $mention_generale['texte'] ?></h4>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <?php if ($section==='profil'): ?>
  <div class="card p-4">
    <h5><i class="bi bi-person"></i> Mon profil</h5>
    <?php if (!empty($_SESSION['message'])): ?>
      <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data" class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nom</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($eleve['nom']) ?>" disabled>
      </div>
      <div class="col-md-6">
        <label class="form-label">Prénom</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($eleve['prenom']) ?>" disabled>
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($eleve['email']) ?>" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Téléphone</label>
        <input type="text" name="telephone" value="<?= htmlspecialchars($eleve['telephone']) ?>" class="form-control">
      </div>
      <div class="col-md-12">
        <label class="form-label">Adresse</label>
        <input type="text" name="adresse" value="<?= htmlspecialchars($eleve['adresse']) ?>" class="form-control">
      </div>
      <div class="col-md-12">
        <label class="form-label">Photo</label><br>
        <?php if (!empty($eleve['photo'])): ?>
          <img src="uploads/eleves/<?= htmlspecialchars($eleve['photo']) ?>" class="rounded-circle mb-2" style="width:80px;height:80px; object-fit: cover;">
        <?php else: ?>
          <img src="uploads/eleves/default-avatar.png" class="rounded-circle mb-2" style="width:80px;height:80px; object-fit: cover;">
        <?php endif; ?>
        <input type="file" name="photo" class="form-control mt-2" accept="image/*">
      </div>
      <div class="col-12">
        <button type="submit" name="update_profil" class="btn btn-custom w-100">
          <i class="bi bi-save"></i> Enregistrer
        </button>
      </div>
    </form>
  </div>
  <?php endif; ?>
</div>

<?php if ($section==='stats' && !empty($notes_stats)): ?>
<script>
new Chart(document.getElementById('chartNotes'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($notes_stats, 'matiere')) ?>,
    datasets: [{
      label: "Moyenne par matière (/20)",
      data: <?= json_encode(array_column($notes_stats, 'moyenne')) ?>,
      backgroundColor: '#667eea',
      borderRadius: 8
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: true,
    scales: {
      y: {
        beginAtZero: true,
        max: 20,
        title: { display: true, text: 'Note /20' }
      }
    }
  }
});
</script>
<?php endif; ?>
</body>
</html>