<?php
session_start();
if(!isset($_SESSION['eleve_id'])){ header('Location: ../login.php'); exit(); }

require_once '../config/config.php';
$id_eleve = $_SESSION['eleve_id'];
$cours_id = $_GET['id'] ?? 0;

// Vérifier l'accès
$stmt = $pdo->prepare("SELECT COUNT(*) FROM inscriptions_cours WHERE id_eleve = ? AND id_cours = ? AND statut_paiement = 'paye'");
$stmt->execute([$id_eleve, $cours_id]);
if($stmt->fetchColumn() == 0){ header('Location: index.php?error=acces_refuse'); exit(); }

$cours = $pdo->prepare("SELECT * FROM cours WHERE id = ?");
$cours->execute([$cours_id]);
$cours = $cours->fetch();

$lecons = $pdo->prepare("SELECT * FROM lecons WHERE id_cours = ? ORDER BY ordre ASC");
$lecons->execute([$cours_id]);
$total_lecons = $lecons->rowCount();

// Récupérer toutes les leçons pour la navigation
$lecons_list = $pdo->prepare("SELECT id, titre, ordre, duree FROM lecons WHERE id_cours = ? ORDER BY ordre ASC");
$lecons_list->execute([$cours_id]);
$lecons_array = $lecons_list->fetchAll();

// Déterminer la leçon actuelle
$lecon_id = $_GET['lecon'] ?? ($lecons_array[0]['id'] ?? 0);
$lecon_actuelle = $pdo->prepare("SELECT * FROM lecons WHERE id = ?");
$lecon_actuelle->execute([$lecon_id]);
$lecon_actuelle = $lecon_actuelle->fetch();

// Récupérer la progression
$progres = $pdo->prepare("SELECT COUNT(*) as terminees FROM progres_eleves WHERE id_eleve = ? AND id_lecon IN (SELECT id FROM lecons WHERE id_cours = ?) AND termine = 1");
$progres->execute([$id_eleve, $cours_id]);
$lecons_terminees = $progres->fetch()['terminees'];
$pourcentage = $total_lecons > 0 ? round(($lecons_terminees / $total_lecons) * 100) : 0;

// Vérifier si la leçon actuelle est terminée
$est_terminee = $pdo->prepare("SELECT termine FROM progres_eleves WHERE id_eleve = ? AND id_lecon = ?");
$est_terminee->execute([$id_eleve, $lecon_id]);
$est_terminee = $est_terminee->fetchColumn();

// Trouver l'index de la leçon actuelle
$current_index = array_search($lecon_id, array_column($lecons_array, 'id'));
$prev_lecon = $current_index > 0 ? $lecons_array[$current_index - 1] : null;
$next_lecon = $current_index < count($lecons_array) - 1 ? $lecons_array[$current_index + 1] : null;

// Fonction pour extraire l'ID YouTube
function getYoutubeId($url) {
    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);
    return $matches[1] ?? '';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($cours['titre']) ?> - CSGUINEE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/favicon/favicon.ico">
    <style>
        /* Vos styles existants... */
        :root {
            --primary: #a855f7;
            --primary-dark: #7e22ce;
            --secondary: #06b6d4;
            --dark: #0f172a;
            --sidebar-bg: #ffffff;
        }
        
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        body {
            overflow: hidden;
            height: 100vh;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }
        
        .sidebar-lecons {
            position: fixed;
            left: 0;
            top: 0;
            width: 360px;
            height: 100vh;
            background: var(--sidebar-bg);
            box-shadow: 2px 0 20px rgba(0,0,0,0.08);
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar-lecons::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar-lecons::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .sidebar-lecons::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 3px;
        }
        
        .course-sidebar-header {
            background: linear-gradient(135deg, var(--dark) 0%, #1e293b 100%);
            padding: 24px 20px;
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .course-title-sidebar {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1.3;
        }
        
        .course-meta {
            display: flex;
            gap: 12px;
            font-size: 0.75rem;
            opacity: 0.8;
            margin-bottom: 16px;
        }
        
        .progress-global {
            margin-top: 12px;
        }
        
        .progress-global-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.7rem;
            margin-bottom: 6px;
        }
        
        .progress-global-bar {
            height: 4px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .progress-global-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 10px;
            transition: width 0.3s ease;
        }
        
        .lecon-item {
            padding: 14px 20px;
            border-bottom: 1px solid #eef2ff;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #334155;
        }
        
        .lecon-item:hover {
            background: #f8fafc;
        }
        
        .lecon-item.active {
            background: linear-gradient(90deg, rgba(168,85,247,0.08), transparent);
            border-left: 3px solid var(--primary);
        }
        
        .lecon-item.completed {
            background: rgba(34,197,94,0.05);
        }
        
        .lecon-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 14px;
        }
        
        .lecon-icon.completed {
            background: #22c55e;
            color: white;
        }
        
        .lecon-icon.pending {
            background: #e2e8f0;
            color: #64748b;
        }
        
        .lecon-icon.active-icon {
            background: var(--primary);
            color: white;
        }
        
        .lecon-content {
            flex: 1;
        }
        
        .lecon-title {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 2px;
        }
        
        .lecon-duration {
            font-size: 0.7rem;
            color: #94a3b8;
        }
        
        .main-content {
            margin-left: 360px;
            height: 100vh;
            overflow-y: auto;
            background: #f8fafc;
        }
        
        .course-header {
            background: linear-gradient(135deg, var(--dark) 0%, #1e293b 100%);
            color: white;
            padding: 20px 30px;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .course-header h4 {
            font-weight: 600;
            margin: 0;
        }
        
        .progress-badge {
            background: rgba(255,255,255,0.15);
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .video-wrapper {
            position: relative;
            background: #000;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        }
        
        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
        }
        
        .video-container iframe,
        .video-container video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        
        .content-card {
            background: white;
            border-radius: 16px;
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .content-card .card-body {
            padding: 24px;
        }
        
        .content-text {
            font-size: 1rem;
            line-height: 1.6;
            color: #334155;
        }
        
        .btn-complete {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: white;
            padding: 14px 40px;
            border-radius: 40px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-complete:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(168,85,247,0.3);
        }
        
        .btn-complete:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .lesson-nav {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
        
        .btn-nav {
            padding: 10px 24px;
            border-radius: 40px;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .btn-nav-prev {
            background: white;
            border: 1px solid #cbd5e1;
            color: #475569;
        }
        
        .btn-nav-prev:hover {
            background: #f8fafc;
            border-color: var(--primary);
        }
        
        .btn-nav-next {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: white;
        }
        
        .btn-nav-next:hover:not(.disabled) {
            transform: translateX(3px);
        }
        
        .btn-nav-next.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }
        
        @media (max-width: 768px) {
            .sidebar-lecons {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                width: 280px;
            }
            
            .sidebar-lecons.open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .toggle-sidebar {
                display: block;
                position: fixed;
                bottom: 20px;
                right: 20px;
                z-index: 1100;
                background: var(--primary);
                color: white;
                border: none;
                border-radius: 50%;
                width: 50px;
                height: 50px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            }
            
            .course-header {
                padding: 15px 20px;
            }
            
            .course-header h4 {
                font-size: 1rem;
            }
        }
        
        .toggle-sidebar {
            display: none;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, rgba(168,85,247,0.1), rgba(6,182,212,0.1));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .empty-icon i {
            font-size: 36px;
            color: var(--primary);
        }
        
        .toast-notification {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1100;
            background: #22c55e;
            color: white;
            padding: 12px 20px;
            border-radius: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .toast-notification.certificate-toast {
            background: linear-gradient(135deg, #f9a84b, #f7931e);
            color: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            z-index: 2000;
        }

        .toast-notification.certificate-toast button {
            color: #f7931e;
            font-weight: bold;
            background: white;
            border: none;
        }
    </style>
</head>
<body>

<!-- Sidebar des leçons -->
<div class="sidebar-lecons" id="sidebarLecons">
    <div class="course-sidebar-header">
        <div class="course-title-sidebar"><?= htmlspecialchars($cours['titre']) ?></div>
        <div class="course-meta">
            <span><i class="far fa-clock me-1"></i> <?= $cours['duree'] ?>h</span>
            <span><i class="fas fa-signal me-1"></i> <?= ucfirst($cours['niveau']) ?></span>
        </div>
        <div class="progress-global">
            <div class="progress-global-label">
                <span>Progression du cours</span>
                <span class="fw-bold" id="progressPercentage"><?= $pourcentage ?>%</span>
            </div>
            <div class="progress-global-bar">
                <div class="progress-global-fill" id="progressFill" style="width: <?= $pourcentage ?>%"></div>
            </div>
        </div>
    </div>
    
    <div class="lecons-list" id="leconsList">
        <?php foreach($lecons_array as $lecon): 
            $terminee = $pdo->prepare("SELECT termine FROM progres_eleves WHERE id_eleve = ? AND id_lecon = ?");
            $terminee->execute([$id_eleve, $lecon['id']]);
            $est_complete = $terminee->fetchColumn();
            $is_active = ($lecon['id'] == $lecon_id);
        ?>
        <a href="?id=<?= $cours_id ?>&lecon=<?= $lecon['id'] ?>" class="lecon-item <?= $is_active ? 'active' : '' ?> <?= $est_complete ? 'completed' : '' ?>" data-lecon-id="<?= $lecon['id'] ?>">
            <div class="lecon-icon <?= $est_complete ? 'completed' : ($is_active ? 'active-icon' : 'pending') ?>">
                <?php if($est_complete): ?>
                    <i class="fas fa-check"></i>
                <?php elseif($is_active): ?>
                    <i class="fas fa-play"></i>
                <?php else: ?>
                    <i class="fas fa-circle"></i>
                <?php endif; ?>
            </div>
           <!-- Dans la boucle d'affichage des leçons, vers la ligne 487 -->
            <div class="lecon-content">
                <div class="lecon-title"><?= htmlspecialchars($lecon['titre']) ?></div>
                <div class="lecon-duration">
                    <i class="far fa-clock me-1"></i> 
                    <?= isset($lecon['duree']) && $lecon['duree'] !== '' && $lecon['duree'] !== null ? $lecon['duree'] : '0' ?> min
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    
    <div class="p-3 border-top mt-auto">
        <a href="index.php" class="btn btn-outline-secondary w-100 rounded-pill">
            <i class="fas fa-arrow-left me-2"></i>Retour au tableau de bord
        </a>
    </div>
</div>

<!-- Contenu principal -->
<div class="main-content">
    <div class="course-header">
        <h4><i class="fas fa-play-circle me-2"></i><?= htmlspecialchars($lecon_actuelle['titre'] ?? 'Sélectionnez une leçon') ?></h4><a href="mes_cours.php" class="btn btn-outline btn-info">Fermer</a>
        <div class="progress-badge" id="progressBadge">
            <i class="fas fa-check-circle me-1"></i> <span id="leconsTerminees"><?= $lecons_terminees ?></span>/<span id="totalLecons"><?= $total_lecons ?></span> leçons
        </div>
    </div>
    
    <div class="p-4">
        <?php if($lecon_actuelle): ?>
            <!-- Vidéo -->
            <?php if($lecon_actuelle['video_url']): 
                $youtube_id = getYoutubeId($lecon_actuelle['video_url']);
            ?>
            <div class="video-wrapper mb-4">
                <div class="video-container">
                    <?php if($youtube_id): ?>
                        <iframe id="youtubePlayer" src="https://www.youtube.com/embed/<?= $youtube_id ?>?rel=0&modestbranding=1&showinfo=0&enablejsapi=1" frameborder="0" allowfullscreen></iframe>
                    <?php else: ?>
                        <video id="videoPlayer" controls>
                            <source src="<?= $lecon_actuelle['video_url'] ?>">
                        </video>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Contenu texte -->
            <div class="content-card card mb-4">
                <div class="card-body">
                    <div class="content-text">
                        <?= nl2br(htmlspecialchars($lecon_actuelle['contenu'])) ?>
                    </div>
                </div>
            </div>
            
            <!-- Navigation entre leçons -->
            <div class="lesson-nav">
                <?php if($prev_lecon): ?>
                    <a href="?id=<?= $cours_id ?>&lecon=<?= $prev_lecon['id'] ?>" class="btn btn-nav btn-nav-prev">
                        <i class="fas fa-chevron-left me-2"></i>Précédent
                    </a>
                <?php else: ?>
                    <div></div>
                <?php endif; ?>
                
                <?php if(!$est_terminee): ?>
                    <button class="btn btn-complete" id="btnMarquerTermine" onclick="marquerTermine(<?= $lecon_id ?>, <?= $cours_id ?>)">
                        <i class="fas fa-check-circle me-2"></i>Marquer comme terminé
                    </button>
                <?php else: ?>
                    <div class="alert alert-success py-2 px-4 mb-0 rounded-pill">
                        <i class="fas fa-check-circle me-2"></i>Leçon terminée
                    </div>
                <?php endif; ?>
                
                <?php if($next_lecon): ?>
                    <a href="?id=<?= $cours_id ?>&lecon=<?= $next_lecon['id'] ?>" class="btn btn-nav btn-nav-next" id="btnNextLesson">
                        Suivant<i class="fas fa-chevron-right ms-2"></i>
                    </a>
                <?php else: ?>
                    <div></div>
                <?php endif; ?>
            </div>
            
            <!-- Certification -->
            <?php if($pourcentage == 100): 
                $certificat = $pdo->prepare("SELECT * FROM certificats WHERE id_eleve = ? AND id_cours = ?");
                $certificat->execute([$id_eleve, $cours_id]);
                if(!$certificat->fetch()):
            ?>
            <div class="alert alert-success text-center mt-4" style="background: linear-gradient(135deg, #dcfce7, #bbf7d0); border: none;">
                <i class="fas fa-trophy fa-2x mb-2"></i>
                <h5 class="fw-bold">Félicitations ! Vous avez terminé tous les modules !</h5>
                <p class="mb-3">Vous pouvez maintenant télécharger votre certificat de réussite.</p>
                <button class="btn btn-success rounded-pill px-4" onclick="genererCertificat(<?= $cours_id ?>)">
                    <i class="fas fa-certificate me-2"></i>Obtenir mon certificat
                </button>
            </div>
            <?php endif; endif; ?>
            
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <h5 class="mb-2">Sélectionnez une leçon pour commencer</h5>
                <p class="text-muted">Choisissez une leçon dans le menu de gauche</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<button class="toggle-sidebar" id="toggleSidebar" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://www.youtube.com/iframe_api"></script>
<script>
// Variables pour YouTube API
var player;
var videoCompleted = false;

// Initialisation du lecteur YouTube
function onYouTubeIframeAPIReady() {
    var iframe = document.getElementById('youtubePlayer');
    if(iframe) {
        player = new YT.Player('youtubePlayer', {
            events: {
                'onStateChange': onPlayerStateChange
            }
        });
    }
}

// Détection de fin de vidéo YouTube
function onPlayerStateChange(event) {
    // État 0 = vidéo terminée
    if(event.data == 0 && !videoCompleted) {
        videoCompleted = true;
        // Activer automatiquement le bouton "Marquer comme terminé"
        autoMarkComplete();
    }
}

// Détection de fin de vidéo HTML5
document.addEventListener('DOMContentLoaded', function() {
    var videoPlayer = document.getElementById('videoPlayer');
    if(videoPlayer) {
        videoPlayer.addEventListener('ended', function() {
            if(!videoCompleted) {
                videoCompleted = true;
                autoMarkComplete();
            }
        });
    }
});

// Fonction pour marquer automatiquement comme terminé à la fin de la vidéo
// Fonction pour marquer une leçon comme terminée
function marquerTermine(leconId, coursId) {
    var btn = document.getElementById('btnMarquerTermine');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Traitement...';
    
    $.post('../ajax/marquer_termine.php', { lecon_id: leconId, cours_id: coursId }, function(response) {
        if(response.success) {
            // Mettre à jour l'affichage
            document.getElementById('leconsTerminees').innerText = response.terminees;
            document.getElementById('progressPercentage').innerText = response.pourcentage + '%';
            document.getElementById('progressFill').style.width = response.pourcentage + '%';
            
            // Mettre à jour l'icône de la leçon dans la sidebar
            var leconItem = document.querySelector('.lecon-item[data-lecon-id="' + leconId + '"]');
            if(leconItem) {
                leconItem.classList.add('completed');
                var iconDiv = leconItem.querySelector('.lecon-icon');
                if(iconDiv) {
                    iconDiv.classList.remove('pending', 'active-icon');
                    iconDiv.classList.add('completed');
                    iconDiv.innerHTML = '<i class="fas fa-check"></i>';
                }
            }
            
            // Remplacer le bouton par un message de succès
            var container = btn.parentElement;
            var newDiv = document.createElement('div');
            newDiv.className = 'alert alert-success py-2 px-4 mb-0 rounded-pill';
            newDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i>Leçon terminée';
            btn.remove();
            container.appendChild(newDiv);
            
            // Activer le bouton suivant
            var btnNext = document.getElementById('btnNextLesson');
            if(btnNext) {
                btnNext.classList.remove('disabled');
                btnNext.style.pointerEvents = 'auto';
                btnNext.style.opacity = '1';
            }
            
            // === NOUVEAU : Vérifier si un certificat a été généré ===
            if(response.certificat_genere) {
                showCertificateNotification(coursId);
            } else {
                showToast('✅ Leçon marquée comme terminée !');
            }
            
            // Redirection automatique vers la leçon suivante après 2 secondes
            if(btnNext && btnNext.href && !response.certificat_genere) {
                setTimeout(function() {
                    window.location.href = btnNext.href;
                }, 2000);
            }
        } else {
            alert('Erreur: ' + response.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Marquer comme terminé';
        }
    }, 'json').fail(function() {
        alert('Erreur de connexion au serveur');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Marquer comme terminé';
    });
}

// Fonction pour afficher la notification de certificat
function showCertificateNotification(coursId) {
    var toast = document.createElement('div');
    toast.className = 'toast-notification certificate-toast';
    toast.style.background = 'linear-gradient(135deg, #f9a84b, #f7931e)';
    toast.style.minWidth = '350px';
    toast.innerHTML = `
        <i class="fas fa-certificate fa-2x me-3"></i>
        <div>
            <strong>🎉 Félicitations !</strong><br>
            Vous avez terminé ce cours avec succès !<br>
            <small>Votre certificat est prêt à être téléchargé.</small>
            <button class="btn btn-sm btn-light mt-2" onclick="window.open('../ajax/generer_certificat.php?cours_id=' + coursId, '_blank')">
                <i class="fas fa-download"></i> Télécharger mon certificat
            </button>
        </div>
    `;
    document.body.appendChild(toast);
    
    // Afficher aussi une alerte de succès
    setTimeout(function() {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.5s';
        setTimeout(function() {
            toast.remove();
        }, 500);
    }, 10000);
}

// Afficher une notification toast
function showToast(message) {
    var toast = document.createElement('div');
    toast.className = 'toast-notification';
    toast.innerHTML = '<i class="fas fa-check-circle"></i> ' + message;
    document.body.appendChild(toast);
    setTimeout(function() {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s';
        setTimeout(function() {
            toast.remove();
        }, 300);
    }, 3000);
}

// Fonction pour marquer une leçon comme terminée
function marquerTermine(leconId, coursId) {
    var btn = document.getElementById('btnMarquerTermine');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Traitement...';
    
    $.post('../ajax/marquer_termine.php', { lecon_id: leconId, cours_id: coursId }, function(response) {
        if(response.success) {
            // Mettre à jour l'affichage
            document.getElementById('leconsTerminees').innerText = response.terminees;
            document.getElementById('progressPercentage').innerText = response.pourcentage + '%';
            document.getElementById('progressFill').style.width = response.pourcentage + '%';
            
            // Mettre à jour l'icône de la leçon dans la sidebar
            var leconItem = document.querySelector('.lecon-item[data-lecon-id="' + leconId + '"]');
            if(leconItem) {
                leconItem.classList.add('completed');
                var iconDiv = leconItem.querySelector('.lecon-icon');
                if(iconDiv) {
                    iconDiv.classList.remove('pending', 'active-icon');
                    iconDiv.classList.add('completed');
                    iconDiv.innerHTML = '<i class="fas fa-check"></i>';
                }
            }
            
            // Remplacer le bouton par un message de succès
            var container = btn.parentElement;
            var newDiv = document.createElement('div');
            newDiv.className = 'alert alert-success py-2 px-4 mb-0 rounded-pill';
            newDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i>Leçon terminée';
            btn.remove();
            container.appendChild(newDiv);
            
            // Activer le bouton suivant s'il existe et le désactiver
            var btnNext = document.getElementById('btnNextLesson');
            if(btnNext) {
                btnNext.classList.remove('disabled');
                btnNext.style.pointerEvents = 'auto';
                btnNext.style.opacity = '1';
            }
            
            showToast('✅ Leçon marquée comme terminée !');
            
            // Redirection automatique vers la leçon suivante après 2 secondes
            if(btnNext && btnNext.href) {
                setTimeout(function() {
                    window.location.href = btnNext.href;
                }, 2000);
            }
        } else {
            alert('Erreur: ' + response.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Marquer comme terminé';
        }
    }, 'json').fail(function() {
        alert('Erreur de connexion au serveur');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Marquer comme terminé';
    });
}

function genererCertificat(coursId) {
    window.open('../ajax/generer_certificat.php?cours_id=' + coursId, '_blank');
}

function toggleSidebar() {
    document.getElementById('sidebarLecons').classList.toggle('open');
}

// Désactiver le bouton suivant au chargement si la leçon n'est pas terminée
document.addEventListener('DOMContentLoaded', function() {
    var btnNext = document.getElementById('btnNextLesson');
    var estTerminee = <?= $est_terminee ? 'true' : 'false' ?>;
    
    if(btnNext && !estTerminee) {
        btnNext.classList.add('disabled');
        btnNext.style.pointerEvents = 'none';
        btnNext.style.opacity = '0.5';
    }
});
</script>
</body>
</html>