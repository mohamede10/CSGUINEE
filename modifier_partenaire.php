<?php
require 'config/config.php';

if (!isset($_GET['id'])) {
    die("ID invalide.");
}

$id = $_GET['id'];

// Récupération des données existantes
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM partenaires WHERE id = ?");
    $stmt->execute([$id]);
    $partenaire = $stmt->fetch();

    if (!$partenaire) {
        die("Partenaire non trouvé.");
    }
} else {
    // Mise à jour des données
    $stmt = $pdo->prepare("UPDATE partenaires SET prenom = ?, nom = ?, nom_ecole = ?, ville = ?, commune = ?, quartier = ?, effectif = ?, telephone = ?, fondateur = ? WHERE id = ?");
    $stmt->execute([
        $_POST['prenom'], $_POST['nom'], $_POST['nom_ecole'], $_POST['ville'], $_POST['commune'],
        $_POST['quartier'], $_POST['effectif'], $_POST['telephone'], $_POST['fondateur'], $id
    ]);

    header("Location: liste_partenaires.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Partenaire</title>
<link rel="icon" type="image/png" href="img/favicon/favicon.ico">
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f6f8;
    margin: 0;
    padding: 0;
  }

  .container {
    max-width: 600px;
    margin: 50px auto;
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
  }

  h2 {
    text-align: center;
    color: #0066cc;
    margin-bottom: 20px;
  }

  form label {
    display: block;
    margin-bottom: 10px;
    color: #333;
    font-weight: 500;
  }

  form input[type="text"],
  form input[type="number"] {
    width: 100%;
    padding: 8px 12px;
    margin-top: 4px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    transition: border-color 0.3s;
  }

  form input:focus {
    border-color: #0066cc;
    outline: none;
  }

  button {
    width: 100%;
    background-color: #0066cc;
    color: white;
    padding: 10px;
    font-size: 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.3s;
  }

  button:hover {
    background-color: #004999;
  }
</style>
</head>
<body>
  <div class="container">
    <h2>Modifier les informations du partenaire</h2>
    <form method="POST">
      <label>Prénom
        <input type="text" name="prenom" value="<?= htmlspecialchars($partenaire['prenom']) ?>" required>
      </label>

      <label>Nom
        <input type="text" name="nom" value="<?= htmlspecialchars($partenaire['nom']) ?>" required>
      </label>

      <label>École
        <input type="text" name="nom_ecole" value="<?= htmlspecialchars($partenaire['nom_ecole']) ?>" required>
      </label>

      <label>Ville
        <input type="text" name="ville" value="<?= htmlspecialchars($partenaire['ville']) ?>" required>
      </label>

      <label>Commune
        <input type="text" name="commune" value="<?= htmlspecialchars($partenaire['commune']) ?>" required>
      </label>

      <label>Quartier
        <input type="text" name="quartier" value="<?= htmlspecialchars($partenaire['quartier']) ?>" required>
      </label>

      <label>Effectif
        <input type="number" name="effectif" value="<?= htmlspecialchars($partenaire['effectif']) ?>" required>
      </label>

      <label>Téléphone
        <input type="text" name="telephone" value="<?= htmlspecialchars($partenaire['telephone']) ?>" required>
      </label>

      <label>Fondateur
        <input type="text" name="fondateur" value="<?= htmlspecialchars($partenaire['fondateur']) ?>" required>
      </label>

      <button type="submit">Mettre à jour</button>
    </form>
  </div>
</body>
</html>
