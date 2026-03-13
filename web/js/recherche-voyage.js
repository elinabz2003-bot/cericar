
// / On écoute l’envoi (submit) 
$(document).on('submit', '#form-recherchex', function (e) {
    e.preventDefault();

    $('#notif') // Petite notif pendant que ça cherche
        .removeClass()
        .addClass('alert alert-info')
        .text('Recherche en cours...')
        .show();

    $.ajax({   // Appel AJAX : on envoie le formulaire sans recharger la page
        url: $(this).attr('action'),
        type: 'GET',
        data: $(this).serialize(),
        headers: { 'X-Requested-With': 'XMLHttpRequest' },

        success: function (html, status, xhr) { 
            $('#content-zone').html(html); // On remplace la zone de contenu par le HTML reçu

            const msg = xhr.getResponseHeader('X-Notif') || 'Recherche terminée';
            const type = xhr.getResponseHeader('X-Notif-Type') || 'info';

            $('#notif')       // On affiche la notif finale (succès/info/warning...)
                .removeClass()
                .addClass('alert alert-' + type)
                .text(msg)
                .show();
        },

        error: function (xhr) {
            $('#notif')   // Si le serveur répond avec une erreur
                .removeClass()
                .addClass('alert alert-danger')
                .text('Erreur serveur ' + xhr.status)
                .show();
        }
    });
});


// 2) SIGNUP 


$(document).on('beforeSubmit', '#form-signup', function (e) {
    e.preventDefault(); //bloquer les recharge

    const $form = $(this);

    $('#notif') //afficher les notif
        .removeClass()
        .addClass('alert alert-info')
        .text("Inscription en cours...")
        .show();

    $.ajax({ //envoie requet Ajax
        url: $form.attr('action'),
        type: 'POST',
        data: $form.serialize(),
        dataType: 'json',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },

        success: function (res) {
            const msg = (res && res.message) ? res.message : "Réponse reçue.";
            const type = (res && res.type) ? res.type : "info";

            $('#notif')   // On affiche la notif renvoyée par le serveur
                .removeClass()
                .addClass('alert alert-' + type)
                .text(msg)
                .show();

            if (res && res.success && res.redirect) {   // Si le serveur dit "success" et donne une URL, on redirige après 3s
                setTimeout(function () {
                    window.location.href = res.redirect;
                }, 3000);
            }
        },

        error: function (xhr) {
            $('#notif')
                .removeClass()
                .addClass('alert alert-danger')
                .text("Erreur serveur " + xhr.status)
                .show();
        }
    });

    return false; 
});
// AJAX - PROPOSER VOYAGE


$(document).on('submit', '#form-proposer-voyage', function (e) {
    e.preventDefault();

    const $form = $(this);

    $('#notif')
        .removeClass()
        .addClass('alert alert-info')
        .text("Publication en cours...")
        .show();

    $.ajax({
        url: $form.attr('action'),
        type: 'POST',
        data: $form.serialize(),
        dataType: 'json',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },

        success: function (res) {
            const msg = (res && res.message) ? res.message : "Réponse reçue.";
            const type = (res && res.type) ? res.type : "info";

            $('#notif')
                .removeClass()
                .addClass('alert alert-' + type)
                .text(msg)
                .show();

            if (res && res.success && res.redirect) {
                setTimeout(function () {
                    window.location.href = res.redirect;
                }, 3000);
            }
        },

        error: function (xhr) {
            // afficher la vraie erreur renvoyée par PHP (JSON)
            let msg = "Erreur serveur " + xhr.status;
            let type = "danger";

            try {
                const res = JSON.parse(xhr.responseText);
                if (res && res.message) msg = res.message;
                if (res && res.type) type = res.type;
            } catch (e) {}

            $('#notif')
                .removeClass()
                .addClass('alert alert-' + type)
                .text(msg)
                .show();
        }
    });

    return false;
});
