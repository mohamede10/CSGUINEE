<?php
session_start();
if (!isset($_SESSION['eleve_id'])) {
    header('Location: ../login.php');
    exit();
}

require_once '../config/config.php';
$id_eleve = $_SESSION['eleve_id'];

// Récupérer les cours auxquels l'élève est inscrit
$mes_cours = $pdo->prepare("
    SELECT c.*, i.date_inscription, i.date_expiration, i.montant_paye,
    (SELECT COUNT(*) FROM lecons WHERE id_cours = c.id) as total_lecons,
    (SELECT COUNT(*) FROM progres_eleves WHERE id_eleve = ? AND id_lecon IN (SELECT id FROM lecons WHERE id_cours = c.id) AND termine = 1) as lecons_terminees,
    (SELECT AVG(note_quiz) FROM progres_eleves WHERE id_eleve = ? AND id_lecon IN (SELECT id FROM lecons WHERE id_cours = c.id)) as moyenne_notes
    FROM inscriptions_cours i
    JOIN cours c ON i.id_cours = c.id
    WHERE i.id_eleve = ? AND i.statut_paiement = 'paye'
    ORDER BY i.date_inscription DESC
");
$mes_cours->execute([$id_eleve, $id_eleve, $id_eleve]);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes cours - CSGUINEE E-Learning</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/favicon/favicon.ico">
    <style>
        :root {
            --primary: #a855f7;
            --primary-dark: #7e22ce;
            --secondary: #06b6d4;
            --dark: #0f172a;
            --card-bg: #ffffff;
        }
        
        body {
            background: #f1f5f9;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Import Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        .navbar-custom {
            background: linear-gradient(135deg, var(--dark) 0%, #1e293b 100%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
        }
        
        /* Course Card Style - Style Fidle/Udemy */
        .course-card {
            background: var(--card-bg);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            height: 100%;
            position: relative;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .course-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 30px -12px rgba(0,0,0,0.15);
        }
        
        .course-image-wrapper {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .course-image {
            width: 100%;
            height: 160px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .course-card:hover .course-image {
            transform: scale(1.05);
        }
        
        .course-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.7) 100%);
            opacity: 0.6;
        }
        
        .course-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 2;
        }
        
        .badge-level {
            font-size: 11px;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .certificate-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
            background: linear-gradient(135deg, #f59e0b, #f97316);
            color: white;
            border-radius: 20px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .course-content {
            padding: 18px;
        }
        
        .course-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            color: #1e293b;
        }
        
        .course-instructor {
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .course-stats {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 0.75rem;
            color: #64748b;
        }
        
        .rating {
            display: flex;
            align-items: center;
            gap: 4px;
            background: #fbbf24;
            color: #1e293b;
            padding: 2px 6px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.7rem;
        }
        
        .progress-section {
            margin: 15px 0;
        }
        
        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.7rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }
        
        .progress {
            height: 6px;
            border-radius: 10px;
            background: #e2e8f0;
        }
        
        .progress-bar-custom {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 10px;
            transition: width 0.5s ease;
        }
        
        .btn-continue {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: white;
            padding: 10px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-continue:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(168,85,247,0.3);
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        }
        
        /* Stat Cards */
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, rgba(168,85,247,0.1), rgba(6,182,212,0.1));
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
        }
        
        .stat-icon i {
            font-size: 24px;
            color: var(--primary);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1;
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 500;
        }
        
        /* Header Section */
        .page-header {
            background: linear-gradient(135deg, var(--dark) 0%, #1e293b 100%);
            border-radius: 24px;
            padding: 30px;
            margin-bottom: 30px;
            color: white;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 24px;
        }
        
        .empty-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, rgba(168,85,247,0.1), rgba(6,182,212,0.1));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .empty-icon i {
            font-size: 48px;
            color: var(--primary);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .stat-number {
                font-size: 1.5rem;
            }
            .course-title {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-custom navbar-dark sticky-top">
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
                        <a class="nav-link" href="../index.php">
                            <i class="fas fa-home"></i> Accueil
                        </a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-graduation-cap"></i> E-learning
                        </a>
                    </li>
                <?php if(isset($_SESSION['eleve_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link active" href="mes_cours.php">
                            <i class="fas fa-book-open"></i> Mes cours
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" role="button">
                            <i class="fas fa-user-circle"></i> 
                            <?= htmlspecialchars($eleve['prenom'] ?? 'Mon compte') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="mon_profil.php">
                                    <i class="fas fa-id-card me-2"></i> Mon profil
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="mes_certificats.php">
                                    <i class="fas fa-certificate me-2"></i> Mes certificats
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="../logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary ms-2" href="../login.php">
                            <i class="fas fa-sign-in-alt"></i> Connexion
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-4">

    <!-- Mes cours -->
    <?php if($mes_cours->rowCount() == 0): ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h4 class="mb-3">Vous n'êtes inscrit à aucun cours</h4>
            <p class="text-muted mb-4">Commencez votre apprentissage dès maintenant !</p>
            <a href="index.php" class="btn btn-primary btn-lg rounded-pill px-5">
                <i class="fas fa-play me-2"></i>Explorer les formations
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php while($cours = $mes_cours->fetch()): 
                $progres = $cours['total_lecons'] > 0 ? round(($cours['lecons_terminees'] / $cours['total_lecons']) * 100) : 0;
                $est_complete = $progres == 100;
                $note_moyenne = round($cours['moyenne_notes'] ?? 0, 1);
                
                // Vérifier si certificat existe
                $certificat = $pdo->prepare("SELECT * FROM certificats WHERE id_eleve = ? AND id_cours = ?");
                $certificat->execute([$id_eleve, $cours['id']]);
                $a_certificat = $certificat->fetch();
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="course-card">
                    <div class="course-image-wrapper">
                        <img src="../uploads/cours/<?= $cours['image'] ?: 'default-course.jpg' ?>" class="course-image" alt="<?= htmlspecialchars($cours['titre']) ?>">
                        <div class="course-overlay"></div>
                        <div class="course-badge">
                            <span class="badge-level badge bg-<?= $cours['niveau'] == 'debutant' ? 'success' : ($cours['niveau'] == 'intermediaire' ? 'warning' : 'danger') ?>">
                                <?= $cours['niveau'] == 'debutant' ? 'Débutant' : ($cours['niveau'] == 'intermediaire' ? 'Intermédiaire' : 'Avancé') ?>
                            </span>
                        </div>
                        <?php if($a_certificat): ?>
                            <div class="certificate-badge">
                                <i class="fas fa-certificate me-1"></i>Certifié
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="course-content">
                        <h3 class="course-title"><?= htmlspecialchars($cours['titre']) ?></h3>
                        <div class="course-instructor">
                            <i class="fas fa-chalkboard-user"></i>
                            <span>CSGUINEE Academy</span>
                        </div>
                        <div class="course-stats">
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <span><?= $note_moyenne > 0 ? $note_moyenne : 'Nouveau' ?></span>
                            </div>
                            <div>
                                <i class="far fa-clock"></i> <?= $cours['duree'] ?>h
                            </div>
                            <div>
                                <i class="fas fa-play-circle"></i> <?= $cours['total_lecons'] ?> leçons
                            </div>
                        </div>
                        <div class="progress-section">
                            <div class="progress-label">
                                <span>Progression</span>
                                <span class="fw-bold"><?= $progres ?>%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar progress-bar-custom" role="progressbar" style="width: <?= $progres ?>%"></div>
                            </div>
                        </div>
                        <a href="cours.php?id=<?= $cours['id'] ?>" class="btn-continue">
                            <i class="fas fa-<?= $est_complete ? 'trophy' : 'play' ?> me-2"></i>
                            <?= $est_complete ? 'Réviser le cours' : 'Continuer' ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Charger les statistiques
    function loadStats() {
        $.get('../ajax/get_stats_eleve.php', function(data) {
            $('#totalCours').text(data.total_cours || 0);
            $('#totalCompleted').text(data.total_completed || 0);
            $('#avgProgress').text((data.avg_progress || 0) + '%');
            $('#totalCertificates').text(data.total_certificates || 0);
        }, 'json').fail(function() {
            console.log('Erreur chargement stats');
        });
    }
    
    loadStats();
    
    // Animation au scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.course-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.5s ease';
        observer.observe(card);
    });
</script>
</body>
</html>