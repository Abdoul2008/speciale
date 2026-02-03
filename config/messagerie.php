<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Configuration de la Messagerie
    |--------------------------------------------------------------------------
    |
    | Configuration des paramètres de la messagerie interne de l'application
    |
    */

    // Taille maximale des pièces jointes (en Mo)
    'max_attachment_size' => env('MESSAGE_MAX_ATTACHMENT_SIZE', 10),

    // Formats de fichiers autorisés pour les pièces jointes
    'allowed_attachment_types' => [
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar',
        'jpg', 'jpeg', 'png', 'gif'
    ],

    // Nombre de messages par page
    'pagination' => [
        'recus' => env('MESSAGE_PAGINATION_RECUS', 10),
        'envoyes' => env('MESSAGE_PAGINATION_ENVOYES', 10),
    ],

    // Délai avant marquage automatique comme lu (en secondes)
    // 0 = marqué immédiatement à l'ouverture
    'auto_mark_read_delay' => env('MESSAGE_AUTO_READ_DELAY', 0),

    // Activer l'actualisation automatique du compteur
    'auto_refresh_enabled' => env('MESSAGE_AUTO_REFRESH', true),

    // Intervalle d'actualisation automatique (en millisecondes)
    'auto_refresh_interval' => env('MESSAGE_AUTO_REFRESH_INTERVAL', 30000),

    // Longueur maximale du contenu d'un message
    'max_content_length' => env('MESSAGE_MAX_LENGTH', 5000),

    // Activer les notifications par email
    'email_notifications' => env('MESSAGE_EMAIL_NOTIFICATIONS', false),

    // Activer la suppression des messages
    'allow_delete' => env('MESSAGE_ALLOW_DELETE', true),

    // Permettre la suppression uniquement par l'expéditeur
    'delete_sender_only' => env('MESSAGE_DELETE_SENDER_ONLY', false),

    // Conservation des pièces jointes après suppression du message
    'keep_attachments_after_delete' => env('MESSAGE_KEEP_ATTACHMENTS', false),

    // Activer le mode brouillon
    'drafts_enabled' => env('MESSAGE_DRAFTS_ENABLED', false),

    // Durée de conservation des messages supprimés (en jours)
    // 0 = suppression définitive immédiate
    'soft_delete_retention' => env('MESSAGE_SOFT_DELETE_DAYS', 0),

    // Activer les réponses rapides prédéfinies
    'quick_replies_enabled' => env('MESSAGE_QUICK_REPLIES', false),

    // Réponses rapides prédéfinies
    'quick_replies' => [
        'Bien reçu, merci.',
        'Je reviens vers vous rapidement.',
        'Noté, je m\'en occupe.',
        'Merci pour l\'information.',
    ],

    // Longueur maximale du sujet
    'max_subject_length' => 255,

    // Prévisualisation du contenu dans la liste (nombre de caractères)
    'preview_length' => 150,

    // Activer la recherche avancée
    'advanced_search' => env('MESSAGE_ADVANCED_SEARCH', false),

    // Activer les conversations groupées
    'group_conversations' => env('MESSAGE_GROUP_CONVERSATIONS', true),

    // Couleurs des avatars (dégradés CSS)
    'avatar_colors' => [
        'primary' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
        'success' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
        'info' => 'linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%)',
        'warning' => 'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)',
    ],

    // Activer les raccourcis clavier
    'keyboard_shortcuts' => env('MESSAGE_KEYBOARD_SHORTCUTS', true),

    // Raccourcis clavier personnalisés
    'shortcuts' => [
        'new_message' => 'Ctrl+M',
        'search' => 'Ctrl+F',
        'reply' => 'Ctrl+R',
        'back' => 'Escape',
    ],

    // Activer les animations
    'animations_enabled' => env('MESSAGE_ANIMATIONS', true),

    // Durée des animations (en millisecondes)
    'animation_duration' => 300,

    // Activer le mode sombre
    'dark_mode' => env('MESSAGE_DARK_MODE', false),

];
