<?php
require_once 'CONNECTIONBD.php';

echo "<h2>Test de l'annulation des disponibilités</h2>";

try {
    // Afficher quelques disponibilités existantes
    $stmt = $pdo->query("
        SELECT d.idDSPES, d.statutDSPES, 
               CONCAT(e.prenomES, ' ', e.nomES) AS enseignant,
               d.dateDSPES, d.heureDebutDSPES, d.heureFinDSPES
        FROM disponibilite_es d
        JOIN enseignant e ON d.idES = e.idES
        ORDER BY d.idDSPES DESC
        LIMIT 5
    ");
    
    $disponibilites = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Disponibilités existantes :</h3>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Enseignant</th><th>Date</th><th>Heures</th><th>Statut</th></tr>";
    
    foreach ($disponibilites as $dispo) {
        echo "<tr>";
        echo "<td>{$dispo['idDSPES']}</td>";
        echo "<td>{$dispo['enseignant']}</td>";
        echo "<td>{$dispo['dateDSPES']}</td>";
        echo "<td>{$dispo['heureDebutDSPES']} - {$dispo['heureFinDSPES']}</td>";
        echo "<td>{$dispo['statutDSPES']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>Test de l'annulation :</h3>";
    if (!empty($disponibilites)) {
        $testId = $disponibilites[0]['idDSPES'];
        echo "<p>Test avec l'ID : $testId</p>";
        
        // Simuler une requête POST
        $_POST['id'] = $testId;
        
        // Inclure le fichier d'annulation
        ob_start();
        include 'annuler_disponibilite.php';
        $result = ob_get_clean();
        
        echo "<p>Résultat : $result</p>";
        
        // Vérifier le nouveau statut
        $stmt = $pdo->prepare("SELECT statutDSPES FROM disponibilite_es WHERE idDSPES = ?");
        $stmt->execute([$testId]);
        $newStatut = $stmt->fetchColumn();
        
        echo "<p>Nouveau statut : $newStatut</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
}
?> 