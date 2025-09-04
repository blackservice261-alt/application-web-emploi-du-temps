# Système de Gestion des Droits d'Accès

## Vue d'ensemble

Ce système implémente une gestion des droits d'accès basée sur les rôles utilisateur. Trois niveaux d'accès sont définis :

### 1. **Administrateur (admin)**
- **Accès complet** à toutes les fonctionnalités
- Peut gérer les comptes utilisateurs
- Peut accéder à toutes les listes et formulaires
- Peut créer, modifier et supprimer tous les éléments

### 2. **Responsable Pédagogique (responsable)**
- **Accès limité** : tout sauf la gestion des comptes
- Peut gérer les étudiants, enseignants, salles, cours, promotions
- Peut accéder aux emplois du temps
- **Ne peut pas** : gérer les comptes utilisateurs (ListeComptesActifs.php, formulaire_compte.php)

### 3. **Enseignant (enseignant)**
- **Accès restreint** : uniquement ses propres données
- Peut voir et gérer ses disponibilités
- Peut consulter son emploi du temps
- **Ne peut pas** : accéder aux listes générales ou aux formulaires d'administration

## Fichiers Principaux

### `check_auth.php`
Fichier central de vérification d'authentification contenant :
- Vérification de session
- Fonctions de contrôle des rôles
- Fonctions utilitaires pour les droits d'accès

### `bienvenue.php`
Page de connexion avec redirection automatique selon le rôle :
- **Admin** → `tableau_de_bord.php`
- **Enseignant** → `emploi_temps_enseignant.php`
- **Responsable** → `tableau_de_bord.php`

### `menu.php`
Menu dynamique qui s'adapte au rôle de l'utilisateur :
- Affiche uniquement les sections autorisées
- Change le titre selon le rôle (Admin/Enseignant/Responsable)

### `logout.php`
Fichier de déconnexion qui détruit la session et redirige vers la page d'accueil.

## Fonctions Utilitaires

### Dans `check_auth.php`

```php
// Vérifier si l'utilisateur a un rôle spécifique
checkRole($requiredRoles)

// Rediriger si l'utilisateur n'a pas les droits
requireRole($requiredRoles, $redirectUrl)

// Vérifications rapides
isAdmin()
isResponsable()
isEnseignant()
canAccessAdmin()
```

## Protection des Pages

Chaque page protégée doit inclure au début :

```php
<?php
require_once 'check_auth.php';
// Définir les rôles autorisés
requireRole(['admin', 'responsable']); // ou un seul rôle
?>
```

## Matrice des Droits d'Accès

| Page | Admin | Responsable | Enseignant |
|------|-------|-------------|------------|
| Tableau de bord | ✅ | ✅ | ✅ |
| Comptes actifs | ✅ | ❌ | ❌ |
| Ajouter compte | ✅ | ❌ | ❌ |
| Liste enseignants | ✅ | ✅ | ❌ |
| Disponibilités | ✅ | ✅ | ✅ |
| Emploi temps enseignant | ✅ | ✅ | ✅ |
| Liste étudiants | ✅ | ✅ | ❌ |
| Liste salles | ✅ | ✅ | ❌ |
| Liste cours | ✅ | ✅ | ❌ |
| Liste promotions | ✅ | ✅ | ❌ |
| Liste campus | ✅ | ✅ | ❌ |
| Liste UFR | ✅ | ✅ | ❌ |
| Liste départements | ✅ | ✅ | ❌ |
| Liste équipements | ✅ | ✅ | ❌ |
| Emploi du temps général | ✅ | ❌ | ❌ |
| Emploi temps étudiant | ✅ | ✅ | ❌ |

## Test du Système

Utilisez `test_roles.php` pour vérifier :
- Les informations de session
- Les droits d'accès actuels
- Les pages accessibles selon le rôle

## Sécurité

- **Sessions** : Vérification systématique de l'existence de la session
- **Rôles** : Validation du rôle utilisateur à chaque accès
- **Redirection** : Redirection automatique vers la page de connexion si non authentifié
- **Protection** : Toutes les pages sensibles sont protégées

## Utilisation

1. **Connexion** : L'utilisateur se connecte via `bienvenue.php`
2. **Redirection** : Redirection automatique selon le rôle
3. **Navigation** : Menu adapté au rôle de l'utilisateur
4. **Protection** : Vérification des droits à chaque page
5. **Déconnexion** : Destruction de la session via `logout.php`

## Maintenance

Pour ajouter une nouvelle page protégée :
1. Ajouter `require_once 'check_auth.php';` au début
2. Définir les rôles autorisés avec `requireRole()`
3. Mettre à jour la matrice des droits ci-dessus
4. Tester avec `test_roles.php` 