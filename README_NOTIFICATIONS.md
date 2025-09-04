# Système de Notifications par Email - Emploi du Temps

## ⚡ Solution Instantanée (Recommandée)

### Avantages de la solution instantanée :
- ✅ **Envoi immédiat** : Emails envoyés dès la publication
- ✅ **Pas de cron job** : Plus simple à maintenir
- ✅ **Suppression automatique** : Notifications supprimées après lecture
- ✅ **Performance** : Pas de vérification périodique

### Intégration dans ton code de publication :

```php
// Après avoir inséré dans historique_seance :
$idHistSeance = $pdo->lastInsertId();

// Envoyer les notifications immédiatement
envoyerNotificationsPublication($idHistSeance);
```

### Configuration de l'email administrateur :

Chaque administrateur peut configurer ses propres paramètres SMTP :

1. **Accéder à la configuration** : Aller sur `configurer_smtp_admin.php`
2. **Configurer le mot de passe d'application Gmail** : Suivre les instructions sur la page
3. **Tester la configuration** : Publier une séance pour tester l'envoi d'email

Le système utilise automatiquement l'email de l'administrateur connecté comme expéditeur.

## 📧 Configuration des Notifications par Email

### 1. Installation de PHPMailer

#### Sur Windows (WAMP) :
```bash
# Exécuter le script d'installation
install_phpmailer.bat
```

#### Sur Linux/Mac :
```bash
# Installer Composer si pas déjà fait
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# Installer PHPMailer
composer require phpmailer/phpmailer
```

### 2. Configuration de la Base de Données

Exécuter les scripts SQL pour ajouter les colonnes nécessaires :

```sql
-- Exécuter le contenu de ajouter_colonnes_lu.sql
ALTER TABLE notification_disponibilite_es ADD COLUMN lu ENUM('OUI', 'NON') DEFAULT 'NON';
ALTER TABLE historique_seance ADD COLUMN lu ENUM('OUI', 'NON') DEFAULT 'NON';

-- Exécuter le contenu de ajouter_colonne_smtp_password.sql
ALTER TABLE utilisateur ADD COLUMN IF NOT EXISTS smtp_password VARCHAR(255) NULL AFTER email;
```

### 3. Configuration SMTP

Modifier `config_smtp.php` avec vos paramètres :

```php
'smtp' => [
    'host' => 'smtp.gmail.com',
    'port' => 587,
    'username' => 'votre-email@gmail.com',
    'password' => 'votre-mot-de-passe-application', // Mot de passe d'application Gmail
    'encryption' => 'tls',
    'from_email' => 'noreply@votre-domaine.ci',
    'from_name' => 'Emploi du temps - UPCI'
]
```

#### Configuration Gmail :
1. Activer l'authentification à 2 facteurs
2. Générer un mot de passe d'application
3. Utiliser ce mot de passe dans la configuration

### 4. Configuration du Cron Job

#### Sur Windows (Task Scheduler) :
1. Ouvrir le Planificateur de tâches
2. Créer une tâche de base
3. Déclencher : Toutes les 2 minutes
4. Action : Démarrer un programme
5. Programme : `C:\wamp64\bin\php\php8.x.x\php.exe`
6. Arguments : `C:\wamp64\www\PAGEADMINS\notifier_publication.php`

#### Sur Linux/Mac :
```bash
# Éditer le crontab
crontab -e

# Ajouter cette ligne (toutes les 2 minutes)
*/2 * * * * /usr/bin/php /chemin/absolu/notifier_publication.php >> /var/log/notifier_publication.log 2>&1
```

### 5. Test du Système

#### Test manuel :
```bash
php notifier_publication.php
```

#### Vérification des logs :
```bash
# Logs de succès
tail -f /var/log/notifier_publication.log

# Logs d'erreur
tail -f /var/log/mail_errors.log
```

## 🔧 Fonctionnalités

### ✅ Avantages de PHPMailer :
- **Fiabilité** : Moins de spam, arrive en inbox
- **HTML** : Support des templates HTML
- **Pièces jointes** : Facile à ajouter
- **Gestion d'erreurs** : Logs détaillés
- **SMTP** : Plus fiable que mail()

### 📋 Fonctionnement :
1. **Envoi instantané** : Dès la publication de séance
2. **Filtrage par rôle** : Chaque utilisateur voit ses notifications
3. **Marquage lu** : `lu = 'OUI'` après clic sur notification
4. **Affichage dropdown** : Uniquement dans les menus, pas d'affichage automatique
5. **Logs complets** : Succès et erreurs

### 👥 Filtrage par rôle :
- **Admin/Responsable** : Voient toutes les notifications et messages
- **Enseignants** : Voient seulement leurs messages de séances
- **Étudiants** : Voient seulement les messages de leur promotion
- **Notifications** : Visibles uniquement par Admin/Responsable

### 🎯 Notifications envoyées :
- **Enseignants** : Nouvelle séance publiée
- **Étudiants** : Nouvelle séance programmée
- **Détails** : Promotion, filière, niveau, groupe

## 🚨 Dépannage

### Erreurs courantes :
1. **SMTP Auth Failed** : Vérifier email/mot de passe
2. **Connection timeout** : Vérifier les paramètres SMTP
3. **Permission denied** : Vérifier les droits d'écriture des logs

### Logs utiles :
- `/var/log/notifier_publication.log` : Succès
- `/var/log/mail_errors.log` : Erreurs détaillées

## 📝 Notes importantes

- Les notifications ne sont envoyées qu'une seule fois par séance
- Le système fonctionne automatiquement sans intervention
- Compatible avec tous les serveurs SMTP (Gmail, Outlook, etc.)
- Logs conservés pour audit et débogage
