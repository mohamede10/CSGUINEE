<?php
// ajax/generer_certificat.php
session_start();
require_once '../config/config.php';

if(!isset($_SESSION['eleve_id'])){
    header('Location: ../login.php');
    exit;
}

$id_eleve = $_SESSION['eleve_id'];
$cours_id = $_GET['cours_id'] ?? 0;

// Récupérer les informations complètes pour le certificat (avec l'école)
$stmt = $pdo->prepare("
    SELECT 
        c.*, 
        cr.titre as cours_titre, 
        cr.description as cours_description,
        e.nom, 
        e.prenom,
        e.telephone,
        p.nom_ecole,
        p.commune,
        p.quartier
    FROM certificats c
    JOIN cours cr ON c.id_cours = cr.id
    JOIN eleves e ON c.id_eleve = e.id
    JOIN partenaires p ON e.id_partenaire = p.id
    WHERE c.id_eleve = ? AND c.id_cours = ?
");
$stmt->execute([$id_eleve, $cours_id]);
$certificat = $stmt->fetch();

if(!$certificat){
    die("Certificat non trouvé");
}

$date_obtention = new DateTime($certificat['date_obtention']);
$date_formatee = $date_obtention->format('d/m/Y');
$heure_formatee = $date_obtention->format('H:i:s');
$note = round($certificat['note_finale'] ?? 16, 1);

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Certificat - <?= htmlspecialchars($certificat['cours_titre']) ?></title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Georgia, serif;
            background: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .certificate {
            width: 297mm;
            height: 210mm;
            background: white;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .certificate-border {
            position: absolute;
            top: 15px;
            left: 15px;
            right: 15px;
            bottom: 15px;
            border: 2px solid #00a1ac;
        }
        .certificate-border-inner {
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            bottom: 20px;
            border: 1px solid #00a1ac;
        }
        
        /* En-tête avec logo à droite */
        .certificate-header {
            position: relative;
            z-index: 1;
            margin-top: 30px;
            padding: 0 40px;
        }
        
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: nowrap;
        }
        
        .header-text {
            text-align: left;
            flex: 1;
        }
        
        .organization {
            font-size: 28px;
            font-weight: bold;
            color: #019ea9;
            letter-spacing: 2px;
            line-height: 1.2;
        }
        
        .subtitle {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        
        .header-logo {
            flex-shrink: 0;
            margin-left: 20px;
        }
        
        .header-logo img {
            width: 100px;
            height: 100px;
            object-fit: contain;
        }
        
        .certificate-title {
            text-align: center;
            margin: 25px 0 20px;
        }
        
        .certificate-title h1 {
            font-size: 42px;
            color: #019ea9;
            text-transform: uppercase;
            letter-spacing: 5px;
        }
        
        .certificate-body {
            text-align: center;
            margin: 20px 0;
        }
        
        .certificate-text {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
        }
        
        .student-name {
            font-size: 48px;
            font-weight: bold;
            color: #0d1b2a;
            text-transform: uppercase;
            margin: 20px 0;
            letter-spacing: 2px;
            border-bottom: 2px solid #009ba3;
            display: inline-block;
            padding-bottom: 10px;
        }
        
        .school-info {
            font-size: 20px;
            color: #00888d;
            margin: 15px 0;
            font-weight: bold;
        }
        
        .course-name {
            font-size: 28px;
            font-weight: bold;
            color: #f7931e;
            margin: 20px 0;
            background: #fff9e6;
            display: inline-block;
            padding: 10px 30px;
            border-radius: 50px;
        }
        
        .completion-text {
            font-size: 18px;
            color: #323232;
            margin: 20px 0;
        }
        
        .progress-badge {
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 14px;
            display: inline-block;
        }
        
        .certificate-footer {
            position: absolute;
            bottom: 40px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        
        .signature {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
            padding: 0 50px;
            font-size: 20px;
        }
        
        .signature-line {
            text-align: center;
        }
        
        .signature-line .line {
            width: 200px;
            border-top: 1px solid #333;
            margin-bottom: 5px;
        }
        
        .verification-code {
            font-family: monospace;
            font-size: 11px;
            margin-top: 10px;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .certificate {
                box-shadow: none;
            }
            .print-button {
                display: none;
            }
        }
        
        .print-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #f7931e;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 16px;
            z-index: 1000;
        }
        .print-button:hover {
            background: #e07d0a;
        }
    </style>
</head>
<body>
<div class="certificate" id="certificate">
    <div class="certificate-border"></div>
    <div class="certificate-border-inner"></div>
    
    <!-- En-tête avec texte à gauche et logo à droite -->
    <div class="certificate-header">
        <div class="header-content">
            <div class="header-text">
                <div class="organization">CSGUINEE</div>
                <div class="subtitle">Club Scientifique de Guinée</div>
                <div class="subtitle">Plateforme E-Learning</div>
            </div>
            <div class="header-logo">
                <img src="../img/logo.jpg" alt="Logo CSGUINEE">
            </div>
        </div>
    </div>
    
    <div class="certificate-title">
        <h1>CERTIFICAT DE REUSSITE</h1>
        <p class="certificate-text">Ce certificat est decerne a</p>
    </div>
    
    <div class="certificate-body">
        <div class="student-name">
            <?= strtoupper(htmlspecialchars($certificat['prenom'] . ' ' . $certificat['nom'])) ?>
        </div>
        
        <div class="school-info">
            Eleve de l'ecole : <strong><?= htmlspecialchars($certificat['nom_ecole']) ?></strong><br>
            <small><?= htmlspecialchars($certificat['quartier'] . ', ' . $certificat['commune']) ?></small>
        </div>
        
        <div class="certificate-text">
            pour avoir complete avec succes la formation
        </div>
        
        <div class="course-name">
            « <?= htmlspecialchars($certificat['cours_titre']) ?> »
        </div>
        
        <div class="progress-info">
            <span class="progress-badge">Taux de completion : 100%</span>
        </div>
        
        <div class="completion-text">
            avec une note finale de <strong><?= $note ?>/20</strong>
        </div>
        
        <div class="completion-text">
            Delivre le <strong><?= $date_formatee ?></strong> a <strong><?= $heure_formatee ?></strong>
        </div>
    </div>
    
    <div class="certificate-footer">
        <div class="signature">
            <div class="signature-line">
                <div class="line"></div>
                <div><h4>Le Directeur Général</h4></div>
            </div>
            <div class="signature-line">
                <div class="line"></div>
                <div><h4>Le Coordinateur</h4></div>
            </div>
        </div>
        
        <div class="verification-code">
            Code de verification : <?= $certificat['code_certificat'] ?>
        </div>
        <div style="margin-top: 5px;">
            <small>Certificat verifiable sur www.csguinee.com/verifier</small>
        </div>
    </div>
</div>

<button class="print-button" onclick="window.print();">
    Imprimer / Telecharger PDF
</button>

<script>
    // Auto-print au chargement (optionnel)
    // window.print();
</script>
</body>
</html>