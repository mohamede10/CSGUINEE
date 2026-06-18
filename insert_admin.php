<?php
require 'config/config.php';

// === Configuration du premier admin ===
$nom = "Administrateur CSGUINEE";
$email = "admin@csguinee.com";
$mot_de_passe_clair = "WAGUE622635681"; // ⚠️ Change ce mot de passe après le test

// Hashage du mot de passe
$mot_de_passe_hash = password_hash($mot_de_passe_clair, PASSWORD_DEFAULT);

try {
    // Vérifier si l'admin existe déjà
    $check = $pdo->prepare("SELECT COUNT(*) FROM admin WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetchColumn() > 0) {
        echo "❌ L'admin avec l'email $email existe déjà.";
        exit;
    }

    // Insertion dans la table admin
    $sql = "INSERT INTO admin (nom, email, mot_de_passe) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $email, $mot_de_passe_hash]);

    echo "✅ Admin inséré avec succès : $email (mot de passe : $mot_de_passe_clair)";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
