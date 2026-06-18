<?php
require 'config/config.php';

if (!isset($_GET['id'])) {
    die("ID manquant.");
}

$id = $_GET['id'];

// Récupérer les infos du partenaire
$stmt = $pdo->prepare("SELECT * FROM partenaires WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    die("Partenaire introuvable.");
}

// Définir l'adresse mail cible (ici, on l’envoie à nous-mêmes)
$to = "mohamedkc237@gmail.com"; // ou $p['email'] si disponible
$subject = "Message à propos du partenariat";
$message = "Bonjour " . $p['prenom'] . " " . $p['nom'] . ",\n\nMerci pour votre inscription.\nNous reviendrons vers vous pour finaliser le partenariat.";

$headers = "From: csguinee.com\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";

// Envoi
if (mail($to, $subject, $message, $headers)) {
    echo "Email envoyé avec succès.";
} else {
    echo "Échec de l'envoi de l'email.";
}
?>
