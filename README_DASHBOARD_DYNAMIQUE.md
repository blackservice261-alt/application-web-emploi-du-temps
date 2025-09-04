# Dashboard Dynamique - Emplois du Temps

## Vue d'ensemble

Le tableau de bord a été modifié pour afficher des données dynamiques et réelles au lieu de données statiques. Il affiche maintenant :

1. **Statistiques réelles** : Nombre exact d'étudiants, enseignants, salles, équipements et emplois du temps publiés
2. **Emplois du temps complets** : Affichage de tous les emplois du temps publiés pour les étudiants et enseignants
3. **Accès rapide animé** : Cartes cliquables avec animations pour accéder rapidement à toutes les pages de gestion

## Fichiers modifiés/créés

### Nouveaux fichiers créés :

1. **`api_statistiques_dashboard.php`**
   - Récupère les statistiques exactes depuis la base de données
   - Compte le nombre d'étudiants, enseignants, salles, équipements et emplois du temps publiés

2. **`api_emplois_dashboard.php`**
   - Récupère les emplois du temps des deux semaines (actuelle et prochaine)
   - Utilise les procédures stockées existantes pour récupérer les données
   - Retourne les données pour les étudiants et enseignants

3. **`api_emplois_tous.php`**
   - Récupère tous les emplois du temps publiés sans restriction de date
   - Utilise les procédures stockées existantes pour récupérer toutes les données
   - Retourne tous les emplois du temps pour les étudiants et enseignants

4. **`test_dashboard.html`**
   - Fichier de test pour vérifier le fonctionnement des APIs

### Fichier modifié :

1. **`tableau_de_bord.php`**
   - Remplacement des données statiques par des données dynamiques
   - Ajout de sections pour afficher tous les emplois du temps publiés
   - Intégration de JavaScript pour charger et afficher les données
   - Suppression des boutons "Modifier" et ajout d'une section d'accès rapide
   - Ajout d'animations CSS pour les cartes d'accès rapide

## Fonctionnalités

### Statistiques en temps réel
- **Étudiants** : Nombre total d'étudiants enregistrés
- **Enseignants** : Nombre total d'enseignants enregistrés  
- **Salles** : Nombre total de salles avec barre de progression
- **Équipements** : Nombre total d'équipements
- **Emplois du temps publiés** : Nombre total de séances définitives publiées

### Emplois du temps complets
- **Tous les emplois étudiants** : Affichage de tous les emplois du temps étudiants publiés
- **Tous les emplois enseignants** : Affichage de tous les emplois du temps enseignants publiés
- **Regroupement intelligent** : Les séances sont regroupées par promotion (étudiants) ou par enseignant
- **Affichage coloré** : Chaque groupe a une couleur pastel différente pour une meilleure lisibilité
- **Séances multiples** : Support pour afficher plusieurs séances dans le même créneau horaire

### Accès rapide animé
- **8 cartes d'accès rapide** : Gestion des étudiants, enseignants, salles, équipements, cours, promotions, disponibilités et comptes
- **Animations au survol** : Effets de translation, rotation et pulsation des icônes
- **Effet de brillance** : Animation de brillance qui traverse la carte au survol
- **Animation d'entrée** : Les cartes apparaissent avec un délai progressif
- **Couleurs distinctives** : Chaque carte a sa propre couleur de bordure
- **Navigation directe** : Clic sur une carte pour accéder directement à la page correspondante

### Navigation
- Boutons "Voir tous" pour accéder aux pages complètes d'emplois du temps
- Cartes d'accès rapide pour toutes les pages de gestion
- Interface intuitive et responsive

## Structure des données

### API Statistiques
```json
{
  "success": true,
  "data": {
    "etudiants": 150,
    "enseignants": 25,
    "salles": 30,
    "equipements": 45,
    "emplois_du_temps": 120
  }
}
```

### API Emplois du Temps
```json
{
  "success": true,
  "data": {
    "etudiants": [...],
    "enseignants": [...]
  }
}
```

## Utilisation

1. **Accès au dashboard** : Naviguez vers `tableau_de_bord.php`
2. **Test des APIs** : Utilisez `test_dashboard.html` pour vérifier le fonctionnement
3. **Données automatiques** : Les données se chargent automatiquement au chargement de la page
4. **Accès rapide** : Cliquez sur les cartes animées pour accéder aux pages de gestion

## Dépendances

- jQuery (déjà inclus dans le projet)
- Bootstrap (déjà inclus dans le projet)
- CSS personnalisé (`emploi-du-temps.css` déjà existant)
- Base de données avec les tables : `etudiant`, `enseignant`, `salle`, `equipement`, `seance`
- Procédures stockées : `visualiser_toutes_seances_definitives`, `visualiser_emplois_enseignants_par_periode`

## Notes techniques

- Les calculs de semaines sont basés sur le lundi au dimanche
- Les emplois du temps utilisent les créneaux horaires simplifiés : 08h00-12h15, 13h15-17h00, 17h30-23h00
- Les couleurs pastel sont générées automatiquement pour chaque groupe
- Le système gère les cas où aucun emploi du temps n'est disponible
- Les animations CSS utilisent des transitions fluides et des keyframes
- Les cartes d'accès rapide sont entièrement cliquables avec des effets visuels

## Pages d'accès rapide

1. **Gestion Étudiants** → `Listesetudiants2.php`
2. **Gestion Enseignants** → `Listesenseignants2.php`
3. **Gestion Salles** → `Listessalles2.php`
4. **Gestion Équipements** → `Listesequipement2.php`
5. **Gestion Cours** → `Listescours2.php`
6. **Gestion Promotions** → `Listespromotion2.php`
7. **Gestion Disponibilités** → `Listesdisponibilite2.php`
8. **Gestion Comptes** → `ListeComptesActifs.php`

## Améliorations futures possibles

1. Ajout de filtres par filière/niveau pour les étudiants
2. Ajout de filtres par département pour les enseignants
3. Export PDF/PNG des emplois du temps depuis le dashboard
4. Actualisation automatique des données (AJAX polling)
5. Graphiques et visualisations supplémentaires
6. Notifications en temps réel pour les nouveaux emplois du temps
7. Mode sombre/clair pour l'interface 