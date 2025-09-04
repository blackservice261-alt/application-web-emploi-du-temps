<?php
/**
 * Script d'actualisation automatique des disponibilités des salles
 * À exécuter quotidiennement via une tâche cron
 * 
 * Exemple de tâche cron :
 * 0 0 * * * /usr/bin/php /path/to/PAGE_ADMIN2/actualiser_disponibilites_cron.php
 */

require_once __DIR__ . '/CONNECTIONBD.php';

// Log file
$log_file = __DIR__ . '/logs/actualisation_disponibilites.log';

// Créer le dossier logs s'il n'existe pas
if (!is_dir(__DIR__ . '/logs')) {
    mkdir(__DIR__ . '/logs', 0755, true);
}

function writeLog($message) {
    global $log_file;
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $message" . PHP_EOL;
    file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
}

try {
    writeLog("Début de l'actualisation des disponibilités");
    
    // Vérifier si la procédure existe
    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM information_schema.routines 
        WHERE routine_name = 'actualiser_disponibilites' 
        AND routine_schema = DATABASE()
    ");
    $stmt->execute();
    $procedure_exists = $stmt->fetchColumn() > 0;
    
    if (!$procedure_exists) {
        writeLog("La procédure actualiser_disponibilites n'existe pas. Création en cours...");
        
        // Lire et exécuter le fichier SQL
        $sql_file = __DIR__ . '/actualiser_disponibilites.sql';
        if (file_exists($sql_file)) {
            $sql_content = file_get_contents($sql_file);
            
            // Diviser le contenu en requêtes individuelles
            $queries = explode(';', $sql_content);
            
            foreach ($queries as $query) {
                $query = trim($query);
                if (!empty($query)) {
                    try {
                        $pdo->exec($query);
                        writeLog("Requête exécutée avec succès");
                    } catch (PDOException $e) {
                        writeLog("Erreur lors de l'exécution de la requête: " . $e->getMessage());
                    }
                }
            }
        } else {
            writeLog("Fichier SQL non trouvé: $sql_file");
            exit(1);
        }
    }
    
    // Exécuter la procédure d'actualisation
    writeLog("Exécution de la procédure actualiser_disponibilites");
    $pdo->exec("CALL actualiser_disponibilites()");
    
    // Vérifier le nombre de disponibilités mises à jour
    $stmt = $pdo->query("
        SELECT COUNT(*) as total_disponibilites 
        FROM disponibilite_slt 
        WHERE dateDSPSLT >= CURDATE()
    ");
    $total = $stmt->fetchColumn();
    
    writeLog("Actualisation terminée. Total des disponibilités: $total");
    
    // Nettoyer les anciens logs (garder seulement les 30 derniers jours)
    $old_logs = glob(__DIR__ . '/logs/*.log');
    foreach ($old_logs as $log) {
        if (filemtime($log) < strtotime('-30 days')) {
            unlink($log);
            writeLog("Ancien fichier de log supprimé: " . basename($log));
        }
    }
    
    writeLog("Script terminé avec succès");
    
} catch (PDOException $e) {
    writeLog("Erreur de base de données: " . $e->getMessage());
    exit(1);
} catch (Exception $e) {
    writeLog("Erreur générale: " . $e->getMessage());
    exit(1);
}
?> 