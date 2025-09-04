<?php
// Affichage du message après inscription
$pendingMessage = '';
if (isset($_GET['pending']) && $_GET['pending'] == 1) {
    $pendingMessage = "<div class='alert alert-info text-center mb-3'>Votre requête est en cours de traitement. Veuillez patienter pendant que l'administrateur valide votre compte.</div>";
}
// Affichage du message de bienvenue après connexion
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['welcome_message'])) {
    echo '<div class="alert alert-success text-center mb-3">' . htmlspecialchars($_SESSION['welcome_message']) . '</div>';
    unset($_SESSION['welcome_message']);
}
// Gestion de la connexion depuis la modale (POST sur cette page)
$showLoginModal = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login' && isset($_POST['email'], $_POST['password'])) {
    require_once 'CONNECTIONBD.php';
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $email = $_POST['email'];
    $password = $_POST['password'];
    $showLoginModal = true;
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = :email LIMIT 1");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && isset($user['motDePasse']) && password_verify($password, $user['motDePasse'])) {
        if (!isset($user['statut']) || strtolower($user['statut']) !== 'actif' || !isset($user['role']) || is_null($user['role'])) {
            $pendingMessage = "<div class='alert alert-warning text-center mb-3'>Votre requête est en cours de traitement. Veuillez patienter pendant que l'administrateur valide votre compte.</div>";
        } else {
            // Connexion réussie
            $_SESSION['user_id'] = $user['idUtilisateur'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_prenom'] = $user['prenom'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_telephone'] = $user['telephone'];
            // Message de bienvenue personnalisé
            $_SESSION['welcome_message'] = "Bienvenue, " . ($_SESSION['user_prenom'] ?? '') . " " . ($_SESSION['user_nom'] ?? '') . " !";
            // Redirection selon le rôle
            switch(strtolower($user['role'])) {
                case 'admin':
                    header('Location: tableau_de_bord.php');
                    exit();
                case 'enseignant':
                    // Vérifier si des infos sont manquantes pour l'enseignant
                    $stmt2 = $pdo->prepare("SELECT * FROM enseignant WHERE emailES = ? LIMIT 1");
                    $stmt2->execute([$user['email']]);
                    $enseignant = $stmt2->fetch(PDO::FETCH_ASSOC);
                    if (!$enseignant || empty($enseignant['matriculeES']) || empty($enseignant['gradeES']) || empty($enseignant['telES'])) {
                        header('Location: renseignement_enseignant.php');
                        exit();
                    }
                    header('Location: emploi_temps_enseignant.php');
                    exit();
                case 'responsable':
                    header('Location: tableau_de_bord.php');
                    exit();
                case 'etudiant':
                    // Vérifier si des infos sont manquantes pour l'étudiant
                    $stmt2 = $pdo->prepare("SELECT * FROM etudiant WHERE emailETU = ? LIMIT 1");
                    $stmt2->execute([$user['email']]);
                    $etudiant = $stmt2->fetch(PDO::FETCH_ASSOC);
                    if (!$etudiant || empty($etudiant['adresseETU']) || empty($etudiant['dateETU']) || empty($etudiant['telETU'])) {
                        header('Location: renseignement_etudiant.php');
                        exit();
                    }
                    header('Location: emploi_temps_etudiant.php');
                    exit();
                default:
                    $pendingMessage = "<div class='alert alert-danger text-center mb-3'>Rôle non reconnu. Veuillez contacter l'administrateur.</div>";
            }
        }
    } else {
        $pendingMessage = "<div class='alert alert-danger text-center mb-3'>Email ou mot de passe incorrect.</div>";
    }
}
// PRG pour inscription : récupération des erreurs et données pré-remplies
$registerError = '';
$registerData = [];
$registerInvalidField = '';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['register_error'])) {
    $registerError = $_SESSION['register_error'];
    unset($_SESSION['register_error']);
}
if (isset($_SESSION['register_data'])) {
    $registerData = $_SESSION['register_data'];
    unset($_SESSION['register_data']);
}
if (isset($_SESSION['register_invalid_field'])) {
    $registerInvalidField = $_SESSION['register_invalid_field'];
    unset($_SESSION['register_invalid_field']);
}
// --- TRAITEMENT INSCRIPTION (fusionné depuis register.php) ---
$message = $message ?? '';
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['action']) && $_POST['action'] === 'register'
    && isset($_POST['prenom'], $_POST['nom'], $_POST['email'], $_POST['password'], $_POST['password_repeat'], $_POST['role'])
) {
    require_once 'CONNECTIONBD.php';
    $prenom = $_POST['prenom'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_repeat = $_POST['password_repeat'] ?? '';
    $role = $_POST['role'] ?? '';
    $roles_valides = ['etudiant', 'enseignant'];
    $message = '';
    $invalidField = '';
    if (!in_array($role, $roles_valides)) {
        $message = "<div class='alert alert-danger text-center'>Rôle invalide.</div>";
        $invalidField = 'role';
    } elseif ($password !== $password_repeat) {
        $message = "<div class='alert alert-danger text-center'>Les mots de passe ne correspondent pas.</div>";
        $invalidField = 'password';
    } else {
        // Vérifier si l'email existe déjà
        $checkEmail = $pdo->prepare("SELECT COUNT(*) FROM utilisateur WHERE email = :email");
        $checkEmail->bindParam(':email', $email);
        $checkEmail->execute();
        $emailExists = $checkEmail->fetchColumn() > 0;
        // Vérifier si le téléphone existe déjà
        $checkTel = $pdo->prepare("SELECT COUNT(*) FROM utilisateur WHERE telephone = :telephone");
        $checkTel->bindParam(':telephone', $telephone);
        $checkTel->execute();
        $telExists = $checkTel->fetchColumn() > 0;
        if ($emailExists) {
            $message = "<div class='alert alert-danger text-center'>Cet email est déjà utilisé. Veuillez en choisir un autre.</div>";
            $invalidField = 'email';
        } elseif ($telExists) {
            $message = "<div class='alert alert-danger text-center'>Ce numéro de téléphone est déjà utilisé. Veuillez en choisir un autre.</div>";
            $invalidField = 'telephone';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateur (prenom, nom, email, telephone, motDePasse, statut, role) VALUES (:prenom, :nom, :email, :telephone, :motDePasse, 'inactif', :role)");
            $stmt->bindParam(':prenom', $prenom);
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':telephone', $telephone);
            $stmt->bindParam(':motDePasse', $hash);
            $stmt->bindParam(':role', $role);
            if ($stmt->execute()) {
                header("Location: bienvenue.php?pending=1");
                exit();
            } else {
                $message = "<div class='alert alert-danger text-center'>Erreur lors de la création du compte.</div>";
            }
        }
    }
    if (!empty($message)) {
        $_SESSION['register_error'] = $message;
        $_SESSION['register_data'] = [
            'prenom' => $prenom,
            'nom' => $nom,
            'role' => $role,
            'email' => $email,
            'telephone' => $telephone
        ];
        $_SESSION['register_invalid_field'] = $invalidField;
        header('Location: bienvenue.php?register_error=1');
        exit();
    }
}
// Pour vider les champs si on recharge la page (GET)
$isRegisterPost = ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>BIENVENUE</title>
        <!-- <link rel="icon" type="image/x-icon" href="assets/favicon.ico" /> -->
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link rel="preconnect" href="https://fonts.gstatic.com" />
        <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400;1,500;1,700&amp;display=swap" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Background Video-->
        <video class="bg-video" playsinline="playsinline" autoplay="autoplay" muted="muted" loop="loop"><source src="assets/mp4/bg2.mp4" type="video/mp4" /></video>
        <!-- Masthead-->
        <div class="masthead">
            <div class="masthead-content text-white">
                <div class="container-fluid px-4 px-lg-0">
                    <h1 class="fst-italic lh-1 mb-4">Bienvenue sur notre plateforme !</h1>
                    <p class="mb-5">Nous sommes ravis de vous accueillir. Veuillez choisir une option ci-dessous pour continuer.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Connexion</button>
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#registerModal">Inscription</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Connexion -->
        <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3" style="border-radius: 1.5rem; box-shadow: 0 8px 32px 0 rgba(231,84,128,0.25); background: #fff;">
              <div class="modal-header border-0 pb-0">
                <h5 class="modal-title w-100 text-center fw-bold" id="loginModalLabel" style="color: #e75480;">Heureux de vous revoir !</h5>
                <button type="button" class="btn-close position-absolute end-0 me-3 mt-2" data-bs-dismiss="modal" aria-label="Fermer"></button>
              </div>
              <div class="modal-body pt-0">
                <?php if (!empty($pendingMessage)) echo $pendingMessage; ?>
                <div class="text-center mb-2">
                  <img src="img/upci/upci2.png" alt="Logo UPCI" class="img-fluid mb-2" style="max-width: 100px;">
                </div>
                <p class="text-center mb-4" style="color: #555; font-size: 1.05rem;">Connectez-vous pour accéder à votre espace personnel et profiter de tous nos services.</p>
                <form method="POST" action="bienvenue.php">
                  <input type="hidden" name="action" value="login">
                  <div class="mb-3">
                    <label for="loginEmail" class="form-label fw-semibold" style="color: #e75480;">Adresse e-mail</label>
                    <input type="email" class="form-control" id="loginEmail" name="email" required style="border-radius: 0.75rem; border: 1.5px solid #e75480;">
                  </div>
                  <!-- Champ mot de passe version Bootstrap input-group -->
                  <div class="mb-3">
                    <label for="loginPassword" class="form-label fw-semibold" style="color: #e75480;">Mot de passe</label>
                    <div class="input-group">
                      <input type="password" class="form-control" id="loginPassword" name="password" required style="border-radius: 0.75rem 0 0 0.75rem; border: 1.5px solid #e75480;">
                      <button class="btn btn-outline-secondary" type="button" tabindex="-1" style="border-radius: 0 0.75rem 0.75rem 0; border: 1.5px solid #e75480; border-left: none; color: #e75480; background: #fff;" onclick="togglePasswordVisibility('loginPassword', this)">
                        <i class="fa fa-eye"></i>
                      </button>
                    </div>
                  </div>
                  <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe" style="border-color: #e75480;">
                    <label class="form-check-label" for="rememberMe" style="color: #e75480;">Se souvenir de moi</label>
                  </div>
                  <button type="submit" class="btn w-100 mb-2 fw-bold" style="background: linear-gradient(90deg, #e75480 60%, #fd7e14 100%); color: #fff; border-radius: 0.75rem; font-size: 1.1rem;">Se connecter</button>
                  <div class="mt-3 text-center">
                    <a href="#" class="small" style="color: #e75480;" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Mot de passe oublié ?</a><br>
                    <a href="#" class="small" style="color: #e75480;" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#registerModal">Créer un compte !</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal Inscription -->
        <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3" style="border-radius: 1.5rem; box-shadow: 0 8px 32px 0 rgba(13,202,240,0.18); background: #fff;">
              <div class="modal-header border-0 pb-0">
                <h5 class="modal-title w-100 text-center fw-bold" id="registerModalLabel" style="color: #0dcaf0;">Créer un compte</h5>
                <button type="button" class="btn-close position-absolute end-0 me-3 mt-2" data-bs-dismiss="modal" aria-label="Fermer"></button>
              </div>
              <div class="modal-body pt-0">
                <div id="registerAlertPlaceholder">
                  <?php if (!empty($registerError)) echo $registerError; ?>
                </div>
                <div class="text-center mb-2">
                  <img src="img/upci/upci2.png" alt="Logo UPCI" class="img-fluid mb-2" style="max-width: 100px;">
                </div>
                <p class="text-center mb-4" style="color: #555; font-size: 1.05rem;">Remplissez le formulaire pour créer votre compte. Un administrateur devra activer votre accès.</p>
                <form method="POST" action="bienvenue.php">
                  <input type="hidden" name="action" value="register">
                  <div class="row">
                    <div class="col mb-3">
                      <label for="registerFirstName" class="form-label fw-semibold" style="color: #0dcaf0;">Prénom</label>
                      <input type="text" class="form-control" id="registerFirstName" name="prenom" required style="border-radius: 0.75rem; border: 1.5px solid #0dcaf0;" value="<?php echo isset($registerData['prenom']) ? htmlspecialchars($registerData['prenom']) : ''; ?>">
                    </div>
                    <div class="col mb-3">
                      <label for="registerLastName" class="form-label fw-semibold" style="color: #0dcaf0;">Nom</label>
                      <input type="text" class="form-control" id="registerLastName" name="nom" required style="border-radius: 0.75rem; border: 1.5px solid #0dcaf0;" value="<?php echo isset($registerData['nom']) ? htmlspecialchars($registerData['nom']) : ''; ?>">
                    </div>
                  </div>
                  <div class="mb-3">
                    <label for="registerRole" class="form-label fw-semibold" style="color: #0dcaf0;">Rôle</label>
                    <select class="form-control" id="registerRole" name="role" required style="border-radius: 0.75rem; border: 1.5px solid #0dcaf0;">
                      <option value="">-- Sélectionnez un rôle --</option>
                      <option value="etudiant" <?php if(isset($registerData['role']) && $registerData['role']==='etudiant') echo 'selected'; ?>>Etudiant</option>
                      <option value="enseignant" <?php if(isset($registerData['role']) && $registerData['role']==='enseignant') echo 'selected'; ?>>Enseignant</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label for="registerEmail" class="form-label fw-semibold" style="color: #0dcaf0;">Adresse e-mail</label>
                    <input type="email" class="form-control<?php echo ($registerInvalidField==='email') ? ' is-invalid' : ''; ?>" id="registerEmail" name="email" required style="border-radius: 0.75rem; border: 1.5px solid #0dcaf0;" value="<?php echo isset($registerData['email']) ? htmlspecialchars($registerData['email']) : ''; ?>">
                  </div>
                  <div class="mb-3">
                    <label for="registerPhone" class="form-label fw-semibold" style="color: #0dcaf0;">Numéro de téléphone</label>
                    <input type="tel" class="form-control<?php echo ($registerInvalidField==='telephone') ? ' is-invalid' : ''; ?>" id="registerPhone" name="telephone" required style="border-radius: 0.75rem; border: 1.5px solid #0dcaf0;" value="<?php echo isset($registerData['telephone']) ? htmlspecialchars($registerData['telephone']) : ''; ?>">
                  </div>
                  <div class="row">
                    <div class="col mb-3 position-relative">
                      <label for="registerPassword" class="form-label fw-semibold" style="color: #0dcaf0;">Mot de passe</label>
                      <div class="input-group">
                        <input type="password" class="form-control" id="registerPassword" name="password" required style="border-radius: 0.75rem 0 0 0.75rem; border: 1.5px solid #0dcaf0;">
                        <button class="btn btn-outline-secondary" type="button" tabindex="-1" style="border-radius: 0 0.75rem 0.75rem 0; border: 1.5px solid #0dcaf0; border-left: none; color: #0dcaf0; background: #fff;" onclick="togglePasswordVisibility('registerPassword', this)">
                          <i class="fa fa-eye"></i>
                        </button>
                      </div>
                    </div>
                    <div class="col mb-3 position-relative">
                      <label for="registerPasswordRepeat" class="form-label fw-semibold" style="color: #0dcaf0;">Confirmer le mot de passe</label>
                      <div class="input-group">
                        <input type="password" class="form-control" id="registerPasswordRepeat" name="password_repeat" required style="border-radius: 0.75rem 0 0 0.75rem; border: 1.5px solid #0dcaf0;">
                        <button class="btn btn-outline-secondary" type="button" tabindex="-1" style="border-radius: 0 0.75rem 0.75rem 0; border: 1.5px solid #0dcaf0; border-left: none; color: #0dcaf0; background: #fff;" onclick="togglePasswordVisibility('registerPasswordRepeat', this)">
                          <i class="fa fa-eye"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                  <button type="submit" class="btn w-100 mb-2 fw-bold" style="background: linear-gradient(90deg, #0dcaf0 60%, #2a5555 100%); color: #fff; border-radius: 0.75rem; font-size: 1.1rem;">Créer mon compte</button>
                  <div class="mt-3 text-center">
                    <a href="#" class="small" style="color: #0dcaf0;" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">Déjà un compte ? Se connecter</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal Mot de passe oublié -->
        <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3" style="border-radius: 1.5rem; background: #d4edda; box-shadow: 0 8px 32px 0 rgba(40,167,69,0.18);">
              <div class="modal-header border-0 pb-0">
                <h5 class="modal-title w-100 text-center fw-bold" id="forgotPasswordModalLabel" style="color: #218838;">Réinitialiser le mot de passe</h5>
                <button type="button" class="btn-close position-absolute end-0 me-3 mt-2" data-bs-dismiss="modal" aria-label="Fermer"></button>
              </div>
              <div class="modal-body pt-0">
                <div id="forgotPasswordStep1">
                  <p class="text-center mb-4" style="color: #155724; font-size: 1.05rem;">Veuillez saisir votre adresse e-mail ou numéro de téléphone.</p>
                  <div class="mb-3">
                    <input type="text" class="form-control" id="forgotEmailOrPhone" placeholder="E-mail ou numéro de téléphone" required style="border-radius: 0.75rem; border: 1.5px solid #28a745; background: #fff; color: #155724;">
                  </div>
                  <div class="d-grid">
                    <button type="button" class="btn fw-bold" style="background: linear-gradient(90deg, #28a745 60%, #218838 100%); color: #fff; border-radius: 0.75rem;" id="forgotNextBtn">Suivant</button>
                  </div>
                  <div id="forgotStep1Error" class="text-danger text-center mt-2" style="display:none;"></div>
                </div>
                <div id="forgotPasswordStep2" style="display:none;">
                  <p class="text-center mb-4" style="color: #155724; font-size: 1.05rem;">Saisissez votre nouveau mot de passe.</p>
                  <div class="mb-3">
                    <div class="input-group">
                      <input type="password" class="form-control" id="newPassword" placeholder="Nouveau mot de passe" required style="border-radius: 0.75rem 0 0 0.75rem; border: 1.5px solid #28a745; background: #fff; color: #155724;">
                      <button class="btn btn-outline-secondary" type="button" tabindex="-1" style="border-radius: 0 0.75rem 0.75rem 0; border: 1.5px solid #28a745; border-left: none; color: #28a745; background: #fff;" onclick="togglePasswordVisibility('newPassword', this)">
                        <i class="fa fa-eye" style="color:#218838;"></i>
                      </button>
                    </div>
                  </div>
                  <div class="mb-3">
                    <div class="input-group">
                      <input type="password" class="form-control" id="confirmNewPassword" placeholder="Confirmer le mot de passe" required style="border-radius: 0.75rem 0 0 0.75rem; border: 1.5px solid #28a745; background: #fff; color: #155724;">
                      <button class="btn btn-outline-secondary" type="button" tabindex="-1" style="border-radius: 0 0.75rem 0.75rem 0; border: 1.5px solid #28a745; border-left: none; color: #28a745; background: #fff;" onclick="togglePasswordVisibility('confirmNewPassword', this)">
                        <i class="fa fa-eye" style="color:#218838;"></i>
                      </button>
                    </div>
                  </div>
                  <div class="d-grid">
                    <button type="button" class="btn fw-bold" style="background: linear-gradient(90deg, #28a745 60%, #218838 100%); color: #fff; border-radius: 0.75rem;" id="resetPasswordBtn">Connecter</button>
                  </div>
                  <div id="forgotStep2Error" class="text-danger text-center mt-2" style="display:none;"></div>
                </div>
                <div id="forgotPasswordSuccess" class="alert alert-success text-center mt-2" style="display:none;"></div>
              </div>
            </div>
          </div>
        </div>
        <!-- Social Icons-->
        <!-- For more icon options, visit https://fontawesome.com/icons?d=gallery&p=2&s=brands-->
        <div class="social-icons">
            <div class="d-flex flex-row flex-lg-column justify-content-center align-items-center h-100 mt-3 mt-lg-0">
                <a class="btn btn-dark m-3" href="#!"><i class="fab fa-twitter"></i></a>
                <a class="btn btn-dark m-3" href="#!"><i class="fab fa-facebook-f"></i></a>
                <a class="btn btn-dark m-3" href="#!"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script> -->
        <script>
// Ouvre automatiquement la modale de connexion si besoin (erreur ou post)
window.addEventListener('DOMContentLoaded', function() {
  <?php if ($showLoginModal || (isset($_GET['pending']) && $_GET['pending'] == 1)): ?>
    var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
    loginModal.show();
  <?php endif; ?>
  <?php if (!empty($registerError)): ?>
    var registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
    registerModal.show();
  <?php endif; ?>
});
// Fonction pour afficher/masquer le mot de passe
function togglePasswordVisibility(inputId, btn) {
  var input = document.getElementById(inputId);
  var icon = btn.querySelector('i');
  if (!input || !icon) return; // Sécurité : on ne fait rien si l'élément n'existe pas
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.remove('fa-eye');
    icon.classList.add('fa-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.remove('fa-eye-slash');
    icon.classList.add('fa-eye');
  }
}
// Gestion du mot de passe oublié AJAX
let userIdentifier = '';
document.getElementById('forgotNextBtn').onclick = function() {
  const emailOrPhone = document.getElementById('forgotEmailOrPhone').value.trim();
  document.getElementById('forgotStep1Error').style.display = 'none';
  if (!emailOrPhone) {
    document.getElementById('forgotStep1Error').innerText = 'Veuillez saisir votre e-mail ou numéro.';
    document.getElementById('forgotStep1Error').style.display = 'block';
    return;
  }
  fetch('reset_password.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'step=verify&identifier=' + encodeURIComponent(emailOrPhone)
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      userIdentifier = emailOrPhone;
      document.getElementById('forgotPasswordStep1').style.display = 'none';
      document.getElementById('forgotPasswordStep2').style.display = 'block';
    } else {
      document.getElementById('forgotStep1Error').innerText = data.message || 'Utilisateur non trouvé.';
      document.getElementById('forgotStep1Error').style.display = 'block';
    }
  })
  .catch(() => {
    document.getElementById('forgotStep1Error').innerText = 'Erreur serveur.';
    document.getElementById('forgotStep1Error').style.display = 'block';
  });
};
document.getElementById('resetPasswordBtn').onclick = function() {
  const newPassword = document.getElementById('newPassword').value;
  const confirmNewPassword = document.getElementById('confirmNewPassword').value;
  document.getElementById('forgotStep2Error').style.display = 'none';
  if (!newPassword || !confirmNewPassword) {
    document.getElementById('forgotStep2Error').innerText = 'Veuillez remplir les deux champs.';
    document.getElementById('forgotStep2Error').style.display = 'block';
    return;
  }
  if (newPassword !== confirmNewPassword) {
    document.getElementById('forgotStep2Error').innerText = 'Les mots de passe ne correspondent pas.';
    document.getElementById('forgotStep2Error').style.display = 'block';
    return;
  }
  fetch('reset_password.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'step=reset&identifier=' + encodeURIComponent(userIdentifier) + '&new_password=' + encodeURIComponent(newPassword)
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      document.getElementById('forgotPasswordStep2').style.display = 'none';
      document.getElementById('forgotPasswordSuccess').innerText = data.message || 'Mot de passe réinitialisé avec succès.';
      document.getElementById('forgotPasswordSuccess').style.display = 'block';
      setTimeout(() => {
        var forgotModal = bootstrap.Modal.getInstance(document.getElementById('forgotPasswordModal'));
        forgotModal.hide();
        // Réinitialiser le formulaire
        document.getElementById('forgotPasswordStep1').style.display = 'block';
        document.getElementById('forgotPasswordStep2').style.display = 'none';
        document.getElementById('forgotPasswordSuccess').style.display = 'none';
        document.getElementById('forgotEmailOrPhone').value = '';
        document.getElementById('newPassword').value = '';
        document.getElementById('confirmNewPassword').value = '';
        // Ouvrir la modale de connexion
        var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
      }, 2000);
    } else {
      document.getElementById('forgotStep2Error').innerText = data.message || 'Erreur lors de la réinitialisation.';
      document.getElementById('forgotStep2Error').style.display = 'block';
    }
  })
  .catch(() => {
    document.getElementById('forgotStep2Error').innerText = 'Erreur serveur.';
    document.getElementById('forgotStep2Error').style.display = 'block';
  });
};
// Réinitialiser la modale à chaque ouverture
var forgotPasswordModal = document.getElementById('forgotPasswordModal');
forgotPasswordModal.addEventListener('show.bs.modal', function () {
  document.getElementById('forgotPasswordStep1').style.display = 'block';
  document.getElementById('forgotPasswordStep2').style.display = 'none';
  document.getElementById('forgotPasswordSuccess').style.display = 'none';
  document.getElementById('forgotStep1Error').style.display = 'none';
  document.getElementById('forgotStep2Error').style.display = 'none';
  document.getElementById('forgotEmailOrPhone').value = '';
  document.getElementById('newPassword').value = '';
  document.getElementById('confirmNewPassword').value = '';
});
</script>
    </body>
</html>
