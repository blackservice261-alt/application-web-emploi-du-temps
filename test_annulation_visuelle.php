<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Annulation Visuelle</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        .test-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .test-row {
            display: flex;
            align-items: center;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .test-row.disponible { background-color: #d4edda; }
        .test-row.indisponible { background-color: #f8d7da; }
        .test-row.annulé { background-color: #fff3cd; }
        .badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            color: white;
        }
        .badge-success { background-color: #28a745; }
        .badge-danger { background-color: #dc3545; }
        .badge-warning { background-color: #ffc107; color: #212529; }
    </style>
</head>
<body>
    <div class="test-container">
        <h2>Test de l'annulation visuelle des disponibilités</h2>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            Ce test simule l'affichage des disponibilités avec différents statuts.
        </div>

        <h3>Disponibilités de test :</h3>
        
        <div class="test-row disponible">
            <div style="flex: 1;">
                <strong>Enseignant:</strong> Jean Dupont<br>
                <strong>Date:</strong> 2025-07-08<br>
                <strong>Heures:</strong> 08:00 - 12:15
            </div>
            <div style="margin: 0 20px;">
                <span class="badge badge-success">Disponible</span>
            </div>
            <div>
                <button class="btn btn-warning btn-sm" onclick="testAnnulation(this)">
                    <i class="fas fa-ban"></i> Annuler
                </button>
            </div>
        </div>

        <div class="test-row indisponible">
            <div style="flex: 1;">
                <strong>Enseignant:</strong> Marie Martin<br>
                <strong>Date:</strong> 2025-07-09<br>
                <strong>Heures:</strong> 13:15 - 17:00
            </div>
            <div style="margin: 0 20px;">
                <span class="badge badge-danger">Indisponible</span>
            </div>
            <div>
                <button class="btn btn-warning btn-sm" onclick="testAnnulation(this)">
                    <i class="fas fa-ban"></i> Annuler
                </button>
            </div>
        </div>

        <div class="test-row annulé">
            <div style="flex: 1;">
                <strong>Enseignant:</strong> Pierre Durand<br>
                <strong>Date:</strong> 2025-07-10<br>
                <strong>Heures:</strong> 17:00 - 23:00
            </div>
            <div style="margin: 0 20px;">
                <span class="badge badge-warning">Annulé</span>
            </div>
            <div>
                <span class="text-muted">
                    <i class="fas fa-info-circle"></i> Aucune action
                </span>
            </div>
        </div>

        <div class="mt-4">
            <h4>Instructions de test :</h4>
            <ol>
                <li>Cliquez sur "Annuler" pour une disponibilité disponible ou indisponible</li>
                <li>Observez le changement visuel : couleur jaune, badge "Annulé", boutons disparaissent</li>
                <li>Les disponibilités déjà annulées n'ont pas de boutons d'action</li>
            </ol>
        </div>
    </div>

    <script>
        function testAnnulation(button) {
            if (confirm('Êtes-vous sûr de vouloir annuler cette disponibilité ?')) {
                const row = button.closest('.test-row');
                
                // Changer la classe CSS
                row.className = 'test-row annulé';
                
                // Changer le badge
                const badge = row.querySelector('.badge');
                badge.className = 'badge badge-warning';
                badge.textContent = 'Annulé';
                
                // Remplacer le bouton par "Aucune action"
                const actionDiv = button.parentElement;
                actionDiv.innerHTML = '<span class="text-muted"><i class="fas fa-info-circle"></i> Aucune action</span>';
                
                alert('Disponibilité annulée avec succès !');
            }
        }
    </script>
</body>
</html> 