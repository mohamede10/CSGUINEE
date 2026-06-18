<?php
session_start();
require 'config/config.php';

function annee_scolaire_auto() {
    $annee = date('Y');
    return $annee . "-" . ($annee + 1);
}

$annee_scolaire = $edit_student['date_naissance'] ?? annee_scolaire_auto();

// Fonction pour obtenir une image de cours en ligne
function getCourseImageAdmin($cours) {
    // Si une image est définie dans la BD et existe localement
    if (!empty($cours['image']) && file_exists('uploads/cours/' . $cours['image'])) {
        return 'uploads/cours/' . $cours['image'];
    }
    
    // Sinon, utiliser une image par thème basée sur le titre
    $titre = strtolower($cours['titre']);
    
    if (strpos($titre, 'robotique') !== false || strpos($titre, 'robot') !== false) {
        return 'https://img.icons8.com/color/240/robot.png';
    } elseif (strpos($titre, 'arduino') !== false) {
        return 'https://img.icons8.com/color/240/arduino.png';
    } elseif (strpos($titre, 'python') !== false) {
        return 'https://img.icons8.com/color/240/python.png';
    } elseif (strpos($titre, 'scratch') !== false) {
        return 'https://img.icons8.com/color/240/scratch.png';
    } elseif (strpos($titre, 'raspberry') !== false) {
        return 'https://img.icons8.com/color/240/raspberry-pi.png';
    } elseif (strpos($titre, 'intelligence') !== false || strpos($titre, 'ia') !== false) {
        return 'https://img.icons8.com/color/240/artificial-intelligence.png';
    } elseif (strpos($titre, 'web') !== false || strpos($titre, 'html') !== false) {
        return 'https://img.icons8.com/color/240/html-5.png';
    } elseif (strpos($titre, 'unity') !== false || strpos($titre, 'jeu') !== false) {
        return 'https://img.icons8.com/color/240/unity.png';
    }
    
    // Image par défaut avec le titre du cours
    return 'https://placehold.co/400x200/667eea/white?text=' . urlencode(substr($cours['titre'], 0, 20));
}

// Auth
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Admin info
$id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM admin WHERE id = ?");
$stmt->execute([$id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

// Routing
$page = $_GET['page'] ?? 'stats';

// Stats communes
$partenaires_count = (int)$pdo->query("SELECT COUNT(*) FROM partenaires")->fetchColumn();
$eleves_count      = (int)$pdo->query("SELECT COUNT(*) FROM eleves")->fetchColumn();
$formateurs_count  = (int)$pdo->query("SELECT COUNT(*) FROM formateurs")->fetchColumn();

// Stats E-Learning
$cours_count = (int)$pdo->query("SELECT COUNT(*) FROM cours")->fetchColumn();
$inscriptions_count = (int)$pdo->query("SELECT COUNT(*) FROM inscriptions_cours WHERE statut_paiement='paye'")->fetchColumn();
$revenus_totaux = (float)$pdo->query("SELECT SUM(montant_paye) FROM inscriptions_cours WHERE statut_paiement='paye'")->fetchColumn();

// Ajouter après les stats existantes
$cours_gratuits = (int)$pdo->query("SELECT COUNT(*) FROM cours WHERE prix = 0")->fetchColumn();
$cours_payants = (int)$pdo->query("SELECT COUNT(*) FROM cours WHERE prix > 0")->fetchColumn();
$inscriptions_gratuites = (int)$pdo->query("SELECT COUNT(*) FROM inscriptions_cours WHERE montant_paye = 0")->fetchColumn();

if ($page === 'stats') {
    $sexes = $pdo->query("
        SELECT sexe, COUNT(*) AS total
        FROM eleves
        GROUP BY sexe
    ")->fetchAll(PDO::FETCH_ASSOC);

    $eleves_par_ecole = $pdo->query("
        SELECT p.nom_ecole, COUNT(e.id) AS total
        FROM eleves e
        JOIN partenaires p ON e.id_partenaire = p.id
        GROUP BY p.nom_ecole
        ORDER BY p.nom_ecole ASC
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    // Statistiques des cours populaires
    $cours_populaires = $pdo->query("
        SELECT c.titre, COUNT(i.id) as inscriptions
        FROM cours c
        LEFT JOIN inscriptions_cours i ON c.id = i.id_cours AND i.statut_paiement='paye'
        GROUP BY c.id
        ORDER BY inscriptions DESC
        LIMIT 5
    ")->fetchAll(PDO::FETCH_ASSOC);
}

$pending_partners = (int)$pdo->query("SELECT COUNT(*) FROM partenaires WHERE valide='en_attente'")->fetchColumn();

$logs = $pdo->query("
    SELECT l.id, l.date_connexion, l.adresse_ip, l.role,
        CASE l.role
            WHEN 'admin' THEN a.nom
            WHEN 'partenaire' THEN p.nom_ecole
            WHEN 'formateur' THEN CONCAT(f.nom, ' ', f.prenom)
            WHEN 'eleve' THEN CONCAT(e.nom, ' ', e.prenom)
        END AS utilisateur_nom
    FROM logs_connexions l
    LEFT JOIN admin a ON (l.role='admin' AND l.user_id=a.id)
    LEFT JOIN partenaires p ON (l.role='partenaire' AND l.user_id=p.id)
    LEFT JOIN formateurs f ON (l.role='formateur' AND l.user_id=f.id)
    LEFT JOIN eleves e ON (l.role='eleve' AND l.user_id=e.id)
    ORDER BY l.date_connexion DESC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

// Valider/Refuser partenaires
if (isset($_GET['valider'])) {
    $pdo->prepare("UPDATE partenaires SET valide='valide' WHERE id=?")->execute([(int)$_GET['valider']]);
    header("Location: dashboard_admin.php?page=partenaires");
    exit;
}
if (isset($_GET['refuser'])) {
    $pdo->prepare("UPDATE partenaires SET valide='rejete' WHERE id=?")->execute([(int)$_GET['refuser']]);
    header("Location: dashboard_admin.php?page=partenaires");
    exit;
}

function clean($v){ return trim($v ?? ''); }

// PARTENAIRES
if ($page === 'partenaires') {
    if (isset($_POST['save_partner'])) {
        $idp         = clean($_POST['id'] ?? '');
        $nom_ecole   = clean($_POST['nom_ecole']);
        $commune     = clean($_POST['commune']);
        $quartier    = clean($_POST['quartier']);
        $effectif    = (int)($_POST['effectif'] ?? 0);
        $telephone   = clean($_POST['telephone']);
        $fondateur   = clean($_POST['fondateur']);
        $email_ecole = clean($_POST['email_ecole']);
        if ($idp !== '') {
            $sql = "UPDATE partenaires SET nom_ecole=?, commune=?, quartier=?, effectif=?, telephone=?, fondateur=?, email_ecole=? WHERE id=?";
            $pdo->prepare($sql)->execute([$nom_ecole,$commune,$quartier,$effectif,$telephone,$fondateur,$email_ecole,$idp]);
        } else {
            $mdp = password_hash(clean($_POST['mot_de_passe']), PASSWORD_DEFAULT);
            $sql = "INSERT INTO partenaires (nom_ecole, commune, quartier, effectif, telephone, fondateur, email_ecole, mot_de_passe) VALUES (?,?,?,?,?,?,?,?)";
            $pdo->prepare($sql)->execute([$nom_ecole,$commune,$quartier,$effectif,$telephone,$fondateur,$email_ecole,$mdp]);
        }
        header("Location: dashboard_admin.php?page=partenaires");
        exit;
    }
    if (isset($_GET['supprimer'])) {
        $pdo->prepare("DELETE FROM partenaires WHERE id=?")->execute([(int)$_GET['supprimer']]);
        header("Location: dashboard_admin.php?page=partenaires");
        exit;
    }
    $edit_partner = null;
    if (isset($_GET['edit'])) {
        $s = $pdo->prepare("SELECT * FROM partenaires WHERE id=?");
        $s->execute([(int)$_GET['edit']]);
        $edit_partner = $s->fetch(PDO::FETCH_ASSOC);
    }
    $partenaires = $pdo->query("SELECT * FROM partenaires ORDER BY date_inscription DESC")->fetchAll(PDO::FETCH_ASSOC);
}

// ELEVES
if ($page === 'eleves') {
    if (isset($_POST['save_student'])) {
        $ide           = clean($_POST['id'] ?? '');
        $nom           = clean($_POST['nom']);
        $prenom        = clean($_POST['prenom']);
        $date_naiss = annee_scolaire_auto();
        $sexe          = clean($_POST['sexe']);
        $telephone     = clean($_POST['telephone']);
        $email         = clean($_POST['email']);
        $adresse       = clean($_POST['adresse']);
        $id_partenaire = (int)($_POST['id_partenaire'] ?? 0);
        if ($ide !== '') {
            $sql = "UPDATE eleves SET nom=?, prenom=?, date_naissance=?, sexe=?, telephone=?, email=?, adresse=?, id_partenaire=? WHERE id=?";
            $pdo->prepare($sql)->execute([$nom, $prenom, annee_scolaire_auto(), $sexe, $telephone, $email, $adresse, $id_partenaire, $ide]);
        } else {
            $mdp = password_hash(clean($_POST['mot_de_passe']), PASSWORD_DEFAULT);
            $sql = "INSERT INTO eleves (nom, prenom, date_naissance, sexe, telephone, email, adresse, id_partenaire, mot_de_passe) VALUES (?,?,?,?,?,?,?,?,?)";
            $pdo->prepare($sql)->execute([$nom, $prenom, annee_scolaire_auto(), $sexe, $telephone, $email, $adresse, $id_partenaire, $mdp]);
        }
        header("Location: dashboard_admin.php?page=eleves");
        exit;
    }
    if (isset($_GET['supprimer'])) {
        $pdo->prepare("DELETE FROM eleves WHERE id=?")->execute([(int)$_GET['supprimer']]);
        header("Location: dashboard_admin.php?page=eleves");
        exit;
    }
    $edit_student = null;
    if (isset($_GET['edit'])) {
        $s = $pdo->prepare("SELECT * FROM eleves WHERE id=?");
        $s->execute([(int)$_GET['edit']]);
        $edit_student = $s->fetch(PDO::FETCH_ASSOC);
    }
    $eleves = $pdo->query("SELECT e.*, p.nom_ecole FROM eleves e JOIN partenaires p ON e.id_partenaire=p.id ORDER BY e.date_inscription DESC")->fetchAll(PDO::FETCH_ASSOC);
    $ecoles_select = $pdo->query("SELECT id, nom_ecole FROM partenaires ORDER BY nom_ecole ASC")->fetchAll(PDO::FETCH_ASSOC);
}

// FORMATEURS
if ($page === 'formateurs') {
    if (isset($_POST['save_teacher'])) {
        $idf           = clean($_POST['id'] ?? '');
        $nom           = clean($_POST['nom']);
        $prenom        = clean($_POST['prenom']);
        $telephone     = clean($_POST['telephone']);
        $email         = clean($_POST['email']);
        $adresse       = clean($_POST['adresse']);
        $id_partenaire = (int)($_POST['id_partenaire'] ?? 0);
        if ($idf !== '') {
            $sql = "UPDATE formateurs SET nom=?, prenom=?, telephone=?, email=?, adresse=?, id_partenaire=? WHERE id=?";
            $pdo->prepare($sql)->execute([$nom,$prenom,$telephone,$email,$adresse,$id_partenaire,$idf]);
        } else {
            $mdp = password_hash(clean($_POST['mot_de_passe']), PASSWORD_DEFAULT);
            $sql = "INSERT INTO formateurs (nom, prenom, telephone, email, adresse, id_partenaire, mot_de_passe) VALUES (?,?,?,?,?,?,?)";
            $pdo->prepare($sql)->execute([$nom,$prenom,$telephone,$email,$adresse,$id_partenaire,$mdp]);
        }
        header("Location: dashboard_admin.php?page=formateurs");
        exit;
    }
    if (isset($_GET['supprimer'])) {
        $pdo->prepare("DELETE FROM formateurs WHERE id=?")->execute([(int)$_GET['supprimer']]);
        header("Location: dashboard_admin.php?page=formateurs");
        exit;
    }
    $edit_teacher = null;
    if (isset($_GET['edit'])) {
        $s = $pdo->prepare("SELECT * FROM formateurs WHERE id=?");
        $s->execute([(int)$_GET['edit']]);
        $edit_teacher = $s->fetch(PDO::FETCH_ASSOC);
    }
    $formateurs = $pdo->query("SELECT f.*, p.nom_ecole FROM formateurs f JOIN partenaires p ON f.id_partenaire=p.id ORDER BY COALESCE(f.date_inscription, f.date_recrutement) DESC")->fetchAll(PDO::FETCH_ASSOC);
    $ecoles_select = $pdo->query("SELECT id, nom_ecole FROM partenaires ORDER BY nom_ecole ASC")->fetchAll(PDO::FETCH_ASSOC);
}

// GESTION DES COURS (nouvelle section)
if ($page === 'gestion_cours') {
    // Récupérer tous les cours
    $tous_les_cours = $pdo->query("
        SELECT c.*, 
        COUNT(DISTINCT i.id_eleve) as nb_inscriptions,
        COUNT(DISTINCT l.id) as nb_lecons
        FROM cours c
        LEFT JOIN inscriptions_cours i ON c.id = i.id_cours AND i.statut_paiement='paye'
        LEFT JOIN lecons l ON c.id = l.id_cours
        GROUP BY c.id
        ORDER BY c.date_creation DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    // Supprimer un cours
    if (isset($_GET['supprimer_cours'])) {
        $stmt = $pdo->prepare("DELETE FROM cours WHERE id = ?");
        $stmt->execute([(int)$_GET['supprimer_cours']]);
        header("Location: dashboard_admin.php?page=gestion_cours");
        exit;
    }
    
    // Modifier le statut d'un cours
    if (isset($_GET['changer_statut']) && isset($_GET['statut'])) {
        $stmt = $pdo->prepare("UPDATE cours SET statut = ? WHERE id = ?");
        $stmt->execute([$_GET['statut'], (int)$_GET['changer_statut']]);
        header("Location: dashboard_admin.php?page=gestion_cours");
        exit;
    }
}

// AJOUT DE COURS
if ($page === 'cours') {
    $partenaires = $pdo->query("SELECT id, nom_ecole FROM partenaires ORDER BY nom_ecole ASC")->fetchAll(PDO::FETCH_ASSOC);
    $formateurs = $pdo->query("SELECT id, prenom, nom FROM formateurs ORDER BY prenom ASC")->fetchAll(PDO::FETCH_ASSOC);

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    if (isset($_POST['ajouter_cours'])) {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
            die("⚠️ Requête invalide (sécurité CSRF).");
        }

        $titre = trim($_POST['titre']);
        $description = trim($_POST['description']);
        $prix = (float)($_POST['prix'] ?? 0);
        $duree = (int)($_POST['duree'] ?? 0);
        $niveau = $_POST['niveau'] ?? 'debutant';
        $image = '';

        // Upload de l'image
        if (isset($_FILES['image']['name']) && $_FILES['image']['error'] == 0) {
            $uploadDir = __DIR__ . "/uploads/cours/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array($ext, $allowed)) {
                $image = time() . '_' . basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image);
            }
        }

        if (!empty($titre) && !empty($description)) {
            $stmt = $pdo->prepare("
                INSERT INTO cours (titre, description, image, prix, duree, niveau, statut)
                VALUES (?, ?, ?, ?, ?, ?, 'actif')
            ");
            $stmt->execute([$titre, $description, $image, $prix, $duree, $niveau]);
            $_SESSION['success_msg'] = "Cours ajouté avec succès ✅";
            header("Location: dashboard_admin.php?page=gestion_cours");
            exit;
        } else {
            $_SESSION['error_msg'] = "Tous les champs obligatoires doivent être remplis.";
        }
    }

    $success = $_SESSION['success_msg'] ?? '';
    $error = $_SESSION['error_msg'] ?? '';
    unset($_SESSION['success_msg'], $_SESSION['error_msg']);
}

// GESTION DES LECONS
if ($page === 'lecons') {
    $cours_id = (int)($_GET['cours_id'] ?? 0);
    $cours_info = $pdo->prepare("SELECT * FROM cours WHERE id = ?");
    $cours_info->execute([$cours_id]);
    $cours_info = $cours_info->fetch();
    
    if (!$cours_info) {
        header("Location: dashboard_admin.php?page=gestion_cours");
        exit;
    }
    
    // Ajouter une leçon
    if (isset($_POST['add_lecon'])) {
        $titre = trim($_POST['titre']);
        $contenu = trim($_POST['contenu']);
        $video_url = trim($_POST['video_url']);
        $duree = (int)$_POST['duree'];
        $ordre = (int)$_POST['ordre'];
        
        $stmt = $pdo->prepare("INSERT INTO lecons (id_cours, titre, contenu, video_url, duree, ordre) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$cours_id, $titre, $contenu, $video_url, $duree, $ordre]);
        $_SESSION['success_msg'] = "Leçon ajoutée avec succès !";
        header("Location: dashboard_admin.php?page=lecons&cours_id=$cours_id");
        exit;
    }
    
    // Modifier une leçon
    if (isset($_POST['edit_lecon'])) {
        $id = (int)$_POST['id'];
        $titre = trim($_POST['titre']);
        $contenu = trim($_POST['contenu']);
        $video_url = trim($_POST['video_url']);
        $duree = (int)$_POST['duree'];
        $ordre = (int)$_POST['ordre'];
        
        $stmt = $pdo->prepare("UPDATE lecons SET titre=?, contenu=?, video_url=?, duree=?, ordre=? WHERE id=?");
        $stmt->execute([$titre, $contenu, $video_url, $duree, $ordre, $id]);
        $_SESSION['success_msg'] = "Leçon modifiée avec succès !";
        header("Location: dashboard_admin.php?page=lecons&cours_id=$cours_id");
        exit;
    }
    
    // Supprimer une leçon
    if (isset($_GET['delete_lecon'])) {
        $stmt = $pdo->prepare("DELETE FROM lecons WHERE id = ?");
        $stmt->execute([(int)$_GET['delete_lecon']]);
        header("Location: dashboard_admin.php?page=lecons&cours_id=$cours_id");
        exit;
    }
    
    $lecons = $pdo->prepare("SELECT * FROM lecons WHERE id_cours = ? ORDER BY ordre ASC");
    $lecons->execute([$cours_id]);
    
    $edit_lecon = null;
    if (isset($_GET['edit_lecon'])) {
        $stmt = $pdo->prepare("SELECT * FROM lecons WHERE id = ?");
        $stmt->execute([(int)$_GET['edit_lecon']]);
        $edit_lecon = $stmt->fetch();
    }
    
    $success = $_SESSION['success_msg'] ?? '';
    unset($_SESSION['success_msg']);

// ============================================
// GESTION DES INSCRIPTIONS (GRATUITES & PAYANTES)
// ============================================
if ($page === 'inscriptions') {
    // Récupérer toutes les inscriptions
    $inscriptions = $pdo->query("
        SELECT i.*, e.nom, e.prenom, e.email, c.titre as cours_titre, c.prix,
        (SELECT COUNT(*) FROM lecons WHERE id_cours = c.id) as total_lecons,
        (SELECT COUNT(*) FROM progres_eleves WHERE id_eleve = i.id_eleve 
         AND id_lecon IN (SELECT id FROM lecons WHERE id_cours = c.id) AND termine = 1) as lecons_terminees
        FROM inscriptions_cours i
        JOIN eleves e ON i.id_eleve = e.id
        JOIN cours c ON i.id_cours = c.id
        ORDER BY i.date_inscription DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    // Valider un paiement (inscription payante)
    if (isset($_GET['valider_paiement'])) {
        $id_inscription = (int)$_GET['valider_paiement'];
        
        // Mettre à jour le statut
        $stmt = $pdo->prepare("UPDATE inscriptions_cours SET statut_paiement = 'paye' WHERE id = ?");
        $stmt->execute([$id_inscription]);
        
        // Mettre à jour la transaction correspondante
        $stmt = $pdo->prepare("UPDATE transactions SET statut = 'paye' WHERE id_inscription = ?");
        $stmt->execute([$id_inscription]);
        
        $_SESSION['success_msg'] = "Paiement validé avec succès !";
        header("Location: dashboard_admin.php?page=inscriptions");
        exit;
    }
    
    // Annuler/Refuser une inscription
    if (isset($_GET['annuler_inscription'])) {
        $id_inscription = (int)$_GET['annuler_inscription'];
        
        $stmt = $pdo->prepare("DELETE FROM inscriptions_cours WHERE id = ?");
        $stmt->execute([$id_inscription]);
        
        $_SESSION['success_msg'] = "Inscription annulée !";
        header("Location: dashboard_admin.php?page=inscriptions");
        exit;
    }
    
    $success = $_SESSION['success_msg'] ?? '';
    unset($_SESSION['success_msg']);
}

}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - CSGUINEE</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="img/favicon/favicon.ico">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f8f9fa; }
    .sidebar { 
      width: 260px; height: 100vh; position: fixed; top: 0; left: 0;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white; padding-top: 20px;
    }
    .sidebar h4 { text-align:center; margin-bottom:30px; font-weight:600; }
    .sidebar a { display:block; padding:12px 20px; color:white; text-decoration:none; transition:0.3s; border-radius: 8px; margin: 2px 10px; }
    .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); font-weight: bold; }
    .content { margin-left:260px; padding:20px; }
    .card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); margin-bottom: 20px; border: none; }
    .chart-container { height: 250px; width: 100%; }
    .form-title { font-size:1.1rem; font-weight:600; margin-bottom:.75rem; }
    .badge-blink { animation: blink 1s infinite; }
    @keyframes blink { 0% { opacity: 1; } 50% { opacity: 0; } 100% { opacity: 1; } }
    .stat-card { transition: transform 0.3s; }
    .stat-card:hover { transform: translateY(-5px); }
    .btn-custom { background: linear-gradient(135deg, #667eea, #764ba2); border: none; color: white; }
    .btn-custom:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102,126,234,0.4); }
    .course-card { transition: transform 0.3s; }
    .course-card:hover { transform: translateY(-3px); }
    .course-img-admin {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 8px;
    }
    .course-img-placeholder {
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, #667eea, #764ba2);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .course-img-placeholder i {
      font-size: 24px;
      color: white;
    }
    .modal-content {
      border-radius: 15px;
    }
    .btn-delete-modal {
      background: linear-gradient(135deg, #dc3545, #c82333);
      border: none;
    }
    .btn-delete-modal:hover {
      background: linear-gradient(135deg, #c82333, #bd2130);
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h4><i class="bi bi-person-gear"></i> Admin CSGUINEE</h4>
  <a href="dashboard_admin.php?page=stats" class="<?= $page==='stats'?'active':'' ?>"><i class="bi bi-graph-up"></i> Statistiques</a> 
  <a href="dashboard_admin.php?page=eleves" class="<?= $page==='eleves'?'active':'' ?>"><i class="bi bi-mortarboard"></i> Élèves</a>
  <a href="dashboard_admin.php?page=inscriptions" class="<?= $page==='inscriptions'?'active':'' ?>"><i class="bi bi-people"></i> Inscriptions</a>
  <a href="dashboard_admin.php?page=partenaires" class="<?= $page==='partenaires'?'active':'' ?>"><i class="bi bi-building"></i> Partenaires</a> 
  <a href="dashboard_admin.php?page=formateurs" class="<?= $page==='formateurs'?'active':'' ?>"><i class="bi bi-person-badge"></i> Formateurs</a>
  <a href="dashboard_admin.php?page=gestion_cours" class="<?= $page==='gestion_cours'?'active':'' ?>"><i class="bi bi-book"></i> Gestion Cours</a>
  <a href="dashboard_admin.php?page=cours" class="<?= $page==='cours'?'active':'' ?>"><i class="bi bi-journal-plus"></i> Ajouter Cours</a>
  <a href="ajout_blog.php"><i class="bi bi-journal-plus"></i> Ajouter blog</a>
  <a href="dashboard_admin.php?page=logs" class="<?= $page==='logs'?'active':'' ?>"><i class="bi bi-journal-text"></i> Logs connexions</a>
  <a href="logout.php" class="bg-danger mt-3"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
</div>

<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="mb-0">Tableau de bord Administrateur</h2>
      <p class="text-muted mb-0">Bienvenue, <b><?= htmlspecialchars($admin['nom']) ?></b></p>
    </div>
    <div class="position-relative">
        <i class="bi bi-person" style="font-size:1.8rem; cursor:pointer; position:relative;">
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger badge-blink"></span>
        </i>
    </div>
  </div>

  <!-- PAGE STATISTIQUES -->
  <?php if ($page === 'stats'): ?>
    <div class="row mb-4">
      <div class="col-md-3 mb-3"><div class="card stat-card bg-primary text-white p-3"><h6 class="mb-1">Partenaires</h6><h2 class="m-0"><?= $partenaires_count ?></h2></div></div>
      <div class="col-md-3 mb-3"><div class="card stat-card bg-success text-white p-3"><h6 class="mb-1">Élèves</h6><h2 class="m-0"><?= $eleves_count ?></h2></div></div>
      <div class="col-md-3 mb-3"><div class="card stat-card bg-info text-white p-3"><h6 class="mb-1">Formateurs</h6><h2 class="m-0"><?= $formateurs_count ?></h2></div></div>
      <div class="col-md-3 mb-3"><div class="card stat-card bg-warning text-dark p-3"><h6 class="mb-1">Cours</h6><h2 class="m-0"><?= $cours_count ?></h2></div></div>
    </div>
    
    <div class="row">
      <div class="col-md-4 mb-4"><div class="card p-3"><h6 class="text-center">Inscriptions payantes</h6><h2 class="text-center text-primary"><?= $inscriptions_count ?></h2></div></div>
      <div class="col-md-4 mb-4"><div class="card p-3"><h6 class="text-center">Revenus totaux</h6><h2 class="text-center text-success"><?= number_format($revenus_totaux, 0, ',', ' ') ?> GNF</h2></div></div>
      <div class="col-md-4 mb-4"><div class="card p-3"><h6 class="text-center">Taux complétion moyen</h6><h2 class="text-center text-info"><?php $avg_completion = $pdo->query("SELECT AVG(CASE WHEN termine=1 THEN 1 ELSE 0 END)*100 FROM progres_eleves")->fetchColumn(); echo round($avg_completion, 1) . '%'; ?></h2></div></div>
    </div>
    
    <div class="row gy-3">
      <div class="col-md-6"><div class="card p-3"><h6 class="text-center">Élèves par sexe</h6><div class="chart-container"><canvas id="chartSexe"></canvas></div></div></div>
      <div class="col-md-6"><div class="card p-3"><h6 class="text-center">Élèves par école</h6><div class="chart-container"><canvas id="chartEcole"></canvas></div></div></div>
    </div>
    
    <?php if(!empty($cours_populaires)): ?>
    <div class="card p-3 mt-4"><h6 class="mb-3">Top 5 des cours les plus populaires</h6><table class="table table-hover"><thead><tr><th>Cours</th><th>Inscriptions</th></tr></thead><tbody><?php foreach($cours_populaires as $cp): ?><tr><td><?= htmlspecialchars($cp['titre']) ?></td><td><?= $cp['inscriptions'] ?></td></tr><?php endforeach; ?></tbody></table></div>
    <?php endif; ?>
  <?php endif; ?>

  <!-- PAGE LOGS -->
  <?php if ($page === 'logs'): ?>
    <div class="card p-3"><h5>Dernières connexions</h5><table class="table table-striped"><thead class="table-light"><tr><th>Utilisateur</th><th>Rôle</th><th>Date</th><th>IP</th></tr></thead><tbody><?php foreach($logs as $log): ?> hilab<td><?= htmlspecialchars($log['utilisateur_nom'] ?? 'Inconnu') ?></td><td><?= $log['role'] ?></td><td><?= $log['date_connexion'] ?></td><td><?= $log['adresse_ip'] ?></td></tr><?php endforeach; ?></tbody></table></div>
  <?php endif; ?>

  <!-- PAGE GESTION DES COURS -->
  <?php if ($page === 'gestion_cours'): ?>
    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="bi bi-book"></i> Tous les cours</h4>
        <a href="dashboard_admin.php?page=cours" class="btn btn-custom"><i class="bi bi-plus-lg"></i> Nouveau cours</a>
      </div>
      
      <?php if(empty($tous_les_cours)): ?>
        <div class="alert alert-info">Aucun cours disponible. Créez votre premier cours !</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr><th>Image</th><th>Titre</th><th>Niveau</th><th>Prix</th><th>Leçons</th><th>Inscriptions</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php foreach($tous_les_cours as $c): 
                $imageUrl = getCourseImageAdmin($c);
              ?>
              <tr>
                <td>
                    <?php if(strpos($imageUrl, 'http') === 0): ?>
                        <img src="<?= $imageUrl ?>" class="course-img-admin" style="width: 50px; height: 50px; object-fit: contain;">
                    <?php elseif(file_exists($imageUrl)): ?>
                        <img src="<?= $imageUrl ?>" class="course-img-admin">
                    <?php else: ?>
                        <div class="course-img-placeholder">
                            <i class="bi bi-book"></i>
                        </div>
                    <?php endif; ?>
                 </div>
                <td><strong><?= htmlspecialchars($c['titre']) ?></strong></td>
                <td><span class="badge bg-<?= $c['niveau']=='debutant'?'success':($c['niveau']=='intermediaire'?'warning':'danger') ?>"><?= ucfirst($c['niveau']) ?></span></td>
                <td><?= $c['prix'] == 0 ? 'Gratuit' : number_format($c['prix'],0,',',' ') . ' GNF' ?></td>
                <td><?= $c['nb_lecons'] ?></td>
                <td><?= $c['nb_inscriptions'] ?></td>
                <td><span class="badge bg-<?= $c['statut']=='actif'?'success':'secondary' ?>"><?= ucfirst($c['statut']) ?></span></td>
                <td>
                  <div class="btn-group">
                    <a href="dashboard_admin.php?page=lecons&cours_id=<?= $c['id'] ?>" class="btn btn-sm btn-info" title="Gérer les leçons"><i class="bi bi-list-ul"></i></a>
                    <a href="dashboard_admin.php?page=gestion_cours&changer_statut=<?= $c['id'] ?>&statut=<?= $c['statut']=='actif'?'inactif':'actif' ?>" class="btn btn-sm btn-warning" title="<?= $c['statut']=='actif'?'Désactiver':'Activer' ?>"><i class="bi bi-power"></i></a>
                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteCourseModal" data-course-id="<?= $c['id'] ?>" data-course-title="<?= htmlspecialchars($c['titre']) ?>">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                 </div>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <!-- PAGE GESTION DES LECONS -->
  <?php if ($page === 'lecons' && isset($cours_info)): ?>
    <div class="card p-3 mb-4">
      <div class="d-flex justify-content-between align-items-center">
        <div><h4><i class="bi bi-list-ul"></i> Leçons du cours : <?= htmlspecialchars($cours_info['titre']) ?></h4><p class="text-muted mb-0"><?= htmlspecialchars($cours_info['description']) ?></p></div>
        <a href="dashboard_admin.php?page=gestion_cours" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
      </div>
    </div>
    
    <div class="card p-3 mb-4">
      <h5 class="mb-3"><?= $edit_lecon ? 'Modifier la leçon' : 'Ajouter une leçon' ?></h5>
      <form method="POST">
        <input type="hidden" name="id" value="<?= $edit_lecon['id'] ?? '' ?>">
        <div class="row">
          <div class="col-md-8 mb-3"><label class="form-label">Titre</label><input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($edit_lecon['titre'] ?? '') ?>" required></div>
          <div class="col-md-4 mb-3"><label class="form-label">Durée (minutes)</label><input type="number" name="duree" class="form-control" value="<?= $edit_lecon['duree'] ?? 0 ?>" required></div>
        </div>
        <div class="mb-3"><label class="form-label">URL Vidéo (YouTube)</label><input type="url" name="video_url" class="form-control" placeholder="https://youtube.com/watch?v=..." value="<?= htmlspecialchars($edit_lecon['video_url'] ?? '') ?>"><small class="text-muted">Laissez vide si pas de vidéo</small></div>
        <div class="mb-3"><label class="form-label">Contenu texte</label><textarea name="contenu" rows="5" class="form-control" required><?= htmlspecialchars($edit_lecon['contenu'] ?? '') ?></textarea></div>
        <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Ordre</label><input type="number" name="ordre" class="form-control" value="<?= $edit_lecon['ordre'] ?? 0 ?>" required></div></div>
        <button type="submit" name="<?= $edit_lecon ? 'edit_lecon' : 'add_lecon' ?>" class="btn btn-custom"><i class="bi bi-save"></i> <?= $edit_lecon ? 'Modifier' : 'Ajouter' ?></button>
        <?php if($edit_lecon): ?><a href="dashboard_admin.php?page=lecons&cours_id=<?= $cours_id ?>" class="btn btn-secondary">Annuler</a><?php endif; ?>
      </form>
    </div>
    
    <div class="card p-3">
      <h5 class="mb-3">Liste des leçons</h5>
      <div class="table-responsive">
        <table class="table table-hover">
          <thead class="table-light"><tr><th>Ordre</th><th>Titre</th><th>Durée</th><th>Type</th><th>Actions</th></tr></thead>
          <tbody>
            <?php while($lecon = $lecons->fetch()): ?>
            <tr><td class="text-center"><span class="badge bg-secondary"><?= $lecon['ordre'] ?></span></td><td><strong><?= htmlspecialchars($lecon['titre']) ?></strong></td><td><?= $lecon['duree'] ?> min</td>
              <td><?= $lecon['video_url'] ? '<span class="badge bg-info">Vidéo</span>' : '<span class="badge bg-secondary">Texte</span>' ?></td>
              <td>
                <div class="btn-group">
                  <a href="dashboard_admin.php?page=lecons&cours_id=<?= $cours_id ?>&edit_lecon=<?= $lecon['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                  <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteLeconModal" data-lecon-id="<?= $lecon['id'] ?>" data-lecon-title="<?= htmlspecialchars($lecon['titre']) ?>" data-cours-id="<?= $cours_id ?>">
                    <i class="bi bi-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>

  <!-- PAGE GESTION DES INSCRIPTIONS -->
  <?php if ($page === 'inscriptions'): ?>
      <div class="card p-3">
          <div class="d-flex justify-content-between align-items-center mb-3">
              <h4><i class="bi bi-people"></i> Gestion des inscriptions</h4>
              <div>
                  <?php 
                  // Récupérer toutes les inscriptions avec les infos de transaction
                  $inscriptions = $pdo->query("
                      SELECT 
                          i.*, 
                          e.nom, 
                          e.prenom, 
                          e.email,
                          e.telephone as eleve_telephone,
                          c.titre as cours_titre, 
                          c.prix as cours_prix,
                          t.operateur,
                          t.telephone as transaction_telephone,
                          t.reference,
                          t.date_transaction,
                          t.statut as transaction_statut,
                          (SELECT COUNT(*) FROM lecons WHERE id_cours = c.id) as total_lecons,
                          (SELECT COUNT(*) FROM progres_eleves WHERE id_eleve = i.id_eleve 
                          AND id_lecon IN (SELECT id FROM lecons WHERE id_cours = c.id) AND termine = 1) as lecons_terminees
                      FROM inscriptions_cours i
                      JOIN eleves e ON i.id_eleve = e.id
                      JOIN cours c ON i.id_cours = c.id
                      LEFT JOIN transactions t ON i.reference_paiement = t.reference
                      ORDER BY i.date_inscription DESC
                  ")->fetchAll(PDO::FETCH_ASSOC);
                  
                  $inscriptions = $inscriptions ?? [];
                  $payes = count(array_filter($inscriptions, fn($i) => isset($i['statut_paiement']) && $i['statut_paiement'] == 'paye'));
                  $en_attente = count(array_filter($inscriptions, fn($i) => isset($i['statut_paiement']) && $i['statut_paiement'] == 'en_attente'));
                  $gratuits = count(array_filter($inscriptions, fn($i) => isset($i['montant_paye']) && $i['montant_paye'] == 0));
                  ?>
                  <span class="badge bg-success p-2">Payés: <?= $payes ?></span>
                  <span class="badge bg-warning p-2 ms-2">En attente: <?= $en_attente ?></span>
                  <span class="badge bg-info p-2 ms-2">Gratuits: <?= $gratuits ?></span>
              </div>
          </div>
          
          <?php if (!empty($success)): ?>
              <div class="alert alert-success"><?= $success ?></div>
          <?php endif; ?>
          
          <?php if (empty($inscriptions)): ?>
              <div class="alert alert-info">Aucune inscription pour le moment.</div>
          <?php else: ?>
          <div class="table-responsive">
              <table class="table table-hover align-middle">
                  <thead class="table-light">
                      <tr>
                          <th>Élève</th>
                          <th>Cours</th>
                          <th>Date inscription</th>
                          <th>Montant</th>
                          <th>Moyen paiement</th>
                          <th>N° transaction</th>
                          <th>Référence</th>
                          <th>Statut</th>
                          <th>Progression</th>
                          <th>Actions</th>
                      </tr>
                  </thead>
                  <tbody>
                      <?php foreach($inscriptions as $i): 
                          $progres = $i['total_lecons'] > 0 ? round(($i['lecons_terminees'] / $i['total_lecons']) * 100) : 0;
                          $est_gratuit = ($i['montant_paye'] == 0);
                          $est_paye = ($i['statut_paiement'] == 'paye');
                          $operateur = $i['operateur'] ?? '';
                          $numero_transaction = $i['transaction_telephone'] ?? '';
                          $reference = $i['reference'] ?? $i['reference_paiement'] ?? '';
                      ?>
                      <tr>
                          <td>
                              <strong><?= htmlspecialchars($i['prenom'] . ' ' . $i['nom']) ?></strong><br>
                              <small class="text-muted"><?= htmlspecialchars($i['email'] ?? 'Non renseigné') ?></small><br>
                              <small class="text-muted"><?= htmlspecialchars($i['eleve_telephone'] ?? 'Non renseigné') ?></small>
                          </div>
                          <td><strong><?= htmlspecialchars($i['cours_titre']) ?></strong></td>
                          <td><?= date('d/m/Y H:i', strtotime($i['date_inscription'])) ?></td>
                          <td>
                              <?php if($est_gratuit): ?>
                                  <span class="badge bg-info"><i class="bi bi-gift"></i> GRATUIT</span>
                              <?php else: ?>
                                  <strong class="text-primary"><?= number_format($i['montant_paye'], 0, ',', ' ') ?> GNF</strong>
                              <?php endif; ?>
                          </div>
                          <td>
                              <?php if(!$est_gratuit && $operateur): ?>
                                  <?php if($operateur == 'orange'): ?>
                                      <span class="badge" style=" background: #e36e00; color: #ffffff !important;">
                                          <i class="bi bi-phone"></i> Orange Money
                                      </span>
                                  <?php elseif($operateur == 'mtn'): ?>
                                      <span class="badge text-dark" style="background: #ffcc00; color: #000 !important;">
                                          <i class="bi bi-phone"></i> MTN MoMo
                                      </span>
                                  <?php else: ?>
                                      <span class="badge bg-secondary"><?= htmlspecialchars($operateur) ?></span>
                                  <?php endif; ?>
                              <?php elseif(!$est_gratuit): ?>
                                  <span class="badge bg-secondary">Non spécifié</span>
                              <?php else: ?>
                                  <span class="badge bg-success">Gratuit</span>
                              <?php endif; ?>
                          </div>
                          <td>
                              <?php if(!$est_gratuit && $numero_transaction): ?>
                                  <code><?= htmlspecialchars($numero_transaction) ?></code>
                              <?php else: ?>
                                  <span class="text-muted">—</span>
                              <?php endif; ?>
                          </div>
                          <td>
                              <?php if($reference): ?>
                                  <small class="text-muted"><code><?= htmlspecialchars($reference) ?></code></small>
                              <?php else: ?>
                                  <span class="text-muted">—</span>
                              <?php endif; ?>
                          </div>
                          <td>
                              <?php if($est_gratuit): ?>
                                  <span class="badge bg-success"><i class="bi bi-check-circle"></i> Inscrit (gratuit)</span>
                              <?php elseif($est_paye): ?>
                                  <span class="badge bg-success"><i class="bi bi-check-circle"></i> Payé</span>
                              <?php else: ?>
                                  <span class="badge bg-warning text-dark"><i class="bi bi-clock-history"></i> En attente</span>
                              <?php endif; ?>
                          </div>
                          <td>
                              <div class="progress" style="height:6px">
                                  <div class="progress-bar bg-<?= $progres == 100 ? 'success' : 'primary' ?>" style="width:<?= $progres ?>%"></div>
                              </div>
                              <small><?= $progres ?>%</small>
                          </div>
                          <td>
                              <div class="btn-group" role="group">
                                  <?php if(!$est_gratuit && !$est_paye): ?>
                                      <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#validatePaymentModal" data-inscription-id="<?= $i['id'] ?>" data-eleve-name="<?= htmlspecialchars($i['prenom'] . ' ' . $i['nom']) ?>" data-cours-title="<?= htmlspecialchars($i['cours_titre']) ?>" data-montant="<?= number_format($i['montant_paye'], 0, ',', ' ') ?>">
                                          <i class="bi bi-check-lg"></i> Valider
                                      </button>
                                  <?php endif; ?>
                                  <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#cancelInscriptionModal" data-inscription-id="<?= $i['id'] ?>" data-eleve-name="<?= htmlspecialchars($i['prenom'] . ' ' . $i['nom']) ?>" data-cours-title="<?= htmlspecialchars($i['cours_titre']) ?>">
                                      <i class="bi bi-x-lg"></i> Annuler
                                  </button>
                              </div>
                          </div>
                      </tr>
                      <?php endforeach; ?>
                  </tbody>
              </table>
          </div>
          <?php endif; ?>
      </div>
  <?php endif; ?>

  <!-- PAGE AJOUT COURS -->
  <?php if ($page === 'cours'): ?>
    <div class="card p-4"><h4><i class="bi bi-journal-plus"></i> Ajouter un nouveau cours</h4><?php if (!empty($success)): ?><div class="alert alert-success mt-3"><?= $success ?></div><?php elseif (!empty($error)): ?><div class="alert alert-danger mt-3"><?= $error ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data" class="mt-3"><div class="mb-3"><label class="form-label">Titre du cours <span class="text-danger">*</span></label><input type="text" name="titre" class="form-control" required></div><div class="mb-3"><label class="form-label">Description <span class="text-danger">*</span></label><textarea name="description" rows="4" class="form-control" required></textarea></div><div class="row"><div class="col-md-4 mb-3"><label class="form-label">Prix (GNF)</label><input type="number" name="prix" class="form-control" value="0"><small class="text-muted">0 = cours gratuit</small></div><div class="col-md-4 mb-3"><label class="form-label">Durée (heures)</label><input type="number" name="duree" class="form-control" required></div><div class="col-md-4 mb-3"><label class="form-label">Niveau</label><select name="niveau" class="form-select"><option value="debutant">Débutant</option><option value="intermediaire">Intermédiaire</option><option value="avance">Avancé</option></select></div></div><div class="mb-3"><label class="form-label">Image du cours</label><input type="file" name="image" class="form-control" accept="image/*"></div><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"><button type="submit" name="ajouter_cours" class="btn btn-custom w-100"><i class="bi bi-upload"></i> Ajouter le cours</button></form></div>
  <?php endif; ?>

  <!-- PAGE PARTENAIRES -->
  <?php if ($page === 'partenaires'): ?>
    <section class="my-4"><h4><i class="bi bi-building"></i> Gestion des Partenaires <a href="liste_partenaires.php">Afficher la liste</a></h4><div class="card p-3 mb-3"><div class="form-title"><?= $edit_partner ? "Modifier un partenaire" : "Ajouter un partenaire" ?></div><form method="POST" class="row g-3"><input type="hidden" name="id" value="<?= htmlspecialchars($edit_partner['id'] ?? '') ?>"><div class="col-md-6"><input type="text" name="nom_ecole" class="form-control" placeholder="Nom école" value="<?= htmlspecialchars($edit_partner['nom_ecole'] ?? '') ?>" required></div><div class="col-md-6"><input type="text" name="commune" class="form-control" placeholder="Commune" value="<?= htmlspecialchars($edit_partner['commune'] ?? '') ?>" required></div><div class="col-md-6"><input type="text" name="quartier" class="form-control" placeholder="Quartier" value="<?= htmlspecialchars($edit_partner['quartier'] ?? '') ?>" required></div><div class="col-md-6"><input type="number" name="effectif" class="form-control" placeholder="Effectif" value="<?= htmlspecialchars($edit_partner['effectif'] ?? '') ?>" required></div><div class="col-md-6"><input type="text" name="telephone" class="form-control" placeholder="Téléphone" value="<?= htmlspecialchars($edit_partner['telephone'] ?? '') ?>" required></div><div class="col-md-6"><input type="text" name="fondateur" class="form-control" placeholder="Fondateur" value="<?= htmlspecialchars($edit_partner['fondateur'] ?? '') ?>" required></div><div class="col-md-6"><input type="email" name="email_ecole" class="form-control" placeholder="Email" value="<?= htmlspecialchars($edit_partner['email_ecole'] ?? '') ?>" required></div><?php if (!$edit_partner): ?><div class="col-md-6"><input type="password" name="mot_de_passe" class="form-control" placeholder="Mot de passe" required></div><?php endif; ?><div class="col-12"><button type="submit" name="save_partner" class="btn btn-success"><i class="bi bi-save"></i> <?= $edit_partner ? "Modifier" : "Ajouter" ?></button><?php if ($edit_partner): ?><a href="dashboard_admin.php?page=partenaires" class="btn btn-secondary">Annuler</a><?php endif; ?></div></form></div><div class="card p-3"><h6 class="mb-2">Liste des partenaires</h6><div class="table-responsive"><table class="table table-bordered align-middle"><thead class="table-light"><tr><th>Nom école</th><th>Email</th><th>Téléphone</th><th>Commune</th><th>Effectif</th><th>Statut</th><th>Actions</th></tr></thead><tbody><?php foreach ($partenaires as $p): ?><tr><td><?= htmlspecialchars($p['nom_ecole']) ?></td>
                    <td><?= htmlspecialchars($p['email_ecole']) ?></td>
                    <td><?= htmlspecialchars($p['telephone']) ?></td>
                    <td><?= htmlspecialchars($p['commune']) ?></td>
                    <td><?= (int)$p['effectif'] ?></td>
                    <td><?php if ($p['valide'] === 'valide'): ?><span class="badge bg-success">Validé</span><?php elseif ($p['valide'] === 'rejete'): ?><span class="badge bg-danger">Rejeté</span><?php else: ?><span class="badge bg-warning text-dark">En attente</span><?php endif; ?></td>
                    <td>
                      <?php if ($p['valide'] === 'en_attente'): ?>
                        <a href="dashboard_admin.php?page=partenaires&valider=<?= (int)$p['id'] ?>" class="btn btn-success btn-sm"><i class="bi bi-check2-circle"></i></a>
                        <a href="dashboard_admin.php?page=partenaires&refuser=<?= (int)$p['id'] ?>" class="btn btn-danger btn-sm"><i class="bi bi-x-circle"></i></a>
                      <?php endif; ?>
                      <a href="dashboard_admin.php?page=partenaires&edit=<?= (int)$p['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                      <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#deletePartnerModal" data-partner-id="<?= (int)$p['id'] ?>" data-partner-name="<?= htmlspecialchars($p['nom_ecole']) ?>">
                        <i class="bi bi-trash"></i>
                      </button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
  <?php endif; ?>

  <!-- PAGE ELEVES -->
  <?php if ($page === 'eleves'): ?>
    <section class="my-4"><h4><i class="bi bi-mortarboard"></i> Gestion des Élèves <a href="liste_eleves.php">Afficher la liste</a></h4><div class="card p-3 mb-3"><div class="form-title"><?= $edit_student ? "Modifier un élève" : "Ajouter un élève" ?></div><form method="POST" class="row g-3"><input type="hidden" name="id" value="<?= htmlspecialchars($edit_student['id'] ?? '') ?>"><div class="col-md-6"><input type="text" name="nom" class="form-control" placeholder="Nom" value="<?= htmlspecialchars($edit_student['nom'] ?? '') ?>" required></div><div class="col-md-6"><input type="text" name="prenom" class="form-control" placeholder="Prénom" value="<?= htmlspecialchars($edit_student['prenom'] ?? '') ?>" required></div><div class="col-md-6"><input type="hidden" name="date_naissance" value="<?= $annee_scolaire ?>"><input type="text" class="form-control" value="<?= $annee_scolaire ?>" disabled></div><div class="col-md-6"><select name="sexe" class="form-control" required><option value="">Sexe</option><option value="M" <?= (isset($edit_student['sexe']) && $edit_student['sexe']=='M')?'selected':''; ?>>Masculin</option><option value="F" <?= (isset($edit_student['sexe']) && $edit_student['sexe']=='F')?'selected':''; ?>>Féminin</option></select></div><div class="col-md-6"><input type="text" name="telephone" class="form-control" placeholder="Téléphone" value="<?= htmlspecialchars($edit_student['telephone'] ?? '') ?>"></div><div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email" value="<?= htmlspecialchars($edit_student['email'] ?? '') ?>"></div><div class="col-md-6"><input type="text" name="adresse" class="form-control" placeholder="Adresse" value="<?= htmlspecialchars($edit_student['adresse'] ?? '') ?>"></div><div class="col-md-6"><select name="id_partenaire" class="form-control" required><option value="">École Partenaire</option><?php foreach ($ecoles_select as $ec): ?><option value="<?= (int)$ec['id'] ?>" <?= (isset($edit_student['id_partenaire']) && (int)$edit_student['id_partenaire']===(int)$ec['id'])?'selected':''; ?>><?= htmlspecialchars($ec['nom_ecole']) ?></option><?php endforeach; ?></select></div><?php if (!$edit_student): ?><div class="col-md-6"><input type="password" name="mot_de_passe" class="form-control" placeholder="Mot de passe" required></div><?php endif; ?><div class="col-12"><button type="submit" name="save_student" class="btn btn-success"><i class="bi bi-save"></i> <?= $edit_student ? "Modifier" : "Ajouter" ?></button><?php if ($edit_student): ?><a href="dashboard_admin.php?page=eleves" class="btn btn-secondary ms-2">Annuler</a><?php endif; ?></div></form></div><div class="card p-3"><h6 class="mb-2">Liste des élèves</h6><div class="table-responsive"><table class="table table-bordered"><thead class="table-light"><tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th><th>École</th><th>Actions</th></tr></thead><tbody><?php foreach ($eleves as $e): ?><tr><td><?= htmlspecialchars($e['nom']) ?></td>
                    <td><?= htmlspecialchars($e['prenom']) ?></td>
                    <td><?= htmlspecialchars($e['email']) ?></td>
                    <td><?= htmlspecialchars($e['telephone']) ?></td>
                    <td><?= htmlspecialchars($e['nom_ecole']) ?></td>
                    <td>
                      <a href="dashboard_admin.php?page=eleves&edit=<?= (int)$e['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                      <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteStudentModal" data-student-id="<?= (int)$e['id'] ?>" data-student-name="<?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?>">
                        <i class="bi bi-trash"></i>
                      </button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
  <?php endif; ?>

  <!-- PAGE FORMATEURS -->
  <?php if ($page === 'formateurs'): ?>
    <section class="my-4"><h4><i class="bi bi-person-badge"></i> Gestion des Formateurs <a href="liste_formateurs.php">Afficher la liste</a></h4><div class="card p-3 mb-3"><div class="form-title"><?= $edit_teacher ? "Modifier un formateur" : "Ajouter un formateur" ?></div><form method="POST" class="row g-3"><input type="hidden" name="id" value="<?= htmlspecialchars($edit_teacher['id'] ?? '') ?>"><div class="col-md-6"><input type="text" name="nom" class="form-control" placeholder="Nom" value="<?= htmlspecialchars($edit_teacher['nom'] ?? '') ?>" required></div><div class="col-md-6"><input type="text" name="prenom" class="form-control" placeholder="Prénom" value="<?= htmlspecialchars($edit_teacher['prenom'] ?? '') ?>" required></div><div class="col-md-6"><input type="text" name="telephone" class="form-control" placeholder="Téléphone" value="<?= htmlspecialchars($edit_teacher['telephone'] ?? '') ?>"></div><div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email" value="<?= htmlspecialchars($edit_teacher['email'] ?? '') ?>"></div><div class="col-md-12"><input type="text" name="adresse" class="form-control" placeholder="Adresse" value="<?= htmlspecialchars($edit_teacher['adresse'] ?? '') ?>"></div><div class="col-md-6"><select name="id_partenaire" class="form-control" required><option value="">École Partenaire</option><?php foreach ($ecoles_select as $ec): ?><option value="<?= (int)$ec['id'] ?>" <?= (isset($edit_teacher['id_partenaire']) && (int)$edit_teacher['id_partenaire']===(int)$ec['id'])?'selected':''; ?>><?= htmlspecialchars($ec['nom_ecole']) ?></option><?php endforeach; ?></select></div><?php if (!$edit_teacher): ?><div class="col-md-6"><input type="password" name="mot_de_passe" class="form-control" placeholder="Mot de passe" required></div><?php endif; ?><div class="col-12"><button type="submit" name="save_teacher" class="btn btn-success"><i class="bi bi-save"></i> <?= $edit_teacher ? "Modifier" : "Ajouter" ?></button><?php if ($edit_teacher): ?><a href="dashboard_admin.php?page=formateurs" class="btn btn-secondary ms-2">Annuler</a><?php endif; ?></div></form></div><div class="card p-3"><h6 class="mb-2">Liste des formateurs</h6><div class="table-responsive"><table class="table table-bordered"><thead class="table-light"><tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th><th>École</th><th>Actions</th></tr></thead><tbody><?php foreach ($formateurs as $f): ?><tr><td><?= htmlspecialchars($f['nom']) ?></td>
                    <td><?= htmlspecialchars($f['prenom']) ?></td>
                    <td><?= htmlspecialchars($f['email']) ?></td>
                    <td><?= htmlspecialchars($f['telephone']) ?></td>
                    <td><?= htmlspecialchars($f['nom_ecole']) ?></td>
                    <td>
                      <a href="dashboard_admin.php?page=formateurs&edit=<?= (int)$f['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                      <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteTeacherModal" data-teacher-id="<?= (int)$f['id'] ?>" data-teacher-name="<?= htmlspecialchars($f['prenom'] . ' ' . $f['nom']) ?>">
                        <i class="bi bi-trash"></i>
                      </button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
  <?php endif; ?>
</div>

<!-- ==================== MODALS DE CONFIRMATION ==================== -->

<!-- Modal Suppression Partenaire -->
<div class="modal fade" id="deletePartnerModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirmation de suppression</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Êtes-vous sûr de vouloir supprimer le partenaire <strong id="partnerName"></strong> ?</p>
        <p class="text-danger"><i class="bi bi-info-circle"></i> Cette action est irréversible. Toutes les données associées (élèves, formateurs, inscriptions) seront également supprimées.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <a href="#" id="confirmDeletePartner" class="btn btn-danger">Supprimer</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Suppression Élève -->
<div class="modal fade" id="deleteStudentModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirmation de suppression</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Êtes-vous sûr de vouloir supprimer l'élève <strong id="studentName"></strong> ?</p>
        <p class="text-danger"><i class="bi bi-info-circle"></i> Cette action est irréversible. Toutes ses inscriptions et son historique seront supprimés.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <a href="#" id="confirmDeleteStudent" class="btn btn-danger">Supprimer</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Suppression Formateur -->
<div class="modal fade" id="deleteTeacherModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirmation de suppression</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Êtes-vous sûr de vouloir supprimer le formateur <strong id="teacherName"></strong> ?</p>
        <p class="text-danger"><i class="bi bi-info-circle"></i> Cette action est irréversible. Ses cours et évaluations seront affectés.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <a href="#" id="confirmDeleteTeacher" class="btn btn-danger">Supprimer</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Suppression Cours -->
<div class="modal fade" id="deleteCourseModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirmation de suppression</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Êtes-vous sûr de vouloir supprimer le cours <strong id="courseName"></strong> ?</p>
        <p class="text-danger"><i class="bi bi-info-circle"></i> Cette action est irréversible. Toutes les leçons et inscriptions associées seront également supprimées.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <a href="#" id="confirmDeleteCourse" class="btn btn-danger">Supprimer</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Suppression Leçon -->
<div class="modal fade" id="deleteLeconModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirmation de suppression</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Êtes-vous sûr de vouloir supprimer la leçon <strong id="leconName"></strong> ?</p>
        <p class="text-danger"><i class="bi bi-info-circle"></i> Les progrès des élèves sur cette leçon seront perdus.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <a href="#" id="confirmDeleteLecon" class="btn btn-danger">Supprimer</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Validation Paiement -->
<div class="modal fade" id="validatePaymentModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title"><i class="bi bi-check-circle"></i> Confirmation de paiement</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Valider le paiement pour :</p>
        <ul>
          <li><strong>Élève :</strong> <span id="validateEleveName"></span></li>
          <li><strong>Cours :</strong> <span id="validateCoursTitle"></span></li>
          <li><strong>Montant :</strong> <span id="validateMontant"></span> GNF</li>
        </ul>
        <p>L'élève aura immédiatement accès au cours.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <a href="#" id="confirmValidatePayment" class="btn btn-success">Valider le paiement</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Annulation Inscription -->
<div class="modal fade" id="cancelInscriptionModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirmation d'annulation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Êtes-vous sûr de vouloir annuler l'inscription de :</p>
        <ul>
          <li><strong>Élève :</strong> <span id="cancelEleveName"></span></li>
          <li><strong>Cours :</strong> <span id="cancelCoursTitle"></span></li>
        </ul>
        <p class="text-danger"><i class="bi bi-info-circle"></i> Cette action est irréversible. L'élève perdra l'accès au cours.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <a href="#" id="confirmCancelInscription" class="btn btn-warning">Annuler l'inscription</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Script pour les modals de suppression
document.addEventListener('DOMContentLoaded', function() {
    // Modal Suppression Partenaire
    const deletePartnerModal = document.getElementById('deletePartnerModal');
    if (deletePartnerModal) {
        deletePartnerModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const partnerId = button.getAttribute('data-partner-id');
            const partnerName = button.getAttribute('data-partner-name');
            document.getElementById('partnerName').textContent = partnerName;
            document.getElementById('confirmDeletePartner').href = 'dashboard_admin.php?page=partenaires&supprimer=' + partnerId;
        });
    }
    
    // Modal Suppression Élève
    const deleteStudentModal = document.getElementById('deleteStudentModal');
    if (deleteStudentModal) {
        deleteStudentModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const studentId = button.getAttribute('data-student-id');
            const studentName = button.getAttribute('data-student-name');
            document.getElementById('studentName').textContent = studentName;
            document.getElementById('confirmDeleteStudent').href = 'dashboard_admin.php?page=eleves&supprimer=' + studentId;
        });
    }
    
    // Modal Suppression Formateur
    const deleteTeacherModal = document.getElementById('deleteTeacherModal');
    if (deleteTeacherModal) {
        deleteTeacherModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const teacherId = button.getAttribute('data-teacher-id');
            const teacherName = button.getAttribute('data-teacher-name');
            document.getElementById('teacherName').textContent = teacherName;
            document.getElementById('confirmDeleteTeacher').href = 'dashboard_admin.php?page=formateurs&supprimer=' + teacherId;
        });
    }
    
    // Modal Suppression Cours
    const deleteCourseModal = document.getElementById('deleteCourseModal');
    if (deleteCourseModal) {
        deleteCourseModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const courseId = button.getAttribute('data-course-id');
            const courseTitle = button.getAttribute('data-course-title');
            document.getElementById('courseName').textContent = courseTitle;
            document.getElementById('confirmDeleteCourse').href = 'dashboard_admin.php?page=gestion_cours&supprimer_cours=' + courseId;
        });
    }
    
    // Modal Suppression Leçon
    const deleteLeconModal = document.getElementById('deleteLeconModal');
    if (deleteLeconModal) {
        deleteLeconModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const leconId = button.getAttribute('data-lecon-id');
            const leconTitle = button.getAttribute('data-lecon-title');
            const coursId = button.getAttribute('data-cours-id');
            document.getElementById('leconName').textContent = leconTitle;
            document.getElementById('confirmDeleteLecon').href = 'dashboard_admin.php?page=lecons&cours_id=' + coursId + '&delete_lecon=' + leconId;
        });
    }
    
    // Modal Validation Paiement
    const validatePaymentModal = document.getElementById('validatePaymentModal');
    if (validatePaymentModal) {
        validatePaymentModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const inscriptionId = button.getAttribute('data-inscription-id');
            const eleveName = button.getAttribute('data-eleve-name');
            const coursTitle = button.getAttribute('data-cours-title');
            const montant = button.getAttribute('data-montant');
            document.getElementById('validateEleveName').textContent = eleveName;
            document.getElementById('validateCoursTitle').textContent = coursTitle;
            document.getElementById('validateMontant').textContent = montant;
            document.getElementById('confirmValidatePayment').href = 'dashboard_admin.php?page=inscriptions&valider_paiement=' + inscriptionId;
        });
    }
    
    // Modal Annulation Inscription
    const cancelInscriptionModal = document.getElementById('cancelInscriptionModal');
    if (cancelInscriptionModal) {
        cancelInscriptionModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const inscriptionId = button.getAttribute('data-inscription-id');
            const eleveName = button.getAttribute('data-eleve-name');
            const coursTitle = button.getAttribute('data-cours-title');
            document.getElementById('cancelEleveName').textContent = eleveName;
            document.getElementById('cancelCoursTitle').textContent = coursTitle;
            document.getElementById('confirmCancelInscription').href = 'dashboard_admin.php?page=inscriptions&annuler_inscription=' + inscriptionId;
        });
    }
});
</script>

<?php if ($page === 'stats'): ?>
<script>
new Chart(document.getElementById('chartSexe'), { type: 'doughnut', data: { labels: <?= json_encode(array_column($sexes, 'sexe')) ?>, datasets: [{ data: <?= json_encode(array_column($sexes, 'total')) ?>, backgroundColor: ['#36A2EB', '#FF6384'] }] }, options: { responsive: true, maintainAspectRatio: false } });
new Chart(document.getElementById('chartEcole'), { type: 'bar', data: { labels: <?= json_encode(array_column($eleves_par_ecole, 'nom_ecole')) ?>, datasets: [{ label: "Nombre d'élèves", data: <?= json_encode(array_column($eleves_par_ecole, 'total')) ?>, backgroundColor: '#007acc' }] }, options: { responsive:true, maintainAspectRatio: false, plugins:{ legend:{ display:false } }, scales: { x: { ticks: { autoSkip: true, maxRotation: 0, minRotation: 0 } } } } });
</script>
<?php endif; ?>
</body>
</html>