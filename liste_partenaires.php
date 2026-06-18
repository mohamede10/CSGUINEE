<?php
require 'config/config.php';

// Configuration de la pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10; // Nombre de partenaires par page
$offset = ($page - 1) * $limit;

// Vérifier si demande d'export Excel
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    // Requête partenaires (tous pour l'export)
    $sql = "SELECT id, nom_ecole, email_ecole, commune, quartier, effectif, telephone, fondateur, site_web, date_inscription, valide 
            FROM partenaires 
            ORDER BY date_inscription DESC";
    $stmt = $pdo->query($sql);
    $partenaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Nom du fichier
    $filename = 'partenaires_' . date('Y-m-d') . '.xls';
    
    // En-têtes HTTP pour Excel
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    // Création du tableau Excel
    echo '<table border="1">';
    echo '<tr>';
    echo '<th>ID</th>';
    echo '<th>Nom école</th>';
    echo '<th>Email</th>';
    echo '<th>Commune</th>';
    echo '<th>Quartier</th>';
    echo '<th>Effectif</th>';
    echo '<th>Téléphone</th>';
    echo '<th>Fondateur</th>';
    echo '<th>Site web</th>';
    echo '<th>Statut</th>';
    echo '<th>Date inscription</th>';
    echo '</tr>';
    
    foreach ($partenaires as $p) {
        $statut = $p['valide'] == 'valide' ? 'Validé' : ($p['valide'] == 'rejete' ? 'Rejeté' : 'En attente');
        echo '<tr>';
        echo '<td>' . $p['id'] . '</td>';
        echo '<td>' . $p['nom_ecole'] . '</td>';
        echo '<td>' . $p['email_ecole'] . '</td>';
        echo '<td>' . $p['commune'] . '</td>';
        echo '<td>' . $p['quartier'] . '</td>';
        echo '<td>' . $p['effectif'] . '</td>';
        echo '<td>' . $p['telephone'] . '</td>';
        echo '<td>' . $p['fondateur'] . '</td>';
        echo '<td>' . $p['site_web'] . '</td>';
        echo '<td>' . $statut . '</td>';
        echo '<td>' . date('d/m/Y', strtotime($p['date_inscription'])) . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    exit;
}

// Compter le nombre total de partenaires
$total_sql = "SELECT COUNT(*) FROM partenaires";
$total_stmt = $pdo->query($total_sql);
$total_partenaires = $total_stmt->fetchColumn();
$total_pages = ceil($total_partenaires / $limit);

// Requête partenaires avec pagination
$sql = "SELECT * FROM partenaires ORDER BY date_inscription DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->query($sql);
$partenaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Partenaires - CSGUINEE</title>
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
        
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .table thead th {
            background: #667eea;
            color: white;
            font-weight: 600;
            border: none;
            padding: 12px;
        }
        
        .table tbody tr:hover {
            background: #f8f9ff;
        }
        
        .table td {
            vertical-align: middle;
            padding: 10px;
        }
        
        .logo {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
        }
        
        .badge-valide {
            background: #28a745;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }
        
        .badge-attente {
            background: #ffc107;
            color: #333;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }
        
        .badge-rejete {
            background: #dc3545;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }
        
        .search-box {
            margin-bottom: 20px;
            max-width: 300px;
        }
        
        .search-box input {
            border-radius: 20px;
            padding: 8px 15px;
            border: 1px solid #ddd;
        }
        
        .btn-excel {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            transition: 0.3s;
        }
        
        .btn-excel:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        /* Pagination styles */
        .pagination {
            margin-top: 20px;
            justify-content: center;
        }
        
        .pagination .page-link {
            color: #667eea;
            border-radius: 10px;
            margin: 0 3px;
            transition: 0.3s;
        }
        
        .pagination .page-link:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-color: #667eea;
        }
        
        .pagination .active .page-link {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-color: #667eea;
            color: white;
        }
        
        .pagination .disabled .page-link {
            color: #ccc;
            background: #f8f9fa;
        }
        
        .pagination-info {
            text-align: center;
            margin-top: 15px;
            color: #666;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .toolbar {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-box {
                max-width: 100%;
            }
            
            .table thead {
                display: none;
            }
            
            .table tbody tr {
                display: block;
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 10px;
            }
            
            .table tbody td {
                display: flex;
                justify-content: space-between;
                border: none;
                border-bottom: 1px solid #eee;
            }
            
            .table tbody td:before {
                content: attr(data-label);
                font-weight: 600;
                color: #667eea;
                width: 40%;
            }
            
            .table tbody td:last-child {
                border-bottom: none;
            }
            
            .pagination {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>

<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0"><i class="fas fa-handshake me-2"></i>Liste des partenaires</h2>
                <p class="mb-0 opacity-75"><?= $total_partenaires ?> partenaires inscrits</p>
            </div>
            <a href="dashboard_admin.php" class="btn btn-light">
                <i class="fas fa-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>
</div>

<div class="container">
    <div class="table-container">
        <!-- Barre d'outils avec recherche et export Excel -->
        <div class="toolbar">
            <div class="search-box">
                <input type="text" id="searchInput" class="form-control" placeholder="🔍 Rechercher un partenaire...">
            </div>
            <div>
                <button onclick="exportToExcel()" class="btn-excel">
                    <i class="fas fa-file-excel me-2"></i>Télécharger Excel
                </button>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover" id="partenairesTable">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Logo</th>
                        <th>École</th>
                        <th>Contact</th>
                        <th>Localisation</th>
                        <th>Effectif</th>
                        <th>Statut</th>
                        <th>Inscription</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($partenaires) > 0): ?>
                        <?php 
                        $numero = $offset + 1;
                        foreach ($partenaires as $p): 
                            $statut_class = '';
                            $statut_texte = '';
                            if ($p['valide'] == 'valide') {
                                $statut_class = 'badge-valide';
                                $statut_texte = 'Validé';
                            } elseif ($p['valide'] == 'rejete') {
                                $statut_class = 'badge-rejete';
                                $statut_texte = 'Rejeté';
                            } else {
                                $statut_class = 'badge-attente';
                                $statut_texte = 'En attente';
                            }
                        ?>
                            <tr>
                                <td data-label="N°"><?= $numero++ ?></td>
                                <td data-label="Logo">
                                    <?php if (!empty($p['logo']) && file_exists('uploads/partenaires/' . $p['logo'])): ?>
                                        <img src="uploads/partenaires/<?= htmlspecialchars($p['logo']) ?>" class="logo" alt="Logo">
                                    <?php elseif (!empty($p['image']) && file_exists('uploads/' . $p['image'])): ?>
                                        <img src="uploads/<?= htmlspecialchars($p['image']) ?>" class="logo" alt="Logo">
                                    <?php else: ?>
                                        <div class="logo bg-secondary text-white d-inline-flex align-items-center justify-content-center rounded" style="width:40px;height:40px">
                                            <i class="fas fa-school"></i>
                                        </div>
                                    <?php endif; ?>
                                 </div>
                                <td data-label="École">
                                    <strong><?= htmlspecialchars($p['nom_ecole']) ?></strong><br>
                                    <small class="text-muted">Fondateur: <?= htmlspecialchars($p['fondateur']) ?></small>
                                 </div>
                                <td data-label="Contact">
                                    <?php if($p['telephone']): ?><?= htmlspecialchars($p['telephone']) ?><br><?php endif; ?>
                                    <?php if($p['email_ecole']): ?><?= htmlspecialchars($p['email_ecole']) ?><?php endif; ?>
                                    <?php if(!$p['telephone'] && !$p['email_ecole']): ?>-<?php endif; ?>
                                 </div>
                                <td data-label="Localisation">
                                    <?= htmlspecialchars($p['commune']) ?><br>
                                    <small><?= htmlspecialchars($p['quartier']) ?></small>
                                 </div>
                                <td data-label="Effectif" class="text-center">
                                    <span class="badge bg-primary rounded-pill"><?= $p['effectif'] ?> élèves</span>
                                 </div>
                                <td data-label="Statut">
                                    <span class="<?= $statut_class ?>">
                                        <i class="fas <?= $p['valide'] == 'valide' ? 'fa-check-circle' : ($p['valide'] == 'rejete' ? 'fa-times-circle' : 'fa-clock') ?> me-1"></i>
                                        <?= $statut_texte ?>
                                    </span>
                                 </div>
                                <td data-label="Inscription">
                                    <?= date('d/m/Y', strtotime($p['date_inscription'])) ?>
                                 </div>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-handshake fa-3x text-muted mb-2"></i>
                                <p>Aucun partenaire enregistré</p>
                                <a href="inscription_parte.php" class="btn btn-primary btn-sm">Ajouter un partenaire</a>
                             </div>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Pagination">
            <ul class="pagination">
                <!-- Première page -->
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=1" aria-label="Première">
                        <i class="fas fa-angle-double-left"></i>
                    </a>
                </li>
                
                <!-- Page précédente -->
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page - 1 ?>" aria-label="Précédent">
                        <i class="fas fa-angle-left"></i>
                    </a>
                </li>
                
                <!-- Numéros de pages -->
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
                
                <!-- Page suivante -->
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?>" aria-label="Suivant">
                        <i class="fas fa-angle-right"></i>
                    </a>
                </li>
                
                <!-- Dernière page -->
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $total_pages ?>" aria-label="Dernière">
                        <i class="fas fa-angle-double-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="pagination-info">
            Affichage de <?= $offset + 1 ?> à <?= min($offset + $limit, $total_partenaires) ?> sur <?= $total_partenaires ?> partenaires
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Recherche simple
function filterTable() {
    const filter = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#partenairesTable tbody tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        if (text.indexOf(filter) > -1) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    const infoDiv = document.querySelector('.pagination-info');
    if (infoDiv && document.querySelectorAll('#partenairesTable tbody tr').length > 0) {
        infoDiv.innerHTML = `Affichage de ${visibleCount} résultat(s) sur ${visibleCount} (filtré)`;
    }
}

// Export vers Excel
function exportToExcel() {
    window.location.href = '?export=excel';
}

// Événement de recherche
document.getElementById('searchInput').addEventListener('keyup', filterTable);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>