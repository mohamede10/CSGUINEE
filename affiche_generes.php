<?php
require_once 'config/config.php';

// Récupérer le numéro de page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20; // Nombre d'enregistrements par page
$offset = ($page - 1) * $limit;

// Récupérer les statistiques
$total_generations = 0;
$participants_uniques = 0;
$total_participants = 0;
$total_pages = 0;
$tous_les_participants = [];

try {
    // Nombre total de générations (toutes les affiches générées)
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM affiches_generes");
    $total_generations = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Nombre de participants uniques (personnes différentes)
    $stmt = $pdo->query("SELECT COUNT(DISTINCT nom_participant) as total FROM affiches_generes");
    $participants_uniques = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Récupérer tous les participants avec pagination
    // On regroupe par nom pour avoir un participant unique avec son nombre de générations
    $stmt = $pdo->prepare("SELECT 
                            nom_participant, 
                            COUNT(*) as nombre_generations,
                            MIN(date_generation) as premiere_generation,
                            MAX(date_generation) as derniere_generation
                          FROM affiches_generes 
                          GROUP BY nom_participant
                          ORDER BY derniere_generation DESC
                          LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $tous_les_participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Compter le nombre total de participants uniques pour la pagination
    $stmt = $pdo->query("SELECT COUNT(DISTINCT nom_participant) as total FROM affiches_generes");
    $total_participants = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    $total_pages = ceil($total_participants / $limit);
    
} catch (PDOException $e) {
    error_log("Erreur stats: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - SACORO 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .pagination a, .pagination span {
            padding: 8px 16px;
            margin: 0 4px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .pagination a:hover {
            background-color: #008878;
            color: white;
        }
        .active-page {
            background-color: #008878;
            color: white;
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-center">📊 Statistiques des Affiches Générées</h1>
        
        <!-- Cartes statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm uppercase tracking-wide">Total des affiches générées</p>
                        <p class="text-5xl font-bold mt-2"><?php echo $total_generations; ?></p>
                    </div>
                    <div>
                        <svg class="w-16 h-16 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm uppercase tracking-wide">Participants uniques</p>
                        <p class="text-5xl font-bold mt-2"><?php echo $participants_uniques; ?></p>
                    </div>
                    <div>
                        <svg class="w-16 h-16 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm uppercase tracking-wide">Total pages</p>
                        <p class="text-5xl font-bold mt-2"><?php echo $total_pages; ?></p>
                    </div>
                    <div>
                        <svg class="w-16 h-16 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tableau de tous les participants -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h2 class="text-xl font-semibold text-gray-800">👥 Tous les participants</h2>
                <p class="text-sm text-gray-600 mt-1">
                    Affichage de <?php echo $offset + 1; ?> à <?php echo min($offset + $limit, $total_participants); ?> sur <?php echo $total_participants; ?> participants
                </p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom du participant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre de générations</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Première génération</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dernière génération</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($tous_les_participants)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Aucun participant pour le moment
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($tous_les_participants as $index => $participant): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-500"><?php echo $offset + $index + 1; ?></td>
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <?php echo htmlspecialchars($participant['nom_participant']); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <?php echo $participant['nombre_generations']; ?> génération(s)
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <?php echo date('d/m/Y à H:i:s', strtotime($participant['premiere_generation'])); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <?php echo date('d/m/Y à H:i:s', strtotime($participant['derniere_generation'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="px-6 py-4 bg-gray-50 border-t">
                <div class="pagination flex justify-center items-center flex-wrap">
                    <!-- Bouton Première page -->
                    <?php if ($page > 1): ?>
                        <a href="?page=1" class="bg-gray-200 text-gray-700 hover:bg-[#008878] hover:text-white">« Première</a>
                    <?php else: ?>
                        <span class="bg-gray-100 text-gray-400 cursor-not-allowed">« Première</span>
                    <?php endif; ?>
                    
                    <!-- Bouton Précédent -->
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>" class="bg-gray-200 text-gray-700 hover:bg-[#008878] hover:text-white">Précédent</a>
                    <?php else: ?>
                        <span class="bg-gray-100 text-gray-400 cursor-not-allowed">Précédent</span>
                    <?php endif; ?>
                    
                    <!-- Numéros de pages -->
                    <?php
                    $start = max(1, $page - 2);
                    $end = min($total_pages, $page + 2);
                    
                    if ($start > 1) {
                        echo '<span class="text-gray-500 px-2">...</span>';
                    }
                    
                    for ($i = $start; $i <= $end; $i++):
                    ?>
                        <?php if ($i == $page): ?>
                            <span class="active-page bg-[#008878] text-white"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>" class="bg-gray-200 text-gray-700 hover:bg-[#008878] hover:text-white"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($end < $total_pages): ?>
                        <span class="text-gray-500 px-2">...</span>
                        <a href="?page=<?php echo $total_pages; ?>" class="bg-gray-200 text-gray-700 hover:bg-[#008878] hover:text-white"><?php echo $total_pages; ?></a>
                    <?php endif; ?>
                    
                    <!-- Bouton Suivant -->
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>" class="bg-gray-200 text-gray-700 hover:bg-[#008878] hover:text-white">Suivant</a>
                    <?php else: ?>
                        <span class="bg-gray-100 text-gray-400 cursor-not-allowed">Suivant</span>
                    <?php endif; ?>
                    
                    <!-- Bouton Dernière page -->
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $total_pages; ?>" class="bg-gray-200 text-gray-700 hover:bg-[#008878] hover:text-white">Dernière »</a>
                    <?php else: ?>
                        <span class="bg-gray-100 text-gray-400 cursor-not-allowed">Dernière »</span>
                    <?php endif; ?>
                </div>
                <div class="text-center text-sm text-gray-500 mt-3">
                    Page <?php echo $page; ?> sur <?php echo $total_pages; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Boutons -->
        <div class="mt-8 flex justify-center gap-4">
            <a href="index.php" class="inline-block bg-[#008878] text-white font-bold px-6 py-3 rounded-lg hover:bg-[#006b5e] transition">
                ← Retour à l'accueil
            </a>
            <a href="?page=1" class="inline-block bg-gray-600 text-white font-bold px-6 py-3 rounded-lg hover:bg-gray-700 transition">
                🔄 Rafraîchir
            </a>
        </div>
    </div>
</body>
</html>