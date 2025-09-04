<?php
session_start();
require_once 'CONNECTIONBD.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: bienvenue.php');
    exit();
}
$userId = $_SESSION['user_id'];
// Récupérer l'utilisateur
$stmt = $pdo->prepare('SELECT * FROM utilisateur WHERE idUtilisateur = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    echo '<div style="color:red">Utilisateur non trouvé.</div>';
    exit();
}
$role = $user['role'];
$extra = [];
$promo = [];
if ($role === 'etudiant' && $user['idETU']) {
    $stmt2 = $pdo->prepare('SELECT * FROM etudiant WHERE idETU = ?');
    $stmt2->execute([$user['idETU']]);
    $extra = $stmt2->fetch(PDO::FETCH_ASSOC) ?: [];
    // Récupérer la promotion
    if (!empty($extra['idPM'])) {
        $stmtPromo = $pdo->prepare('SELECT * FROM promotion WHERE idPM = ?');
        $stmtPromo->execute([$extra['idPM']]);
        $promo = $stmtPromo->fetch(PDO::FETCH_ASSOC) ?: [];
    }
} elseif ($role === 'enseignant' && $user['idES']) {
    $stmt2 = $pdo->prepare('SELECT * FROM enseignant WHERE idES = ?');
    $stmt2->execute([$user['idES']]);
    $extra = $stmt2->fetch(PDO::FETCH_ASSOC) ?: [];
}
function val($arr, $key, $def = '') {
    return isset($arr[$key]) && $arr[$key] !== null ? htmlspecialchars($arr[$key]) : $def;
}
function imgSrc($user) {
    if (!empty($user['IMAGE'])) {
        return 'data:image/jpeg;base64,' . base64_encode($user['IMAGE']);
    }
    return 'img/undraw_profile.svg';
}
// Récupérer les listes pour les selects déroulants
$liste_filieres = [];
$liste_niveaux = [];
$liste_groupes = [];
if ($role === 'etudiant') {
    $stmtF = $pdo->query('SELECT DISTINCT fillierePM FROM promotion ORDER BY fillierePM');
    $liste_filieres = $stmtF->fetchAll(PDO::FETCH_COLUMN);
    $stmtN = $pdo->query('SELECT DISTINCT niveauPM FROM promotion ORDER BY niveauPM');
    $liste_niveaux = $stmtN->fetchAll(PDO::FETCH_COLUMN);
    $stmtG = $pdo->query('SELECT DISTINCT groupePM FROM promotion ORDER BY groupePM');
    $liste_groupes = $stmtG->fetchAll(PDO::FETCH_COLUMN);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil complet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="bootstrap-5.3.3-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/dashboard-custom-cards.css" rel="stylesheet">
    <style>
        body { background: #23272f; color: #fff; font-family: 'Nunito', Arial, sans-serif; }
        .profile-card { background: #23272f; box-shadow: 0 4px 32px #0004; padding: 3.5rem 3rem; width: 100vw; max-width: none; margin: 0; display: flex; gap: 3.5rem; overflow-x: hidden; border-radius: 0; min-height: calc(100vh - 56px); position:relative; left:0; top:0; }
        .profile-left { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; }
        .profile-avatar { width: 200px; height: 200px; border-radius: 50%; object-fit: cover; border: 6px solid #333; box-shadow: 0 2px 16px #0002; margin-bottom: 1.2rem; }
        .profile-name { font-size: 2.1rem; font-weight: 800; margin-bottom: 0.2rem; }
        .profile-role { color: #7fffd4; font-weight: 700; font-size: 1.1rem; margin-bottom: 0.7rem; }
        .profile-badge { background: #1e293b; color: #7fffd4; border-radius: 12px; padding: 0.2rem 0.8rem; font-size: 0.95rem; margin-bottom: 0.7rem; display: inline-block; }
        .profile-status { color: #6ee7b7; font-size: 1.1rem; margin-bottom: 1.2rem; }
        .profile-section { background: #23272f; border-radius: 18px; padding: 2.5rem 2.5rem 2rem 2.5rem; flex: 2; box-shadow: 0 2px 16px #0002; }
        .profile-section h4 { color: #7fffd4; font-size: 1.3rem; font-weight: 700; margin-bottom: 1.5rem; }
        .profile-info-row { display: flex; align-items: center; justify-content: flex-start; margin-bottom: 1.1rem; gap: 1.2rem; }
        .profile-info-label { color: #7fffd4; font-weight: 700; min-width: 180px; display: flex; align-items: center; gap: 0.7rem; font-size: 1.08rem; }
        .profile-info-label i { color: #7fffd4; font-size: 1.15rem; }
        .profile-info-value { color: #fff; font-weight: 700; font-size: 1.08rem; }
        .profile-tags { margin-top: 1.5rem; }
        .profile-tag { background: #1e293b; color: #7fffd4; border-radius: 10px; padding: 0.2rem 0.7rem; font-size: 0.95rem; margin-right: 0.5rem; display: inline-block; }
        @media (max-width: 900px) {
            .profile-card { flex-direction: column; align-items: center; padding: 1.2rem 0.5rem; margin-left: 0; max-width: 98vw; width: 98vw; border-radius: 0; }
            .profile-section { padding: 1.2rem; }
        }
        .profil-photo-error-modal-bg { position: fixed; left:0; top:0; width:100vw; height:100vh; background:rgba(0,0,0,0.25); z-index:99999; display:none; align-items:center; justify-content:center; }
        .profil-photo-error-modal { background: #fff; border-radius: 18px; box-shadow: 0 4px 32px #0004; padding: 2.5rem 2rem; min-width: 320px; max-width: 90vw; text-align: center; display: flex; flex-direction: column; align-items: center; }
        .profil-photo-error-modal i { color: #e74a3b; font-size: 2.5rem; margin-bottom: 1rem; }
        .profil-photo-error-modal button { margin-top: 1.5rem; border: none; background: #e74a3b; color: #fff; border-radius: 18px; padding: 0.7rem 2.2rem; font-size: 1.1rem; font-weight: 700; cursor: pointer; }
        .profil-photo-error-modal button:hover { background: #c0392b; }
    </style>
</head>
<body>

<?php include('menu.php'); ?>
<div class="profile-card" style="width:100vw; max-width:none; margin:0; border-radius:0; min-height:calc(100vh - 56px); position:relative; left:0; top:0; display:flex;">
    <button id="btnEditProfil" class="btn btn-primary" style="position:absolute; top:2rem; right:2rem; z-index:10;">Modifier</button>
    <div class="profile-left">
        <img class="profile-avatar" id="profileAvatar" src="<?= imgSrc($user) ?>" alt="Avatar">
        <button id="btnChangePhoto" class="btn btn-outline-info mt-2" type="button">Changer la photo</button>
        <form id="formPhotoUpload" enctype="multipart/form-data" style="display:none;">
          <input type="file" name="photo" id="inputPhoto" accept="image/*">
        </form>
        <div class="profile-name"><?= val($user, 'prenom') . ' ' . val($user, 'nom') ?></div>
        <div class="profile-role"><?= ucfirst(val($user, 'role')) ?></div>
        <?php if ($user['statut']): ?>
            <div class="profile-badge">Statut : <?= val($user, 'statut') ?></div>
        <?php endif; ?>
        <div class="profile-status">Dernier accès : <?= val($user, 'dernier_acces', 'N/A') ?></div>
    </div>
    <div class="profile-section">
        <h4>Informations complètes</h4>
        <div class="profile-view">
          <div class="profile-info-row" data-field="email"><div class="profile-info-label"><i class="fas fa-envelope"></i> Email</div><div class="profile-info-value"><?= val($user, 'email') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
          <div class="profile-info-row" data-field="telephone"><div class="profile-info-label"><i class="fas fa-phone"></i> Téléphone</div><div class="profile-info-value"><?= val($user, 'telephone') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
          <?php if ($role === 'enseignant'): ?>
            <div class="profile-info-row" data-field="matriculeES"><div class="profile-info-label"><i class="fas fa-id-badge"></i> Matricule</div><div class="profile-info-value"><?= val($extra, 'matriculeES') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <div class="profile-info-row" data-field="nomES"><div class="profile-info-label"><i class="fas fa-user"></i> Nom</div><div class="profile-info-value"><?= val($extra, 'nomES') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <div class="profile-info-row" data-field="prenomES"><div class="profile-info-label"><i class="fas fa-user"></i> Prénom</div><div class="profile-info-value"><?= val($extra, 'prenomES') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <div class="profile-info-row" data-field="gradeES"><div class="profile-info-label"><i class="fas fa-user-graduate"></i> Grade</div><div class="profile-info-value"><?= val($extra, 'gradeES') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <div class="profile-info-row" data-field="emailES"><div class="profile-info-label"><i class="fas fa-envelope"></i> Email professionnel</div><div class="profile-info-value"><?= val($extra, 'emailES') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <div class="profile-info-row" data-field="telES"><div class="profile-info-label"><i class="fas fa-phone"></i> Téléphone professionnel</div><div class="profile-info-value"><?= val($extra, 'telES') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
          <?php elseif ($role === 'etudiant'): ?>
            <div class="profile-info-row" data-field="matriculeETU"><div class="profile-info-label"><i class="fas fa-id-badge"></i> Matricule</div><div class="profile-info-value"><?= val($extra, 'matriculeETU') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <div class="profile-info-row" data-field="dateETU"><div class="profile-info-label"><i class="fas fa-birthday-cake"></i> Date de naissance</div><div class="profile-info-value"><?= val($extra, 'dateETU') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <div class="profile-info-row" data-field="adresseETU"><div class="profile-info-label"><i class="fas fa-map-marker-alt"></i> Adresse</div><div class="profile-info-value"><?= val($extra, 'adresseETU') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <div class="profile-info-row" data-field="sexeETU"><div class="profile-info-label"><i class="fas fa-venus-mars"></i> Sexe</div><div class="profile-info-value"><?= val($extra, 'sexeETU') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <div class="profile-info-row" data-field="emailETU"><div class="profile-info-label"><i class="fas fa-envelope"></i> Email étudiant</div><div class="profile-info-value"><?= val($extra, 'emailETU') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <div class="profile-info-row" data-field="telETU"><div class="profile-info-label"><i class="fas fa-phone"></i> Téléphone étudiant</div><div class="profile-info-value"><?= val($extra, 'telETU') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <!-- Affichage Filière/Niveau/Groupe -->
            <div class="profile-info-row" data-field="fillierePM"><div class="profile-info-label"><i class="fas fa-graduation-cap"></i> Filière</div><div class="profile-info-value"><?= val($promo, 'fillierePM', 'N/A') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <div class="profile-info-row" data-field="niveauPM"><div class="profile-info-label"><i class="fas fa-layer-group"></i> Niveau</div><div class="profile-info-value"><?= val($promo, 'niveauPM', 'N/A') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
            <div class="profile-info-row" data-field="groupePM"><div class="profile-info-label"><i class="fas fa-users"></i> Groupe</div><div class="profile-info-value"><?= val($promo, 'groupePM', 'N/A') ?> <i class="fas fa-pen edit-field" style="cursor:pointer;margin-left:8px;"></i></div></div>
          <?php endif; ?>
          <div class="profile-tags">
            <span class="profile-tag">ID Utilisateur : <?= val($user, 'idUtilisateur') ?></span>
            <?php if ($role === 'enseignant'): ?><span class="profile-tag">ID Enseignant : <?= val($user, 'idES') ?></span><?php endif; ?>
            <?php if ($role === 'etudiant'): ?><span class="profile-tag">ID Étudiant : <?= val($user, 'idETU') ?></span><?php endif; ?>
          </div>
        </div>
        <form id="formEditProfil" class="profile-edit" style="display:none;" method="post" enctype="multipart/form-data">
          <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-image"></i> Photo</div><div class="profile-info-value"><input type="file" name="photo" accept="image/*"></div></div>
          <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-envelope"></i> Email</div><div class="profile-info-value"><input type="email" name="email" class="form-control" value="<?= val($user, 'email') ?>" required></div></div>
          <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-phone"></i> Téléphone</div><div class="profile-info-value"><input type="text" name="telephone" class="form-control" value="<?= val($user, 'telephone') ?>"></div></div>
          <?php if ($role === 'etudiant'): ?>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-id-badge"></i> Matricule</div><div class="profile-info-value"><input type="text" name="matriculeETU" class="form-control" value="<?= val($extra, 'matriculeETU') ?>"></div></div>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-birthday-cake"></i> Date de naissance</div><div class="profile-info-value"><input type="date" name="dateETU" class="form-control" value="<?= val($extra, 'dateETU') ?>"></div></div>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-map-marker-alt"></i> Adresse</div><div class="profile-info-value"><input type="text" name="adresseETU" class="form-control" value="<?= val($extra, 'adresseETU') ?>"></div></div>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-venus-mars"></i> Sexe</div><div class="profile-info-value"><select name="sexeETU" class="form-control"><option value="Masculin" <?= val($extra, 'sexeETU')==='Masculin'?'selected':'' ?>>Masculin</option><option value="Féminin" <?= val($extra, 'sexeETU')==='Féminin'?'selected':'' ?>>Féminin</option></select></div></div>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-envelope"></i> Email étudiant</div><div class="profile-info-value"><input type="email" name="emailETU" class="form-control" value="<?= val($extra, 'emailETU') ?>"></div></div>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-phone"></i> Téléphone étudiant</div><div class="profile-info-value"><input type="text" name="telETU" class="form-control" value="<?= val($extra, 'telETU') ?>"></div></div>
            <!-- Champs Filière/Niveau/Groupe modifiables -->
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-graduation-cap"></i> Filière</div><div class="profile-info-value"><select name="fillierePM" class="form-control">
              <?php foreach($liste_filieres as $f): ?><option value="<?= htmlspecialchars($f) ?>" <?= val($promo, 'fillierePM')===$f?'selected':'' ?>><?= htmlspecialchars($f) ?></option><?php endforeach; ?>
            </select></div></div>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-layer-group"></i> Niveau</div><div class="profile-info-value"><select name="niveauPM" class="form-control">
              <?php foreach($liste_niveaux as $n): ?><option value="<?= htmlspecialchars($n) ?>" <?= val($promo, 'niveauPM')===$n?'selected':'' ?>><?= htmlspecialchars($n) ?></option><?php endforeach; ?>
            </select></div></div>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-users"></i> Groupe</div><div class="profile-info-value"><select name="groupePM" class="form-control">
              <?php foreach($liste_groupes as $g): ?><option value="<?= htmlspecialchars($g) ?>" <?= val($promo, 'groupePM')===$g?'selected':'' ?>><?= htmlspecialchars($g) ?></option><?php endforeach; ?>
            </select></div></div>
          <?php endif; ?>
          <?php if ($role === 'enseignant'): ?>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-id-badge"></i> Matricule</div><div class="profile-info-value"><input type="text" name="matriculeES" class="form-control" value="<?= val($extra, 'matriculeES') ?>"></div></div>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-user"></i> Nom</div><div class="profile-info-value"><input type="text" name="nomES" class="form-control" value="<?= val($extra, 'nomES') ?>"></div></div>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-user"></i> Prénom</div><div class="profile-info-value"><input type="text" name="prenomES" class="form-control" value="<?= val($extra, 'prenomES') ?>"></div></div>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-user-graduate"></i> Grade</div><div class="profile-info-value"><input type="text" name="gradeES" class="form-control" value="<?= val($extra, 'gradeES') ?>"></div></div>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-envelope"></i> Email professionnel</div><div class="profile-info-value"><input type="email" name="emailES" class="form-control" value="<?= val($extra, 'emailES') ?>"></div></div>
            <div class="profile-info-row"><div class="profile-info-label"><i class="fas fa-phone"></i> Téléphone professionnel</div><div class="profile-info-value"><input type="text" name="telES" class="form-control" value="<?= val($extra, 'telES') ?>"></div></div>
          <?php endif; ?>
          <div class="mt-3">
            <button type="submit" class="btn btn-success">Enregistrer</button>
            <button type="button" class="btn btn-secondary" id="btnCancelEdit">Annuler</button>
          </div>
        </form>
    </div>
</div>
<!-- BOUTON et FORMULAIRE de modification du mot de passe (formulaire caché par défaut) -->
<div style="width:100%; display:flex; justify-content:center; margin-top:2rem;">
  <button id="btnShowChangePassword" class="btn btn-primary">Modifier le mot de passe</button>
</div>
<div id="changePasswordSection" style="display:none; margin-top:1.5rem; max-width:500px; margin-left:auto; margin-right:auto;">
  <form id="formChangePassword" method="post">
    <div class="profile-section" style="background: #1e293b; border-radius: 12px; padding: 1.5rem;">
      <h5 style="color: #7fffd4; margin-bottom: 1rem;"><i class="fas fa-lock"></i> Modifier le mot de passe</h5>
      <div class="profile-info-row">
        <div class="profile-info-label"><i class="fas fa-key"></i> Ancien mot de passe</div>
        <div class="profile-info-value">
          <input type="password" name="ancien_mot_de_passe" class="form-control" placeholder="Entrez votre mot de passe actuel" required>
        </div>
      </div>
      <div class="profile-info-row">
        <div class="profile-info-label"><i class="fas fa-lock"></i> Nouveau mot de passe</div>
        <div class="profile-info-value">
          <input type="password" name="nouveau_mot_de_passe" class="form-control" placeholder="Entrez le nouveau mot de passe" required>
        </div>
      </div>
      <div class="profile-info-row">
        <div class="profile-info-label"><i class="fas fa-check-circle"></i> Confirmer</div>
        <div class="profile-info-value">
          <input type="password" name="confirmer_mot_de_passe" class="form-control" placeholder="Confirmez le nouveau mot de passe" required>
        </div>
      </div>
      <div class="mt-2">
        <button type="submit" class="btn btn-success">Valider</button>
        <button type="button" class="btn btn-secondary" id="btnCancelChangePassword">Annuler</button>
      </div>
      <div id="passwordChangeMsg" style="margin-top:10px;"></div>
    </div>
  </form>
</div>
<!-- BOUTONS Déconnecter et Supprimer le compte -->
<div style="width:100%; display:flex; justify-content:center; gap:1.5rem; margin-top:2.5rem;">
  <a href="logout.php" class="btn btn-warning" id="btnLogout"><i class="fas fa-sign-out-alt"></i> Déconnecter</a>
  <button class="btn btn-danger" id="btnDeleteAccount" data-bs-toggle="modal" data-bs-target="#deleteAccountModal"><i class="fas fa-user-times"></i> Supprimer le compte</button>
</div>

<!-- MODALE Bootstrap de confirmation de suppression de compte -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background:#23272f; color:#fff; border-radius:18px;">
      <div class="modal-header" style="border-bottom:1px solid #444;">
        <h5 class="modal-title" id="deleteAccountModalLabel"><i class="fas fa-exclamation-triangle text-danger"></i> Confirmation de suppression</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <p>Êtes-vous sûr de vouloir <span style="color:#e74a3b;font-weight:bold;">supprimer définitivement</span> votre compte ?<br>Cette action est <b>irréversible</b> et toutes vos données seront perdues.</p>
      </div>
      <div class="modal-footer" style="border-top:1px solid #444;">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <a href="supprimer_compte.php" class="btn btn-danger" id="confirmDeleteAccount">Oui, supprimer</a>
      </div>
    </div>
  </div>
</div>
<div class="profil-photo-error-modal-bg" id="profilPhotoErrorModalBgProfil"><div class="profil-photo-error-modal"><i class="fas fa-exclamation-circle"></i><div id="profilPhotoErrorMsgProfil">Erreur lors du chargement de la photo.</div><button id="closeProfilPhotoErrorProfil">Fermer</button></div></div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
  // Afficher le formulaire de modification global
  $('#btnEditProfil').on('click', function() {
    $('.profile-view').hide();
    $('.profile-edit').show();
  });
  // Annuler la modification globale
  $('#btnCancelEdit').on('click', function() {
    $('.profile-edit').hide();
    $('.profile-view').show();
    $('.profile-info-row').show();
    $('.profile-info-row.editing').removeClass('editing');
    $('.edit-inline-form').remove();
  });
  // Edition inline par crayon
  $('.profile-view').on('click', '.edit-field', function(e) {
    e.stopPropagation();
    var $row = $(this).closest('.profile-info-row');
    var field = $row.data('field');
    var value = $row.find('.profile-info-value').contents().filter(function(){return this.nodeType===3;}).text().trim();
    // Masquer les autres
    $('.profile-info-row').not($row).hide();
    $row.addClass('editing');
    // Formulaire inline
    var inputType = 'text';
    if(field.indexOf('email')!==-1) inputType = 'email';
    if(field.indexOf('date')!==-1) inputType = 'date';
    var form = $('<form class="edit-inline-form" style="display:inline;"></form>');
    if(field==='sexeETU') {
      var select = $('<select name="sexeETU" class="form-control d-inline-block" style="width:70%;max-width:220px;"><option value="Masculin">Masculin</option><option value="Féminin">Féminin</option></select>');
      select.val(value);
      form.append(select);
    } else if(field==='fillierePM') {
      var options = '';
      <?php foreach($liste_filieres as $f): ?>
        options += '<option value="<?= htmlspecialchars($f) ?>"'+('<?= htmlspecialchars($f) ?>'===value?' selected':'')+'><?= htmlspecialchars($f) ?></option>';
      <?php endforeach; ?>
      var select = $('<select name="fillierePM" class="form-control d-inline-block" style="width:70%;max-width:220px;">'+options+'</select>');
      form.append(select);
    } else if(field==='niveauPM') {
      var options = '';
      <?php foreach($liste_niveaux as $n): ?>
        options += '<option value="<?= htmlspecialchars($n) ?>"'+('<?= htmlspecialchars($n) ?>'===value?' selected':'')+'><?= htmlspecialchars($n) ?></option>';
      <?php endforeach; ?>
      var select = $('<select name="niveauPM" class="form-control d-inline-block" style="width:70%;max-width:220px;">'+options+'</select>');
      form.append(select);
    } else if(field==='groupePM') {
      var options = '';
      <?php foreach($liste_groupes as $g): ?>
        options += '<option value="<?= htmlspecialchars($g) ?>"'+('<?= htmlspecialchars($g) ?>'===value?' selected':'')+'><?= htmlspecialchars($g) ?></option>';
      <?php endforeach; ?>
      var select = $('<select name="groupePM" class="form-control d-inline-block" style="width:70%;max-width:220px;">'+options+'</select>');
      form.append(select);
    } else {
      form.append('<input type="'+inputType+'" name="'+field+'" class="form-control d-inline-block" style="width:70%;max-width:220px;" value="'+value+'" required> ');
    }
    form.append('<button type="submit" class="btn btn-success btn-sm">✔</button> ');
    form.append('<button type="button" class="btn btn-secondary btn-sm btn-cancel-inline">✖</button>');
    $row.find('.profile-info-value').html(form);
  });
  // Annuler inline
  $('.profile-view').on('click', '.btn-cancel-inline', function() {
    location.reload();
  });
  // Soumettre inline
  $('.profile-view').on('submit', '.edit-inline-form', function(e) {
    e.preventDefault();
    var $form = $(this);
    var data = $form.serialize();
    // Correction : si on modifie filierePM, niveauPM ou groupePM, envoyer les 3 valeurs
    var $row = $form.closest('.profile-info-row');
    var field = $row.data('field');
    if (['fillierePM','niveauPM','groupePM'].includes(field)) {
      // Récupérer les valeurs actuelles des 3 champs
      var filliere = (field==='fillierePM') ? $form.find('[name=fillierePM]').val() : $(".profile-info-row[data-field='fillierePM'] .profile-info-value").contents().filter(function(){return this.nodeType===3;}).text().trim();
      var niveau = (field==='niveauPM') ? $form.find('[name=niveauPM]').val() : $(".profile-info-row[data-field='niveauPM'] .profile-info-value").contents().filter(function(){return this.nodeType===3;}).text().trim();
      var groupe = (field==='groupePM') ? $form.find('[name=groupePM]').val() : $(".profile-info-row[data-field='groupePM'] .profile-info-value").contents().filter(function(){return this.nodeType===3;}).text().trim();
      data += '&fillierePM=' + encodeURIComponent(filliere) + '&niveauPM=' + encodeURIComponent(niveau) + '&groupePM=' + encodeURIComponent(groupe);
    }
    $.post('api_update_profil_utilisateur.php', data, function(resp) {
      if (resp && resp.success) {
        location.reload();
      } else {
        alert('Erreur lors de la mise à jour du profil.');
      }
    }, 'json').fail(function() {
      alert('Erreur lors de la mise à jour du profil.');
    });
  });
  // Soumettre la modification globale
  $('#formEditProfil').on('submit', function(e) {
    e.preventDefault();
    var formData = $(this).serialize();
    $.post('api_update_profil_utilisateur.php', formData, function(resp) {
      if (resp && resp.success) {
        location.reload();
      } else {
        alert('Erreur lors de la mise à jour du profil.');
      }
    }, 'json').fail(function() {
      alert('Erreur lors de la mise à jour du profil.');
    });
  });
  // Changer la photo (bouton sous l'avatar)
  $('#btnChangePhoto').on('click', function() {
    $('#inputPhoto').click();
  });
  $('#inputPhoto').on('change', function() {
    var file = this.files[0];
    if (!file) return;
    var formData = new FormData();
    formData.append('photo', file);
    $.ajax({
      url: 'api_update_profil_utilisateur.php',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(resp) {
        if (resp && resp.success) {
          // Affichage immédiat si possible
          var reader = new FileReader();
          reader.onload = function(e) {
            $('#profileAvatar').attr('src', e.target.result);
          };
          reader.readAsDataURL(file);
          setTimeout(function(){ location.reload(); }, 800);
        } else {
          showProfilPhotoErrorProfil(resp && resp.error ? resp.error : 'Erreur lors du chargement de la photo.');
        }
      },
      error: function() {
        showProfilPhotoErrorProfil('Erreur lors du chargement de la photo.');
      }
    });
  });
  $('#btnShowChangePassword').on('click', function() {
    $('#changePasswordSection').slideToggle(200);
  });
  $('#btnCancelChangePassword').on('click', function() {
    $('#changePasswordSection').slideUp(200);
    $('#formChangePassword')[0].reset();
    $('#passwordChangeMsg').html('');
  });
  $('#formChangePassword').on('submit', function(e) {
    e.preventDefault();
    var formData = $(this).serialize();
    $.post('api_update_profil_utilisateur.php', formData, function(resp) {
      if (resp && resp.success) {
        $('#passwordChangeMsg').html('<span style="color: #6ee7b7;">Mot de passe modifié avec succès. Vous allez être déconnecté...</span>');
        setTimeout(function(){ window.location.href = 'logout.php'; }, 1800);
      } else {
        var errorMsg = resp && resp.error ? resp.error : 'Erreur lors de la modification du mot de passe.';
        $('#passwordChangeMsg').html('<span style="color: #e74a3b;">'+errorMsg+'</span>');
      }
    }, 'json').fail(function() {
      $('#passwordChangeMsg').html('<span style="color: #e74a3b;">Erreur lors de la modification du mot de passe.</span>');
    });
  });
  // Suppression du compte : ouverture de la modale Bootstrap
  $('#btnDeleteAccount').off('click').on('click', function(e) {
    // plus de confirm JS ici, la modale Bootstrap s'affiche automatiquement
  });
});
function showProfilPhotoErrorProfil(msg) { $('#profilPhotoErrorMsgProfil').text(msg); $('#profilPhotoErrorModalBgProfil').fadeIn(180); }
function hideProfilPhotoErrorProfil() { $('#profilPhotoErrorModalBgProfil').fadeOut(120); }
$(document).on('click', '#closeProfilPhotoErrorProfil', hideProfilPhotoErrorProfil);
</script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>
</body>
</html> 