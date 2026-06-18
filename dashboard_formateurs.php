<?php
session_start();
require 'config/config.php';

// Vérifier si l’utilisateur est bien un formateur
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'formateurs') {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];

// Charger les infos du formateur + partenaire
$stmt = $pdo->prepare("
    SELECT f.*, p.nom_ecole 
    FROM formateurs f
    JOIN partenaires p ON f.id_partenaire = p.id
    WHERE f.id = ?
");
$stmt->execute([$id]);
$formateur = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$formateur) {
    echo "❌ Formateur non trouvé.";
    exit;
}

// Routing
$section = $_GET['page'] ?? 'stats';

// Statistiques
$total_eleves = (int)$pdo->query("SELECT COUNT(*) FROM eleves WHERE id_partenaire={$formateur['id_partenaire']}")->fetchColumn();
$total_filles = (int)$pdo->query("SELECT COUNT(*) FROM eleves WHERE id_partenaire={$formateur['id_partenaire']} AND sexe='F'")->fetchColumn();
$total_garcons = (int)$pdo->query("SELECT COUNT(*) FROM eleves WHERE id_partenaire={$formateur['id_partenaire']} AND sexe='M'")->fetchColumn();

$sexe_stats = [
    ["sexe"=>"Filles","total"=>$total_filles],
    ["sexe"=>"Garçons","total"=>$total_garcons]
];

$classe_stats = $pdo->query("
    SELECT YEAR(date_naissance) as annee, COUNT(*) as total
    FROM eleves 
    WHERE id_partenaire={$formateur['id_partenaire']}
    GROUP BY YEAR(date_naissance)
    ORDER BY annee ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Liste des élèves de l’école du formateur
$eleves = $pdo->query("
    SELECT * FROM eleves 
    WHERE id_partenaire={$formateur['id_partenaire']}
    ORDER BY date_inscription DESC
")->fetchAll(PDO::FETCH_ASSOC);

// ============================================
// AJOUTER UN ÉLÈVE
// ============================================
if (isset($_POST['ajouter_eleve'])) {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $date_naissance = $_POST['date_naissance'];
    $sexe = $_POST['sexe'];
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $adresse = trim($_POST['adresse']);
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    
    if ($nom && $prenom && $date_naissance && $sexe && $mot_de_passe) {
        $stmt = $pdo->prepare("
            INSERT INTO eleves (nom, prenom, date_naissance, sexe, telephone, email, adresse, id_partenaire, mot_de_passe) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$nom, $prenom, $date_naissance, $sexe, $telephone, $email, $adresse, $formateur['id_partenaire'], $mot_de_passe]);
        $_SESSION['message'] = "✅ Élève ajouté avec succès !";
        header("Location: dashboard_formateurs.php?page=eleves");
        exit;
    } else {
        $_SESSION['error'] = "❌ Tous les champs obligatoires doivent être remplis.";
    }
}

// ============================================
// AJOUTER UNE NOTE
// ============================================
if (isset($_POST['ajouter_note'])) {
    $id_eleve = (int)$_POST['id_eleve'];
    $matiere = trim($_POST['matiere']);
    $note = (float)$_POST['note'];
    $date_eval = date("Y-m-d");

    if ($id_eleve && $matiere && $note >= 0 && $note <= 20) {
        $stmt = $pdo->prepare("INSERT INTO notes (id_eleve, id_formateur, matiere, note, date_eval) VALUES (?,?,?,?,?)");
        $stmt->execute([$id_eleve, $formateur['id'], $matiere, $note, $date_eval]);
        $_SESSION['message'] = "✅ Note ajoutée !";
        header("Location: dashboard_formateurs.php?page=eleves");
        exit;
    } else {
        $_SESSION['error'] = "❌ Note invalide (0-20)";
    }
}

// ============================================
// SUPPRIMER UNE NOTE
// ============================================
if (isset($_GET['supprimer_note'])) {
    $id_note = (int)$_GET['supprimer_note'];
    $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ? AND id_formateur = ?");
    $stmt->execute([$id_note, $formateur['id']]);
    $_SESSION['message'] = "✅ Note supprimée !";
    header("Location: dashboard_formateurs.php?page=eleves");
    exit;
}

// ============================================
// MODIFIER UNE NOTE
// ============================================
if (isset($_POST['modifier_note'])) {
    $id_note = (int)$_POST['id_note'];
    $note = (float)$_POST['note'];
    if ($note >= 0 && $note <= 20) {
        $stmt = $pdo->prepare("UPDATE notes SET note = ? WHERE id = ? AND id_formateur = ?");
        $stmt->execute([$note, $id_note, $formateur['id']]);
        $_SESSION['message'] = "✅ Note modifiée !";
    } else {
        $_SESSION['error'] = "❌ Note invalide (0-20)";
    }
    header("Location: dashboard_formateurs.php?page=eleves");
    exit;
}

// Récupérer les notes pour chaque élève
$notes_par_eleve = [];
foreach ($eleves as $e) {
    $stmt = $pdo->prepare("SELECT n.*, f.nom, f.prenom FROM notes n JOIN formateurs f ON n.id_formateur = f.id WHERE n.id_eleve = ? ORDER BY n.date_eval DESC");
    $stmt->execute([$e['id']]);
    $notes_par_eleve[$e['id']] = $stmt->fetchAll();
}

// Mise à jour profil
if (isset($_POST['update_profil'])) {
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);
    $email = trim($_POST['email']);

    $photoPath = $formateur['photo'];
    if (!empty($_FILES['photo']['name'])) {
        $uploadDir = __DIR__ . "/uploads/formateurs/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = "formateur_" . $id . "_" . time() . "." . pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $targetPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
            $photoPath = $fileName;
        }
    }

    $stmt = $pdo->prepare("UPDATE formateurs SET telephone=?, adresse=?, email=?, photo=? WHERE id=?");
    $stmt->execute([$telephone, $adresse, $email, $photoPath, $id]);

    $_SESSION['message'] = "Profil mis à jour ✅";
    header("Location: dashboard_formateurs.php?page=profil");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Formateur - CSGUINEE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/favicon/favicon.ico">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background:#f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: 260px; height: 100vh; position: fixed; top: 0; left: 0;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white; padding-top: 20px;
        }
        .sidebar h4 { text-align:center; margin-bottom:30px; font-size:1rem; }
        .sidebar a { display:block; padding:12px 20px; color:white; text-decoration:none; transition:0.3s; margin:2px 10px; border-radius:8px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); font-weight: bold; }
        .content { margin-left:260px; padding:20px; }
        .card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); margin-bottom: 20px; border: none; }
        .btn-custom { background: linear-gradient(135deg, #22c55e, #16a34a); border: none; color: white; }
        .btn-custom:hover { transform: translateY(-2px); }
        .table-notes { font-size: 0.85rem; }
        .modal-note { background: rgba(0,0,0,0.5); }
        .note-badge { font-size: 0.7rem; padding: 2px 6px; border-radius: 12px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4><i class="bi bi-person-badge"></i> <?= htmlspecialchars($formateur['prenom'] . " " . $formateur['nom']) ?></h4>
    <a href="?page=stats" class="<?= $section === 'stats' ? 'active' : '' ?>"><i class="bi bi-graph-up"></i> Statistiques</a>
    <a href="?page=eleves" class="<?= $section === 'eleves' ? 'active' : '' ?>"><i class="bi bi-people"></i> Élèves & Notes</a>
    <a href="?page=profil" class="<?= $section === 'profil' ? 'active' : '' ?>"><i class="bi bi-person"></i> Profil</a>
    <a href="logout.php" class="bg-danger mt-3"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
</div>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Bienvenue, <?= htmlspecialchars($formateur['prenom']) ?> 👋</h2>
            <p class="text-muted">École : <?= htmlspecialchars($formateur['nom_ecole']) ?></p>
        </div>
        <span class="badge bg-success p-2">Formateur depuis le <?= date('d/m/Y', strtotime($formateur['date_inscription'])) ?></span>
    </div>

    <!-- Messages -->
    <?php if (!empty($_SESSION['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= $_SESSION['message']; unset($_SESSION['message']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?= $_SESSION['error']; unset($_SESSION['error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <!-- PAGE STATISTIQUES -->
    <?php if ($section === 'stats'): ?>
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card stat-card bg-success text-white p-3 text-center">
                    <h6>Total élèves</h6>
                    <h2 class="mb-0"><?= $total_eleves ?></h2>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card bg-info text-white p-3 text-center">
                    <h6>Filles</h6>
                    <h2 class="mb-0"><?= $total_filles ?></h2>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card bg-warning text-dark p-3 text-center">
                    <h6>Garçons</h6>
                    <h2 class="mb-0"><?= $total_garcons ?></h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="card p-3"><h6 class="text-center">Répartition par sexe</h6><canvas id="chartSexe"></canvas></div>
            </div>
            <div class="col-md-6">
                <div class="card p-3"><h6 class="text-center">Élèves par année</h6><canvas id="chartClasse"></canvas></div>
            </div>
        </div>
    <?php endif; ?>

    <!-- PAGE ÉLÈVES ET NOTES -->
    <?php if ($section === 'eleves'): ?>
        <!-- Formulaire Ajout Élève -->
        <div class="card p-3 mb-4">
            <h5 class="mb-3"><i class="bi bi-person-plus"></i> Ajouter un élève</h5>
            <form method="POST" class="row g-3">
                <div class="col-md-3"><input type="text" name="nom" class="form-control" placeholder="Nom" required></div>
                <div class="col-md-3"><input type="text" name="prenom" class="form-control" placeholder="Prénom" required></div>
                <div class="col-md-2"><input type="date" name="date_naissance" class="form-control" required></div>
                <div class="col-md-2">
                    <select name="sexe" class="form-select" required>
                        <option value="">Sexe</option>
                        <option value="M">Masculin</option>
                        <option value="F">Féminin</option>
                    </select>
                </div>
                <div class="col-md-2"><input type="password" name="mot_de_passe" class="form-control" placeholder="Mot de passe" required></div>
                <div class="col-md-3"><input type="tel" name="telephone" class="form-control" placeholder="Téléphone"></div>
                <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email"></div>
                <div class="col-md-6"><input type="text" name="adresse" class="form-control" placeholder="Adresse"></div>
                <div class="col-12"><button type="submit" name="ajouter_eleve" class="btn btn-custom"><i class="bi bi-save"></i> Ajouter l'élève</button></div>
            </form>
        </div>

        <!-- Liste des élèves avec notes -->
        <div class="card p-3">
            <h5 class="mb-3"><i class="bi bi-people"></i> Liste des élèves (<?= count($eleves) ?>)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Élève</th><th>Contact</th><th>Notes</th><th>Ajouter note</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($eleves as $e): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?></strong><br>
                                    <small class="text-muted">ID: <?= $e['id'] ?> | <?= $e['sexe'] == 'M' ? 'Garçon' : 'Fille' ?></small>
                                 </div>
                                <td>
                                    <i class="bi bi-envelope"></i> <?= htmlspecialchars($e['email'] ?: 'Non renseigné') ?><br>
                                    <i class="bi bi-phone"></i> <?= htmlspecialchars($e['telephone'] ?: 'Non renseigné') ?>
                                 </div>
                                <td>
                                    <?php if (empty($notes_par_eleve[$e['id']])): ?>
                                        <span class="text-muted">Aucune note</span>
                                    <?php else: ?>
                                        <?php foreach ($notes_par_eleve[$e['id']] as $note): ?>
                                            <div class="d-flex justify-content-between align-items-center mb-1 p-1 bg-light rounded">
                                                <div>
                                                    <strong><?= htmlspecialchars($note['matiere']) ?></strong>
                                                    <span class="badge bg-<?= $note['note'] >= 10 ? 'success' : 'danger' ?> ms-1"><?= $note['note'] ?>/20</span>
                                                    <small class="text-muted d-block"><?= date('d/m/Y', strtotime($note['date_eval'])) ?></small>
                                                </div>
                                                <div>
                                                    <button class="btn btn-sm btn-warning" onclick="modifierNote(<?= $note['id'] ?>, <?= $note['note'] ?>)"><i class="bi bi-pencil"></i></button>
                                                    <a href="?page=eleves&supprimer_note=<?= $note['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette note ?')"><i class="bi bi-trash"></i></a>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                 </div>
                                <td>
                                    <form method="POST" class="d-flex gap-2">
                                        <input type="hidden" name="id_eleve" value="<?= $e['id'] ?>">
                                        <input type="text" name="matiere" class="form-control form-control-sm" placeholder="Matière" style="width: 120px;" required>
                                        <input type="number" name="note" class="form-control form-control-sm" placeholder="Note" step="0.5" min="0" max="20" style="width: 80px;" required>
                                        <button type="submit" name="ajouter_note" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> Ajouter</button>
                                    </form>
                                 </div>
                              </tr>
                        <?php endforeach; ?>
                        <?php if (empty($eleves)): ?>
                            <tr><td colspan="4" class="text-center">Aucun élève inscrit dans cette école</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- PAGE PROFIL -->
    <?php if ($section === 'profil'): ?>
        <div class="card p-4">
            <h5><i class="bi bi-person"></i> Mon profil</h5>
            <form method="POST" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-6"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($formateur['email']) ?>" class="form-control"></div>
                <div class="col-md-6"><label>Téléphone</label><input type="text" name="telephone" value="<?= htmlspecialchars($formateur['telephone']) ?>" class="form-control"></div>
                <div class="col-md-12"><label>Adresse</label><input type="text" name="adresse" value="<?= htmlspecialchars($formateur['adresse']) ?>" class="form-control"></div>
                <div class="col-md-12">
                    <label>Photo</label><br>
                    <?php if (!empty($formateur['photo'])): ?>
                        <img src="uploads/formateurs/<?= htmlspecialchars($formateur['photo']) ?>" class="rounded-circle mb-2" style="width:80px;height:80px; object-fit:cover;">
                    <?php endif; ?>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
                <div class="col-12"><button type="submit" name="update_profil" class="btn btn-custom"><i class="bi bi-save"></i> Enregistrer</button></div>
            </form>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Modifier Note -->
<div class="modal fade" id="modalModifierNote" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header"><h5 class="modal-title">Modifier la note</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="id_note" id="edit_note_id">
                    <label>Nouvelle note</label>
                    <input type="number" name="note" id="edit_note_value" class="form-control" step="0.5" min="0" max="20" required>
                </div>
                <div class="modal-footer"><button type="submit" name="modifier_note" class="btn btn-primary">Enregistrer</button></div>
            </form>
        </div>
    </div>
</div>

<script>
function modifierNote(id, note) {
    document.getElementById('edit_note_id').value = id;
    document.getElementById('edit_note_value').value = note;
    new bootstrap.Modal(document.getElementById('modalModifierNote')).show();
}
</script>

<?php if ($section === 'stats'): ?>
<script>
new Chart(document.getElementById('chartSexe'), {
    type: 'doughnut',
    data: { labels: <?= json_encode(array_column($sexe_stats, 'sexe')) ?>, datasets: [{ data: <?= json_encode(array_column($sexe_stats, 'total')) ?>, backgroundColor: ['#36A2EB','#FF6384'] }] }
});
new Chart(document.getElementById('chartClasse'), {
    type: 'bar',
    data: { labels: <?= json_encode(array_column($classe_stats, 'annee')) ?>, datasets: [{ label: "Élèves", data: <?= json_encode(array_column($classe_stats, 'total')) ?>, backgroundColor: '#22c55e' }] }
});
</script>
<?php endif; ?>
</body>
</html>