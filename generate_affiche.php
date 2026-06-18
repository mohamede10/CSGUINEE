<?php
require_once 'config/config.php';

// Activer l'affichage des erreurs pour déboguer
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ========== FONCTION POUR ENREGISTRER LA GÉNÉRATION ==========
function enregistrerGenerationAffiche($pdo, $nom) {
    try {
        $stmt = $pdo->prepare("INSERT INTO affiches_generes (nom_participant, date_generation) VALUES (?, NOW())");
        $result = $stmt->execute([$nom]);
        
        if ($result) {
            return ['success' => true, 'message' => 'Enregistrement réussi', 'id' => $pdo->lastInsertId()];
        } else {
            return ['success' => false, 'message' => 'Échec de l\'insertion'];
        }
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

// ========== AFFICHAGE DU FORMULAIRE ==========
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SACORO-2026</title>
        <link rel="icon" type="image/png" href="img/favicon/favicon.ico">
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
            body { font-family: 'Inter', sans-serif; }
            .gradient-bg {
                background: linear-gradient(135deg, #0a0f2c 0%, #0e1a3a 50%, #1a1f4a 100%);
            }
        </style>
    </head>
    <body class="gradient-bg min-h-screen flex items-center justify-center p-6">
        <div class="max-w-2xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-white p-6 text-center border-b">
                <div class="mb-2">
                    <img src="uploads/logos/csguinee-logo.jpeg" alt="" class="w-40 mx-auto">
                </div>
                <h1 class="text-3xl font-black text-[#008878]">SACORO 2026</h1>
                <p class="text-gray-500 text-sm mt-1">Salon du Codage et de la elearning - 4ème Édition</p>
            </div>         
            <!-- Formulaire -->
            <form action="" method="POST" enctype="multipart/form-data" class="p-8 space-y-5">
              <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nom complet</label>
                    <input type="text" name="nom" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#008878] focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Statut</label>
                    <input type="text" name="fonction" value="Participant" disabled 
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl bg-gray-100">
                </div>                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Photo de profil *</label>
                    <input type="file" name="photo" accept="image/jpeg,image/png" required class="w-full px-4 py-2 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer">
                    <p class="text-xs text-gray-500 mt-1">Format JPG/PNG - 500x500px recommandé</p>
                </div>
                
                <button type="submit" class="w-full bg-[#008878] text-white font-bold py-4 rounded-xl hover:bg-[#006b5e] transition">
                    ✨ GÉNÉRER MON AFFICHE "J'Y SERAI"
                </button>

                <button type="button" class="w-full bg-red-900 text-white font-bold py-4 rounded-xl hover:bg-[#006b5e] transition">
                    <a href="index.php" class="text-white no-underline">Fermer</a>
                </button>
                
                <div class="text-center text-xs text-gray-500 pt-4">
                    Samedi 2 Mai 2026 — Conakry, Guinée — De 8h à 17h<br>
                    Organisé par le Club Scientifique de Guinée (CSGUINEE)
                </div>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// ========== TRAITEMENT POST ==========
$nom = htmlspecialchars(trim($_POST['nom'] ?? ''));
$fonction = htmlspecialchars($_POST['fonction'] ?? 'Participant');

if (empty($nom)) {
    die("Erreur: Le nom est obligatoire.");
}

$code_unique = 'SACORO2026-' . strtoupper(substr(uniqid(), -5));

// Gestion de la photo
$photo_base64 = '';
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
        die("Erreur: La photo ne doit pas dépasser 2MB.");
    }
    $photo_data = file_get_contents($_FILES['photo']['tmp_name']);
    $photo_base64 = 'data:image/jpeg;base64,' . base64_encode($photo_data);
}

// ========== INSERTION UNIQUEMENT DANS affiches_generes ==========
$message_insertion = '';
$insertion_reussie = false;

if (isset($pdo)) {
    // Enregistrer dans affiches_generes
    $resultat = enregistrerGenerationAffiche($pdo, $nom);
    
    if ($resultat['success']) {
        $insertion_reussie = true;
        $message_insertion = '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-3 mb-4 rounded shadow">
                                <strong>✅ Succès !</strong> Votre affiche a été enregistrée (#' . $resultat['id'] . ')
                              </div>';
    } else {
        $message_insertion = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 mb-4 rounded shadow">
                                <strong>❌ Erreur !</strong> ' . $resultat['message'] . '
                              </div>';
    }
} else {
    $message_insertion = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 mb-4 rounded shadow">
                            <strong>❌ Erreur !</strong> Connexion à la base de données non établie.
                          </div>';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affiche SACORO 2026 - <?php echo $nom; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        * { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center p-6">
    
    <!-- Message d'insertion -->
    <?php echo $message_insertion; ?>
    
    <!-- AFFICHE À CAPTURER -->
    <div id="affiche" class="w-[800px] shadow-2xl overflow-hidden" style="background: linear-gradient(45deg, #b3efdd 0%, #ffffff 50%, #6dcabc 100%);">
        
        <!-- En-tête avec logo -->
       <div class="bg-[#008878] p-4">
            <div class="flex items-center justify-center gap-6">
                <div class="mt-4">
                    <img src="uploads/logos/csguinee-logo.jpeg" alt="Logo-CSGUINEE" class="w-32 bg-white rounded-xl p-2">
                </div>
                <div class="text-center">
                    <h1 class="text-3xl font-black text-white">SACORO <span class="text-orange-400">&</span> FCN 2026</h1>
                    <p class="text-white text-1xl mt-1">SALON DE CODAGE ET DE LA ROBOTIQUE<br> 
                    FORUM DE COMPETANCES NUMERIQUES</p>
                    <span class="text-orange-400 text-1xl">4ÈME ÉDITION</span>
                </div>
                 <div class="mt-4">
                    <img src="uploads/logos/adaJYSERAI.png" alt="Logo-ADA" class="w-32 bg-white rounded-xl p-2">
                </div>
            </div>
        </div>        
       <!-- Contenu principal -->
        <div class="p-8">
            <div class="flex flex-col items-center">
                <div class="flex items-end justify-center gap-6">
                    <div class="">
                        <div class="w-60 h-60 rounded-full overflow-hidden border-4 border-[#008878] shadow-lg">
                            <img src="<?php echo $photo_base64; ?>" alt="Photo" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="mb-20 ml-20 bg-orange-600 rounded-full shadow-lg">
                        <div class="text-center px-8 py-3">
                            <span class="text-white font-black text-3xl text-center mt-10">✨ J'Y ✨<br>SERAI !<br></span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-6 mt-8 ml-10">
                   <div class="text-left relative ml-10 w-64 flex-shrink-0">
                        <div class="w-full">
                            <h6 class="text-2xl text-center font-black text-gray-800 break-words whitespace-normal"><?php echo strtoupper($nom); ?></h6>
                            <div class="flex justify-center">
                                <p class="font-black text-2xl mt-2 text-orange-500 p-2 rounded-2xl inline-block"><?php echo $fonction; ?></p>
                            </div>
                            <svg class="absolute -bottom-8 left-0 w-full h-10" viewBox="0 0 400 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M 20 10 Q 200 35, 380 10" stroke="#00796b" stroke-width="3" stroke-linecap="round" fill="none"/>
                            </svg>
                        </div>
                    </div>
                    <div class="absolute left-1/2 transform -translate-x-1/2" style="margin-left: 290px; margin-bottom: 300px;">
                        <svg width="60" height="150" viewBox="0 0 60 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M 10 10 C 40 50, 40 100, 10 140" stroke="#008878" stroke-width="3" stroke-linecap="round" fill="none"/>
                            <circle cx="15" cy="140" r="4" fill="#008878"/>
                            <circle cx="10" cy="10" r="4" fill="#008878"/>
                        </svg>
                    </div>
                    <div class="-mt-20 ml-10 w-full flex justify-center">
                        <div class="px-6 py-3 rounded-xl inline-block">
                            <div class="text-center">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <span class="font-semibold text-black text-1xl">SAMEDI</span>
                                    <span class="w-14 h-14 rounded-full bg-[#008878] flex items-center justify-center shadow-md"> 
                                        <span class="text-2xl font-black text-white" style="margin-top: -20px;">02</span>
                                    </span>
                                    <span class="font-semibold text-black text-1xl">MAI 2026</span>
                                </div>
                               <span class="font-semibold text-orange-500 mt-3 flex items-center justify-center gap-2"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg> Cité de science et de l'innovation
                               </span>   
                            </div>
                        </div>
                    </div>
                </div>        
            </div>
            
            <div class="mt-8 grid grid-cols-2 gap-4 w-full text-center">
                <div class="bg-orange-200 rounded-xl p-3">
                    <p class="font-semibold text-gray-800 text-2xl">Africa Digital Academy</p>
                    <p class="text-[#008878] text-1xl">Co-organisateur</p>
                </div>
                <div class="bg-orange-200 rounded-xl p-3">
                    <p class="font-semibold text-gray-800 text-2xl">EduTech Africa</p>
                    <p class="text-[#008878] text-1xl">Partenaire International</p>
                </div>
                <div class="bg-orange-200 rounded-xl p-3">
                    <p class="font-semibold text-gray-800 text-2xl">ANSUTEN</p>
                    <p class="text-[#008878] text-1xl">Partenaire Technique</p>
                </div>
                <div class="bg-orange-200 rounded-xl p-3">
                    <p class="font-semibold text-gray-800 text-2xl">MESRSI</p>
                    <p class="text-[#008878] text-1xl">Partenaire Institutionnel</p>
                </div>
            </div>
            <br>
            <div class="flex items-center justify-center gap-2 mt-4"> 
                <img src="uploads/logos/edutech.jpg" alt="" class="w-24 bg-white rounded-xl p-2">
                <img src="uploads/logos/ansuten.jpg" alt="" class="w-24 bg-white rounded-xl p-2">
                <img src="uploads/logos/mpten.jpg" alt="" class="w-24 bg-white rounded-xl p-2">
                <img src="uploads/logos/mena-etfp.jpeg" alt="" class="w-24 bg-white rounded-xl p-2">
            </div> 
        </div>
        
        <div class="bg-[#008878] p-6 ">
            <p class="text-white text-1xl">SPONSORS :</p>
            <div class="flex justify-between items-center">
                <div class="flex items-center justify-center gap-2 mt-4">                     
                    <img src="img/sunu_assurance.png" alt="logo sunu_assurance" class="w-60 bg-white rounded-xl p-2">
                    <img src="img/ecolemaarif.jpeg" alt="logo maarif" class="w-20 rounded-xl p-2">
                </div> 
                <div class="text-right">
                    <p class="text-white text-1xl text-center">SACORO-2026</p>
                    <span class="text-white text-1xl text-center">www.csguinee.com</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-8 flex gap-4">
        <button onclick="downloadAffiche(event)" class="bg-[#008878] text-white font-bold px-8 py-3 rounded-xl">
            ⬇️ TÉLÉCHARGER L'AFFICHE
        </button>
        <button class="bg-red-900 text-white font-bold px-8 py-3 rounded-xl">
            <a href="event_details.php">Voir les détails de l'événement</a>
        </button>
    </div>
    
    <script>
        async function downloadAffiche() {
            const element = document.getElementById('affiche');
            const btn = event.target;
            const originalText = btn.innerHTML;
            btn.innerHTML = '⏳ GÉNÉRATION...';
            btn.disabled = true;
            
            try {
                const canvas = await html2canvas(element, {
                    scale: 2.5,
                    backgroundColor: '#ffffff',
                    logging: false
                });
                
                const link = document.createElement('a');
                link.download = 'affiche_sacoro_<?php echo $nom; ?>.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
                
                const imageData = canvas.toDataURL('image/jpeg', 0.9);
                fetch('save_affiche.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        image: imageData,
                        code: '<?php echo $code_unique; ?>',
                        nom: '<?php echo $nom; ?>'
                    })
                });
                
            } catch (error) {
                alert('Erreur: ' + error);
            } finally {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>