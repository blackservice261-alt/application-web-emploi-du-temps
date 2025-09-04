<?php
require_once 'connectionbd.php';

// Vérifier si une action est spécifiée
if (!isset($_REQUEST['action'])) {
    die(json_encode(['success' => false, 'message' => 'Action non spécifiée']));
}

$action = $_REQUEST['action'];

switch ($action) {
    case 'list':
        // Récupérer les paramètres de recherche
        $nom = isset($_POST['nom']) ? $_POST['nom'] : '';
        $type = isset($_POST['type']) ? $_POST['type'] : '';
        $etat = isset($_POST['etat']) ? $_POST['etat'] : '';

        // Construire la requête SQL de base
        $sql = "SELECT e.*, s.nomSL 
                FROM equipement e 
                LEFT JOIN salle s ON e.idSL = s.idSL 
                WHERE 1=1";
        $params = [];

        // Ajouter les conditions de recherche si spécifiées
        if (!empty($nom)) {
            $sql .= " AND e.nomEQ LIKE ?";
            $params[] = "%$nom%";
        }
        if (!empty($type)) {
            $sql .= " AND e.typeEQ LIKE ?";
            $params[] = "%$type%";
        }
        if (!empty($etat)) {
            $sql .= " AND e.etatEQ LIKE ?";
            $params[] = "%$etat%";
        }

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $equipements = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Formater les données pour DataTables
            $data = [
                'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 1,
                'recordsTotal' => count($equipements),
                'recordsFiltered' => count($equipements),
                'data' => $equipements
            ];

            echo json_encode($data);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la récupération des équipements: ' . $e->getMessage()]);
        }
        break;

    case 'get':
        if (!isset($_GET['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID non spécifié']);
            break;
        }

        try {
            $stmt = $pdo->prepare("SELECT e.*, s.nomSL 
                                  FROM equipement e 
                                  LEFT JOIN salle s ON e.idSL = s.idSL 
                                  WHERE e.idEQ = ?");
            $stmt->execute([$_GET['id']]);
            $equipement = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($equipement) {
                echo json_encode(['success' => true, 'data' => $equipement]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Équipement non trouvé']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la récupération de l\'équipement: ' . $e->getMessage()]);
        }
        break;

    case 'add':
        try {
            $stmt = $pdo->prepare("INSERT INTO equipement (nomEQ, typeEQ, etatEQ, idSL, dateAcquisition) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['nom'],
                $_POST['type'],
                $_POST['etat'],
                $_POST['salle'] ?: null,
                $_POST['date_acquisition']
            ]);
            echo json_encode(['success' => true, 'message' => 'Équipement ajouté avec succès']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout de l\'équipement: ' . $e->getMessage()]);
        }
        break;

    case 'update':
        if (!isset($_POST['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID non spécifié']);
            break;
        }

        try {
            $stmt = $pdo->prepare("UPDATE equipement SET nomEQ = ?, typeEQ = ?, etatEQ = ?, idSL = ?, dateAcquisition = ? WHERE idEQ = ?");
            $stmt->execute([
                $_POST['nom'],
                $_POST['type'],
                $_POST['etat'],
                $_POST['salle'] ?: null,
                $_POST['date_acquisition'],
                $_POST['id']
            ]);
            echo json_encode(['success' => true, 'message' => 'Équipement mis à jour avec succès']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour de l\'équipement: ' . $e->getMessage()]);
        }
        break;

    case 'delete':
        if (!isset($_POST['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID non spécifié']);
            break;
        }

        try {
            $stmt = $pdo->prepare("DELETE FROM equipement WHERE idEQ = ?");
            $stmt->execute([$_POST['id']]);
            echo json_encode(['success' => true, 'message' => 'Équipement supprimé avec succès']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression de l\'équipement: ' . $e->getMessage()]);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
        break;
} 