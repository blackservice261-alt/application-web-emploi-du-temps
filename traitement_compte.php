<?php
require_once 'CONNECTIONBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Récupération des données du formulaire
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $email = trim($_POST['email']);
        $telephone = trim($_POST['contact'] ?? '');
        $motDePasse = $_POST['motDePasse'];
        $confirm_motDePasse = $_POST['confirm_motDePasse'];
        $role = $_POST['role'];
        $statut = $_POST['statut'];

        // Validation des données
        $errors = [];

        // Vérification du nom
        if (empty($nom)) {
            $errors[] = "Le nom est requis.";
        } elseif (strlen($nom) < 2) {
            $errors[] = "Le nom doit contenir au moins 2 caractères.";
        }

        // Vérification du prénom
        if (empty($prenom)) {
            $errors[] = "Le prénom est requis.";
        } elseif (strlen($prenom) < 2) {
            $errors[] = "Le prénom doit contenir au moins 2 caractères.";
        }

        // Vérification de l'email
        if (empty($email)) {
            $errors[] = "L'email est requis.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'email n'est pas valide.";
        } elseif (!strpos($email, '@')) {
            $errors[] = "L'email doit contenir le symbole @.";
        }

        // Vérification du mot de passe
        if (empty($motDePasse)) {
            $errors[] = "Le mot de passe est requis.";
        } elseif (strlen($motDePasse) < 6) {
            $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
        } elseif (!preg_match('/[a-zA-Z]/', $motDePasse)) {
            $errors[] = "Le mot de passe doit contenir au moins une lettre.";
        } elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $motDePasse)) {
            $errors[] = "Le mot de passe doit contenir au moins un caractère spécial.";
        }

        // Vérification de la confirmation du mot de passe
        if ($motDePasse !== $confirm_motDePasse) {
            $errors[] = "Les mots de passe ne correspondent pas.";
        }

        // Vérification du rôle
        $roles_valides = ['admin', 'enseignant', 'etudiant', 'secretaire'];
        if (!in_array($role, $roles_valides)) {
            $errors[] = "Rôle invalide.";
        }

        // Vérification du statut
        $statuts_valides = ['actif', 'inactif'];
        if (!in_array($statut, $statuts_valides)) {
            $errors[] = "Statut invalide.";
        }

        // Si il y a des erreurs, les retourner
        if (!empty($errors)) {
            echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
            exit;
        }

        // Vérifier si un utilisateur avec cet email existe déjà
        $checkEmailQuery = "SELECT idUtilisateur, nom, prenom FROM utilisateur WHERE email = ?";
        $checkEmailStmt = $pdo->prepare($checkEmailQuery);
        $checkEmailStmt->execute([$email]);
        
        if ($checkEmailStmt->rowCount() > 0) {
            $existingUser = $checkEmailStmt->fetch();
            $message = "L'adresse email '$email' est déjà utilisée par " . $existingUser['prenom'] . " " . $existingUser['nom'] . ". Veuillez utiliser une autre adresse email.";
            echo json_encode(['success' => false, 'message' => $message]);
            exit;
        }

        // Vérifier si un utilisateur avec ce téléphone existe déjà
        if (!empty($telephone)) {
            $checkTelephoneQuery = "SELECT idUtilisateur, nom, prenom FROM utilisateur WHERE telephone = ?";
            $checkTelephoneStmt = $pdo->prepare($checkTelephoneQuery);
            $checkTelephoneStmt->execute([$telephone]);
            if ($checkTelephoneStmt->rowCount() > 0) {
                $existingUser = $checkTelephoneStmt->fetch();
                $message = "Le téléphone '$telephone' est déjà utilisé par " . $existingUser['prenom'] . " " . $existingUser['nom'] . ". Veuillez utiliser un autre téléphone.";
                echo json_encode(['success' => false, 'message' => $message]);
                exit;
            }
        }

        // Hashage du mot de passe
        $hashed_password = password_hash($motDePasse, PASSWORD_DEFAULT);

        // Préparation de la requête d'insertion
        $query = "INSERT INTO utilisateur (nom, prenom, email, telephone, motDePasse, role, statut, date_creation) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute([$nom, $prenom, $email, $telephone, $hashed_password, $role, $statut]);

        echo json_encode([
            'success' => true,
            'message' => 'Compte créé avec succès. Redirection en cours...',
            'redirect' => 'ListeComptesActifs.php'
        ]);

    } catch (PDOException $e) {
        // Gestion spécifique des erreurs de base de données
        $errorCode = $e->getCode();
        $errorMessage = $e->getMessage();
        
        // Messages d'erreur personnalisés selon le code d'erreur
        switch ($errorCode) {
            case 23000: // Violation de contrainte d'intégrité
                if (strpos($errorMessage, 'email') !== false) {
                    echo json_encode(['success' => false, 'message' => 'Cette adresse email est déjà utilisée. Veuillez en choisir une autre.']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Une erreur de contrainte s\'est produite. Veuillez vérifier vos données.']);
                }
                break;
            case '42S02': // Table n'existe pas
                echo json_encode(['success' => false, 'message' => 'Erreur de configuration de la base de données. Contactez l\'administrateur.']);
                break;
            case 2002: // Impossible de se connecter au serveur
                echo json_encode(['success' => false, 'message' => 'Impossible de se connecter à la base de données. Veuillez réessayer plus tard.']);
                break;
            default:
                echo json_encode(['success' => false, 'message' => 'Une erreur technique s\'est produite. Veuillez réessayer.']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Une erreur inattendue s\'est produite. Veuillez réessayer.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?> 