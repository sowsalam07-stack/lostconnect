<?php
// matching_engine.php
require_once 'config.php';

function findMatches($lostItemId) {
    global $pdo;
    
    // Récupérer l'objet perdu
    $lostStmt = $pdo->prepare("SELECT * FROM lost_items WHERE id = ?");
    $lostStmt->execute([$lostItemId]);
    $lostItem = $lostStmt->fetch();
    
    if (!$lostItem) return [];
    
    // Récupérer tous les objets trouvés actifs
    $foundStmt = $pdo->prepare("SELECT * FROM found_items WHERE status = 'active'");
    $foundStmt->execute();
    $foundItems = $foundStmt->fetchAll();
    
    $matches = [];
    
    foreach ($foundItems as $foundItem) {
        $score = calculateMatchScore($lostItem, $foundItem);
        
        // Seulement les matches avec score > 40%
        if ($score > 40) {
            $confidenceDetails = getConfidenceDetails($lostItem, $foundItem, $score);
            
            $matches[] = [
                'lost_item_id' => $lostItemId,
                'found_item_id' => $foundItem['id'],
                'confidence_score' => $score,
                'confidence_details' => $confidenceDetails,
                'found_item_type' => $foundItem['type'],
                'found_item_location' => $foundItem['location'],
                'found_item_date' => $foundItem['date_found'],
                'found_item_description' => $foundItem['description'],
                'found_item_image' => $foundItem['image_path'] ?: 'assets/default-object.jpg'
            ];
        }
    }
    
    // Trier par score décroissant
    usort($matches, function($a, $b) {
        return $b['confidence_score'] - $a['confidence_score'];
    });
    
    return $matches;
}

function calculateMatchScore($lost, $found) {
    $score = 0;
    
    // Type (30 points)
    if (strtolower($lost['type']) === strtolower($found['type'])) {
        $score += 30;
    } elseif (stripos($lost['type'], $found['type']) !== false || 
              stripos($found['type'], $lost['type']) !== false) {
        $score += 20;
    }
    
    // Lieu (30 points)
    $lostLoc = strtolower($lost['location']);
    $foundLoc = strtolower($found['location']);
    
    if ($lostLoc === $foundLoc) {
        $score += 30;
    } elseif (stripos($lostLoc, $foundLoc) !== false || 
              stripos($foundLoc, $lostLoc) !== false) {
        $score += 20;
    }
    
    // Date (20 points)
    $lostDate = new DateTime($lost['date_lost']);
    $foundDate = new DateTime($found['date_found']);
    $interval = $lostDate->diff($foundDate);
    $daysDiff = $interval->days;
    
    if ($daysDiff == 0) $score += 20;
    elseif ($daysDiff <= 1) $score += 15;
    elseif ($daysDiff <= 3) $score += 10;
    elseif ($daysDiff <= 7) $score += 5;
    
    // Description (20 points)
    $lostDesc = strtolower($lost['description']);
    $foundDesc = strtolower($found['description']);
    
    $keywords = ['noir', 'marron', 'rouge', 'bleu', 'vert', 'cuir', 'tissu', 
                'carte', 'identité', 'permis', 'bank', 'crédit', 'argent',
                'clés', 'porte', 'voiture', 'téléphone', 'samsung', 'iphone'];
    
    $commonKeywords = 0;
    foreach ($keywords as $keyword) {
        if (stripos($lostDesc, $keyword) !== false && 
            stripos($foundDesc, $keyword) !== false) {
            $commonKeywords++;
        }
    }
    
    $score += min($commonKeywords * 2, 20);
    
    return min($score, 100);
}

function getConfidenceDetails($lost, $found, $score) {
    $details = [];
    
    if (strtolower($lost['type']) === strtolower($found['type'])) {
        $details[] = "Type d'objet identique";
    }
    
    if (strtolower($lost['location']) === strtolower($found['location'])) {
        $details[] = "Même lieu";
    }
    
    $lostDate = new DateTime($lost['date_lost']);
    $foundDate = new DateTime($found['date_found']);
    if ($lostDate->format('Y-m-d') === $foundDate->format('Y-m-d')) {
        $details[] = "Même date";
    }
    
    // Compter les mots clés communs
    $keywords = ['noir', 'marron', 'rouge', 'bleu', 'vert', 'cuir', 'tissu'];
    $commonWords = 0;
    foreach ($keywords as $keyword) {
        if (stripos($lost['description'], $keyword) !== false && 
            stripos($found['description'], $keyword) !== false) {
            $commonWords++;
        }
    }
    
    if ($commonWords > 0) {
        $details[] = "$commonWords caractéristique(s) commune(s)";
    }
    
    return $details;
}
?>