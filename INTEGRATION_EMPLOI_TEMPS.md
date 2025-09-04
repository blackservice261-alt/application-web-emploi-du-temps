# Intégration du Système de Vérification des Disponibilités

## Vue d'ensemble

Ce guide explique comment intégrer le système de vérification des disponibilités des salles et enseignants dans le fichier `emploi_de_temps.php` existant.

## Fichiers créés

### 1. API PHP
- `check_availability.php` - Vérifie les conflits d'emploi du temps
- `get_available_rooms.php` - Récupère les salles disponibles
- `get_available_teachers.php` - Récupère les enseignants disponibles
- `save_course.php` - Enregistre les cours en base de données

### 2. JavaScript
- `js/course_availability.js` - Fonctions de gestion des disponibilités

## Modifications à apporter à emploi_de_temps.php

### 1. Inclure le fichier JavaScript

Ajoutez cette ligne dans la section `<head>` ou avant la fermeture de `</body>` :

```html
<script src="js/course_availability.js"></script>
```

### 2. Modifier les listes déroulantes

Remplacez les listes déroulantes existantes par des `<datalist>` avec des IDs spécifiques :

```html
<!-- Pour les enseignants -->
<input type="text" class="form-control" id="teacherName" list="teacherList" required>
<datalist id="teacherList">
    <!-- Les options seront chargées dynamiquement -->
</datalist>

<!-- Pour les salles -->
<input type="text" class="form-control" id="roomNumber" list="roomList" required>
<datalist id="roomList">
    <!-- Les options seront chargées dynamiquement -->
</datalist>
```

### 3. Modifier le bouton d'enregistrement

Remplacez l'appel à `saveCourse()` par `verifyAndSaveCourse()` :

```html
<button type="button" class="btn btn-primary" onclick="verifyAndSaveCourse()">
    <i class="fas fa-save mr-2"></i>Enregistrer
</button>
```

### 4. Modifier la fonction saveCourse()

Remplacez la fonction `saveCourse()` existante par cette version :

```javascript
function saveCourse() {
    const courseName = document.getElementById('courseName').value;
    const teacherName = document.getElementById('teacherName').value;
    const teacherId = document.querySelector('#teacherList option[value="'+teacherName+'"]')?.dataset.id;
    const roomName = document.getElementById('roomNumber').value;
    const roomId = document.querySelector('#roomList option[value="'+roomName+'"]')?.dataset.id;
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    const equipmentSelect = document.getElementById('equipment');
    const selectedEquipment = Array.from(equipmentSelect.selectedOptions).map(option => option.value);

    // Récupérer les jours sélectionnés avec leurs horaires
    const selectedDays = Array.from(document.querySelectorAll('input[name="days[]"]:checked')).map(checkbox => {
        const dayId = checkbox.id;
        const timeRangeId = 'timeRange' + dayId.replace('day', '');
        const timeRange = document.getElementById(timeRangeId);
        const startTime = timeRange.querySelector('select:first-child').value;
        const endTime = timeRange.querySelector('select:last-child').value;
        
        return {
            day: checkbox.value,
            startTime: startTime,
            endTime: endTime,
            date: calculateDateForDay(startDate, endDate, checkbox.value)
        };
    });

    if (courseName && teacherName && roomName && selectedCell && selectedDays.length > 0 && startDate && endDate) {
        // Formater les dates en format français
        const formatDate = (dateString) => {
            const date = new Date(dateString);
            return date.toLocaleDateString('fr-FR', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        };

        // Créer le contenu du cours
        const courseContent = `
            <div class="course-info">
                <strong>${courseName}</strong><br>
                <small><i class="fas fa-chalkboard-teacher"></i> ${teacherName}</small><br>
                <small><i class="fas fa-door-open"></i> ${roomName}</small>
                ${selectedEquipment.length > 0 ? `<br><small><i class="fas fa-tools"></i> ${selectedEquipment.join(', ')}</small>` : ''}
                <br><small><i class="fas fa-calendar-week"></i> Du ${formatDate(startDate)} au ${formatDate(endDate)}</small>
                <br><small><i class="fas fa-calendar-alt"></i> ${selectedDays.map(day => 
                    `${day.day} (${day.startTime}-${day.endTime})`
                ).join(', ')}</small>
            </div>
        `;

        // Ajouter le contenu à la cellule
        selectedCell.innerHTML = courseContent;
        selectedCell.classList.add('has-course');

        // Enregistrer en base de données
        saveCourseToDatabase({
            courseName,
            teacherId,
            teacherName,
            roomId,
            roomName,
            startDate,
            endDate,
            selectedDays,
            selectedEquipment
        });

        // Fermer le modal
        $('#courseModal').modal('hide');

        // Réinitialiser le formulaire
        document.getElementById('courseForm').reset();
    } else {
        // Afficher un message d'erreur si des champs sont manquants
        if (!startDate || !endDate) {
            alert('Veuillez sélectionner une période pour le cours.');
        } else if (selectedDays.length === 0) {
            alert('Veuillez sélectionner au moins un jour pour le cours.');
        }
    }
}
```

## Fonctionnalités ajoutées

### 1. Vérification automatique des disponibilités
- Vérifie les conflits d'emploi du temps avant l'enregistrement
- Affiche un message d'avertissement en cas de conflit
- Permet de continuer malgré les conflits si l'utilisateur le confirme

### 2. Chargement dynamique des listes
- Les salles disponibles sont chargées en fonction du créneau sélectionné
- Les enseignants disponibles sont chargés en fonction du créneau sélectionné
- Les listes se mettent à jour automatiquement quand les dates changent

### 3. Gestion des conflits
- Détection des conflits de salles
- Détection des conflits d'enseignants
- Affichage détaillé des conflits avec possibilité de continuer

### 4. Enregistrement en base de données
- Création automatique des cours s'ils n'existent pas
- Enregistrement des séances avec toutes les informations
- Gestion des équipements associés

## Créneaux horaires supportés

Le système utilise les créneaux horaires suivants selon vos préférences :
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

## Structure de la base de données

Le système utilise les tables suivantes :
- `seance` - Stocke les séances programmées
- `enseignant` - Informations sur les enseignants
- `salle` - Informations sur les salles
- `cours` - Informations sur les cours
- `seance_equipement` - Équipements utilisés dans les séances

## Dépannage

### Problèmes courants

1. **Erreur 404 sur les fichiers PHP** : Vérifiez que tous les fichiers sont dans le bon répertoire
2. **Erreur de connexion à la base de données** : Vérifiez les paramètres dans `CONNECTIONBD.php`
3. **Listes vides** : Vérifiez que les tables contiennent des données
4. **Conflits non détectés** : Vérifiez que les séances existent dans la base de données

### Logs

Les erreurs sont affichées dans la console du navigateur et dans les logs PHP du serveur.

## Test

Pour tester le système :

1. Ouvrez `emploi_de_temps.php`
2. Sélectionnez une date de début et de fin
3. Cochez un ou plusieurs jours
4. Vérifiez que les listes d'enseignants et de salles se mettent à jour
5. Remplissez le formulaire et cliquez sur "Enregistrer"
6. Vérifiez que les conflits sont détectés si applicable 