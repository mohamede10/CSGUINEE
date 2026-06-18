<?php
require_once 'config/config.php';

echo "<h1>Diagnostic de la table affiches_generes</h1>";

if (!isset($pdo)) {
    die("<p style='color:red'>❌ PDO non défini - Vérifiez config/config.php</p>");
}

echo "<p style='color:green'>✅ Connexion PDO établie</p>";

// Vérifier si la table existe
$stmt = $pdo->query("SHOW TABLES LIKE 'affiches_generes'");
if ($stmt->rowCount() > 0) {
    echo "<p style='color:green'>✅ La table 'affiches_generes' existe</p>";
    
    // Afficher le nombre d'enregistrements
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM affiches_generes");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>📊 Nombre d'enregistrements : <strong>" . $result['total'] . "</strong></p>";
    
    // Afficher les 10 derniers enregistrements
    $stmt = $pdo->query("SELECT * FROM affiches_generes ORDER BY id DESC LIMIT 10");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($rows) > 0) {
        echo "<h2>Derniers enregistrements :</h2>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Nom participant</th><th>Date génération</th></tr>";
        foreach ($rows as $row) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['nom_participant']) . "</td>";
            echo "<td>" . $row['date_generation'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:orange'>⚠️ La table est vide. Aucun enregistrement.</p>";
        
        // Tester une insertion manuelle
        echo "<h3>Test d'insertion manuelle :</h3>";
        try {
            $test_nom = "TEST_" . date('Y-m-d H:i:s');
            $stmt = $pdo->prepare("INSERT INTO affiches_generes (nom_participant, date_generation) VALUES (?, NOW())");
            if ($stmt->execute([$test_nom])) {
                echo "<p style='color:green'>✅ Insertion test réussie !</p>";
                echo "<p>Nom inséré : " . $test_nom . "</p>";
            } else {
                echo "<p style='color:red'>❌ Échec de l'insertion test</p>";
            }
        } catch (PDOException $e) {
            echo "<p style='color:red'>❌ Erreur lors du test : " . $e->getMessage() . "</p>";
        }
    }
} else {
    echo "<p style='color:red'>❌ La table 'affiches_generes' n'existe pas</p>";
    
    // Créer la table
    echo "<h3>Création de la table...</h3>";
    $sql = "CREATE TABLE IF NOT EXISTS `affiches_generes` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `nom_participant` VARCHAR(255) NOT NULL,
        `date_generation` DATETIME NOT NULL,
        PRIMARY KEY (`id`),
        INDEX `idx_nom_participant` (`nom_participant`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    try {
        $pdo->exec($sql);
        echo "<p style='color:green'>✅ Table créée avec succès !</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red'>❌ Erreur création table : " . $e->getMessage() . "</p>";
    }
}

echo "<br><a href='index.php'>Retour à l'accueil</a>";
?>