@echo off
echo Installation de PHPMailer...
echo.

REM Vérifier si Composer est installé
composer --version >nul 2>&1
if errorlevel 1 (
    echo ERREUR: Composer n'est pas installé.
    echo Veuillez installer Composer depuis https://getcomposer.org/
    pause
    exit /b 1
)

REM Installer PHPMailer
echo Installation de PHPMailer via Composer...
composer require phpmailer/phpmailer

echo.
echo Installation terminée !
echo.
echo N'oubliez pas de :
echo 1. Configurer vos paramètres SMTP dans config_smtp.php
echo 2. Ajouter la colonne mail_envoye à la table historique_seance
echo 3. Configurer le cron job pour exécuter notifier_publication.php
echo.
pause
