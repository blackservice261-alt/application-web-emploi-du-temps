$(function() {
    // Fonction utilitaire pour obtenir le nom du jour en français à partir d'une date
    function getDayNameFromDate(dateStr) {
        const jours = ['Dimanche','Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'];
        const d = new Date(dateStr);
        return jours[d.getDay()];
    }
    // Fonction utilitaire pour formater l'heure en HH:MM
    function formatHeure(h) {
        if (!h) return '';
        return h.slice(0,5); // "08:00:00" => "08:00"
    }
    
    // Fonction pour calculer la semaine (lundi à dimanche) à partir d'une date
    function getWeekDates(dateStr) {
        const date = new Date(dateStr);
        const dayOfWeek = date.getDay(); // 0 = dimanche, 1 = lundi, etc.
        
        // Calculer le lundi de la semaine
        const monday = new Date(date);
        const daysToMonday = dayOfWeek === 0 ? 6 : dayOfWeek - 1; // Si dimanche, aller au lundi précédent
        monday.setDate(date.getDate() - daysToMonday);
        
        // Calculer le dimanche de la semaine
        const sunday = new Date(monday);
        sunday.setDate(monday.getDate() + 6);
        
        return {
            debut: monday.toISOString().slice(0, 10), // Format YYYY-MM-DD
            fin: sunday.toISOString().slice(0, 10)
        };
    }

    // Filtrage dynamique des promotions selon période/type
    $('#rechTypeSeance, #rechDateDebut, #rechDateFin').off('change').on('change', function() {
        let type = $('#rechTypeSeance').val();
        let dateDebut = $('#rechDateDebut').val();
        let dateFin = $('#rechDateFin').val();
        console.log('Changement recherche :', {type, dateDebut, dateFin});
        if (dateDebut && dateFin && type) {
            $.ajax({
                url: 'api_emploi.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'charger_promotions',
                    date_debut: dateDebut,
                    date_fin: dateFin,
                    type_seance: type
                },
                success: function(response) {
                    $('#rechPromotion').empty().append('<option value="">-- Sélectionner une promotion --</option>');
                    if (response && response.length > 0) {
                        response.forEach(p => {
                            $('#rechPromotion').append(`<option value="${p.idPM}">${p.nom}</option>`);
                        });
                    } else {
                        $('#rechPromotion').append('<option value="">-- Aucune promotion disponible pour cette période/type --</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX chargement promotions:', error, xhr.responseText);
                    $('#rechPromotion').empty().append('<option value="">-- Erreur lors du chargement --</option>');
                }
            });
        }
    });
    $('#formRechercheEmploi').off('submit').on('submit', function(e) {
        e.preventDefault();
        let dateDebut = $('#rechDateDebut').val();
        let dateFin = $('#rechDateFin').val();
        let idPM = $('#rechPromotion').val();
        let type = $('#rechTypeSeance').val();
        // Vérifier le format des dates
        if (!/^\d{4}-\d{2}-\d{2}$/.test(dateDebut) || !/^\d{4}-\d{2}-\d{2}$/.test(dateFin)) {
            showNotification('error', 'Format de date invalide', 'Utilisez le format AAAA-MM-JJ.');
            return;
        }
        if (!idPM) {
            showNotification('warning', 'Promotion manquante', 'Veuillez sélectionner une promotion.');
            return;
        }
        let formData = {
            action: 'rechercher_seances_promotion',
            idPM: idPM,
            date_debut: dateDebut,
            date_fin: dateFin,
            type_seance: type
        };
        console.log('Recherche envoyée :', formData);
        $.ajax({
            url: 'api_emploi.php',
            type: 'POST',
            dataType: 'json',
            data: formData,
            success: function(response) {
                console.log('Réponse recherche :', response);
                if (response.success && response.data.length > 0) {
                    remplirTableauStatique(response.data);
                    showNotification('success', 'Recherche terminée', response.data.length + ' séance(s) trouvée(s)');
                } else {
                    showNotification('info', 'Aucun résultat', "Aucune séance trouvée pour cette période et cette promotion.");
                    // Vider le tableau
                    $('.timetable-cell').each(function() {
                        $(this).removeClass('has-course').css('background', '').html('<span class="add-icon"><i class="fas fa-plus"></i></span>');
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur AJAX recherche séances:', error, xhr.responseText);
                showNotification('error', 'Erreur de recherche', "Erreur lors de la recherche. Détail : " + error);
            }
        });
    });
    function chargerDetailsEmploiDuTemps(idEPLTPS) {
        if (!idEPLTPS) return;
        $.ajax({
            url: 'api_emploi.php',
            type: 'POST',
            dataType: 'json',
            data: { action: 'details_emploi', idEPLTPS: idEPLTPS },
            success: function(data) {
                if (data && data.success && data.details) {
                    // Afficher les détails dans l'en-tête
                    $('#info-annee').text(data.details.annee_academique || '');
                    $('#info-niveau').text(data.details.niveau || '');
                    $('#info-datedebut').text(data.details.date_debut || '');
                    $('#info-datefin').text(data.details.date_fin || '');
                }
            }
        });
    }

    function remplirTableauStatique(seances) {
        $('.timetable-cell').each(function() {
            $(this).removeClass('has-course').css('background', '').html('<span class="add-icon"><i class="fas fa-plus"></i></span>');
        });
        if (seances.length > 0) {
            // Charger les détails académiques via l'idEPLTPS de la première séance
            var idEPLTPS = seances[0].idEPLTPS || seances[0].idEplTps || seances[0].id_epltps || seances[0].idEPLTPS;
            chargerDetailsEmploiDuTemps(idEPLTPS);
        }
        seances.forEach(s => {
            // Toujours déterminer le jour à partir de la date
            let dateStr = s.date_seance || s.dateSeance || s.date || '';
            let jour = getDayNameFromDate(dateStr);
            // Plage horaire au format HH:MM-HH:MM
            let heureDebut = formatHeure(s.heure_debut || s.heureDebut);
            let heureFin = formatHeure(s.heure_fin || s.heureFin);
            let plage = heureDebut + '-' + heureFin;
            // Sélection de la cellule
            let cellule = $(`.timetable-cell[data-jour="${jour}"][data-heure="${plage}"]`);
            
            // Préparer les données de séance pour le stockage
            let seanceData = {
                idSeance: s.idSeance || s.id_seance || '',
                dateSeance: dateStr,
                heureDebutSeance: heureDebut,
                heureFinSeance: heureFin,
                statutSeance: s.statutSeance || s.statut || 'planifiee',
                idEPLTPS: s.idEPLTPS || s.idEplTps || s.id_epltps || '',
                idES: s.idES || s.id_enseignant || '',
                idPM: s.idPM || s.id_promotion || '',
                idCR: s.idCR || s.id_cours || '',
                idSL: s.idSL || s.id_salle || '',
                raison_annulation: s.raison_annulation || '',
                etatEquipement: s.etatEquipement || s.etat_equipement || '',
                plage_horaire: plage,
                nomCR: s.cours || s.nom_cours || s.nomCR || '',
                nomES: s.enseignant || s.nom_enseignant || s.nomES || '',
                nomSL: s.salle || s.nom_salle || s.nomSL || '',
                equipements: s.equipements || [],
                // Ajout du type de séance pour affichage dans le modal
                type_seance: s.type_seance || s.type || ''
            };
            
            // Stocker les données de séance dans la cellule
            cellule.data('seance', seanceData);
            
            // Construction du contenu avec équipement
            let cours = seanceData.nomCR;
            let enseignant = seanceData.nomES;
            let salle = seanceData.nomSL;
            let equipements = Array.isArray(seanceData.equipements) ? seanceData.equipements.join(', ') : seanceData.equipements || 'Aucun équipement';
            let html = `<div class="course-info">
                <strong>${cours}</strong><br>
                ${enseignant}<br>
                ${salle}<br>
                <small style="color: #666; font-size: 0.9em;">${equipements}</small>
            </div>`;
            cellule.addClass('has-course').html(html);
            
            // Couleur de fond selon type/statut
            let couleur = s.couleur_fond || '#CCFFCC';
            if ((s.type_seance || s.type) === 'temporaire') couleur = '#E6E6FA';
            else if (s.statutSeance === 'annulee' || s.statut === 'annulée') couleur = '#FFCCCC';
            else if (s.statut === 'remplacée') couleur = '#FFFFCC';
            cellule.css('background', couleur);
        });
    }
    // Gestion du clic sur cellule vide pour ouvrir le modal d'ajout
    $(document).on('click', '.timetable-cell:not(.has-course)', function() {
        // Récupérer infos de la cellule
        let cell = $(this);
        let jour = cell.data('jour');
        let plage = cell.data('heure');
        let promotion = $('#rechPromotion').val() || '';
        // Calculer la date exacte à partir du jour et de la semaine affichée
        let semaineDebut = $('#info-datedebut').text();
        let dateSeance = '';
        if (/^\d{4}-\d{2}-\d{2}$/.test(semaineDebut)) {
            // Trouver l'index du jour dans la semaine (jours en français)
            const jours = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'];
            let indexJour = jours.indexOf(jour);
            if (indexJour !== -1) {
                let d = new Date(semaineDebut);
                d.setDate(d.getDate() + indexJour);
                dateSeance = d.toISOString().slice(0,10);
            }
        }
        // Pré-remplir le formulaire d'ajout
        $('#ajoutIdSeance').val('');
        $('#ajoutPlage').val(plage);
        $('#ajoutPromotion').val(promotion);
        $('#ajoutDate').val(dateSeance);
        // Vider les listes
        $('#ajoutCours').html('<option value="">Sélectionner un cours</option>');
        $('#ajoutEnseignant').html('<option value="">Sélectionner un enseignant</option>');
        $('#ajoutSalle').html('<option value="">Sélectionner une salle</option>');
        $('#ajoutEquipement').html('<option value="">Sélectionner un ou plusieurs équipements</option>');
        // Charger les promotions disponibles pour cette date/plage
        $.ajax({
            url: 'get_disponibilites.php',
            type: 'GET',
            dataType: 'json',
            data: { type: 'promotion', date: dateSeance, plage: plage },
            success: function(data) {
                var options = '<option value="">Sélectionner une promotion</option>';
                if (data && data.length > 0) {
                    data.forEach(function(p, i) {
                        options += `<option value="${p.idPM}">${p.nom}</option>`;
                    });
                    $('#ajoutPromotion').html(options);
                    // Sélectionner la première promotion si aucune n'est choisie
                    if (!promotion && data.length > 0) {
                        $('#ajoutPromotion').val(data[0].idPM);
                    } else {
                        $('#ajoutPromotion').val(promotion);
                    }
                } else {
                    $('#ajoutPromotion').html('<option value="">Aucune promotion disponible</option>');
                }
                // Charger enseignants et salles si une promotion est sélectionnée
                var promoVal = $('#ajoutPromotion').val();
                console.log('Paramètres enseignants:', {date: dateSeance, plage: plage, promotion: promoVal});
                if (dateSeance && plage && promoVal) {
                    chargerEnseignantsAjout(dateSeance, plage, promoVal);
                    // Charger les salles disponibles
                    console.log('Paramètres salles:', {date: dateSeance, plage: plage});
                    $.ajax({
                        url: 'get_disponibilites.php',
                        type: 'GET',
                        dataType: 'json',
                        data: { type: 'salle', date: dateSeance, plage: plage },
                        success: function(data) {
                            var options = '<option value="">Sélectionner une salle</option>';
                            if (data && data.length > 0) {
                                data.forEach(s => {
                                    options += `<option value="${s.idSL}">${s.nomSL}</option>`;
                                });
                            } else {
                                options += '<option value="">Aucune salle disponible</option>';
                            }
                            $('#ajoutSalle').html(options);
                        }
                    });
                } else {
                    // Afficher un message si les paramètres sont incomplets
                    $('#ajoutEnseignant').html('<option value="">Veuillez choisir une promotion, une date et une plage</option>');
                    $('#ajoutSalle').html('<option value="">Veuillez choisir une promotion, une date et une plage</option>');
                }
            }
        });
        $('#ajoutSeanceModal').modal('show');
    });

    function chargerEnseignantsAjout(date, plage, promotion) {
        // Charger les enseignants disponibles pour la promotion/date/plage
        $.ajax({
            url: 'get_disponibilites.php',
            type: 'GET',
            dataType: 'json',
            data: { type: 'enseignant', date: date, plage: plage, promotion: promotion },
            success: function(data) {
                var options = '<option value="">Sélectionner un enseignant</option>';
                if (data && data.length > 0) {
                    data.forEach(e => {
                        options += `<option value="${e.idES}">${e.nomComplet}</option>`;
                    });
                }
                $('#ajoutEnseignant').html(options);
                // Si un seul enseignant, le sélectionner et charger les cours
                if (data && data.length === 1) {
                    $('#ajoutEnseignant').val(data[0].idES).trigger('change');
                }
            }
        });
    }

    // Fonction pour vérifier si tous les champs obligatoires sont remplis
    function checkFormReady() {
        var ready = $('#ajoutDate').val() && $('#ajoutPlage').val() && $('#ajoutPromotion').val() &&
                    $('#ajoutEnseignant').val() && $('#ajoutCours').val() && $('#ajoutSalle').val();
        $('#formAjoutSeance button[type=submit]').prop('disabled', !ready);
    }
    $('#ajoutDate, #ajoutPlage, #ajoutPromotion, #ajoutEnseignant, #ajoutCours, #ajoutSalle').on('change', checkFormReady);

    // Remplissage dynamique avec gestion des cas vides
    $('#ajoutDate, #ajoutPlage').on('change', function() {
        var date = $('#ajoutDate').val();
        var plage = $('#ajoutPlage').val();
        if (!date || !plage) return;
        // Promotions disponibles à cette date/plage (via disponibilite_es)
        console.log('AJAX promotions', { type: 'promotion', date, plage });
        $.ajax({
            url: 'get_disponibilites.php',
            type: 'GET',
            dataType: 'json',
            data: { type: 'promotion', date: date, plage: plage },
            success: function(data) {
                var options = '<option value="">Sélectionner une promotion</option>';
                if (data && data.length > 0) {
                    data.forEach(function(p) {
                        options += `<option value="${p.idPM}">${p.nom}</option>`;
                    });
                } else {
                    options += '<option value="">Aucune promotion trouvée</option>';
                }
                $('#ajoutPromotion').html(options);
                checkFormReady();
            }
        });
        // Salles disponibles à cette date/plage
        console.log('AJAX salles', { type: 'salle', date, plage });
        $.ajax({
            url: 'get_disponibilites.php',
            type: 'GET',
            dataType: 'json',
            data: { type: 'salle', date: date, plage: plage },
            success: function(data) {
                var options = '<option value="">Sélectionner une salle</option>';
                if (data && data.length > 0) {
                    data.forEach(function(s) {
                        options += `<option value="${s.idSL}">${s.nomSL}</option>`;
                    });
                } else {
                    options += '<option value="">Aucune salle disponible</option>';
                }
                $('#ajoutSalle').html(options);
                checkFormReady();
            }
        });
    });

    $('#ajoutPromotion').on('change', function() {
        var date = $('#ajoutDate').val();
        var plage = $('#ajoutPlage').val();
        var promotion = $('#ajoutPromotion').val();
        if (!date || !plage || !promotion) return;
        // Enseignants disponibles pour cette promo/date/plage
        console.log('AJAX enseignants', { type: 'enseignant', date, plage, promotion });
        $.ajax({
            url: 'get_disponibilites.php',
            type: 'GET',
            dataType: 'json',
            data: { type: 'enseignant', date: date, plage: plage, promotion: promotion },
            success: function(data) {
                var options = '<option value="">Sélectionner un enseignant</option>';
                if (data && data.length > 0) {
                    data.forEach(function(e) {
                        options += `<option value="${e.idES}">${e.nomComplet}</option>`;
                    });
                } else {
                    options += '<option value="">Aucun enseignant disponible</option>';
                }
                $('#ajoutEnseignant').html(options);
                checkFormReady();
            }
        });
    });

    $('#ajoutEnseignant').on('change', function() {
        var enseignant = $(this).val();
        var promotion = $('#ajoutPromotion').val();
        var date = $('#ajoutDate').val();
        var plage = $('#ajoutPlage').val();
        if (!enseignant || !promotion || !date || !plage) {
            $('#ajoutCours').html('<option value="">Sélectionner un cours</option>');
            checkFormReady();
            return;
        }
        // Cours de l'enseignant pour cette promo/date/plage
        console.log('AJAX cours_par_enseignant', { type: 'cours_par_enseignant', enseignant, promotion, date, plage });
        $.ajax({
            url: 'get_disponibilites.php',
            type: 'GET',
            dataType: 'json',
            data: { type: 'cours_par_enseignant', enseignant: enseignant, promotion: promotion, date: date, plage: plage },
            success: function(data) {
                var options = '<option value="">Sélectionner un cours</option>';
                if (data && data.length > 0) {
                    data.forEach(function(c) {
                        options += `<option value="${c.idCR}">${c.nomCR}</option>`;
                    });
                } else {
                    options += '<option value="">Aucun cours trouvé</option>';
                }
                $('#ajoutCours').html(options);
                checkFormReady();
            }
        });
    });

    $('#ajoutSalle').on('change', function() {
        var salle = $(this).val();
        if (!salle) {
            $('#ajoutEquipement').html('<option value="">Sélectionner un ou plusieurs équipements</option>');
            checkFormReady();
            return;
        }
        // Équipements de la salle
        console.log('AJAX equipement', { idSL: salle });
        $.ajax({
            url: 'get_equipement.php',
            type: 'GET',
            dataType: 'json',
            data: { idSL: salle },
            success: function(data) {
                var options = '<option value="">Sélectionner un ou plusieurs équipements</option>';
                if (data && data.length > 0) {
                    data.forEach(function(eq) {
                        options += `<option value="${eq.idEQ}">${eq.nomEQ}</option>`;
                    });
                } else {
                    options += '<option value="">Aucun équipement disponible</option>';
                }
                $('#ajoutEquipement').html(options);
                checkFormReady();
            }
        });
    });

    // Initialisation du bouton Valider
    $('#formAjoutSeance button[type=submit]').prop('disabled', true);

    // Quand la salle change, charger les équipements liés
    $('#ajoutSalle').on('change', function() {
        var salle = $(this).val();
        if (!salle) {
            $('#ajoutEquipement').html('<option value="">Sélectionner un ou plusieurs équipements</option>');
            return;
        }
        console.log('AJAX equipement', { idSL: salle });
        $.ajax({
            url: 'get_equipement.php',
            type: 'GET',
            dataType: 'json',
            data: { idSL: salle },
            success: function(data) {
                var options = '<option value="">Sélectionner un ou plusieurs équipements</option>';
                if (data && data.length > 0) {
                    data.forEach(function(eq) {
                        options += `<option value="${eq.idEQ}">${eq.nomEQ}</option>`;
                    });
                }
                $('#ajoutEquipement').html(options);
                console.log('Réponse AJAX equipement', data);
            }
        });
    });
    // Quand l'enseignant change, charger les cours qu'il peut donner
    $('#ajoutEnseignant').on('change', function() {
        var enseignant = $(this).val();
        var promotion = $('#ajoutPromotion').val();
        if (!enseignant || !promotion) {
            $('#ajoutCours').html('<option value="">Sélectionner un cours</option>');
            return;
        }
        console.log('AJAX cours_par_enseignant', { type: 'cours_par_enseignant', enseignant, promotion });
        $.ajax({
            url: 'get_disponibilites.php',
            type: 'GET',
            dataType: 'json',
            data: { type: 'cours_par_enseignant', enseignant: enseignant, promotion: promotion },
            success: function(data) {
                var options = '<option value="">Sélectionner un cours</option>';
                if (data && data.length > 0) {
                    data.forEach(function(c) {
                        options += `<option value="${c.idCR}">${c.nomCR}</option>`;
                    });
                }
                $('#ajoutCours').html(options);
                console.log('Réponse AJAX cours_par_enseignant', data);
            }
        });
    });

    // Filtrage dynamique des promotions selon période/type ET disponibilité enseignant
    $('#rechTypeSeance, #rechDateDebut, #rechDateFin').off('change').on('change', function() {
        let type = $('#rechTypeSeance').val();
        let dateDebut = $('#rechDateDebut').val();
        let dateFin = $('#rechDateFin').val();
        if (dateDebut && dateFin && type) {
            $.ajax({
                url: 'api_emploi.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'charger_promotions',
                    date_debut: dateDebut,
                    date_fin: dateFin,
                    type_seance: type,
                    filtrer_dispo_enseignant: 1 // Demander au backend de filtrer
                },
                success: function(response) {
                    $('#rechPromotion').empty().append('<option value="">-- Sélectionner une promotion --</option>');
                    if (response && response.length > 0) {
                        response.forEach(p => {
                            $('#rechPromotion').append(`<option value="${p.idPM}">${p.nom}</option>`);
                        });
                    } else {
                        $('#rechPromotion').append('<option value="">-- Aucune promotion disponible pour cette période/type --</option>');
                    }
                },
                error: function(xhr, status, error) {
                    $('#rechPromotion').empty().append('<option value="">-- Erreur lors du chargement --</option>');
                }
            });
        }
    });

    // Lors de l'envoi du formulaire d'ajout, envoyer tous les équipements sélectionnés
    $('#formAjoutSeance').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        var btn = form.find('button[type=submit]');
        var originalText = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Enregistrement...');
        var type = $('#ajoutTypeSeance').val() || 'temporaire';
        var idPM = $('#ajoutPromotion').val();
        var idCR = $('#ajoutCours').val();
        var idES = $('#ajoutEnseignant').val();
        var idSL = $('#ajoutSalle').val();
        var date = $('#ajoutDate').val();
        var plage = $('#ajoutPlage').val();
        var heureDebut = '';
        var heureFin = '';
        if (plage && plage.indexOf('-') > -1) {
            var heures = plage.split('-');
            heureDebut = heures[0].trim();
            heureFin = heures[1].trim();
            if (heureDebut.length === 5) heureDebut += ':00';
            if (heureFin.length === 5) heureFin += ':00';
        }
        // Récupérer tous les équipements sélectionnés (multiple)
        var idEQ = $('#ajoutEquipement').val() || [];
        var postData = {
            action: 'ajouter',
            type: type,
            idPM: idPM,
            idCR: idCR,
            idES: idES,
            idSL: idSL,
            dateSeance: date,
            heureDebut: heureDebut,
            heureFin: heureFin,
            idEQ: idEQ // tableau d'id équipements
        };
        $.ajax({
            url: 'api_emploi.php',
            type: 'POST',
            data: postData,
            dataType: 'json',
            traditional: true, // pour envoyer un tableau correctement
            success: function(response) {
                btn.prop('disabled', false).html(originalText);
                if (response.success) {
                    showNotification('success', 'Séance ajoutée', response.message);
                    $('#ajoutSeanceModal').modal('hide');
                    
                    // Récupérer les données du formulaire d'ajout
                    var dateSeance = $('#ajoutDate').val();
                    var idPromotion = $('#ajoutPromotion').val();
                    var typeSeance = $('#ajoutTypeSeance').val() || 'temporaire';
                    
                    console.log('Données pour rafraîchissement:', {
                        date: dateSeance,
                        promotion: idPromotion,
                        type: typeSeance
                    });
                    
                    // Utiliser la fonction spécialisée pour forcer la sélection et lancer la recherche
                    if (dateSeance && idPromotion) {
                        forcePromotionSelectionAndSearch(dateSeance, idPromotion, typeSeance);
                    } else {
                        showNotification('warning', 'Rafraîchissement manuel requis', 'Veuillez lancer manuellement la recherche pour voir la séance ajoutée.');
                    }
                } else {
                    showNotification('error', 'Erreur d\'ajout', response.message);
                }
            },
            error: function() {
                btn.prop('disabled', false).html(originalText);
                showNotification('error', 'Erreur de connexion', 'Erreur lors de l\'enregistrement.');
            }
        });
    });

    // Gestion du clic sur cellule avec séance pour modification/suppression
    $(document).on('click', '.timetable-cell.has-course', function() {
        let cell = $(this);
        let jour = cell.data('jour');
        let plage = cell.data('heure');
        // Récupérer les données de la séance depuis la cellule ou via un attribut data-id/data-type si présent
        let idSeance = cell.data('idseance') || cell.attr('data-idseance') || '';
        let typeSeance = cell.data('typeseance') || cell.attr('data-typeseance') || 'temporaire';
        
        // Récupérer les données de la séance depuis la cellule
        let courseInfo = cell.find('.course-info');
        let cours = courseInfo.find('strong').text();
        let enseignant = courseInfo.find('br').first().next().text();
        let salle = courseInfo.find('br').eq(1).next().text();
        let equipements = courseInfo.find('small').text();
        
        // Ouvrir le modal de choix moderne
        ouvrirModalChoix(jour, plage, cours, enseignant, salle, equipements, idSeance, typeSeance);
    });

    function ouvrirModalChoix(jour, plage, cours, enseignant, salle, equipements, idSeance, typeSeance) {
        // Pré-remplir les détails dans le modal de choix
        $('#choixCours').text(cours);
        $('#choixEnseignant').text(enseignant);
        $('#choixSalle').text(salle);
        $('#choixDate').text('À définir'); // On pourrait récupérer la date depuis les données
        $('#choixHoraire').text(plage);
        $('#choixType').text(typeSeance);
        
        // Stocker les données pour les actions
        $('#choixIdSeance').val(idSeance);
        $('#choixTypeSeance').val(typeSeance);
        $('#choixJour').val(jour);
        $('#choixPlage').val(plage);
        
        $('#choixActionSeanceModal').modal('show');
    }

    // Fonction globale pour choisir l'action (modifier ou supprimer)
    window.choisirAction = function(action) {
        $('#choixActionSeanceModal').modal('hide');
        
        // Récupérer les données stockées
        let jour = $('#choixJour').val();
        let plage = $('#choixPlage').val();
        let cours = $('#choixCours').text();
        let enseignant = $('#choixEnseignant').text();
        let salle = $('#choixSalle').text();
        let equipements = $('#choixEquipements').text() || 'Aucun équipement';
        let idSeance = $('#choixIdSeance').val();
        let typeSeance = $('#choixTypeSeance').val();
        
        if (action === 'modifier') {
            ouvrirModalModification(jour, plage, cours, enseignant, salle, equipements, idSeance, typeSeance);
        } else if (action === 'supprimer') {
            ouvrirModalSuppression(jour, plage, cours, enseignant, salle, equipements, idSeance, typeSeance);
        }
    };

    function ouvrirModalModification(jour, plage, cours, enseignant, salle, equipements, idSeance, typeSeance, dateSeance, idPM, idCR, idES, idSL, idEQ, statutSeance) {
        // Pré-remplir le formulaire de modification
        $('#modifierIdSeance').val(idSeance);
        $('#modifierTypeSeance').val(typeSeance);
        $('#modifierPlage').val(plage);
        $('#modifierDate').val(dateSeance || '');
        // Afficher le statut si présent
        if (statutSeance) {
            $('#modifierStatut').val(statutSeance);
        }
        // Afficher l'équipement sélectionné si présent
        if (equipements) {
            $('#modifierEquipementAffichage').text(equipements);
        }
        // Charger les promotions
        $.ajax({
            url: 'get_disponibilites.php',
            type: 'GET',
            dataType: 'json',
            data: { type: 'promotion' },
            success: function(data) {
                var options = '<option value="">Sélectionner une promotion</option>';
                if (data && data.length > 0) {
                    data.forEach(p => {
                        options += `<option value="${p.idPM}">${p.nom}</option>`;
                    });
                }
                $('#modifierPromotion').html(options);
                if (idPM) $('#modifierPromotion').val(idPM);
                // Charger les enseignants
                $.ajax({
                    url: 'get_disponibilites.php',
                    type: 'GET',
                    dataType: 'json',
                    data: { type: 'enseignant', date: dateSeance, plage: plage, promotion: $('#modifierPromotion').val() },
                    success: function(data) {
                        var options = '<option value="">Sélectionner un enseignant</option>';
                        if (data && data.length > 0) {
                            data.forEach(e => {
                                options += `<option value="${e.idES}">${e.nomComplet}</option>`;
                            });
                        }
                        $('#modifierEnseignant').html(options);
                        if (idES) $('#modifierEnseignant').val(idES);
                        // Charger les cours
                        $.ajax({
                            url: 'get_disponibilites.php',
                            type: 'GET',
                            dataType: 'json',
                            data: { type: 'cours_par_enseignant', enseignant: $('#modifierEnseignant').val(), promotion: $('#modifierPromotion').val() },
                            success: function(data) {
                                var options = '<option value="">Sélectionner un cours</option>';
                                if (data && data.length > 0) {
                                    data.forEach(c => {
                                        options += `<option value="${c.idCR}">${c.nomCR}</option>`;
                                    });
                                }
                                $('#modifierCours').html(options);
                                if (idCR) $('#modifierCours').val(idCR);
                            }
                        });
                    }
                });
                // Charger les salles
                $.ajax({
                    url: 'get_disponibilites.php',
                    type: 'GET',
                    dataType: 'json',
                    data: { type: 'salle', date: dateSeance, plage: plage },
                    success: function(data) {
                        var options = '<option value="">Sélectionner une salle</option>';
                        if (data && data.length > 0) {
                            data.forEach(s => {
                                options += `<option value="${s.idSL}">${s.nomSL}</option>`;
                            });
                        }
                        $('#modifierSalle').html(options);
                        if (idSL) $('#modifierSalle').val(idSL);
                        // Charger les équipements
                        $.ajax({
                            url: 'get_equipement.php',
                            type: 'GET',
                            dataType: 'json',
                            data: { idSL: $('#modifierSalle').val() },
                            success: function(data) {
                                var options = '<option value="">Sélectionner un équipement</option>';
                                if (data && data.length > 0) {
                                    data.forEach(eq => {
                                        options += `<option value="${eq.idEQ}">${eq.nomEQ}</option>`;
                                    });
                                }
                                $('#modifierEquipement').html(options);
                                if (idEQ) $('#modifierEquipement').val(idEQ);
                            }
                        });
                    }
                });
            }
        });
        $('#modifierSeanceModal').modal('show');
    }

    function ouvrirModalSuppression(jour, plage, cours, enseignant, salle, equipements, idSeance, typeSeance, dateSeance, statutSeance) {
        $('#supprimerCours').text(cours);
        $('#supprimerEnseignant').text(enseignant);
        $('#supprimerSalle').text(salle);
        $('#supprimerDate').text(dateSeance || '');
        $('#supprimerHoraire').text(plage);
        $('#supprimerType').text(typeSeance);
        $('#supprimerIdSeance').val(idSeance);
        $('#supprimerTypeSeance').val(typeSeance);
        // Afficher le statut si présent
        if (statutSeance) {
            $('#supprimerStatut').text(statutSeance);
        }
        // Afficher l'équipement si présent
        if (equipements) {
            $('#supprimerEquipement').text(equipements);
        }
        $('#supprimerSeanceModal').modal('show');
    }

    // Gestion de la modification de séance
    $('#btnModifierSeance').on('click', function() {
        var btn = $(this);
        var originalText = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Modification...');
        
        var formData = {
            action: 'modifier',
            id: $('#modifierIdSeance').val(),
            type: $('#modifierTypeSeance').val(),
            idPM: $('#modifierPromotion').val(),
            idCR: $('#modifierCours').val(),
            idES: $('#modifierEnseignant').val(),
            idSL: $('#modifierSalle').val(),
            dateSeance: $('#modifierDate').val(),
            heureDebut: $('#modifierPlage').val().split('-')[0] + ':00',
            heureFin: $('#modifierPlage').val().split('-')[1] + ':00'
        };
        
        $.ajax({
            url: 'api_emploi.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                btn.prop('disabled', false).html(originalText);
                if (response.success) {
                    showNotification('success', 'Séance modifiée', response.message);
                    $('#modifierSeanceModal').modal('hide');
                    refreshEmploiTable();
                } else {
                    showNotification('error', 'Erreur de modification', response.message);
                }
            },
            error: function() {
                btn.prop('disabled', false).html(originalText);
                showNotification('error', 'Erreur de connexion', 'Erreur lors de la modification.');
            }
        });
    });

    // Gestion de la suppression de séance
    // Supprimer la gestion de la suppression de séance obsolète (autour de $('#btnConfirmerSuppression').on('click', ...) qui utilise action: 'supprimer')
    // (Supprimer la fonction suivante)
    // $('#btnConfirmerSuppression').on('click', function() {
    //     var btn = $(this);
    //     var originalText = btn.html();
    //     btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Suppression...');
    //     var formData = {
    //         action: 'supprimer',
    //         id: $('#supprimerIdSeance').val(),
    //         type: $('#supprimerTypeSeance').val()
    //     };
    //     $.ajax({
    //         url: 'api_emploi.php',
    //         type: 'POST',
    //         data: formData,
    //         dataType: 'json',
    //         success: function(response) {
    //             btn.prop('disabled', false).html(originalText);
    //             if (response.success) {
    //                 showNotification('success', 'Séance supprimée', response.message);
    //                 $('#supprimerSeanceModal').modal('hide');
    //                 refreshEmploiTable();
    //             } else {
    //                 showNotification('error', 'Erreur de suppression', response.message);
    //             }
    //         },
    //         error: function() {
    //             btn.prop('disabled', false).html(originalText);
    //             showNotification('error', 'Erreur de connexion', 'Erreur lors de la suppression.');
    //         }
    //     });
    // });

    // Gestion des changements dans le modal de modification (même logique que pour l'ajout)
    $('#modifierDate, #modifierPlage, #modifierPromotion').on('change', function() {
        var date = $('#modifierDate').val();
        var plage = $('#modifierPlage').val();
        var promotion = $('#modifierPromotion').val();
        if (!date || !plage || !promotion) return;
        
        // Charger les enseignants disponibles
        $.ajax({
            url: 'get_disponibilites.php',
            type: 'GET',
            dataType: 'json',
            data: { type: 'enseignant', date: date, plage: plage, promotion: promotion },
            success: function(data) {
                var options = '<option value="">Sélectionner un enseignant</option>';
                if (data && data.length > 0) {
                    data.forEach(e => {
                        options += `<option value="${e.idES}">${e.nomComplet}</option>`;
                    });
                }
                $('#modifierEnseignant').html(options);
                $('#modifierCours').html('<option value="">Sélectionner un cours</option>');
            }
        });
        
        // Charger les salles disponibles
        $.ajax({
            url: 'get_disponibilites.php',
            type: 'GET',
            dataType: 'json',
            data: { type: 'salle', date: date, plage: plage },
            success: function(data) {
                var options = '<option value="">Sélectionner une salle</option>';
                if (data && data.length > 0) {
                    data.forEach(s => {
                        options += `<option value="${s.idSL}">${s.nomSL}</option>`;
                    });
                }
                $('#modifierSalle').html(options);
            }
        });
    });

    $('#modifierEnseignant').on('change', function() {
        var enseignant = $(this).val();
        var promotion = $('#modifierPromotion').val();
        if (!enseignant || !promotion) {
            $('#modifierCours').html('<option value="">Sélectionner un cours</option>');
            return;
        }
        $.ajax({
            url: 'get_disponibilites.php',
            type: 'GET',
            dataType: 'json',
            data: { type: 'cours_par_enseignant', enseignant: enseignant, promotion: promotion },
            success: function(data) {
                var options = '<option value="">Sélectionner un cours</option>';
                if (data && data.length > 0) {
                    data.forEach(c => {
                        options += `<option value="${c.idCR}">${c.nomCR}</option>`;
                    });
                }
                $('#modifierCours').html(options);
            }
        });
    });

    $('#modifierSalle').on('change', function() {
        var salle = $(this).val();
        if (!salle) {
            $('#modifierEquipement').html('<option value="">Sélectionner un équipement</option>');
            return;
        }
        $.ajax({
            url: 'get_equipement.php',
            type: 'GET',
            dataType: 'json',
            data: { idSL: salle },
            success: function(data) {
                var options = '<option value="">Sélectionner un équipement</option>';
                if (data && data.length > 0) {
                    data.forEach(eq => {
                        options += `<option value="${eq.idEQ}">${eq.nomEQ}</option>`;
                    });
                }
                $('#modifierEquipement').html(options);
            }
        });
    });

    // Fonction globale pour forcer le rafraîchissement manuellement (en cas de problème)
    window.forceRefreshAfterAdd = function(dateSeance, idPromotion, typeSeance) {
        console.log('Rafraîchissement manuel forcé:', {dateSeance, idPromotion, typeSeance});
        forcePromotionSelectionAndSearch(dateSeance, idPromotion, typeSeance);
    };
    
    // Fonction pour forcer la sélection de promotion et lancer la recherche
    function forcePromotionSelectionAndSearch(dateSeance, idPromotion, typeSeance) {
        if (!dateSeance || !idPromotion) {
            console.error('Données manquantes pour le rafraîchissement');
            return;
        }
        
        // Calculer la semaine complète
        var weekDates = getWeekDates(dateSeance);
        console.log('Semaine calculée:', weekDates);
        
        // Remplir les champs de recherche
        $('#rechDateDebut').val(weekDates.debut);
        $('#rechDateFin').val(weekDates.fin);
        $('#rechTypeSeance').val(typeSeance);
        
        // Charger les promotions et forcer la sélection
        $.ajax({
            url: 'api_emploi.php',
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'charger_promotions',
                date_debut: weekDates.debut,
                date_fin: weekDates.fin,
                type_seance: typeSeance
            },
            success: function(promotionsResponse) {
                console.log('Promotions chargées:', promotionsResponse);
                
                // Vider et remplir le select
                $('#rechPromotion').empty().append('<option value="">-- Sélectionner une promotion --</option>');
                
                if (promotionsResponse && promotionsResponse.length > 0) {
                    promotionsResponse.forEach(p => {
                        $('#rechPromotion').append(`<option value="${p.idPM}">${p.nom}</option>`);
                    });
                    
                    // Forcer la sélection de la promotion
                    $('#rechPromotion').val(idPromotion);
                    
                    console.log('ID promotion assigné:', idPromotion);
                    console.log('Valeur actuelle du select:', $('#rechPromotion').val());
                    
                    // Vérifier que la valeur est bien assignée
                    if ($('#rechPromotion').val() === idPromotion) {
                        console.log('Promotion correctement sélectionnée, lancement de la recherche...');
                        setTimeout(function() {
                            $('#formRechercheEmploi').submit();
                        }, 300);
                    } else {
                        console.error('Échec de la sélection de promotion');
                        showNotification('error', 'Erreur de sélection', 'Impossible de sélectionner la promotion automatiquement.');
                    }
                } else {
                    showNotification('warning', 'Aucune promotion disponible', 'Aucune promotion trouvée pour cette période.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur chargement promotions:', error);
                showNotification('error', 'Erreur chargement promotions', 'Impossible de charger les promotions disponibles.');
            }
        });
    }
}); 