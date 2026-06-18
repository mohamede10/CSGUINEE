<?php
require 'config/config.php';

// Configuration de la pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12; // Nombre de partenaires par page
$offset = ($page - 1) * $limit;

// Compter le nombre total de partenaires
$total_sql = "SELECT COUNT(*) FROM partenaires";
$total_stmt = $pdo->query($total_sql);
$total_partenaires = $total_stmt->fetchColumn();
$total_pages = ceil($total_partenaires / $limit);

// Récupération des communes distinctes pour le filtre
$sql_communes = "SELECT DISTINCT commune FROM partenaires ORDER BY commune ASC";
$stmt_communes = $pdo->query($sql_communes);
$communes = $stmt_communes->fetchAll(PDO::FETCH_COLUMN);

// Requête partenaires avec pagination
$sql = "SELECT * FROM partenaires ORDER BY date_inscription DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->query($sql);
$partenaires = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fonction utilitaire pour le logo
function logoPartenaire($logo) {
    if (!empty($logo)) {
        $path = __DIR__ . "/uploads/logos/" . $logo;
        if (is_file($path)) {
            return "uploads/logos/" . rawurlencode($logo);
        }
    }
    return "https://via.placeholder.com/400x200?text=École+Partenaire";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nos Partenaires - CSGUINEE</title>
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
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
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
            background: #f0f0f0;
        }
        
        .badge-partenaire {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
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
            border-color: #43e97b;
            box-shadow: 0 0 0 0.2rem rgba(67, 233, 123, 0.25);
        }
        
        .btn-partenaire {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            transition: 0.3s;
        }
        
        .btn-partenaire:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 233, 123, 0.3);
            color: white;
        }
        
        /* Pagination styles */
        .pagination {
            margin-top: 30px;
            justify-content: center;
        }
        
        .pagination .page-link {
            color: #43e97b;
            border-radius: 10px;
            margin: 0 3px;
            transition: 0.3s;
            border: none;
            padding: 8px 16px;
        }
        
        .pagination .page-link:hover {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            color: white;
            transform: translateY(-2px);
        }
        
        .pagination .active .page-link {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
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
            max-height: 200px;
            object-fit: cover;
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
        
        .stat-badge {
            background: white;
            padding: 5px 10px;
            border-radius: 10px;
            font-size: 14px;
            margin: 3px;
            display: inline-block;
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
            
            .btn-partenaire {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="mb-0"><i class="fas fa-handshake me-2"></i>Nos Écoles Partenaires</h2>
                <p class="mb-0 opacity-75 mt-2"><?= $total_partenaires ?> écoles partenaires</p>
            </div>
            <a href="index.php" class="btn btn-light rounded-pill">
                <i class="fas fa-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>
</div>

<div class="container">
    <!-- Barre d'outils avec recherche, filtre et bouton -->
    <div class="toolbar">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <div class="search-box">
                    <label class="form-label fw-semibold mb-2">
                        <i class="fas fa-search me-1"></i>Rechercher une école
                    </label>
                    <input type="text" id="searchInput" class="form-control" placeholder="Nom, fondateur, quartier...">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="filter-box">
                    <label class="form-label fw-semibold mb-2">
                        <i class="fas fa-filter me-1"></i>Filtrer par commune
                    </label>
                    <select id="communeFilter" class="form-select">
                        <option value="">Toutes les communes</option>
                        <?php foreach ($communes as $commune): ?>
                            <option value="<?= htmlspecialchars(strtolower($commune)) ?>"><?= htmlspecialchars($commune) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <a href="inscription_parte.php" class="btn-partenaire d-block text-center text-decoration-none">
                    <i class="fas fa-plus me-2"></i>Je veux être partenaire
                </a>
            </div>
        </div>
    </div>

    <!-- Liste des partenaires en cartes -->
    <div class="row g-4" id="partenaireList">
        <?php if (!empty($partenaires)): ?>
            <?php foreach ($partenaires as $p): ?>
                <div class="col-12 col-sm-6 col-lg-4 partenaire-item" 
                     data-commune="<?= htmlspecialchars(strtolower($p['commune'])) ?>"
                     data-nom="<?= htmlspecialchars(strtolower($p['nom_ecole'])) ?>"
                     data-fondateur="<?= htmlspecialchars(strtolower($p['fondateur'])) ?>">
                    <div class="card shadow-sm h-100">
                        <img src="<?= logoPartenaire($p['logo'] ?? null) ?>" class="card-img-top" alt="Logo de <?= htmlspecialchars($p['nom_ecole']) ?>">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold mb-2"><?= htmlspecialchars($p['nom_ecole']) ?></h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-user-tie me-1"></i><?= htmlspecialchars($p['fondateur']) ?>
                            </p>
                            <p class="card-text mb-3">
                                <span class="badge-partenaire">
                                    <i class="fas fa-graduation-cap me-1"></i><?= htmlspecialchars($p['effectif']) ?> élèves
                                </span>
                            </p>
                            <button class="btn btn-success btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#detail<?= $p['id'] ?>">
                                <i class="fas fa-eye me-1"></i>Voir détails
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal détails amélioré -->
                <div class="modal fade" id="detail<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-gradient" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white;">
                                <h5 class="modal-title">
                                    <i class="fas fa-school me-2"></i>
                                    <?= htmlspecialchars($p['nom_ecole']) ?>
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <img src="<?= logoPartenaire($p['logo'] ?? null) ?>" class="img-fluid modal-img mb-3" alt="Logo école">
                                        <div class="mt-2">
                                            <span class="badge-partenaire d-inline-block">
                                                <i class="fas fa-graduation-cap me-1"></i><?= htmlspecialchars($p['effectif']) ?> élèves
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <ul class="list-unstyled detail-list">
                                            <li><strong><i class="fas fa-building me-2"></i>Nom de l'école :</strong> <?= htmlspecialchars($p['nom_ecole']) ?></li>
                                            <li><strong><i class="fas fa-user-tie me-2"></i>Fondateur :</strong> <?= htmlspecialchars($p['fondateur']) ?></li>
                                            <li><strong><i class="fas fa-envelope me-2"></i>Email :</strong> <?= htmlspecialchars($p['email_ecole']) ?></li>
                                            <li><strong><i class="fas fa-phone me-2"></i>Téléphone :</strong> <?= htmlspecialchars($p['telephone']) ?></li>
                                            <li><strong><i class="fas fa-map-marker-alt me-2"></i>Commune :</strong> <?= htmlspecialchars($p['commune']) ?></li>
                                            <li><strong><i class="fas fa-location-dot me-2"></i>Quartier :</strong> <?= htmlspecialchars($p['quartier']) ?></li>
                                            <?php if (!empty($p['site_web'])): ?>
                                                <li><strong><i class="fas fa-globe me-2"></i>Site web :</strong> 
                                                    <a href="<?= htmlspecialchars($p['site_web']) ?>" target="_blank" class="text-decoration-none">
                                                        <?= htmlspecialchars($p['site_web']) ?> <i class="fas fa-external-link-alt ms-1"></i>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                            <li><strong><i class="fas fa-calendar-check me-2"></i>Date d'inscription :</strong> <?= date('d/m/Y', strtotime($p['date_inscription'])) ?></li>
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
                    <i class="fas fa-handshake fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Aucune école partenaire enregistrée</h4>
                    <p>Soyez le premier à devenir partenaire de CSGUINEE !</p>
                    <a href="inscription_parte.php" class="btn-partenaire d-inline-block text-center text-decoration-none mt-2">
                        <i class="fas fa-plus me-2"></i>Devenir partenaire
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1 && !empty($partenaires)): ?>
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
            Affichage de <?= $offset + 1 ?> à <?= min($offset + $limit, $total_partenaires) ?> sur <?= $total_partenaires ?> écoles partenaires
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Fonction de filtrage combinée (recherche + commune)
function filterPartners() {
    let search = document.getElementById("searchInput").value.toLowerCase();
    let commune = document.getElementById("communeFilter").value;
    let items = document.querySelectorAll(".partenaire-item");
    let visibleCount = 0;

    items.forEach(function(item) {
        let nom = item.getAttribute("data-nom") || "";
        let fondateur = item.getAttribute("data-fondateur") || "";
        let text = nom + " " + fondateur + " " + item.innerText.toLowerCase();
        let itemCommune = item.getAttribute("data-commune");

        let matchSearch = text.includes(search);
        let matchCommune = commune === "" || itemCommune === commune;

        if (matchSearch && matchCommune) {
            item.style.display = "";
            visibleCount++;
        } else {
            item.style.display = "none";
        }
    });
    
    // Mise à jour du compteur d'affichage
    const infoDiv = document.querySelector('.pagination-info');
    const totalPartenaires = <?= $total_partenaires ?>;
    
    if (infoDiv) {
        if (visibleCount > 0 && (search !== "" || commune !== "")) {
            infoDiv.innerHTML = `<i class="fas fa-chart-line me-1"></i>Affichage de ${visibleCount} résultat(s) sur ${visibleCount} (filtré)`;
        } else if (visibleCount === 0 && (search !== "" || commune !== "")) {
            infoDiv.innerHTML = `<i class="fas fa-chart-line me-1"></i>Aucun résultat trouvé`;
        } else {
            infoDiv.innerHTML = `<i class="fas fa-chart-line me-1"></i>Affichage de <?= $offset + 1 ?> à <?= min($offset + $limit, $total_partenaires) ?> sur <?= $total_partenaires ?> écoles partenaires`;
        }
    }
}

// Événements de filtrage
document.getElementById("searchInput").addEventListener("keyup", filterPartners);
document.getElementById("communeFilter").addEventListener("change", filterPartners);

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