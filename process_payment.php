<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = $_POST['item_id'];
    
    // Enregistrer le paiement (dans un vrai projet, utiliser Stripe)
    $stmt = $pdo->prepare("INSERT INTO payments (lost_item_id, amount, payment_status) VALUES (?, 5.00, 'completed')");
    $stmt->execute([$item_id]);

    // Trouver une correspondance
    $lost_item = $pdo->prepare("SELECT * FROM lost_items WHERE id = ?");
    $lost_item->execute([$item_id]);
    $lost_data = $lost_item->fetch();

    // Recherche des objets trouvés correspondants
    $found_items = $pdo->prepare("SELECT * FROM found_items WHERE type LIKE ? AND location LIKE ? AND status = 'active'");
    $found_items->execute(["%".$lost_data['type']."%", "%".$lost_data['location']."%"]);
    $matches = $found_items->fetchAll();

    if (count($matches) > 0) {
        // Premier match trouvé
        $match = $matches[0];
        
        // Marquer comme résolu
        $pdo->prepare("UPDATE found_items SET status = 'claimed' WHERE id = ?")->execute([$match['id']]);
        $pdo->prepare("UPDATE lost_items SET status = 'resolved' WHERE id = ?")->execute([$item_id]);
        
        // Afficher les coordonnées
        echo "<h2>✅ Correspondance trouvée !</h2>";
        echo "<p>Contactez : <strong>" . htmlspecialchars($match['finder_name']) . "</strong></p>";
        echo "<p>Téléphone : <strong>" . htmlspecialchars($match['finder_phone']) . "</strong></p>";
        echo "<p><em>Note : L'échange physique se fait entre vous. LostConnect n'est responsable que de la mise en relation.</em></p>";
    } else {
        echo "<p>Aucune correspondance trouvée pour le moment. Nous vous recontacterons si quelqu'un trouve votre objet.</p>";
    }
}
?>