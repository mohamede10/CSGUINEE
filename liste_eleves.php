<?php
require 'config/config.php';

// Configuration de la pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10; // Nombre d'élèves par page
$offset = ($page - 1) * $limit;

// Vérifier si demande d'export Excel
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    // Requête élèves (tous pour l'export)
    $sql = "SELECT e.id, e.nom, e.prenom, e.date_naissance, e.sexe, e.telephone, e.email, e.adresse, e.date_inscription, p.nom_ecole 
            FROM eleves e 
            JOIN partenaires p ON e.id_partenaire = p.id 
            ORDER BY e.date_inscription DESC";
    $stmt = $pdo->query($sql);
    $eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Nom du fichier
    $filename = 'eleves_' . date('Y-m-d') . '.xls';
    
    // En-têtes HTTP pour Excel
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    // Création du tableau Excel
    echo '<table border="1">';
    echo '<tr>';
    echo '<th>ID</th>';
    echo '<th>Nom</th>';
    echo '<th>Prénom</th>';
    echo '<th>Date naissance</th>';
    echo '<th>Sexe</th>';
    echo '<th>Téléphone</th>';
    echo '<th>Email</th>';
    echo '<th>Adresse</th>';
    echo '<th>École</th>';
    echo '<th>Date inscription</th>';
    echo '</tr>';
    
    foreach ($eleves as $e) {
        echo '<tr>';
        echo '<td>' . $e['id'] . '</td>';
        echo '<td>' . $e['nom'] . '</td>';
        echo '<td>' . $e['prenom'] . '</td>';
        echo '<td>' . $e['date_naissance'] . '</td>';
        echo '<td>' . ($e['sexe'] == 'M' ? 'Masculin' : 'Féminin') . '</td>';
        echo '<td>' . $e['telephone'] . '</td>';
        echo '<td>' . $e['email'] . '</td>';
        echo '<td>' . $e['adresse'] . '</td>';
        echo '<td>' . $e['nom_ecole'] . '</td>';
        echo '<td>' . date('d/m/Y', strtotime($e['date_inscription'])) . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    exit;
}

// Compter le nombre total d'élèves
$total_sql = "SELECT COUNT(*) FROM eleves";
$total_stmt = $pdo->query($total_sql);
$total_eleves = $total_stmt->fetchColumn();
$total_pages = ceil($total_eleves / $limit);

// Requête élèves avec pagination
$sql = "SELECT e.*, p.nom_ecole 
        FROM eleves e 
        JOIN partenaires p ON e.id_partenaire = p.id 
        ORDER BY e.date_inscription DESC 
        LIMIT $limit OFFSET $offset";
$stmt = $pdo->query($sql);
$eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Élèves - CSGUINEE</title>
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
        
        .photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .badge-m {
            background: #4a90e2;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }
        
        .badge-f {
            background: #e84393;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }
        
        .btn-sm {
            padding: 4px 8px;
            font-size: 12px;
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
                <h2 class="mb-0"><i class="fas fa-users me-2"></i>Liste des élèves</h2>
                <p class="mb-0 opacity-75"><?= $total_eleves ?> élèves inscrits</p>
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
                <input type="text" id="searchInput" class="form-control" placeholder="🔍 Rechercher un élève...">
            </div>
            <div>
                <button onclick="exportToExcel()" class="btn-excel">
                    <i class="fas fa-file-excel me-2"></i>Télécharger Excel
                </button>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover" id="elevesTable">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Photo</th>
                        <th>Nom complet</th>
                        <th>Contact</th>
                        <th>Sexe</th>
                        <th>École</th>
                        <th>Inscription</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($eleves) > 0): ?>
                        <?php 
                        $numero = $offset + 1;
                        foreach ($eleves as $e): 
                        ?>
                            <tr>
                                <td data-label="N°"><?= $numero++ ?></td>
                                <td data-label="Photo">
                                    <?php if (!empty($e['photo']) && file_exists('uploads/eleves/' . $e['photo'])): ?>
                                        <img src="uploads/eleves/<?= htmlspecialchars($e['photo']) ?>" class="photo" alt="Photo">
                                    <?php else: ?>
                                        <div class="photo bg-secondary text-white d-inline-flex align-items-center justify-content-center rounded-circle" style="width:40px;height:40px">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    <?php endif; ?>
                                 </div>
                                <td data-label="Nom">
                                    <strong><?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?></strong>
                                 </div>
                                <td data-label="Contact">
                                    <?php if($e['telephone']): ?> <?= htmlspecialchars($e['telephone']) ?><br><?php endif; ?>
                                    <?php if($e['email']): ?> <?= htmlspecialchars($e['email']) ?><?php endif; ?>
                                    <?php if(!$e['telephone'] && !$e['email']): ?>-<?php endif; ?>
                                 </div>
                                <td data-label="Sexe">
                                    <span class="badge-<?= $e['sexe'] == 'M' ? 'm' : 'f' ?>">
                                        <i class="fas <?= $e['sexe'] == 'M' ? 'fa-mars' : 'fa-venus' ?> me-1"></i>
                                        <?= $e['sexe'] == 'M' ? 'Masculin' : 'Féminin' ?>
                                    </span>
                                 </div>
                                <td data-label="École"><?= htmlspecialchars($e['nom_ecole']) ?> </div>
                                <td data-label="Inscription"><?= date('d/m/Y', strtotime($e['date_inscription'])) ?> </div>
                                </div>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-user-graduate fa-3x text-muted mb-2"></i>
                                <p>Aucun élève enregistré</p>
                                <a href="ajouter_eleve.php" class="btn btn-primary btn-sm">Ajouter un élève</a>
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
            Affichage de <?= $offset + 1 ?> à <?= min($offset + $limit, $total_eleves) ?> sur <?= $total_eleves ?> élèves
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Recherche simple avec compteur (sur la page courante uniquement)
function filterTable() {
    const filter = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#elevesTable tbody tr');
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
    
    // Mise à jour du compteur
    const infoDiv = document.querySelector('.pagination-info');
    if (infoDiv) {
        infoDiv.innerHTML = `Affichage de ${visibleCount} résultat(s) sur ${visibleCount} (filtré)`;
    }
}

// Export vers Excel
function exportToExcel() {
    window.location.href = '?export=excel';
}

// Reset recherche
function resetSearch() {
    document.getElementById('searchInput').value = '';
    filterTable();
}

// Événement de recherche
document.getElementById('searchInput').addEventListener('keyup', filterTable);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>