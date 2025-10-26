<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement - LostConnect</title>
    <style>
        .payment-container { max-width: 500px; margin: 50px auto; padding: 20px; }
        .payment-form { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-payer { background: #FF6B35; color: white; padding: 15px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-form">
            <h2>🔐 Paiement sécurisé</h2>
            <p>Frais de service : <strong>5 €</strong></p>
            <p>Après paiement, nous vous mettrons en contact avec la personne qui a trouvé votre objet.</p>
            
            <form action="process_payment.php" method="POST">
                <input type="hidden" name="item_id" value="<?php echo $_GET['item_id']; ?>">
                
                <div class="form-group">
                    <label>Carte bancaire</label>
                    <input type="text" placeholder="Numéro de carte" required>
                </div>
                
                <div class="form-group">
                    <label>Date d'expiration</label>
                    <input type="text" placeholder="MM/AA" required>
                </div>
                
                <div class="form-group">
                    <label>CVV</label>
                    <input type="text" placeholder="123" required>
                </div>
                
                <button type="submit" class="btn-payer">Payer 5 € et contacter le trouveur</button>
            </form>
        </div>
    </div>
</body>
</html>