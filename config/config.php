<?php
// Configuration de la base de données
$host = 'localhost';
$dbname = 'csguinee';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// ============================================
// FONCTIONS DE VÉRIFICATION D'UNICITÉ
// ============================================

/**
 * Vérifie si un email existe déjà dans n'importe quelle table
 * @param PDO $pdo
 * @param string $email
 * @param string|null $exclure_table Table à exclure (ex: 'eleves')
 * @param int|null $exclure_id ID à exclure (pour modification)
 * @return bool
 */
function emailExisteDeja($pdo, $email, $exclure_table = null, $exclure_id = null) {
    $tables = [
        'admin' => 'email',
        'eleves' => 'email',
        'formateurs' => 'email',
        'partenaires' => 'email_ecole'
    ];
    
    foreach ($tables as $table => $colonne) {
        if ($exclure_table === $table) continue;
        
        $sql = "SELECT COUNT(*) FROM $table WHERE $colonne = ?";
        $params = [$email];
        
        if ($exclure_id && $table === $exclure_table) {
            $sql .= " AND id != ?";
            $params[] = $exclure_id;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if ($stmt->fetchColumn() > 0) {
            return true;
        }
    }
    return false;
}

/**
 * Vérifie si un téléphone existe déjà dans les tables concernées
 * @param PDO $pdo
 * @param string $telephone
 * @param string|null $exclure_table Table à exclure
 * @param int|null $exclure_id ID à exclure
 * @return bool
 */
function telephoneExisteDeja($pdo, $telephone, $exclure_table = null, $exclure_id = null) {
    if (empty($telephone)) return false;
    
    $tables = [
        'eleves' => 'telephone',
        'formateurs' => 'telephone',
        'partenaires' => 'telephone'
    ];
    
    foreach ($tables as $table => $colonne) {
        if ($exclure_table === $table) continue;
        
        $sql = "SELECT COUNT(*) FROM $table WHERE $colonne = ?";
        $params = [$telephone];
        
        if ($exclure_id && $table === $exclure_table) {
            $sql .= " AND id != ?";
            $params[] = $exclure_id;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if ($stmt->fetchColumn() > 0) {
            return true;
        }
    }
    return false;
}
?>