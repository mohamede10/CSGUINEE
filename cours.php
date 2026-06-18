<?php
// elearning/index.php - Catalogue visible par tous
session_start();
require_once 'config/config.php';

// Récupérer tous les cours actifs
$cours = $pdo->query("
    SELECT c.*, 
    COUNT(DISTINCT i.id_eleve) as nombre_inscrits,
    AVG(p.note_quiz) as note_moyenne
    FROM cours c
    LEFT JOIN inscriptions_cours i ON c.id = i.id_cours AND i.statut_paiement = 'paye'
    LEFT JOIN progres_eleves p ON p.id_lecon IN (SELECT id FROM lecons WHERE id_cours = c.id)
    WHERE c.statut = 'actif'
    GROUP BY c.id
    ORDER BY c.popularite DESC, c.date_creation DESC
")->fetchAll();

// Top catégories (par niveau)
$stats = $pdo->query("
    SELECT niveau, COUNT(*) as total 
    FROM cours 
    WHERE statut = 'actif' 
    GROUP BY niveau
")->fetchAll();

// Cours gratuits
$cours_gratuits = array_filter($cours, function($c) { return $c['prix'] == 0; });

// Cours payants
$cours_payants = array_filter($cours, function($c) { return $c['prix'] > 0; });
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CSGUINEE E-Learning - Formation en elearning et Programmation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="img/favicon/favicon.ico">
    <style>
        :root {
            --primary: #00dacf;
            --secondary: #00888d;
            --dark: #0d1b2a;
        }
        
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--dark) 0%, #1a2a3a 100%);
            color: white;
            padding: 80px 0;
            margin-bottom: 50px;
        }
        
        /* Filtres */
        .filters-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        /* Course Card */
        .course-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            cursor: pointer;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .course-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .course-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1;
        }
        
        .course-price {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary);
        }
        
        .course-stats {
            font-size: 14px;
            color: #6c757d;
        }
        
        .btn-enroll {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            transition: 0.3s;
            width: 100%;
        }
        
        .btn-enroll:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,136,141,0.3);
        }
        
        .btn-preview {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 8px 16px;
            border-radius: 25px;
            transition: 0.3s;
        }
        
        .btn-preview:hover {
            background: var(--primary);
            color: white;
        }
        
        /* Modal Preview */
        .preview-modal .modal-content {
            border-radius: 20px;
        }
        
        .preview-video {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 10px;
        }
        
        .preview-video iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        
        /* Section titre */
        .section-title {
            position: relative;
            margin-bottom: 30px;
            padding-bottom: 15px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--primary);
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-graduation-cap me-2"></i>
            <strong>CSGUINEE E-Learning</strong>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        <i class="fas fa-home"></i> Accueil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="mes_cours.php">
                        <i class="fas fa-book-open"></i> Mes cours
                    </a>
                </li>
                <?php if(isset($_SESSION['eleve_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> Mon compte
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="mon_profil.php">Mon profil</a></li>
                            <li><a class="dropdown-item" href="mes_certificats.php">Mes certificats</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../logout.php">Déconnexion</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary ms-2" href="../login.php">
                            <i class="fas fa-sign-in-alt"></i> Connexion
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-2" href="../inscription_eleve.php">
                            <i class="fas fa-user-plus"></i> Inscription
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">
                    Apprenez la elearning et la Programmation
                </h1>
                <p class="lead mb-4">
                    Des formations de qualité conçues par des experts pour préparer vos enfants aux métiers du futur.
                </p>
                <div class="d-flex gap-3">
                    <a href="#cours" class="btn btn-primary btn-lg">
                        <i class="fas fa-play-circle me-2"></i>Commencer
                    </a>
                    <a href="#gratuits" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-gift me-2"></i>Cours gratuits
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <i class="fas fa-robot" style="font-size: 200px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <!-- Filtres -->
    <div class="filters-section">
        <div class="row align-items-center">
            <div class="col-md-6">
                <input type="text" id="searchInput" class="form-control" placeholder="Rechercher un cours...">
            </div>
            <div class="col-md-3">
                <select id="levelFilter" class="form-select">
                    <option value="all">Tous les niveaux</option>
                    <option value="debutant">Débutant</option>
                    <option value="intermediaire">Intermédiaire</option>
                    <option value="avance">Avancé</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="priceFilter" class="form-select">
                    <option value="all">Tous les prix</option>
                    <option value="free">Gratuits</option>
                    <option value="paid">Payants</option>
                </select>
            </div>
        </div>
    </div>
    
    <!-- Statistiques -->
    <div class="row mb-5">
        <div class="col-md-3 mb-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-book-open fa-2x" style="color: var(--primary);"></i>
                    <h3 class="mt-2"><?= count($cours) ?></h3>
                    <p class="text-muted">Cours disponibles</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-users fa-2x" style="color: var(--primary);"></i>
                    <h3 class="mt-2"><?= number_format($pdo->query("SELECT COUNT(DISTINCT id_eleve) FROM inscriptions_cours WHERE statut_paiement='paye'")->fetchColumn()) ?></h3>
                    <p class="text-muted">Élèves inscrits</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-clock fa-2x" style="color: var(--primary);"></i>
                    <h3 class="mt-2">200+</h3>
                    <p class="text-muted">Heures de contenu</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-certificate fa-2x" style="color: var(--primary);"></i>
                    <h3 class="mt-2">15+</h3>
                    <p class="text-muted">Certificats délivrés</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cours Gratuits -->
    <?php if(!empty($cours_gratuits)): ?>
    <div id="gratuits" class="mb-5">
        <div class="section-title">
            <h2><i class="fas fa-gift me-2" style="color: var(--primary);"></i>Cours Gratuits</h2>
            <p>Commencez gratuitement et découvrez nos formations</p>
        </div>
        <div class="row">
            <?php foreach($cours_gratuits as $cours): ?>
                <?= renderCourseCard($cours, $pdo, isset($_SESSION['eleve_id'])) ?>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Cours Populaires -->
    <div id="cours" class="mb-5">
        <div class="section-title">
            <h2><i class="fas fa-fire me-2" style="color: var(--primary);"></i>Cours Populaires</h2>
            <p>Les formations les plus suivies par nos élèves</p>
        </div>
        <div class="row" id="coursesContainer">
            <?php foreach($cours_payants as $cours): ?>
                <?= renderCourseCard($cours, $pdo, isset($_SESSION['eleve_id'])) ?>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Témoignages -->
    <div class="mt-5 pt-5">
        <div class="text-center mb-4">
            <h2>Ce que disent nos élèves</h2>
            <p class="text-muted">Des milliers d'élèves nous font confiance</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-quote-left fa-2x mb-3" style="color: var(--primary);"></i>
                        <p>"Mon fils a adoré le cours de elearning. Il a maintenant sa propre petite entreprise de robots !"</p>
                        <div class="d-flex align-items-center">
                            <div class="ms-2">
                                <h6 class="mb-0">Mariam Diallo</h6>
                                <small class="text-muted">Maman d'élève</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-quote-left fa-2x mb-3" style="color: var(--primary);"></i>
                        <p>"Formation exceptionnelle ! Les enfants apprennent vraiment et s'amusent en même temps."</p>
                        <div class="d-flex align-items-center">
                            <div class="ms-2">
                                <h6 class="mb-0">Ibrahima Bah</h6>
                                <small class="text-muted">Parent d'élève</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-quote-left fa-2x mb-3" style="color: var(--primary);"></i>
                        <p>"Les cours sont bien structurés et les enfants progressent rapidement. Je recommande !"</p>
                        <div class="d-flex align-items-center">
                            <div class="ms-2">
                                <h6 class="mb-0">Fatou Camara</h6>
                                <small class="text-muted">Enseignante</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview Cours -->
<div class="modal fade preview-modal" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewTitle">Aperçu du cours</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="preview-video mb-3">
                    <iframe id="previewVideo" src="" frameborder="0" allowfullscreen></iframe>
                </div>
                <div id="previewDescription"></div>
                <div class="mt-3">
                    <h6>Ce que vous allez apprendre :</h6>
                    <ul id="previewObjectives"></ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" id="previewEnrollBtn">S'inscrire maintenant</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Paiement -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Paiement Mobile Money</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="paymentCourseInfo" class="alert alert-info"></div>
                <form id="paymentForm">
                    <input type="hidden" id="cours_id" name="cours_id">
                    <input type="hidden" id="montant" name="montant">
                    <div class="mb-3">
                        <label>Opérateur</label>
                        <select class="form-control" id="operateur" required>
                            <option value="">Choisir...</option>
                            <option value="orange">Orange Money</option>
                            <option value="mtn">MTN Mobile Money</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Numéro de téléphone</label>
                        <input type="tel" class="form-control" id="telephone" placeholder="6XX XX XX XX" required>
                        <small class="text-muted">Le numéro doit être actif pour recevoir la demande de paiement</small>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-shield-alt me-2"></i>
                        Paiement sécurisé. Vous recevrez une notification pour confirmer la transaction.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="confirmerPaiement()">Confirmer le paiement</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Filtres et recherche
function filterCourses() {
    const searchTerm = $('#searchInput').val().toLowerCase();
    const level = $('#levelFilter').val();
    const price = $('#priceFilter').val();
    
    $('.course-card').each(function() {
        const title = $(this).data('title').toLowerCase();
        const courseLevel = $(this).data('level');
        const coursePrice = parseFloat($(this).data('price'));
        
        let show = true;
        
        if (searchTerm && !title.includes(searchTerm)) show = false;
        if (level !== 'all' && courseLevel !== level) show = false;
        if (price === 'free' && coursePrice > 0) show = false;
        if (price === 'paid' && coursePrice === 0) show = false;
        
        $(this).closest('.col-md-4').toggle(show);
    });
}

$('#searchInput, #levelFilter, #priceFilter').on('input change', filterCourses);

// Preview cours
function previewCourse(id, titre, videoUrl, description, objectives) {
    $('#previewTitle').text(titre);
    $('#previewVideo').attr('src', videoUrl);
    $('#previewDescription').html(description);
    
    const objectivesList = objectives.split('\n').filter(obj => obj.trim());
    let html = '';
    objectivesList.forEach(obj => {
        html += `<li><i class="fas fa-check-circle text-success me-2"></i>${obj}</li>`;
    });
    $('#previewObjectives').html(html);
    $('#previewEnrollBtn').data('cours-id', id);
    $('#previewModal').modal('show');
}

// Acheter cours
function acheterCours(coursId, titre, prix) {
    <?php if(!isset($_SESSION['eleve_id'])): ?>
        if(confirm('Vous devez être connecté pour acheter ce cours. Voulez-vous vous connecter ?')) {
            window.location.href = '../login.php';
        }
        return;
    <?php endif; ?>
    
    $('#cours_id').val(coursId);
    $('#montant').val(prix);
    $('#paymentCourseInfo').html(`
        <strong>${titre}</strong><br>
        Montant à payer : ${new Intl.NumberFormat('fr-FR').format(prix)} GNF
    `);
    $('#paymentModal').modal('show');
}

// Confirmer paiement
function confirmerPaiement() {
    const operateur = $('#operateur').val();
    const telephone = $('#telephone').val();
    const coursId = $('#cours_id').val();
    const montant = $('#montant').val();
    
    if (!operateur || !telephone) {
        alert('Veuillez remplir tous les champs');
        return;
    }
    
    // Validation du numéro de téléphone
    const phoneRegex = /^(6|7)\d{8}$/;
    if (!phoneRegex.test(telephone)) {
        alert('Numéro de téléphone invalide. Format: 6XX XX XX XX');
        return;
    }
    
    $('#confirmerPaiementBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Traitement...');
    
    $.post('../ajax/initier_paiement.php', {
        cours_id: coursId,
        montant: montant,
        operateur: operateur,
        telephone: telephone
    }, function(response) {
        if (response.success) {
            alert('✅ Demande de paiement envoyée avec succès !\n\n' +
                  '📱 Veuillez vérifier votre téléphone et confirmer le paiement.\n\n' +
                  '🔄 La page va se rafraîchir automatiquement après confirmation.');
            
            // Rafraîchir la page après 5 secondes
            setTimeout(() => location.reload(), 5000);
            $('#paymentModal').modal('hide');
        } else {
            alert('❌ Erreur: ' + response.message);
            $('#confirmerPaiementBtn').prop('disabled', false).html('Confirmer le paiement');
        }
    }, 'json').fail(function() {
        alert('Erreur de connexion. Veuillez réessayer.');
        $('#confirmerPaiementBtn').prop('disabled', false).html('Confirmer le paiement');
    });
}

// Fonction helper pour générer les cards
<?php
function renderCourseCard($cours, $pdo, $isLoggedIn) {
    $est_inscrit = false;
    if($isLoggedIn && isset($_SESSION['eleve_id'])) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscriptions_cours WHERE id_eleve = ? AND id_cours = ? AND statut_paiement = 'paye'");
        $stmt->execute([$_SESSION['eleve_id'], $cours['id']]);
        $est_inscrit = $stmt->fetchColumn() > 0;
    }
    
    $note_moyenne = round($cours['note_moyenne'] ?? 0, 1);
    $prix = $cours['prix'];
    $prix_texte = $prix == 0 ? 'GRATUIT' : number_format($prix, 0, ',', ' ') . ' GNF';
    $prix_class = $prix == 0 ? 'text-success' : 'course-price';
    
    $video_preview = "https://www.youtube.com/embed/dQw4w9WgXcQ"; // À remplacer par une vraie preview
    
    $objectives = "Apprendre les bases de la elearning\nCréer des projets concrets\nMaîtriser les capteurs";
    
    $btn = '';
    if($est_inscrit) {
        $btn = '<a href="cours.php?id=' . $cours['id'] . '" class="btn btn-success w-100"><i class="fas fa-play me-2"></i>Continuer</a>';
    } else {
        $btn = '<button class="btn-enroll" onclick="acheterCours(' . $cours['id'] . ', \'' . addslashes($cours['titre']) . '\', ' . $cours['prix'] . ')"><i class="fas fa-shopping-cart me-2"></i>S\'inscrire - ' . $prix_texte . '</button>';
    }
    
    return '
    <div class="col-md-4 mb-4">
        <div class="course-card" data-title="' . htmlspecialchars($cours['titre']) . '" data-level="' . $cours['niveau'] . '" data-price="' . $cours['prix'] . '">
            <div class="position-relative">
                <img src="../uploads/cours/' . ($cours['image'] ?: 'default-course.jpg') . '" class="course-image" alt="' . htmlspecialchars($cours['titre']) . '">
                <div class="course-badge">
                    <span class="badge bg-' . ($cours['niveau'] == 'debutant' ? 'success' : ($cours['niveau'] == 'intermediaire' ? 'warning' : 'danger')) . '">
                        ' . ucfirst($cours['niveau']) . '
                    </span>
                </div>
            </div>
            <div class="p-3 flex-grow-1">
                <h5 class="card-title">' . htmlspecialchars($cours['titre']) . '</h5>
                <p class="text-muted small">' . substr(htmlspecialchars($cours['description']), 0, 100) . '...</p>
                <div class="course-stats mb-2">
                    <span><i class="fas fa-user-graduate"></i> ' . $cours['nombre_inscrits'] . ' élèves</span>
                    <span class="ms-3"><i class="fas fa-clock"></i> ' . $cours['duree'] . 'h</span>
                </div>
                <div class="mb-3">
                    <span class="' . $prix_class . '">' . $prix_texte . '</span>
                    ' . ($note_moyenne > 0 ? '<span class="ms-2"><i class="fas fa-star text-warning"></i> ' . $note_moyenne . '</span>' : '') . '
                </div>
                <div class="d-flex gap-2">
                    <button class="btn-preview flex-grow-1" onclick="previewCourse(' . $cours['id'] . ', \'' . addslashes($cours['titre']) . '\', \'' . $video_preview . '\', \'' . addslashes($cours['description']) . '\', \'' . addslashes($objectives) . '\')">
                        <i class="fas fa-eye me-1"></i>Aperçu
                    </button>
                    ' . $btn . '
                </div>
            </div>
        </div>
    </div>';
}
?>
</script>
</body>
</html>