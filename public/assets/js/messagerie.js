/**
 * MESSAGERIE - Scripts JavaScript
 * Gestion de l'interface de messagerie avec animations et interactions fluides
 */

$(document).ready(function() {

    // ========================================
    // GESTION DES CONVERSATIONS (INDEX)
    // ========================================

    // Toggle des conversations avec animation
    $('.toggle-conversation').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        var target = $(this).data('target');
        var $button = $(this);

        $(target).collapse('toggle');
        $button.toggleClass('active');

        // Changer l'icône avec animation
        var icon = $button.find('i');
        icon.toggleClass('fa-chevron-down fa-chevron-up');
    });

    // Clic sur la carte entière pour toggle
    $('.message-card').on('click', function(e) {
        // Ne pas déclencher si on clique sur un bouton ou un lien
        if ($(e.target).closest('button, a').length === 0) {
            $(this).find('.toggle-conversation').trigger('click');
        }
    });


    // ========================================
    // RECHERCHE DANS LES MESSAGES
    // ========================================

    let searchTimeout;
    $('#searchMessages').on('keyup', function() {
        clearTimeout(searchTimeout);

        var searchText = $(this).val().toLowerCase();

        // Ajouter un délai pour ne pas rechercher à chaque frappe
        searchTimeout = setTimeout(function() {
            var count = 0;

            $('.message-card').each(function() {
                var expediteur = $(this).data('expediteur') || '';
                var destinataire = $(this).data('destinataire') || '';
                var cardText = $(this).text().toLowerCase();

                if (expediteur.includes(searchText) ||
                    destinataire.includes(searchText) ||
                    cardText.includes(searchText)) {
                    $(this).fadeIn(200);
                    count++;
                } else {
                    $(this).fadeOut(200);
                }
            });

            // Afficher un message si aucun résultat
            if (count === 0 && searchText !== '') {
                if (!$('#no-results').length) {
                    $('.tab-pane.active').append(
                        '<div id="no-results" class="alert alert-warning mt-3">' +
                        '<i class="fas fa-search"></i> Aucun message trouvé pour "' + searchText + '"' +
                        '</div>'
                    );
                }
            } else {
                $('#no-results').remove();
            }
        }, 300);
    });


    // ========================================
    // ANIMATION DES BADGES
    // ========================================

    function animateBadges() {
        $('.badge-danger').each(function() {
            $(this).addClass('animate__animated animate__pulse');
            setTimeout(() => {
                $(this).removeClass('animate__animated animate__pulse');
            }, 1000);
        });
    }

    // Animation initiale et répétée
    setTimeout(animateBadges, 2000);
    setInterval(animateBadges, 5000);


    // ========================================
    // GESTION DES ONGLETS
    // ========================================

    $('.nav-tabs a').on('shown.bs.tab', function (e) {
        // Réinitialiser la recherche lors du changement d'onglet
        $('#searchMessages').val('');
        $('.message-card').show();
        $('#no-results').remove();
    });


    // ========================================
    // CRÉATION DE MESSAGE
    // ========================================

    // Initialiser le selectpicker avec options personnalisées
    if ($('.selectpicker').length) {
        $('.selectpicker').selectpicker({
            noneSelectedText: 'Aucun destinataire sélectionné',
            selectAllText: 'Tout sélectionner',
            deselectAllText: 'Tout désélectionner',
            selectedTextFormat: 'count > 2',
            countSelectedText: function (numSelected, numTotal) {
                return numSelected + ' destinataire(s) sélectionné(s)';
            }
        });
    }

    // Afficher le nom du fichier sélectionné
    $('.custom-file-input').on('change', function(e) {
        var fileName = e.target.files[0] ? e.target.files[0].name : 'Choisir un fichier...';
        var fileSize = e.target.files[0] ? (e.target.files[0].size / 1024 / 1024).toFixed(2) : 0;

        $(this).next('.custom-file-label').html(
            fileName + (fileSize > 0 ? ' (' + fileSize + ' MB)' : '')
        );

        // Vérifier la taille du fichier
        if (fileSize > 10) {
            alert('⚠️ Le fichier est trop volumineux (max 10MB)');
            $(this).val('');
            $(this).next('.custom-file-label').html('Choisir un fichier...');
        }
    });

    // Compteur de caractères pour le message
    var maxLength = 5000;
    $('#contenu').on('keyup', function() {
        var length = $(this).val().length;
        var remaining = maxLength - length;

        if (!$('#char-counter').length) {
            $(this).after('<small id="char-counter" class="form-text text-muted"></small>');
        }

        $('#char-counter').html(
            '<i class="fas fa-keyboard"></i> ' + length + ' / ' + maxLength + ' caractères'
        );

        if (remaining < 500 && remaining >= 100) {
            $('#char-counter').removeClass('text-muted text-danger').addClass('text-warning');
        } else if (remaining < 100) {
            $('#char-counter').removeClass('text-muted text-warning').addClass('text-danger');
        } else {
            $('#char-counter').removeClass('text-warning text-danger').addClass('text-muted');
        }
    });

    // Validation du formulaire avant soumission
    $('form[action*="messages.store"]').on('submit', function(e) {
        var destinataires = $('#destinataire_id').val();
        var sujet = $('#sujet').val().trim();
        var contenu = $('#contenu').val().trim();

        if (!destinataires || destinataires.length === 0) {
            e.preventDefault();
            alert('⚠️ Veuillez sélectionner au moins un destinataire');
            $('#destinataire_id').focus();
            return false;
        }

        if (sujet === '') {
            e.preventDefault();
            alert('⚠️ Veuillez entrer un objet pour le message');
            $('#sujet').focus();
            return false;
        }

        if (contenu === '') {
            e.preventDefault();
            alert('⚠️ Veuillez écrire un message');
            $('#contenu').focus();
            return false;
        }

        // Afficher un loader
        var $button = $(this).find('button[type="submit"]');
        $button.prop('disabled', true);
        $button.html('<span class="loading-spinner mr-2"></span> Envoi en cours...');
    });


    // ========================================
    // SUPPRESSION DE MESSAGE
    // ========================================

    window.deleteMessage = function(messageId) {
        if (confirm('⚠️ Êtes-vous sûr de vouloir supprimer ce message ?\n\nCette action est irréversible.')) {
            // Afficher un loader
            $('button[onclick*="deleteMessage"]').prop('disabled', true).html(
                '<span class="loading-spinner mr-2"></span> Suppression...'
            );

            $.ajax({
                url: '/messages/' + messageId,
                type: 'POST',
                data: {
                    _method: 'DELETE',
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    // Animation de succès
                    showNotification('✓ Message supprimé avec succès', 'success');

                    // Redirection après un court délai
                    setTimeout(function() {
                        window.location.href = '/messages';
                    }, 1000);
                },
                error: function(xhr) {
                    showNotification('✗ Erreur lors de la suppression du message', 'danger');
                    $('button[onclick*="deleteMessage"]').prop('disabled', false).html(
                        '<i class="fas fa-trash"></i> Supprimer'
                    );
                }
            });
        }
    };


    // ========================================
    // MARQUAGE AUTOMATIQUE COMME LU
    // ========================================

    // Si on est sur la page de détail d'un message reçu
    if ($('.message-content').length && window.location.pathname.includes('/messages/')) {
        // Le message est déjà marqué comme lu côté serveur
        // On peut ajouter une animation pour indiquer la lecture
        $('.message-content').hide().fadeIn(800);
    }


    // ========================================
    // ACTUALISATION AUTOMATIQUE
    // ========================================

    // Actualiser le compteur de messages non lus toutes les 30 secondes
    if ($('#recus-tab').length) {
        setInterval(function() {
            // Requête AJAX pour obtenir le nombre de messages non lus
            $.get('/messages/unread-count', function(data) {
                if (data.count > 0) {
                    var badge = $('#recus-tab').find('.badge');
                    if (badge.length) {
                        badge.text(data.count);
                    } else {
                        $('#recus-tab').append(
                            '<span class="badge badge-danger">' + data.count + '</span>'
                        );
                    }
                } else {
                    $('#recus-tab').find('.badge').remove();
                }
            });
        }, 30000); // Toutes les 30 secondes
    }


    // ========================================
    // NOTIFICATIONS TOAST
    // ========================================

    function showNotification(message, type = 'info') {
        var bgClass = 'bg-' + type;
        var icon = type === 'success' ? 'fa-check-circle' :
                   type === 'danger' ? 'fa-exclamation-circle' : 'fa-info-circle';

        var $toast = $('<div class="toast-notification ' + bgClass + '">' +
            '<i class="fas ' + icon + '"></i> ' + message +
            '</div>');

        $('body').append($toast);

        setTimeout(function() {
            $toast.addClass('show');
        }, 100);

        setTimeout(function() {
            $toast.removeClass('show');
            setTimeout(function() {
                $toast.remove();
            }, 300);
        }, 3000);
    }


    // ========================================
    // RACCOURCIS CLAVIER
    // ========================================

    $(document).on('keydown', function(e) {
        // Ctrl/Cmd + M = Nouveau message
        if ((e.ctrlKey || e.metaKey) && e.key === 'm') {
            e.preventDefault();
            window.location.href = '/messages/create';
        }

        // Echap = Fermer les modals ou retourner à la liste
        if (e.key === 'Escape') {
            if (window.location.pathname.includes('/messages/')) {
                window.location.href = '/messages';
            }
        }
    });


    // ========================================
    // INITIALISATION
    // ========================================

    // Afficher un message de bienvenue si l'utilisateur arrive sur la messagerie
    if (sessionStorage.getItem('messageWelcome') !== 'shown') {
        setTimeout(function() {
            showNotification('Bienvenue dans votre messagerie ! 💬', 'info');
            sessionStorage.setItem('messageWelcome', 'shown');
        }, 500);
    }

    // Smooth scroll pour les animations
    $('html').css('scroll-behavior', 'smooth');

});

// ========================================
// CSS POUR LES NOTIFICATIONS TOAST
// ========================================
if (!$('#toast-styles').length) {
    $('head').append(`
        <style id="toast-styles">
            .toast-notification {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 25px;
                border-radius: 8px;
                color: white;
                font-weight: 500;
                z-index: 9999;
                opacity: 0;
                transform: translateX(400px);
                transition: all 0.3s ease;
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            }

            .toast-notification.show {
                opacity: 1;
                transform: translateX(0);
            }

            .toast-notification.bg-success {
                background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
            }

            .toast-notification.bg-danger {
                background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
            }

            .toast-notification.bg-info {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
        </style>
    `);
}
