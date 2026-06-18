<?php
require 'config/config.php';

// Configuration de la pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12; // Nombre d'élèves par page (adapté pour l'affichage en cartes)
$offset = ($page - 1) * $limit;

// Compter le nombre total d'élèves
$total_sql = "SELECT COUNT(*) FROM eleves";
$total_stmt = $pdo->query($total_sql);
$total_eleves = $total_stmt->fetchColumn();
$total_pages = ceil($total_eleves / $limit);

// Récupération des écoles distinctes pour le filtre
$sql_ecoles = "SELECT DISTINCT p.nom_ecole 
               FROM partenaires p 
               JOIN eleves e ON e.id_partenaire = p.id
               ORDER BY p.nom_ecole ASC";
$stmt_ecoles = $pdo->query($sql_ecoles);
$ecoles = $stmt_ecoles->fetchAll(PDO::FETCH_COLUMN);

// Requête élèves avec pagination
$sql = "SELECT e.*, p.nom_ecole 
        FROM eleves e 
        JOIN partenaires p ON e.id_partenaire = p.id 
        ORDER BY e.date_inscription DESC 
        LIMIT $limit OFFSET $offset";
$stmt = $pdo->query($sql);
$eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fonction utilitaire pour photo
function photoEleve($photo) {
    if (!empty($photo)) {
        $path = __DIR__ . "/uploads/eleves/" . $photo;
        if (is_file($path)) {
            return "uploads/eleves/" . rawurlencode($photo);
        }
    }
    return "https://via.placeholder.com/400x200?text=Élève";
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nos Élèves - CSGUINEE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="img/favicon/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f5f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
        }
        
        .card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        
        .badge-m, .badge-f {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-m {
            background: linear-gradient(135deg, #4a90e2, #357abd);
            color: white;
        }
        
        .badge-f {
            background: linear-gradient(135deg, #e84393, #c2185b);
            color: white;
        }
        
        .toolbar {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .search-box input, .filter-box select {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding: 10px 15px;
            transition: all 0.3s;
        }
        
        .search-box input:focus, .filter-box select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        /* Pagination styles */
        .pagination {
            margin-top: 30px;
            justify-content: center;
        }
        
        .pagination .page-link {
            color: #667eea;
            border-radius: 10px;
            margin: 0 3px;
            transition: 0.3s;
            border: none;
            padding: 8px 16px;
        }
        
        .pagination .page-link:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: translateY(-2px);
        }
        
        .pagination .active .page-link {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .pagination-info {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }
        
        .modal-img {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .detail-list {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
        }
        
        .detail-list li {
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .detail-list li:last-child {
            border-bottom: none;
        }
        
        @media (max-width: 768px) {
            .toolbar .row {
                gap: 10px;
            }
            
            .card-img-top {
                height: 180px;
            }
            
            .pagination .page-link {
                padding: 6px 12px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="mb-0"><i class="fas fa-users me-2"></i>Nos Élèves</h2>
                <p class="mb-0 opacity-75 mt-2"><?= $total_eleves ?> élèves inscrits</p>
            </div>
            <a href="index.php" class="btn btn-light rounded-pill">
                <i class="fas fa-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>
</div>

<div class="container">
    <!-- Barre d'outils avec recherche et filtre -->
    <div class="toolbar">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="search-box">
                    <label class="form-label fw-semibold mb-2">
                        <i class="fas fa-search me-1"></i>Rechercher un élève
                    </label>
                    <input type="text" id="searchInput" class="form-control" placeholder="Nom, prénom, école...">
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="filter-box">
                    <label class="form-label fw-semibold mb-2">
                        <i class="fas fa-filter me-1"></i>Filtrer par école
                    </label>
                    <select id="ecoleFilter" class="form-select">
                        <option value="">Toutes les écoles</option>
                        <?php foreach ($ecoles as $ecole): ?>
                            <option value="<?= htmlspecialchars(strtolower($ecole)) ?>"><?= htmlspecialchars($ecole) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des élèves en cartes -->
    <div class="row g-4" id="eleveList">
        <?php if (count($eleves) > 0): ?>
            <?php foreach ($eleves as $e): ?>
                <div class="col-12 col-sm-6 col-lg-4 eleve-item" 
                     data-ecole="<?= htmlspecialchars(strtolower($e['nom_ecole'])) ?>"
                     data-nom="<?= htmlspecialchars(strtolower($e['nom'])) ?>"
                     data-prenom="<?= htmlspecialchars(strtolower($e['prenom'])) ?>">
                    <div class="card shadow-sm h-100">
                        <img src="<?= photoEleve($e['photo'] ?? null) ?>" class="card-img-top" alt="Photo de <?= htmlspecialchars($e['prenom']) ?>">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold mb-2"><?= htmlspecialchars($e['prenom'] . " " . $e['nom']) ?></h5>
                            <p class="card-text text-muted mb-2">
                                <i class="text-black text-uppercase me-1">Ecole</i><?= htmlspecialchars($e['nom_ecole']) ?>
                            </p>
                            <p class="card-text mb-3">
                                <span class="badge-<?= $e['sexe'] == 'M' ? 'm' : 'f' ?>">
                                    <i class="fas <?= $e['sexe'] == 'M' ? 'fa-mars' : 'fa-venus' ?> me-1"></i>
                                    <?= $e['sexe'] == 'M' ? 'Masculin' : 'Féminin' ?>
                                </span>
                            </p>
                            <button class="btn btn-primary btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#detail<?= $e['id'] ?>">
                                <i class="fas fa-eye me-1"></i>Voir détails
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal détails amélioré -->
                <div class="modal fade" id="detail<?= $e['id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-gradient" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                                <h5 class="modal-title">
                                    <i class="fas fa-user-graduate me-2"></i>
                                    <?= htmlspecialchars($e['prenom'] . " " . $e['nom']) ?>
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <img src="<?= photoEleve($e['photo'] ?? null) ?>" class="img-fluid modal-img mb-3" alt="Photo élève">
                                        <div class="mt-2">
                                            <span class="badge-<?= $e['sexe'] == 'M' ? 'm' : 'f' ?> d-inline-block">
                                                <i class="fas <?= $e['sexe'] == 'M' ? 'fa-mars' : 'fa-venus' ?> me-1"></i>
                                                <?= $e['sexe'] == 'M' ? 'Masculin' : 'Féminin' ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <ul class="list-unstyled detail-list">
                                            <li><strong><i class="fas fa-user me-2"></i>Nom complet :</strong> <?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?></li>
                                            <li><strong><i class="fas fa-calendar-alt me-2"></i>Date de naissance :</strong> <?= date('d/m/Y', strtotime($e['date_naissance'])) ?></li>
                                            <li><strong><i class="fas fa-envelope me-2"></i>Email :</strong> <?= htmlspecialchars($e['email']) ?></li>
                                            <li><strong><i class="fas fa-phone me-2"></i>Téléphone :</strong> <?= htmlspecialchars($e['telephone']) ?></li>
                                            <li><strong><i class="fas fa-home me-2"></i>Adresse :</strong> <?= htmlspecialchars($e['adresse']) ?></li>
                                            <li><strong><i class="fas fa-school me-2"></i>École :</strong> <?= htmlspecialchars($e['nom_ecole']) ?></li>
                                            <li><strong><i class="fas fa-calendar-check me-2"></i>Date inscription :</strong> <?= date('d/m/Y', strtotime($e['date_inscription'])) ?></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i>Fermer
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-user-graduate fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Aucun élève enregistré</h4>
                    <p>Commencez par ajouter des élèves à la plateforme.</p>
                    <a href="ajouter_eleve.php" class="btn btn-primary rounded-pill mt-2">
                        <i class="fas fa-plus me-2"></i>Ajouter un élève
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1 && count($eleves) > 0): ?>
        <nav aria-label="Pagination">
            <ul class="pagination">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=1" aria-label="Première">
                        <i class="fas fa-angle-double-left"></i>
                    </a>
                </li>
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page - 1 ?>" aria-label="Précédent">
                        <i class="fas fa-angle-left"></i>
                    </a>
                </li>
                <?php
                $start = max(1, $page - 2);
                $end = min($total_pages, $page + 2);
                
                if ($start > 1) {
                    echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
                    if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
                
                for ($i = $start; $i <= $end; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor;
                
                if ($end < $total_pages) {
                    if ($end < $total_pages - 1) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    echo '<li class="page-item"><a class="page-link" href="?page=' . $total_pages . '">' . $total_pages . '</a></li>';
                }
                ?>
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?>" aria-label="Suivant">
                        <i class="fas fa-angle-right"></i>
                    </a>
                </li>
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $total_pages ?>" aria-label="Dernière">
                        <i class="fas fa-angle-double-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="pagination-info">
            <i class="fas fa-chart-line me-1"></i>
            Affichage de <?= $offset + 1 ?> à <?= min($offset + $limit, $total_eleves) ?> sur <?= $total_eleves ?> élèves
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Fonction de filtrage combinée (recherche + école)
function filterEleves() {
    let search = document.getElementById("searchInput").value.toLowerCase();
    let ecole = document.getElementById("ecoleFilter").value;
    let items = document.querySelectorAll(".eleve-item");
    let visibleCount = 0;

    items.forEach(function(item) {
        let nom = item.getAttribute("data-nom") || "";
        let prenom = item.getAttribute("data-prenom") || "";
        let text = nom + " " + prenom + " " + item.innerText.toLowerCase();
        let itemEcole = item.getAttribute("data-ecole");

        let matchSearch = text.includes(search);
        let matchEcole = ecole === "" || itemEcole === ecole;

        if (matchSearch && matchEcole) {
            item.style.display = "";
            visibleCount++;
        } else {
            item.style.display = "none";
        }
    });
    
    // Mise à jour du compteur d'affichage
    const infoDiv = document.querySelector('.pagination-info');
    const totalEleves = <?= $total_eleves ?>;
    
    if (infoDiv) {
        if (visibleCount > 0 && (search !== "" || ecole !== "")) {
            infoDiv.innerHTML = `<i class="fas fa-chart-line me-1"></i>Affichage de ${visibleCount} résultat(s) sur ${visibleCount} (filtré)`;
        } else if (visibleCount === 0 && (search !== "" || ecole !== "")) {
            infoDiv.innerHTML = `<i class="fas fa-chart-line me-1"></i>Aucun résultat trouvé`;
        } else {
            infoDiv.innerHTML = `<i class="fas fa-chart-line me-1"></i>Affichage de <?= $offset + 1 ?> à <?= min($offset + $limit, $total_eleves) ?> sur <?= $total_eleves ?> élèves`;
        }
    }
}

// Événements de filtrage
document.getElementById("searchInput").addEventListener("keyup", filterEleves);
document.getElementById("ecoleFilter").addEventListener("change", filterEleves);

// Animation au chargement
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
</body>
</html>