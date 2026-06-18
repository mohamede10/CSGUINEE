<?php
session_start();
require 'config/config.php';

$error = '';

// Récupérer l'URL de redirection pour l'e-learning
$redirect_url = $_GET['redirect'] ?? '';
$cours_id = $_GET['cours_id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email'] ?? '';
    $password = $_POST['mot_de_passe'] ?? '';

    // Tables et dashboards
    $tables = [
        "admin"       => "dashboard_admin.php",
        "formateurs"  => "dashboard_formateurs.php",
        "eleves"      => "dashboard_eleves.php",
        "partenaires" => "dashboard_partenaires.php"
    ];

    // Mapping table -> rôle correct
    $roles_map = [
        "admin"       => "admin",
        "formateurs"  => "formateur",
        "eleves"      => "eleve",
        "partenaires" => "partenaire"
    ];

    foreach ($tables as $table => $dashboard) {
        // Préparer la requête différemment selon la table
        if ($table === "partenaires") {
            $stmt = $pdo->prepare("SELECT * FROM partenaires WHERE email_ecole = ?");
        } else {
            $stmt = $pdo->prepare("SELECT * FROM $table WHERE email = ?");
        }

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Vérifier le mot de passe
        if ($user && password_verify($password, $user['mot_de_passe'])) {

            // 🔴 Blocage si partenaire non validé
            if ($table === "partenaires" && $user['valide'] !== 'valide') {
                $error = "⚠️ Votre compte partenaire doit être validé par l'administrateur avant de pouvoir vous connecter.";
                break;
            }

            // 🔴 Vérifier si l'élève a une école valide
            if ($table === "eleves") {
                $checkEcole = $pdo->prepare("SELECT valide FROM partenaires WHERE id = ?");
                $checkEcole->execute([$user['id_partenaire']]);
                $ecole = $checkEcole->fetch();
                if (!$ecole || $ecole['valide'] !== 'valide') {
                    $error = "⚠️ L'école partenaire de cet élève n'est pas validée. Contactez l'administrateur.";
                    break;
                }
            }

            // Variables de session unifiées
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_role'] = $table; // ← GARDE LE NOM DE LA TABLE (admin, formateurs, eleves, partenaires)

            if ($table === "partenaires") {
                $_SESSION['user_name']  = $user['nom_ecole'];
                $_SESSION['user_email'] = $user['email_ecole'];
            } elseif ($table === "eleves") {
                $_SESSION['user_name']  = $user['prenom'] . ' ' . $user['nom'];
                $_SESSION['user_email'] = $user['email'];
                // ⭐ IMPORTANT : Variables pour l'e-learning
                $_SESSION['eleve_id']   = $user['id'];
                $_SESSION['eleve_nom']  = $user['prenom'] . ' ' . $user['nom'];
            } else {
                $_SESSION['user_name']  = $user['nom'];
                $_SESSION['user_email'] = $user['email'];
            }

            // ✅ Enregistrer le log avec le bon rôle
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $log = $pdo->prepare("INSERT INTO logs_connexions (user_id, role, adresse_ip) VALUES (?, ?, ?)");
            $log->execute([$user['id'], $roles_map[$table], $ip]);

            // 🎯 REDIRECTION SPÉCIALE POUR L'E-LEARNING (uniquement pour les élèves)
            if ($table === "eleves" && !empty($redirect_url)) {
                header("Location: " . $redirect_url . "?cours_id=" . $cours_id . "&login=success");
                exit;
            }
            
            // ✅ REDIRECTION NORMALE : Vers le dashboard correspondant
            header("Location: " . $dashboard);
            exit;
        }
    }

    if (!$error) {
        $error = "❌ Email ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion - CSGUINEE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="img/favicon/favicon.ico">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5f7fa;
      margin: 0;
      padding: 0;
      animation: fadeIn 1s ease;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px);} to { opacity: 1; transform: translateY(0);} }
    .login-container { max-width: 420px; margin: 80px auto; background: #fff; padding: 30px 35px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1);}
    h2 { text-align: center; color: rgb(2,188,221); margin-bottom: 25px;}
    button { width: 100%; padding: 12px; background: rgb(2,188,221); color: white; font-size: 16px; border: none; border-radius: 8px; cursor: pointer;}
    button:hover { background: #005fa3;}
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Connexion</h2>

    <?php if ($error): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $error ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <label>Email :</label>
      <input type="email" name="email" class="form-control mb-3" required>

      <label>Mot de passe :</label>
      <input type="password" name="mot_de_passe" class="form-control mb-3" required>

      <button type="submit">Se connecter</button>
      <a href="inscription.php" class="d-block mt-3">Je n'ai pas de compte - Inscription</a>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>