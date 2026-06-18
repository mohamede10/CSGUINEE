<?php
session_start();
require 'config/config.php';

// Vérifier si c'est un admin connecté
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Récupérer les logs
$sql = "SELECT * FROM logs_connexions ORDER BY date_connexion DESC";
$stmt = $pdo->query($sql);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Logs des Connexions</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="img/favicon/favicon.ico">
  <style>
    body { background: #f8f9fa; font-family: Arial, sans-serif; }
    .container { margin-top: 40px; }
    h2 { text-align: center; margin-bottom: 30px; }
    table { background: #fff; }
    th { background: #007bff; color: white; }
    tr:hover { background: #f1f1f1; }
  </style>
</head>
<body>
<div class="container">
  <h2>📊 Logs des Connexions</h2>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th>User ID</th>
        <th>Rôle</th>
        <th>Date connexion</th>
        <th>Adresse IP</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($logs): ?>
        <?php foreach ($logs as $i => $log): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($log['user_id']) ?></td>
            <td><span class="badge bg-secondary"><?= htmlspecialchars($log['role']) ?></span></td>
            <td><?= htmlspecialchars($log['date_connexion']) ?></td>
            <td><?= htmlspecialchars($log['adresse_ip']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="5" class="text-center">Aucune connexion enregistrée.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  <div class="text-center mt-4">
    <a href="dashboard_admin.php" class="btn btn-primary">⬅ Retour au Dashboard</a>
  </div>
</div>
</body>
</html>
