<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Choisir un type d'inscription</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="img/favicon/favicon.ico">
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }
    .container {
      margin-top: 80px;
    }
    .card {
      transition: transform 0.2s ease;
    }
    .card:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }
    .card img {
      height: 160px;
      object-fit: cover;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #007acc;
    }
  </style>
</head>
<body>
<div class="container-fluid">
  <h2> <br>
    Inscrivez-vous selon votre rôle <br> 
    <em class="text-danger">NB : Votre compte sera vérifié après l'inscription.</em>
  </h2>
 
  <div class="row g-4 justify-content-center">

    <!-- Partenaire -->
    <div class="col-md-4 col-sm-6">
      <div class="card h-100 text-center">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSZpl3lPmpB93hMSAnXeIn_EE3vE1JcB85jwg&s" alt="Partenaire">
        <div class="card-body">
          <h5 class="card-title">Je suis un Partenaire</h5>
          <p class="card-text">Écoles et institutions qui souhaitent collaborer.</p>
          <a href="inscription_parte.php" class="btn btn-primary">S'inscrire</a>
          <button type="button" class="btn btn-warning" data-bs-toggle="tooltip" data-bs-placement="top" 
            title="Un partenaire correspond à une école ou institution qui collabore avec le club.">
            <i class="bi-info-circle">i</i>
          </button>
        </div>
      </div>
    </div>

    <!-- Élève -->
    <div class="col-md-4 col-sm-6">
      <div class="card h-100 text-center">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQI9WST-kvdhSaseZJRkXlECvW0tHJ4iRjLCIIsAyCzlxZtScsemZ6hFvstJBWL2NuPF4M&usqp=CAU" alt="Élève">
        <div class="card-body">
          <h5 class="card-title">Je suis un Élève</h5>
          <p class="card-text">Étudiants souhaitant rejoindre une école partenaire.</p>
          <a href="inscription_eleve.php" class="btn btn-primary">S'inscrire</a>
          <button type="button" class="btn btn-warning" data-bs-toggle="tooltip" data-bs-placement="top" 
            title="Un élève est un étudiant qui rejoint une école partenaire du club.">
            <i class="bi-info-circle">i</i>
          </button>
        </div>
      </div>
    </div>

    <!-- Formateur -->
    <div class="col-md-4 col-sm-6">
      <div class="card h-100 text-center">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSS0t_od9GE-qv1UxvY36VQK2Uo7j55NfzswrF4tUY9wTQcflZcfGffCcbdWoSq9U1wb9g&usqp=CAU" alt="Formateur">
        <div class="card-body">
          <h5 class="card-title">Je suis un Formateur</h5>
          <p class="card-text">Enseignants ou encadreurs souhaitant rejoindre la plateforme.</p>
          <a href="inscription_formateur.php" class="btn btn-primary">S'inscrire</a>
          <button type="button" class="btn btn-warning" data-bs-toggle="tooltip" data-bs-placement="top" 
            title="Un formateur est un enseignant ou encadreur qui accompagne les élèves sous l'autorité du club.">
            <i class="bi-info-circle">i</i>
          </button>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Script Bootstrap pour activer les tooltips -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Activer tous les tooltips
  const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
  const tooltipList = [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el))
</script>
</body>
</html>
