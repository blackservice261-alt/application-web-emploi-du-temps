<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Ajouter une Disponibilité</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="styleformulaires/style.css" rel="stylesheet">
</head>
<body id="page-top">
<div id="wrapper">
        <?php include('menu.php'); ?>
     <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Ajouter une Disponibilité</h1>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="p-5">
                        <form class="user" id="ajouterDisponibiliteForm" class="needs-validation" novalidate>
                            <div class="form-group row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <label for="enseignant">Enseignant *</label>
                                    <select class="form-control" id="enseignant" name="enseignant" required>
                                        <option value="">Sélectionner</option>
                                        <option value="1">Dr. Konan Pierre</option>
                                        <option value="2">Dr. Kouame Jean</option>
                                        <option value="3">Dr. Koffi Marie</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="specialite">Spécialité *</label>
                                    <select class="form-control" id="specialite" name="specialite" required>
                                        <option value="">Sélectionner</option>
                                        <option value="Informatique">Informatique</option>
                                        <option value="Mathématiques">Mathématiques</option>
                                        <option value="Physique">Physique</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <label for="cours">Cours *</label>
                                    <input type="text" class="form-control" id="cours" name="cours" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="niveau">Niveau *</label>
                                    <select class="form-control" id="niveau" name="niveau" required>
                                        <option value="">Sélectionner</option>
                                        <option value="L1">L1</option>
                                        <option value="L2">L2</option>
                                        <option value="L3">L3</option>
                                        <option value="M1">M1</option>
                                        <option value="M2">M2</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <label for="type">Type *</label>
                                    <select class="form-control" id="type" name="type" required>
                                        <option value="">Sélectionner</option>
                                        <option value="CM">CM</option>
                                        <option value="TD">TD</option>
                                        <option value="TP">TP</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="jour">Jour *</label>
                                    <select class="form-control" id="jour" name="jour" required>
                                        <option value="">Sélectionner</option>
                                        <option value="Lundi">Lundi</option>
                                        <option value="Mardi">Mardi</option>
                                        <option value="Mercredi">Mercredi</option>
                                        <option value="Jeudi">Jeudi</option>
                                        <option value="Vendredi">Vendredi</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-4 mb-3 mb-sm-0">
                                    <label for="mois">Mois *</label>
                                    <select class="form-control" id="mois" name="mois" required>
                                        <option value="">Sélectionner</option>
                                        <option value="1">Janvier</option>
                                        <option value="2">Février</option>
                                        <option value="3">Mars</option>
                                        <option value="4">Avril</option>
                                        <option value="5">Mai</option>
                                        <option value="6">Juin</option>
                                        <option value="7">Juillet</option>
                                        <option value="8">Août</option>
                                        <option value="9">Septembre</option>
                                        <option value="10">Octobre</option>
                                        <option value="11">Novembre</option>
                                        <option value="12">Décembre</option>
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label for="annee">Année *</label>
                                    <input type="text" class="form-control" id="annee" name="annee" required>
                                </div>
                                <div class="col-sm-4">
                                    <label for="heure-debut">Heure début *</label>
                                    <input type="time" class="form-control" id="heure-debut" name="heure_debut" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-4">
                                    <label for="heure-fin">Heure fin *</label>
                                    <input type="time" class="form-control" id="heure-fin" name="heure_fin" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-primary btn-user btn-block">
                                        Enregistrer
                                    </button>
                                </div>
                            </div>
                            <hr>
                            <div class="text-center">
                                <a class="small" href="Listesdisponibilite2.php">Retour à la liste des disponibilités</a>
                            </div>
                        </form>
                    </div>
                </div>
                </div>
                </div>
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>OUATTARAZANA261@gmail.com, 2025</span>
                </div>
                </div>
        </footer>
</div>
    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
        <script src="js/sb-admin-2.min.js"></script>
    <script>
        // Validation du formulaire
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // Remplir l'année actuelle par défaut
        document.getElementById('annee').value = new Date().getFullYear();
    </script>
</body>
</html>