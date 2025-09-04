# Système d'Actualisation Automatique des Disponibilités des Salles

## Vue d'ensemble

Ce système permet d'actualiser automatiquement les disponibilités des salles en fonction des cours programmés dans l'emploi du temps. Il utilise une procédure stockée MySQL et peut être exécuté automatiquement via une tâche cron.

## Fonctionnalités

- **Actualisation automatique** : Met à jour les disponibilités des salles quotidiennement
- **Créneaux horaires personnalisés** : Respecte les créneaux horaires spécifiques de l'établissement
- **Gestion des cours programmés** : Marque automatiquement les créneaux occupés par des cours
- **Nettoyage automatique** : Supprime les anciennes disponibilités (plus de 4 semaines)
- **Logs détaillés** : Enregistre toutes les opérations pour le suivi

## Créneaux Horaires Supportés

Le système utilise les créneaux horaires suivants :
- 08:00 - 09:00
- 09:00 - 10:00
- 10:15 - 11:15
- 11:15 - 12:15
- 12:15 - 13:15
- 13:15 - 14:15
- 14:15 - 15:15
- 15:30 - 16:30
- 16:30 - 17:00
- 17:30 - 23:00

## Installation

### 1. Créer la procédure stockée

Exécutez le fichier SQL `actualiser_disponibilites.sql` dans votre base de données MySQL :

```bash
mysql -u username -p database_name < actualiser_disponibilites.sql
```

### 2. Configurer la tâche cron

Ajoutez la ligne suivante à votre crontab pour exécuter l'actualisation quotidiennement à minuit :

```bash
# Ouvrir le crontab
crontab -e

# Ajouter cette ligne
0 0 * * * /usr/bin/php /chemin/vers/PAGE_ADMIN2/actualiser_disponibilites_cron.php
```

### 3. Vérifier les permissions

Assurez-vous que le dossier `logs/` est créable par l'utilisateur web :

```bash
mkdir -p /chemin/vers/PAGE_ADMIN2/logs
chmod 755 /chemin/vers/PAGE_ADMIN2/logs
chown www-data:www-data /chemin/vers/PAGE_ADMIN2/logs
```

## Utilisation

### Exécution manuelle

Pour exécuter l'actualisation manuellement :

```bash
php actualiser_disponibilites_cron.php
```

### Vérification des logs

Les logs sont stockés dans `logs/actualisation_disponibilites.log` :

```bash
tail -f logs/actualisation_disponibilites.log
```

### Test de la procédure

Pour tester la procédure directement en SQL :

```sql
CALL actualiser_disponibilites();
```

## Structure de la base de données

### Table `disponibilite_slt`

Cette table stocke les disponibilités des salles :

```sql
CREATE TABLE disponibilite_slt (
    idDSPSLT INT PRIMARY KEY AUTO_INCREMENT,
    idSL INT NOT NULL,
    dateDSPSLT DATE,
    jourDSPSLT VARCHAR(20),
    heureDebutDSPSLT TIME,
    heureFinDSPSLT TIME,
    statutDSPSLT ENUM('disponible', 'indisponible') DEFAULT 'disponible',
    FOREIGN KEY (idSL) REFERENCES salle(idSL)
);
```

### Index de performance

Les index suivants sont créés automatiquement :

- `idx_disponibilite_slt_salle_date` sur (idSL, dateDSPSLT, heureDebutDSPSLT)
- `idx_seance_salle_date` sur (idSL, dateSeance, heureDebutSeance)

## Intégration avec l'interface

Le bouton "Disponibilité" dans la liste des salles utilise ce système pour afficher :

- Les créneaux disponibles (vert)
- Les créneaux occupés par des cours (rouge)
- Les informations sur les cours programmés

## Dépannage

### Erreurs courantes

1. **Procédure non trouvée** : Vérifiez que le fichier SQL a été exécuté correctement
2. **Permissions insuffisantes** : Vérifiez les permissions du dossier logs/
3. **Erreur de connexion** : Vérifiez les paramètres de connexion dans CONNECTIONBD.php

### Logs d'erreur

Consultez les logs pour identifier les problèmes :

```bash
grep "ERROR" logs/actualisation_disponibilites.log
```

### Test de connexion

Testez la connexion à la base de données :

```bash
php -r "require_once 'CONNECTIONBD.php'; echo 'Connexion OK';"
```

## Maintenance

### Nettoyage automatique

Le système nettoie automatiquement :
- Les anciennes disponibilités (plus de 4 semaines)
- Les anciens fichiers de log (plus de 30 jours)

### Sauvegarde

Il est recommandé de sauvegarder régulièrement :
- La table `disponibilite_slt`
- Les fichiers de log
- La procédure stockée

## Support

Pour toute question ou problème, consultez :
1. Les logs d'erreur
2. La documentation MySQL
3. Les logs de l'application web 