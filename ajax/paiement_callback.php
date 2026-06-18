function acheterCours(coursId, titre, prix) {
    <?php if(!isset($_SESSION['eleve_id'])): ?>
        if(confirm('Vous devez être connecté pour acheter ce cours. Voulez-vous vous connecter ?')) {
            window.location.href = '../login.php';
        }
        return;
    <?php endif; ?>
    
    // Si le cours est gratuit
    if(prix == 0) {
        if(confirm('🎓 Ce cours est GRATUIT !\n\nVoulez-vous vous inscrire maintenant ?')) {
            $.post('../ajax/inscription_gratuite.php', {
                cours_id: coursId
            }, function(response) {
                if(response.success) {
                    alert('✅ Inscription réussie !\n\nVous pouvez maintenant accéder au cours.');
                    location.reload();
                } else {
                    alert('❌ Erreur: ' + response.message);
                }
            }, 'json');
        }
        return;
    }
    
    // Cours payant
    $('#cours_id').val(coursId);
    $('#montant').val(prix);
    $('#paymentCourseInfo').html(`
        <strong>${titre}</strong><br>
        Montant à payer : ${new Intl.NumberFormat('fr-FR').format(prix)} GNF
    `);
    $('#paymentModal').modal('show');
}

function confirmerPaiement() {
    const operateur = $('#operateur').val();
    const telephone = $('#telephone').val();
    const coursId = $('#cours_id').val();
    const montant = $('#montant').val();
    
    if (!operateur || !telephone) {
        alert('Veuillez remplir tous les champs');
        return;
    }
    
    const phoneRegex = /^(6|7)\d{8}$/;
    if (!phoneRegex.test(telephone)) {
        alert('Numéro de téléphone invalide. Format: 6XX XX XX XX');
        return;
    }
    
    // Utiliser initier_paiement.php pour les vrais paiements
    // Ou test_paiement.php pour les tests
    $.post('../ajax/initier_paiement.php', {
        cours_id: coursId,
        montant: montant,
        operateur: operateur,
        telephone: telephone
    }, function(response) {
        if (response.success) {
            alert('✅ Demande de paiement envoyée !\n\n' +
                  '📱 Veuillez vérifier votre téléphone et confirmer le paiement.\n\n' +
                  '⏳ L\'accès au cours sera activé après validation par l\'administrateur.');
            $('#paymentModal').modal('hide');
        } else {
            alert('❌ Erreur: ' + response.message);
        }
    }, 'json');
}