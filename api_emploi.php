<?php
header('Content-Type: application/json');
require_once __DIR__ . '/CONNECTIONBD.php';

$pdo = $pdo ?? null;
if (!$pdo) {
    echo json_encode(['success' => false, 'message' => 'Erreur de connexion à la base de données.']);
    exit;
}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'generate':
    case 'generer':
        $promotionId = $_POST['promotion'] ?? $_POST['promotionId'] ?? null;
        $dateDebut = $_POST['date_debut'] ?? $_POST['dateDebut'] ?? null;
        $dateFin = $_POST['date_fin'] ?? $_POST['dateFin'] ?? null;
        $dateRegex = '/^\d{4}-\d{2}-\d{2}$/';
        // Debug log
        error_log('GENERATION: dateDebut=' . $dateDebut . ' | dateFin=' . $dateFin);
        if (!$dateDebut || !$dateFin) {
            echo json_encode(['success' => false, 'message' => 'Veuillez sélectionner une date de début et de fin.']);
            break;
        }
        if (!preg_match($dateRegex, $dateDebut) || !preg_match($dateRegex, $dateFin)) {
            echo json_encode(['success' => false, 'message' => 'Format de date invalide. Utilisez le format AAAA-MM-JJ.']);
            break;
        }
        try {
            $stmt = $pdo->prepare('CALL generer_emplois_du_temps(?, ?, ?)');
            $stmt->execute([$promotionId, $dateDebut, $dateFin]);
            $stmt->closeCursor();
            
            // Récupérer les séances temporaires générées
            $sql = "SELECT st.idTempSeance, st.dateSeance, st.heureDebutSeance, st.heureFinSeance, 
                           st.statutSeance, c.nomCR as cours, 
                           CONCAT(es.nomES, ' ', es.prenomES) as enseignant, 
                           sl.nomSL as salle, st.idPM
                    FROM seance_temporaire st
                    LEFT JOIN cours c ON st.idCR = c.idCR
                    LEFT JOIN enseignant es ON st.idES = es.idES
                    LEFT JOIN salle sl ON st.idSL = sl.idSL
                    WHERE st.idPM = ? AND st.dateSeance BETWEEN ? AND ?";
            $stmt2 = $pdo->prepare($sql);
            $stmt2->execute([$promotionId, $dateDebut, $dateFin]);
            $seances = $stmt2->fetchAll();
            
            if (empty($seances)) {
                // Vérifier s'il existe des disponibilités enseignants pour cette période
                $sqlDispo = "SELECT COUNT(*) FROM disponibilite_es WHERE idPM = ? AND dateDSPES BETWEEN ? AND ? AND statutDSPES = 'disponible'";
                $stmtDispo = $pdo->prepare($sqlDispo);
                $stmtDispo->execute([$promotionId, $dateDebut, $dateFin]);
                $nbDispo = $stmtDispo->fetchColumn();
                if ($nbDispo == 0) {
                    $message = "Aucune séance générée : il n'existe aucune disponibilité enseignant pour cette promotion sur la période sélectionnée.";
                } else {
                    $message = "Aucune séance générée : toutes les séances pour cette promotion et cette période ont déjà été générées ou publiées.\nSi besoin, modifiez les disponibilités ou choisissez une autre période.";
                }
                echo json_encode(['success' => false, 'message' => $message]);
                break;
            }
            
            $formattedSeances = [];
            foreach ($seances as $row) {
                $formattedSeances[] = [
                    'id' => $row['idTempSeance'],
                    'date' => $row['dateSeance'],
                    'heure_debut' => $row['heureDebutSeance'],
                    'heure_fin' => $row['heureFinSeance'],
                    'cours' => $row['cours'],
                    'enseignant' => $row['enseignant'],
                    'salle' => $row['salle'],
                    'statut' => $row['statutSeance'],
                    'idPM' => $row['idPM']
                ];
            }
            echo json_encode(['success' => true, 'message' => 'Génération réussie', 'data' => $formattedSeances]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la génération: ' . $e->getMessage()]);
        }
        break;
        
    case 'publier':
        $promotionId = $_POST['promotionId'] ?? null;
        if ($promotionId) {
            try {
                $stmt = $pdo->prepare('CALL publier_seances(?)');
                $stmt->execute([$promotionId]);
                $result = $stmt->fetch();
                $stmt->closeCursor();
                $message = '';
                if ($result && isset($result['resultat'])) {
                    $message = $result['resultat'];
                } else {
                    // Si la procédure ne retourne rien, message générique
                    $message = 'Publication réussie';
                }
                echo json_encode(['success' => true, 'message' => $message]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la publication: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Paramètre promotionId manquant.']);
        }
        break;
        
    case 'charger_promotions':
        $dateDebut = $_POST['date_debut'] ?? null;
        $dateFin = $_POST['date_fin'] ?? null;
        $type = $_POST['type_seance'] ?? null;
        
        if ($dateDebut && $dateFin && $type) {
            try {
                // Retourner uniquement les promotions qui ont au moins une séance (définitive ou temporaire) sur la période
                $sql = "
                    SELECT DISTINCT p.idPM, CONCAT(p.fillierePM, ' ', p.niveauPM, ' ', p.groupePM) as nom
                    FROM promotion p
                    WHERE p.idPM IN (
                        SELECT s.idPM FROM seance s WHERE s.dateSeance BETWEEN ? AND ?
                        UNION
                        SELECT st.idPM FROM seance_temporaire st WHERE st.dateSeance BETWEEN ? AND ?
                    )
                    ORDER BY nom
                ";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$dateDebut, $dateFin, $dateDebut, $dateFin]);
                $promos = $stmt->fetchAll();
                echo json_encode($promos);
            } catch (Exception $e) {
                echo json_encode([]);
            }
        } else {
            echo json_encode([]);
        }
        break;
        
    case 'rechercher_seances_promotion':
        $idPM = $_POST['idPM'] ?? null;
        $dateDebut = $_POST['date_debut'] ?? null;
        $dateFin = $_POST['date_fin'] ?? null;
        $type = $_POST['type_seance'] ?? 'tous';
        
        if ($idPM && $dateDebut && $dateFin) {
            try {
                $stmt = $pdo->prepare('CALL rechercher_seances_promotion(?, ?, ?, ?)');
                $stmt->execute([$idPM, $dateDebut, $dateFin, $type]);
                $data = $stmt->fetchAll();
                $stmt->closeCursor();
                
                // Ajouter l'équipement pour chaque séance
                foreach ($data as &$seance) {
                    $idSL = $seance['idSL'] ?? $seance['id_salle'] ?? null;
                    if ($idSL) {
                        $sql_equip = "SELECT GROUP_CONCAT(CONCAT(nomEQ, ' (', etatEQ, ')') SEPARATOR ', ') as equipements
                                     FROM equipement WHERE idSL = ?";
                        $stmt_equip = $pdo->prepare($sql_equip);
                        $stmt_equip->execute([$idSL]);
                        $equip = $stmt_equip->fetch();
                        $seance['equipements'] = $equip['equipements'] ?? 'Aucun équipement';
                    } else {
                        $seance['equipements'] = 'Aucun équipement';
                    }
                    // Ajout idPM et nom_promotion si manquants
                    if (!isset($seance['idPM']) || empty($seance['idPM'])) {
                        $seance['idPM'] = $idPM;
                    }
                    if (!isset($seance['nom_promotion']) || empty($seance['nom_promotion'])) {
                        // Récupérer le nom de la promotion
                        $stmt_promo = $pdo->prepare('SELECT CONCAT(fillierePM, " ", niveauPM, " ", groupePM) as nom FROM promotion WHERE idPM = ?');
                        $stmt_promo->execute([$seance['idPM']]);
                        $promo = $stmt_promo->fetch();
                        $seance['nom_promotion'] = $promo['nom'] ?? '';
                    }
                }
                
                echo json_encode(['success' => true, 'data' => $data]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la recherche: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Paramètres manquants.']);
        }
        break;
        
    case 'ajouter':
        $type = $_POST['type'] ?? 'temporaire';
        $idPM = $_POST['idPM'] ?? null;
        $idCR = $_POST['idCR'] ?? null;
        $idES = $_POST['idES'] ?? null;
        $idSL = $_POST['idSL'] ?? null;
        $date = $_POST['dateSeance'] ?? null;
        $heureDebut = $_POST['heureDebut'] ?? null;
        $heureFin = $_POST['heureFin'] ?? null;
        
        if ($type && $idPM && $idCR && $idES && $idSL && $date && $heureDebut && $heureFin) {
            try {
                $stmt = $pdo->prepare('CALL ajouter_seance(?, ?, ?, ?, ?, ?, ?, ?, @id, @msg)');
                $stmt->execute([$type, $idPM, $idCR, $idES, $idSL, $date, $heureDebut, $heureFin]);
                $stmt->closeCursor();
                $res = $pdo->query('SELECT @id AS id, @msg AS message')->fetch();
                echo json_encode(['success' => !is_null($res['id']), 'message' => $res['message']]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Paramètres manquants.']);
        }
        break;
        
    case 'modifier':
        $id = $_POST['id'] ?? null;
        $type = $_POST['type'] ?? null;
        $idCR = $_POST['idCR'] ?? null;
        $idES = $_POST['idES'] ?? null;
        $idSL = $_POST['idSL'] ?? null;
        $date = $_POST['dateSeance'] ?? null;
        $heureDebut = $_POST['heureDebut'] ?? null;
        $heureFin = $_POST['heureFin'] ?? null;
        $statut = $_POST['statut'] ?? 'prévu';
        
        if ($id && $type && $idCR && $idES && $idSL && $date && $heureDebut && $heureFin) {
            try {
                // Utiliser la procédure modifier_seance avec tous les paramètres requis
                $stmt = $pdo->prepare('CALL modifier_seance(?, ?, ?, ?, ?, ?, ?, ?, @resultat)');
                $stmt->execute([$id, $type, $idCR, $idES, $idSL, $date, $heureDebut, $heureFin, $statut]);
                $stmt->closeCursor();
                
                // Récupérer le résultat
                $res = $pdo->query('SELECT @resultat AS message')->fetch();
                $message = $res['message'] ?? 'Modification effectuée';
                
                // Vérifier si c'est un succès ou une erreur
                if (strpos($message, 'Erreur') === 0) {
                    echo json_encode(['success' => false, 'message' => $message]);
                } else {
                    echo json_encode(['success' => true, 'message' => $message]);
                }
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la modification: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Paramètres manquants pour la modification.']);
        }
        break;
        
    case 'details_emploi':
        $idEPLTPS = $_POST['idEPLTPS'] ?? null;
        if ($idEPLTPS) {
            // Correction : retrouver la promotion via une séance liée à cet emploi du temps
            $sql = "SELECT e.idEPLTPS, e.dateDebutEPLTPS, e.dateFinEPLTPS, e.anneeEPLTPS, e.semaineEPLTPS, e.moisEPLTPS,
                           CONCAT(p.fillierePM, ' ', p.niveauPM, ' groupe ', p.groupePM) as niveau_complet
                    FROM emploi_du_temps e
                    LEFT JOIN seance s ON s.idEPLTPS = e.idEPLTPS
                    LEFT JOIN promotion p ON p.idPM = s.idPM
                    WHERE e.idEPLTPS = ?
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idEPLTPS]);
            $row = $stmt->fetch();
            if ($row) {
                // Calcul année académique : commence en septembre, finit en août
                $dateDebut = $row['dateDebutEPLTPS'];
                $anneeDebut = (int)date('Y', strtotime($dateDebut));
                $moisDebut = (int)date('m', strtotime($dateDebut));
                $anneeAcademique = ($moisDebut >= 9)
                    ? $anneeDebut . '-' . ($anneeDebut + 1)
                    : ($anneeDebut - 1) . '-' . $anneeDebut;
                echo json_encode([
                    'success' => true,
                    'details' => [
                        'annee_academique' => $anneeAcademique,
                        'niveau' => $row['niveau_complet'] ?? '',
                        'date_debut' => $row['dateDebutEPLTPS'],
                        'date_fin' => $row['dateFinEPLTPS'],
                        'semaine' => $row['semaineEPLTPS'],
                        'mois' => $row['moisEPLTPS']
                    ]
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Aucun emploi du temps trouvé']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Paramètre idEPLTPS manquant']);
        }
        break;
        
    case 'charger_enseignants':
        try {
            $sql = "SELECT idES, CONCAT(nomES, ' ', prenomES) as nom FROM enseignant ORDER BY nomES, prenomES";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $enseignants = $stmt->fetchAll();
            echo json_encode($enseignants);
        } catch (Exception $e) {
            echo json_encode([]);
        }
        break;
        
    case 'charger_cours':
        try {
            $sql = "SELECT idCR, nomCR as nom FROM cours ORDER BY nomCR";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $cours = $stmt->fetchAll();
            echo json_encode($cours);
        } catch (Exception $e) {
            echo json_encode([]);
        }
        break;
        
    case 'charger_salles':
        try {
            $sql = "SELECT idSL, nomSL as nom FROM salle ORDER BY nomSL";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $salles = $stmt->fetchAll();
            echo json_encode($salles);
        } catch (Exception $e) {
            echo json_encode([]);
        }
        break;
        
    case 'charger_equipements':
        try {
            $sql = "SELECT idEQ, nomEQ as nom FROM equipement ORDER BY nomEQ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $equipements = $stmt->fetchAll();
            echo json_encode($equipements);
        } catch (Exception $e) {
            echo json_encode([]);
        }
        break;
        
    case 'modifier_seance':
        $idSeance = $_POST['idSeance'] ?? null;
        $dateSeance = $_POST['dateSeance'] ?? null;
        $heureDebutSeance = $_POST['heureDebutSeance'] ?? null;
        $heureFinSeance = $_POST['heureFinSeance'] ?? null;
        $statutSeance = $_POST['statutSeance'] ?? null;
        $idEPLTPS = $_POST['idEPLTPS'] ?? null;
        $idES = $_POST['idES'] ?? null;
        $idPM = $_POST['idPM'] ?? null;
        $idCR = $_POST['idCR'] ?? null;
        $idSL = $_POST['idSL'] ?? null;
        
        if ($idSeance) {
            try {
                // Déterminer si c'est une séance temporaire ou définitive
                $sql_check = "SELECT 'temporaire' as type FROM seance_temporaire WHERE idTempSeance = ? 
                             UNION 
                             SELECT 'definitive' as type FROM seance WHERE idSeance = ?";
                $stmt_check = $pdo->prepare($sql_check);
                $stmt_check->execute([$idSeance, $idSeance]);
                $type_seance = $stmt_check->fetchColumn();
                
                if ($type_seance === 'temporaire') {
                    // Modifier séance temporaire
                    $sql = "UPDATE seance_temporaire SET 
                            dateSeance = ?, heureDebutSeance = ?, heureFinSeance = ?, 
                            statutSeance = ?, idES = ?, idPM = ?, idCR = ?, idSL = ?
                            WHERE idTempSeance = ?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        $dateSeance, $heureDebutSeance, $heureFinSeance, $statutSeance,
                        $idES, $idPM, $idCR, $idSL, $idSeance
                    ]);
                } else {
                    // Modifier séance définitive
                    $sql = "UPDATE seance SET 
                            dateSeance = ?, heureDebutSeance = ?, heureFinSeance = ?, 
                            statutSeance = ?, idES = ?, idPM = ?, idCR = ?, idSL = ?
                            WHERE idSeance = ?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        $dateSeance, $heureDebutSeance, $heureFinSeance, $statutSeance,
                        $idES, $idPM, $idCR, $idSL, $idSeance
                    ]);
                }
                
                echo json_encode(['success' => true, 'message' => 'Séance modifiée avec succès']);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la modification: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'ID de séance manquant']);
        }
        break;
        
    case 'supprimer_seance':
        $idSeance = $_POST['idSeance'] ?? null;
        $typeSeance = $_POST['typeSeance'] ?? null;
        if ($idSeance && $typeSeance) {
            try {
                $stmt = $pdo->prepare('CALL supprimer_seance(?, ?, @resultat)');
                $stmt->execute([$idSeance, $typeSeance]);
                $stmt->closeCursor();
                $res = $pdo->query('SELECT @resultat AS message')->fetch();
                $message = $res['message'] ?? 'Suppression effectuée';
                echo json_encode(['success' => true, 'message' => $message]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => "Une erreur est survenue. Veuillez réessayer ou contacter l'administrateur."]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Paramètres manquants pour la suppression.']);
        }
        break;
        
    case 'visualiser_seances_promotion':
        $idPM = $_POST['idPM'] ?? null;
        $dateDebut = $_POST['dateDebut'] ?? null;
        $dateFin = $_POST['dateFin'] ?? null;
        if ($idPM) {
            try {
                $stmt = $pdo->prepare('CALL visualiser_seances_promotion(?, ?, ?)');
                $stmt->execute([$idPM, $dateDebut, $dateFin]);
                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($result);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Paramètres manquants.']);
        }
        exit;

    case 'executer_dispo_salles':
        try {
            // Exécuter la procédure stockée qui gère les disponibilités des salles
            $stmt = $pdo->query('CALL GererDisponibilitesSalles()');
            $result = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
            if ($stmt) { $stmt->closeCursor(); }
            $message = '';
            if ($result && isset($result['resultat'])) {
                $message = $result['resultat'];
            } else {
                $message = "Mise à jour des disponibilités des salles exécutée.";
            }
            echo json_encode(['success' => true, 'message' => $message]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => "Erreur lors de l'exécution de la procédure: " . $e->getMessage()]);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action non reconnue.']);
        break;
}
?> 