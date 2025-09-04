// Fonction pour vérifier les disponibilités
async function checkAvailability(courseData) {
    try {
        const response = await $.ajax({
            url: 'check_availability.php',
            type: 'POST',
            dataType: 'json',
            data: courseData
        });

        return response;
    } catch (error) {
        console.error('Erreur:', error);
        return { error: "Une erreur s'est produite lors de la vérification des disponibilités" };
    }
}

// Fonction pour charger les salles disponibles
async function loadAvailableRooms(day, startTime, endTime, date) {
    try {
        const response = await $.ajax({
            url: 'get_available_rooms.php',
            type: 'GET',
            dataType: 'json',
            data: { 
                day: day, 
                startTime: startTime, 
                endTime: endTime,
                date: date
            }
        });

        if (response.error) {
            throw new Error(response.error);
        }

        // Mettre à jour la liste des salles
        const roomList = document.getElementById('roomList');
        if (roomList) {
            roomList.innerHTML = '';
            response.rooms.forEach(room => {
                const option = document.createElement('option');
                option.value = room.nomSL;
                option.dataset.id = room.idSL;
                option.textContent = `${room.nomSL} (${room.campus || 'Campus non défini'})`;
                roomList.appendChild(option);
            });
        }

        return response.rooms;
    } catch (error) {
        console.error('Erreur:', error);
        return [];
    }
}

// Fonction pour charger les enseignants disponibles
async function loadAvailableTeachers(day, startTime, endTime, date) {
    try {
        const response = await $.ajax({
            url: 'get_available_teachers.php',
            type: 'GET',
            dataType: 'json',
            data: { 
                day: day, 
                startTime: startTime, 
                endTime: endTime,
                date: date
            }
        });

        if (response.error) {
            throw new Error(response.error);
        }

        // Mettre à jour la liste des enseignants
        const teacherList = document.getElementById('teacherList');
        if (teacherList) {
            teacherList.innerHTML = '';
            response.teachers.forEach(teacher => {
                const option = document.createElement('option');
                option.value = `${teacher.nomES} ${teacher.prenomES}`;
                option.dataset.id = teacher.idES;
                option.textContent = `${teacher.prenomES} ${teacher.nomES} (${teacher.gradeES || 'Grade non défini'})`;
                teacherList.appendChild(option);
            });
        }

        return response.teachers;
    } catch (error) {
        console.error('Erreur:', error);
        return [];
    }
}

// Fonction pour vérifier les disponibilités avant d'enregistrer
async function verifyAndSaveCourse() {
    const courseName = document.getElementById('courseName').value;
    const teacherName = document.getElementById('teacherName').value;
    const teacherId = document.querySelector('#teacherList option[value="'+teacherName+'"]')?.dataset.id;
    const roomName = document.getElementById('roomNumber').value;
    const roomId = document.querySelector('#roomList option[value="'+roomName+'"]')?.dataset.id;
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;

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

    if (!courseName || !teacherName || !roomName || !startDate || !endDate || selectedDays.length === 0) {
        alert('Veuillez remplir tous les champs obligatoires et sélectionner au moins un jour.');
        return;
    }

    // Vérifier les disponibilités
    const availabilityCheck = await checkAvailability({
        teacherId: teacherId,
        roomId: roomId,
        days: selectedDays
    });

    if (availabilityCheck.error) {
        alert(availabilityCheck.error);
        return;
    }

    if (availabilityCheck.conflicts && availabilityCheck.conflicts.length > 0) {
        let conflictMessage = "Conflits détectés:\n";
        availabilityCheck.conflicts.forEach(conflict => {
            conflictMessage += `- ${conflict.type} ${conflict.name} est indisponible le ${conflict.day} de ${conflict.startTime} à ${conflict.endTime}\n`;
        });
        
        if (confirm(conflictMessage + "\nVoulez-vous quand même enregistrer ce cours?")) {
            saveCourse();
        }
    } else {
        saveCourse();
    }
}

// Fonction pour calculer la date pour un jour donné dans une plage
function calculateDateForDay(startDate, endDate, dayName) {
    const days = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
    const dayIndex = days.indexOf(dayName);
    const start = new Date(startDate);
    const end = new Date(endDate);
    
    for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
        if (d.getDay() === dayIndex) {
            return d.toISOString().split('T')[0];
        }
    }
    return null;
}

// Fonction pour enregistrer en base de données
async function saveCourseToDatabase(courseData) {
    try {
        const response = await $.ajax({
            url: 'save_course.php',
            type: 'POST',
            dataType: 'json',
            data: courseData
        });

        if (response.success) {
            // Mettre à jour l'affichage si nécessaire
            console.log('Cours enregistré avec succès');
        } else {
            console.error('Erreur:', response.message);
            alert('Erreur lors de l\'enregistrement: ' + response.message);
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Une erreur s\'est produite lors de l\'enregistrement');
    }
}

// Fonction pour initialiser les événements de disponibilité
function initializeAvailabilityEvents() {
    // Ajouter un événement pour charger les disponibilités lorsqu'un jour est sélectionné
    document.querySelectorAll('input[name="days[]"]').forEach(checkbox => {
        checkbox.addEventListener('change', async function() {
            if (this.checked) {
                const dayId = this.id;
                const timeRangeId = 'timeRange' + dayId.replace('day', '');
                const timeRange = document.getElementById(timeRangeId);
                if (timeRange) {
                    const startTime = timeRange.querySelector('select:first-child').value;
                    const endTime = timeRange.querySelector('select:last-child').value;
                    const startDate = document.getElementById('startDate').value;
                    
                    if (startDate) {
                        const date = calculateDateForDay(startDate, startDate, this.value);
                        await loadAvailableRooms(this.value, startTime, endTime, date);
                        await loadAvailableTeachers(this.value, startTime, endTime, date);
                    }
                }
            }
        });
    });

    // Mettre à jour les disponibilités quand la date change
    const startDateInput = document.getElementById('startDate');
    if (startDateInput) {
        startDateInput.addEventListener('change', async function() {
            const startDate = this.value;
            const endDate = document.getElementById('endDate').value;
            
            document.querySelectorAll('input[name="days[]"]:checked').forEach(async checkbox => {
                const dayId = checkbox.id;
                const timeRangeId = 'timeRange' + dayId.replace('day', '');
                const timeRange = document.getElementById(timeRangeId);
                if (timeRange) {
                    const startTime = timeRange.querySelector('select:first-child').value;
                    const endTime = timeRange.querySelector('select:last-child').value;
                    const date = calculateDateForDay(startDate, endDate, checkbox.value);
                    
                    await loadAvailableRooms(checkbox.value, startTime, endTime, date);
                    await loadAvailableTeachers(checkbox.value, startTime, endTime, date);
                }
            });
        });
    }
}

// Initialiser les événements quand le DOM est chargé
document.addEventListener('DOMContentLoaded', function() {
    initializeAvailabilityEvents();
});

// Interception de la soumission du formulaire d'ajout/modification de séance
$(document).ready(function() {
    if ($('#courseForm').length) {
        $('#courseForm').off('submit').on('submit', async function(e) {
            e.preventDefault();
            // Récupérer les données du formulaire
            const formData = $(this).serializeArray();
            let data = {};
            formData.forEach(item => data[item.name] = item.value);
            // Pour les équipements multiples
            data['equipments'] = $('#equipment').val() || [];

            // Vérification des conflits via AJAX
            let response = await $.ajax({
                url: 'check_availability.php',
                type: 'POST',
                dataType: 'json',
                data: data
            });

            if (response.available) {
                // Pas de conflit, on enregistre directement
                saveCourseAjax(data);
            } else {
                // Conflit détecté, afficher un modal de confirmation
                let conflictMessage = '<div class="alert alert-warning"><h5>Conflits détectés:</h5><ul>';
                if (response.conflicts && response.conflicts.teacher) {
                    conflictMessage += `<li>Enseignant déjà occupé: ${response.conflicts.teacher.nomES} ${response.conflicts.teacher.prenomES} (${response.conflicts.teacher.nomCR} en salle ${response.conflicts.teacher.nomSL})</li>`;
                }
                if (response.conflicts && response.conflicts.room) {
                    conflictMessage += `<li>Salle déjà occupée: ${response.conflicts.room.nomSL} (${response.conflicts.room.nomCR} avec ${response.conflicts.room.nomES} ${response.conflicts.room.prenomES})</li>`;
                }
                conflictMessage += '</ul><p>Voulez-vous quand même enregistrer cette séance ?</p></div>';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Conflits détectés',
                        html: conflictMessage,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Oui, enregistrer',
                        cancelButtonText: 'Non, modifier'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            saveCourseAjax(data);
                        }
                    });
                } else {
                    if (confirm('Conflit détecté. Voulez-vous quand même enregistrer ?')) {
                        saveCourseAjax(data);
                    }
                }
            }
        });
    }

    // Correction : dégriser le champ cours dès qu'il y a du texte dans le champ enseignant
    function updateCourseField() {
        var enseignant = $('#teacherName').val();
        var promotion = typeof getSelectedPromotionId === 'function' ? getSelectedPromotionId() : ($('#promotionName').val() || '');
        if (enseignant && promotion) {
            $('#courseName').prop('disabled', false);
            // Charger la liste des cours pour la promotion et l'enseignant
            $.get('get_courses_by_promotion_teacher.php', { promotion: promotion, enseignant: enseignant }, function(data) {
                let options = '';
                if (data && data.courses && data.courses.length > 0) {
                    data.courses.forEach(function(c) {
                        options += `<option value="${c.nomCR}">`;
                    });
                }
                $('#courseList').html(options);
            }, 'json');
        } else {
            $('#courseName').prop('disabled', true);
            $('#courseList').html('');
        }
    }
    // Appliquer sur input ET change
    $('#teacherName').on('input change', updateCourseField);
    $('#promotionName').on('input change', updateCourseField);

    // Filtrage dynamique des jours et heures selon la disponibilité de l'enseignant
    function updateDaysAndHoursByDisponibilite() {
        var enseignant = $('#teacherName').val();
        var promotion = typeof getSelectedPromotionId === 'function' ? getSelectedPromotionId() : ($('#promotionName').val() || '');
        var startDate = $('#startDate').val();
        var endDate = $('#endDate').val();
        if (enseignant && promotion && startDate && endDate) {
            $.get('get_jours_disponibles.php', {
                enseignant: enseignant,
                promotion: promotion,
                startDate: startDate,
                endDate: endDate
            }, function(data) {
                const jours = data.jours || [];
                let visibleCount = 0;
                $('.day-item').each(function() {
                    const label = $(this).find('span').text().trim();
                    const checkbox = $(this).find('input[type="checkbox"]');
                    if (jours.includes(label)) {
                        $(this).show();
                        checkbox.prop('disabled', false).prop('checked', true); // coche par défaut
                        visibleCount++;
                        // Charger les heures disponibles pour ce jour
                        $.get('get_heures_disponibles.php', {
                            enseignant: enseignant,
                            promotion: promotion,
                            startDate: startDate,
                            endDate: endDate,
                            jour: label
                        }, function(hdata) {
                            if (hdata.heures && hdata.heures.length > 0) {
                                const h = hdata.heures[0];
                                $(`select[name='startHour[${label}]']`).val(h.heureDebutDSPES.substring(0,5));
                                $(`select[name='endHour[${label}]']`).val(h.heureFinDSPES.substring(0,5));
                            }
                        }, 'json');
                    } else {
                        $(this).show();
                        checkbox.prop('checked', false).prop('disabled', true);
                    }
                });
                // Afficher ou masquer le message d'alerte
                if ($('#noDaysAlert').length === 0) {
                    $('.days-container').append('<div id="noDaysAlert" class="alert alert-warning mt-3" style="display:none;">Aucune disponibilité fournie par l\'enseignant sur cette période.</div>');
                }
                if (visibleCount === 0) {
                    $('#noDaysAlert').show();
                } else {
                    $('#noDaysAlert').hide();
                }
            }, 'json');
        } else {
            // Si pas d'enseignant sélectionné, tout griser
            $('.day-item input[type="checkbox"]').prop('checked', false).prop('disabled', true);
            $('#noDaysAlert').hide();
        }
    }
    // Rafraîchir à chaque changement de enseignant, promotion, période
    $('#teacherName, #promotionName, #startDate, #endDate').on('input change', updateDaysAndHoursByDisponibilite);
});

// Fonction AJAX pour enregistrer la séance
function saveCourseAjax(data) {
    $.post('traitement_seance.php', data, function(response) {
        if (response.success) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Succès',
                    text: response.message || 'Séance enregistrée',
                    icon: 'success'
                }).then(() => { location.reload(); });
            } else {
                alert('Séance enregistrée');
                location.reload();
            }
        } else {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Erreur',
                    text: response.message || 'Erreur lors de l\'enregistrement',
                    icon: 'error'
                });
            } else {
                alert('Erreur lors de l\'enregistrement');
            }
        }
    }, 'json');
} 