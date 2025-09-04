<?php
require_once 'CONNECTIONBD.php';

echo "<h2>Test des actions sur les disponibilités</h2>";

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
    echo "<tr><th>ID</th><th>Enseignant</th><th>Date</th><th>Heures</th><th>Statut</th><th>Actions</th></tr>";
    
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
        if ($dispo['statutDSPES'] !== 'annulé') {
            echo "<button onclick='testAnnulation({$dispo['idDSPES']})' style='background: orange; color: white; border: none; padding: 5px; margin: 2px;'>Annuler</button>";
        }
        echo "<button onclick='testSuppression({$dispo['idDSPES']})' style='background: red; color: white; border: none; padding: 5px; margin: 2px;'>Supprimer</button>";
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>Différence entre les actions :</h3>";
    echo "<ul>";
    echo "<li><strong>Annuler</strong> : Change le statut en 'annulé' - la disponibilité reste en base de données</li>";
    echo "<li><strong>Supprimer</strong> : Supprime définitivement l'enregistrement de la base de données</li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
}
?>

<script>
function testAnnulation(id) {
    if (confirm('Test : Annuler la disponibilité ' + id + ' ?')) {
        fetch('annuler_disponibilite.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + id
        })
        .then(response => response.json())
        .then(data => {
            alert('Résultat annulation : ' + data.message);
            location.reload();
        })
        .catch(error => {
            alert('Erreur : ' + error);
        });
    }
}

function testSuppression(id) {
    if (confirm('Test : Supprimer définitivement la disponibilité ' + id + ' ?')) {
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