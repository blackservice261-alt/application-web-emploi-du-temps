<?php
require_once 'CONNECTIONBD.php';

echo "<h2>Test de suppression des disponibilités</h2>";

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
    echo "<tr><th>ID</th><th>Enseignant</th><th>Date</th><th>Heures</th><th>Statut</th><th>Action</th></tr>";
    
    foreach ($disponibilites as $dispo) {
        $statutColor = '';
        switch($dispo['statutDSPES']) {
            case 'disponible': $statutColor = 'green'; break;
            case 'indisponible': $statutColor = 'red'; break;
            case 'annulé': $statutColor = 'orange'; break;
        }
        
        echo "<tr>";
        echo "<td>{$dispo['idDSPES']}</td>";
        echo "<td>{$dispo['enseignant']}</td>";
        echo "<td>{$dispo['dateDSPES']}</td>";
        echo "<td>{$dispo['heureDebutDSPES']} - {$dispo['heureFinDSPES']}</td>";
        echo "<td style='color: $statutColor;'>{$dispo['statutDSPES']}</td>";
        echo "<td>";
        echo "<button onclick='testSuppression({$dispo['idDSPES']})' style='background: red; color: white; border: none; padding: 5px; margin: 2px;'>Supprimer</button>";
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>Action disponible :</h3>";
    echo "<ul>";
    echo "<li><strong>Supprimer</strong> : Supprime définitivement l'enregistrement de la base de données</li>";
    echo "</ul>";
    
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
    echo "<h4>Note :</h4>";
    echo "<p>Toutes les disponibilités (disponibles, indisponibles, annulées) peuvent être supprimées définitivement.</p>";
    echo "<p>Cette action est irréversible !</p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
}
?>

<script>
function testSuppression(id) {
    if (confirm('Test : Supprimer définitivement la disponibilité ' + id + ' ?\n\nCette action est irréversible !')) {
        fetch('supprimer_definitivement_disponibilite.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + id
        })
        .then(response => response.json())
        .then(data => {
            alert('Résultat suppression : ' + data.message);
            location.reload();
        })
        .catch(error => {
            alert('Erreur : ' + error);
        });
    }
}
</script> 