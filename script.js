// script.js
document.addEventListener('DOMContentLoaded', function() {
    // Année actuelle dans le footer
    document.getElementById('current-year').textContent = new Date().getFullYear();
    
    // Menu mobile
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const nav = document.querySelector('.nav');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            nav.style.display = nav.style.display === 'flex' ? 'none' : 'flex';
        });
    }
    
    // Validation formulaire perdu
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const description = document.getElementById('description');
            if (description && description.value.length < 20) {
                e.preventDefault();
                alert('La description doit contenir au moins 20 caractères.');
                description.focus();
                return false;
            }
            
            const phone = document.getElementById('phone');
            if (phone && !/^\d{10}$/.test(phone.value)) {
                e.preventDefault();
                alert('Le numéro de téléphone doit contenir 10 chiffres.');
                phone.focus();
                return false;
            }
        });
    }
    
    // Preview image pour objets trouvés
    const imageInput = document.getElementById('found-image');
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('image-preview');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Preview" style="max-width: 200px; border-radius: 8px; margin-top: 10px;">`;
                };
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = '';
            }
        });
    }
    
    // Validation formulaire trouvé
    const reportForm = document.getElementById('reportForm');
    if (reportForm) {
        reportForm.addEventListener('submit', function(e) {
            const phone = document.getElementById('finder-phone');
            if (phone && !/^\d{10}$/.test(phone.value)) {
                e.preventDefault();
                alert('Le numéro de téléphone doit contenir 10 chiffres.');
                phone.focus();
                return false;
            }
        });
    }
    
    // Animation au scroll
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.header');
        if (window.scrollY > 100) {
            header.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.15)';
        } else {
            header.style.boxShadow = '0 2px 8px rgba(0, 0, 0, 0.1)';
        }
    });
    
    // Navigation smooth
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
// Fonction de matching intelligent
function calculateMatchScore(lostItem, foundItem) {
    let score = 0;
    const maxScore = 100;
    
    // Correspondance type (30 points)
    if (lostItem.type.toLowerCase() === foundItem.type.toLowerCase()) {
        score += 30;
    } else if (lostItem.type.toLowerCase().includes(foundItem.type.toLowerCase()) || 
               foundItem.type.toLowerCase().includes(lostItem.type.toLowerCase())) {
        score += 20;
    }
    
    // Correspondance lieu (30 points)
    const lostLocation = lostItem.location.toLowerCase();
    const foundLocation = foundItem.location.toLowerCase();
    
    if (lostLocation === foundLocation) {
        score += 30;
    } else if (lostLocation.includes(foundLocation) || foundLocation.includes(lostLocation)) {
        score += 20;
    } else {
        // Vérification de proximité (même ville/quartier)
        const commonWords = ['paris', 'rue', 'avenue', 'boulevard', 'place'];
        const hasCommonWord = commonWords.some(word => 
            lostLocation.includes(word) && foundLocation.includes(word)
        );
        if (hasCommonWord) score += 15;
    }
    
    // Correspondance date (20 points)
    const lostDate = new Date(lostItem.date_lost);
    const foundDate = new Date(foundItem.date_found);
    const timeDiff = Math.abs(foundDate - lostDate);
    const daysDiff = Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
    
    if (daysDiff === 0) score += 20;
    else if (daysDiff <= 1) score += 15;
    else if (daysDiff <= 3) score += 10;
    else if (daysDiff <= 7) score += 5;
    
    // Correspondance description (20 points)
    const lostDesc = lostItem.description.toLowerCase();
    const foundDesc = foundItem.description.toLowerCase();
    
    // Mots clés importants
    const keywords = ['noir', 'marron', 'rouge', 'bleu', 'vert', 'cuir', 'tissu', 
                     'carte', 'identité', 'permis', 'bank', 'crédit', 'argent', 
                     'clés', 'porte', 'voiture', 'téléphone', 'samsung', 'iphone'];
    
    keywords.forEach(keyword => {
        if (lostDesc.includes(keyword) && foundDesc.includes(keyword)) {
            score += 2; // +2 points par mot clé correspondant
        }
    });
    
    return Math.min(score, maxScore);
}

// Afficher les matching
function displayMatches(matches) {
    const matchesContainer = document.getElementById('matchesContainer');
    if (!matchesContainer) return;
    
    if (matches.length === 0) {
        matchesContainer.innerHTML = `
            <div class="no-matches">
                <i class="fas fa-search" style="font-size: 3rem; color: var(--gray); margin-bottom: 20px;"></i>
                <h3>Aucune correspondance trouvée</h3>
                <p>Nous continuerons à chercher et vous recontacterons si un objet similaire est signalé.</p>
            </div>
        `;
        return;
    }
    
    matchesContainer.innerHTML = matches.map(match => `
        <div class="match-card">
            <div class="match-image">
                <img src="${match.found_item_image}" alt="Objet trouvé" 
                     onclick="showImagePreview('${match.found_item_image}')">
                <div class="confidence-bar">
                    <div class="confidence-fill" style="width: ${match.confidence_score}%"></div>
                </div>
                <div class="match-confidence">${match.confidence_score}% de correspondance</div>
            </div>
            
            <div class="match-content">
                <h3>${match.found_item_type} trouvé</h3>
                
                <div class="match-details">
                    <p><strong>Lieu :</strong> ${match.found_item_location}</p>
                    <p><strong>Date :</strong> ${match.found_item_date}</p>
                    <p><strong>Description :</strong> ${match.found_item_description}</p>
                </div>
                
                <div class="match-info">
                    <h4>Points de correspondance :</h4>
                    <ul>
                        ${match.confidence_details.map(detail => `
                            <li>✅ ${detail}</li>
                        `).join('')}
                    </ul>
                </div>
                
                <div class="match-actions">
                    <button class="btn btn-confirm" onclick="confirmMatch(${match.lost_item_id}, ${match.found_item_id})">
                        <i class="fas fa-check"></i> Oui, c'est mon objet
                    </button>
                    <button class="btn btn-reject" onclick="rejectMatch(${match.lost_item_id}, ${match.found_item_id})">
                        <i class="fas fa-times"></i> Non, ce n'est pas le mien
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

// Preview d'image
function showImagePreview(imageUrl) {
    const modal = document.getElementById('imagePreviewModal');
    const img = document.getElementById('previewImage');
    
    if (modal && img) {
        img.src = imageUrl;
        modal.classList.add('active');
        document.getElementById('modalOverlay').classList.add('active');
    }
}

// Confirmer un match
function confirmMatch(lostId, foundId) {
    if (confirm("Confirmez-vous que c'est votre objet ? Après confirmation, vous serez redirigé vers le paiement.")) {
        window.location.href = `paiement.php?lost_id=${lostId}&found_id=${foundId}&confirmed=true`;
    }
}

// Rejeter un match
function rejectMatch(lostId, foundId) {
    // Envoyer une requête pour marquer comme rejeté
    fetch('reject_match.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({lost_id: lostId, found_id: foundId})
    }).then(() => {
        document.querySelector(`[data-match="${lostId}-${foundId}"]`).remove();
    });
}