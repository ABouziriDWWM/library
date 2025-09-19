<?php
/**
 * Script de débogage pour vérifier la structure de la table emprunts
 * et les données disponibles
 */

require_once 'config.php';

echo "<h2>Debug - Structure et données de la table emprunts</h2>";

try {
    // 1. Vérifier la structure de la table
    echo "<h3>1. Structure de la table emprunts:</h3>";
    $stmt = $pdo->query("DESCRIBE emprunts");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Colonne</th><th>Type</th><th>Null</th><th>Clé</th><th>Défaut</th></tr>";
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($column['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Default']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // 2. Vérifier les données existantes
    echo "<h3>2. Données dans la table emprunts:</h3>";
    $stmt = $pdo->query("SELECT * FROM emprunts LIMIT 5");
    $emprunts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($emprunts)) {
        echo "<p style='color: red;'>Aucune donnée trouvée dans la table emprunts</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        // En-têtes
        echo "<tr>";
        foreach (array_keys($emprunts[0]) as $header) {
            echo "<th>" . htmlspecialchars($header) . "</th>";
        }
        echo "</tr>";
        
        // Données
        foreach ($emprunts as $emprunt) {
            echo "<tr>";
            foreach ($emprunt as $value) {
                echo "<td>" . htmlspecialchars($value ?? 'NULL') . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // 3. Tester la requête utilisée dans modifier_emprunt.php
    echo "<h3>3. Test de la requête de modifier_emprunt.php:</h3>";
    $stmt = $pdo->prepare("
        SELECT e.*, l.titre, CONCAT(a.prenom, ' ', a.nom) as auteur_nom
        FROM emprunts e
        JOIN livres l ON e.id_livre = l.id_livre
        JOIN auteurs a ON l.id_auteur = a.id_auteur
        LIMIT 1
    ");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        echo "<p style='color: green;'>Requête réussie. Colonnes disponibles:</p>";
        echo "<ul>";
        foreach (array_keys($result) as $column) {
            echo "<li>" . htmlspecialchars($column) . "</li>";
        }
        echo "</ul>";
        
        echo "<p>Vérification de email_emprunteur: ";
        if (isset($result['email_emprunteur'])) {
            echo "<span style='color: green;'>✓ Présent (valeur: " . htmlspecialchars($result['email_emprunteur']) . ")</span>";
        } else {
            echo "<span style='color: red;'>✗ Absent</span>";
        }
        echo "</p>";
    } else {
        echo "<p style='color: red;'>Aucun résultat trouvé pour la requête</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erreur: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>