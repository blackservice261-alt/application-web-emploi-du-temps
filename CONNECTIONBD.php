<?php
    try {
        $pdo = new PDO(
            "mysql:host=localhost;dbname=BD_APPLICATION_WEB_EMPLOIS_DU_TEMPS;charset=utf8","root","",
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // lance une exception en cas d'erreur
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // les résultats seront sous forme de tableau associatif
                PDO::ATTR_EMULATE_PREPARES => false // pour éviter l'émulation des requêtes préparées
            ]
        );
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
?>
