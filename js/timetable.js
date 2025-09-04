// Recherche emploi du temps promotion
async function searchTimetable() {
    const promotionId = document.getElementById('searchPromotion').value;
    const date = document.getElementById('searchDate').value;
    if (!promotionId || !date) {
        alert('Veuillez sélectionner une promotion et une date');
        return;
    }
    try {
        const response = await $.ajax({
            url: 'get_timetable.php',
            type: 'GET',
            dataType: 'json',
            data: { promotionId, date }
        });
        if (response.error) throw new Error(response.error);
        updateTimetableDisplay(response.schedule);
    } catch (error) {
        alert('Erreur lors de la recherche: ' + error.message);
    }
}

function updateTimetableDisplay(schedule) {
    const table = document.getElementById('timetableTable');
    const tbody = table.querySelector('tbody');
    tbody.innerHTML = '';
    if (!schedule || schedule.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Aucune séance trouvée</td></tr>';
        return;
    }
    schedule.forEach(seance => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${seance.dateSeance}</td>
            <td>${seance.jour}</td>
            <td>${seance.heureDebutSeance} - ${seance.heureFinSeance}</td>
            <td>${seance.cours}</td>
            <td>${seance.nomES} ${seance.prenomES}</td>
            <td>${seance.salle}</td>
        `;
        tbody.appendChild(tr);
    });
}

// Recherche emploi du temps enseignant
async function searchTeacherTimetable() {
    const teacherId = document.getElementById('searchTeacher').value;
    const weekInput = document.getElementById('searchWeek').value;
    if (!teacherId || !weekInput) {
        alert('Veuillez sélectionner un enseignant et une semaine');
        return;
    }
    const year = weekInput.substring(0, 4);
    const week = weekInput.substring(6);
    const startDate = getDateOfWeek(week, year);
    const endDate = new Date(startDate); endDate.setDate(startDate.getDate() + 6);
    try {
        const response = await $.ajax({
            url: 'generate_teacher_timetable.php',
            type: 'GET',
            dataType: 'json',
            data: {
                teacherId,
                startDate: startDate.toISOString().split('T')[0],
                endDate: endDate.toISOString().split('T')[0]
            }
        });
        if (response.error) throw new Error(response.error);
        updateTeacherTimetableDisplay(response.timetable);
    } catch (error) {
        alert('Erreur lors de la génération: ' + error.message);
    }
}

function updateTeacherTimetableDisplay(timetable) {
    const table = document.getElementById('teacherTimetableTable');
    const tbody = table.querySelector('tbody');
    tbody.innerHTML = '';
    if (!timetable || timetable.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">Aucune séance trouvée</td></tr>';
        return;
    }
    timetable.forEach(seance => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${seance.dateSeance}</td>
            <td>${seance.jour}</td>
            <td>${seance.heureDebutSeance} - ${seance.heureFinSeance}</td>
            <td>${seance.cours}</td>
            <td>${seance.fillierePM} ${seance.niveauPM} ${seance.groupePM || ''}</td>
            <td>${seance.salle}</td>
        `;
        tbody.appendChild(tr);
    });
}

function getDateOfWeek(week, year) {
    const date = new Date(year, 0, 1);
    const dayOffset = date.getDay();
    date.setDate(date.getDate() - dayOffset + (week - 1) * 7);
    return date;
}

// Génération automatique de l'emploi du temps
async function generateSchedule() {
    // Récupérer la promotion et la période sélectionnées
    const promotion = document.getElementById('promotionName') ? document.getElementById('promotionName').value : '';
    const startDate = document.getElementById('startDate') ? document.getElementById('startDate').value : '';
    const endDate = document.getElementById('endDate') ? document.getElementById('endDate').value : '';
    if (!promotion || !startDate || !endDate) {
        alert('Veuillez sélectionner une promotion et une période');
        return;
    }
    try {
        const response = await $.ajax({
            url: 'generer_auto.php',
            type: 'POST',
            dataType: 'json',
            data: { promotion, date_debut: startDate, date_fin: endDate }
        });
        if (response.success) {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Succès', 'Emploi du temps généré automatiquement', 'success');
            } else {
                alert('Emploi du temps généré');
            }
            loadSchedule(promotion, startDate, endDate);
        } else {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Erreur', response.message || 'Erreur lors de la génération', 'error');
            } else {
                alert('Erreur lors de la génération');
            }
        }
    } catch (error) {
        alert('Erreur lors de la génération: ' + error.message);
    }
}

// Chargement et affichage dynamique du planning
function loadSchedule(promotion, startDate, endDate) {
    if (!promotion || !startDate || !endDate) return;
    $.get('get_timetable.php', {
        idPM: promotion,
        date_debut: startDate,
        date_fin: endDate
    }, function(data) {
        if (data && data.schedule) {
            renderSchedule(data.schedule);
        } else {
            renderSchedule([]);
        }
    }, 'json');
}

// Rendu du planning dans le tableau existant
function renderSchedule(schedule) {
    const table = document.getElementById('timetableTable');
    if (!table) return;
    const tbody = table.querySelector('tbody');
    if (!tbody) return;
    tbody.innerHTML = '';
    if (!schedule || schedule.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">Aucune séance prévue</td></tr>';
        return;
    }
    // Grouper par créneau horaire et jour
    const days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
    const timeSlots = [
        '08:00-09:00', '09:00-10:00', '10:15-11:15', '11:15-12:15',
        '12:15-13:15', '13:15-14:15', '14:15-15:15', '15:30-16:30',
        '16:30-17:00', '17:30-23:00'
    ];
    // Pour chaque créneau horaire
    timeSlots.forEach((timeSlot, index) => {
        const row = document.createElement('tr');
        row.appendChild(Object.assign(document.createElement('td'), { className: 'timetable-time-cell', textContent: timeSlot }));
        days.forEach(day => {
            const cell = document.createElement('td');
            cell.className = 'timetable-cell';
            // Trouver les séances correspondantes
            const [slotStart, slotEnd] = timeSlot.split('-');
            const matchingSessions = schedule.filter(session => {
                // session.jour peut être en anglais, on convertit si besoin
                let sessionDay = session.jour;
                if (sessionDay && sessionDay.length > 3) {
                    // Corrige les noms anglais
                    const map = { 'Monday': 'Lundi', 'Tuesday': 'Mardi', 'Wednesday': 'Mercredi', 'Thursday': 'Jeudi', 'Friday': 'Vendredi', 'Saturday': 'Samedi', 'Sunday': 'Dimanche' };
                    sessionDay = map[sessionDay] || sessionDay;
                }
                return sessionDay === day && isTimeInSlot(session.heureDebutSeance, session.heureFinSeance, slotStart, slotEnd);
            });
            if (matchingSessions.length > 0) {
                matchingSessions.forEach(session => {
                    const div = document.createElement('div');
                    div.className = 'course-entry';
                    div.innerHTML = `<strong>${session.cours}</strong><br><small>${session.nomES || session.enseignant || ''}</small><br><small>Salle ${session.salle}</small>`;
                    cell.appendChild(div);
                });
                cell.classList.add('has-course');
            }
            row.appendChild(cell);
        });
        tbody.appendChild(row);
    });
}

function isTimeInSlot(startTime, endTime, slotStart, slotEnd) {
    // Format: HH:MM
    return (startTime >= slotStart && startTime < slotEnd) || 
           (endTime > slotStart && endTime <= slotEnd) ||
           (startTime <= slotStart && endTime >= slotEnd);
}

// Lier le bouton Générer automatiquement
$(document).ready(function() {
    $(document).on('click', '.btn-info', function() {
        if ($(this).text().includes('Générer')) {
            generateSchedule();
        }
    });
    // Charger le planning au chargement si promotion/période sélectionnée
    const promotion = document.getElementById('promotionName') ? document.getElementById('promotionName').value : '';
    const startDate = document.getElementById('startDate') ? document.getElementById('startDate').value : '';
    const endDate = document.getElementById('endDate') ? document.getElementById('endDate').value : '';
    if (promotion && startDate && endDate) {
        loadSchedule(promotion, startDate, endDate);
    }
    // Recharger le planning à chaque changement de promotion/période
    $('#promotionName, #startDate, #endDate').on('change', function() {
        const promotion = document.getElementById('promotionName') ? document.getElementById('promotionName').value : '';
        const startDate = document.getElementById('startDate') ? document.getElementById('startDate').value : '';
        const endDate = document.getElementById('endDate') ? document.getElementById('endDate').value : '';
        if (promotion && startDate && endDate) {
            loadSchedule(promotion, startDate, endDate);
        }
    });
}); 