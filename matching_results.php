<?php
// matching_results.php
require_once 'config.php';
require_once 'matching_engine.php';

session_start();
$item_id = $_GET['item_id'] ?? $_SESSION['lost_item_id'] ?? null;

if (!$item_id) {
    die("Erreur : Aucun objet perdu spécifié.");
}

$matches = $_SESSION['matches'] ?? findMatches($item_id);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de recherche - LostConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .matches-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .match-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-left: 5px solid #FF6B35;
            display: flex;
            gap: 25px;
            align-items: flex-start;
        }
        .match-image {
            flex: 0 0 250px;
            text-align: center;
        }
        .match-image img {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .match-image img:hover {
            transform: scale(1.05);
        }
        .match-confidence {
            display: inline-block;
            padding: 8px 15px;
            background: #FF6B35;
            color: white;
            border-radius: 20px;
            font-weight: bold;
            margin: 10px 0;
            font-size: 14px;
        }
        .confidence-bar {
            width: 100%;
            height: 8px;
            background: #f0f0f0;
            border-radius: 4px;
            margin: 10px 0;
            overflow: hidden;
        }
        .confidence-fill {
            height: 100%;
            background: #FF6B35;
            transition: width 0.3s ease;
        }
        .match-content {
            flex: 1;
        }
        .match-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 15px 0;
        }
        .match-actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        .btn-confirm {
            background: #28a745;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-reject {
            background: #dc3545;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .no-matches {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        .preview-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 15px;
            padding: 30px;
            z-index: 1002;
            max-width: 600px;
            width: 90%;
            display: none;
        }
        .preview-modal.active {
            display: block;
        }
        .preview-image {
            width: 100%;
            max-height: 400px;
            object-fit: contain;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            z-index: 1001;
            display: none;
        }
        .modal-overlay.active {
            display: block;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <a href="index.html" class="logo">
                <i class="fas fa-search-location"></i>
                <h1>Lost<span>Connect</span></h1>
            </a>
        </div>
    </header>

    <main style="margin-top: 100px; padding: 40px 0;">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-search"></i> Résultats de votre recherche</h2>
                <p>Nous avons trouvé <?php echo count($matches); ?> correspondance(s) possible(s)</p>
            </div>

            <div class="matches-container">
                <?php if (empty($matches)): ?>
                    <div class="no-matches">
                        <i class="fas fa-search" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
                        <h3>Aucune correspondance trouvée</h3>
                        <p>Nous continuerons à chercher et vous recontacterons si un objet similaire est signalé.</p>
                        <a href="index.html" class="btn btn-primary" style="margin-top: 20px;">Retour à l'accueil</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($matches as $match): ?>
                    <div class="match-card">
                        <div class="match-image">
                            <img src="<?php echo $match['found_item_image']; ?>" 
                                 alt="Objet trouvé"
                                 onclick="showImagePreview('<?php echo $match['found_item_image']; ?>')">
                            <div class="confidence-bar">
                                <div class="confidence-fill" style="width: <?php echo $match['confidence_score']; ?>%"></div>
                            </div>
                            <div class="match-confidence"><?php echo $match['confidence_score']; ?>% de correspondance</div>
                        </div>
                        
                        <div class="match-content">
                            <h3><?php echo htmlspecialchars($match['found_item_type']); ?> trouvé</h3>
                            
                            <div class="match-details">
                                <p><strong>📍 Lieu :</strong> <?php echo htmlspecialchars($match['found_item_location']); ?></p>
                                <p><strong>📅 Date :</strong> <?php echo htmlspecialchars($match['found_item_date']); ?></p>
                                <p><strong>📝 Description :</strong> <?php echo htmlspecialchars($match['found_item_description']); ?></p>
                            </div>
                            
                            <div class="match-info">
                                <h4>✅ Points de correspondance :</h4>
                                <ul>
                                    <?php foreach ($match['confidence_details'] as $detail): ?>
                                        <li><?php echo htmlspecialchars($detail); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            
                            <div class="match-actions">
                                <button class="btn-confirm" onclick="confirmMatch(<?php echo $match['lost_item_id']; ?>, <?php echo $match['found_item_id']; ?>)">
                                    <i class="fas fa-check"></i> Oui, c'est mon objet
                                </button>
                                <button class="btn-reject" onclick="rejectMatch(<?php echo $match['lost_item_id']; ?>, <?php echo $match['found_item_id']; ?>)">
                                    <i class="fas fa-times"></i> Non, ce n'est pas le mien
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Modal preview image -->
    <div class="modal-overlay" id="modalOverlay" onclick="closeImagePreview()"></div>
    <div class="preview-modal" id="imagePreviewModal">
        <div style="text-align: center;">
            <button onclick="closeImagePreview()" style="background: none; border: none; font-size: 1.5rem; position: absolute; right: 15px; top: 15px; cursor: pointer;">✕</button>
            <img id="previewImage" class="preview-image" alt="Aperçu de l'objet">
            <p style="margin-top: 15px; color: #666;">
                <em>Cliquez en dehors de l'image pour fermer</em>
            </p>
        </div>
    </div>

    <script>
        function showImagePreview(imageUrl) {
            document.getElementById('previewImage').src = imageUrl;
            document.getElementById('imagePreviewModal').classList.add('active');
            document.getElementById('modalOverlay').classList.add('active');
        }

        function closeImagePreview() {
            document.getElementById('imagePreviewModal').classList.remove('active');
            document.getElementById('modalOverlay').classList.remove('active');
        }

        function confirmMatch(lostId, foundId) {
            if (confirm("Confirmez-vous que c'est votre objet ? Vous serez redirigé vers le paiement.")) {
                window.location.href = `paiement.php?lost_id=${lostId}&found_id=${foundId}&confirmed=true`;
            }
        }

        function rejectMatch(lostId, foundId) {
            if (confirm("Ignorer cette correspondance ?")) {
                // Marquer comme rejeté (simulation)
                alert("Correspondance ignorée. Nous continuons la recherche.");
            }
        }

        // Fermer modal avec ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeImagePreview();
        });
    </script>
</body>
</html>