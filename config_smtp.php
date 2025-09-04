<?php
// Configuration SMTP pour les notifications par email
return [
    'smtp' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'username' => 'tonemail@gmail.com', // Remplace par ton email Gmail
        'password' => 'tonmotdepasse', // Remplace par ton mot de passe d'application Gmail
        'encryption' => 'tls',
        'from_email' => 'noreply@ton-domaine.ci',
        'from_name' => 'Emploi du temps - UPCI'
    ],
    
    // Configuration des logs
    'logs' => [
        'success_log' => '/var/log/notifier_publication.log',
        'error_log' => '/var/log/mail_errors.log'
    ],
    
    // Configuration des notifications
    'notifications' => [
        'check_interval' => 120, // Vérification toutes les 2 minutes (en secondes)
        'max_retries' => 3 // Nombre maximum de tentatives d'envoi
    ]
];
?>
