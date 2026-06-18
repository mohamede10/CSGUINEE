// E-Learning JavaScript

// Configuration
const CONFIG = {
    apiUrl: '/api/',
    currency: 'GNF',
    currencySymbol: 'FG'
};

// État global
let cart = JSON.parse(localStorage.getItem('cart') || '[]');
let currentSubscription = 'monthly';

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    loadCourses();
    loadPricing();
    updateCartCount();
    initEventListeners();
});

function initEventListeners() {
    // Boutons d'abonnement
    const monthlyBtn = document.getElementById('monthlyBtn');
    const yearlyBtn = document.getElementById('yearlyBtn');
    
    if (monthlyBtn && yearlyBtn) {
        monthlyBtn.addEventListener('click', () => switchSubscription('monthly'));
        yearlyBtn.addEventListener('click', () => switchSubscription('yearly'));
    }
    
    // Fermer le panier en cliquant sur l'overlay
    const overlay = document.getElementById('cartOverlay');
    if (overlay) {
        overlay.addEventListener('click', closeCart);
    }
}

function switchSubscription(type) {
    currentSubscription = type;
    
    const monthlyBtn = document.getElementById('monthlyBtn');
    const yearlyBtn = document.getElementById('yearlyBtn');
    
    if (type === 'monthly') {
        monthlyBtn.classList.remove('btn-outline-primary');
        monthlyBtn.classList.add('btn-primary', 'active');
        yearlyBtn.classList.remove('btn-primary', 'active');
        yearlyBtn.classList.add('btn-outline-primary');
    } else {
        yearlyBtn.classList.remove('btn-outline-primary');
        yearlyBtn.classList.add('btn-primary', 'active');
        monthlyBtn.classList.remove('btn-primary', 'active');
        monthlyBtn.classList.add('btn-outline-primary');
    }
    
    loadPricing();
}

function loadPricing() {
    const pricingData = {
        monthly: {
            basic: { price: 50000, features: ['Accès à 5 cours', 'Support email', 'Certificat de base'] },
            pro: { price: 100000, features: ['Accès à tous les cours', 'Support prioritaire', 'Certificat avancé', 'Projets pratiques'] },
            family: { price: 150000, features: ['Jusqu\'à 3 enfants', 'Accès illimité', 'Support 24/7', 'Certificats premium', 'Suivi personnalisé'] }
        },
        yearly: {
            basic: { price: 480000, features: ['Accès à 5 cours', 'Support email', 'Certificat de base', 'Économie de 20%'] },
            pro: { price: 960000, features: ['Accès à tous les cours', 'Support prioritaire', 'Certificat avancé', 'Projets pratiques', 'Économie de 20%'] },
            family: { price: 1440000, features: ['Jusqu\'à 3 enfants', 'Accès illimité', 'Support 24/7', 'Certificats premium', 'Suivi personnalisé', 'Économie de 20%'] }
        }
    };
    
    const data = pricingData[currentSubscription];
    const container = document.getElementById('pricingContainer');
    
    if (!container) return;
    
    container.innerHTML = `
        <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
            <div class="pricing-card">
                <h3>Basic</h3>
                <div class="pricing-price">${formatPrice(data.basic.price)}<small>/${currentSubscription === 'monthly' ? 'mois' : 'an'}</small></div>
                <ul class="pricing-features">
                    ${data.basic.features.map(f => `<li><i class="fas fa-check"></i> ${f}</li>`).join('')}
                </ul>
                <button class="btn btn-primary rounded-pill px-4" onclick="subscribe('basic')">Souscrire</button>
            </div>
        </div>
        <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
            <div class="pricing-card popular">
                <h3>Pro</h3>
                <div class="pricing-price">${formatPrice(data.pro.price)}<small>/${currentSubscription === 'monthly' ? 'mois' : 'an'}</small></div>
                <ul class="pricing-features">
                    ${data.pro.features.map(f => `<li><i class="fas fa-check"></i> ${f}</li>`).join('')}
                </ul>
                <button class="btn btn-primary rounded-pill px-4" onclick="subscribe('pro')">Souscrire</button>
            </div>
        </div>
        <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
            <div class="pricing-card">
                <h3>Family</h3>
                <div class="pricing-price">${formatPrice(data.family.price)}<small>/${currentSubscription === 'monthly' ? 'mois' : 'an'}</small></div>
                <ul class="pricing-features">
                    ${data.family.features.map(f => `<li><i class="fas fa-check"></i> ${f}</li>`).join('')}
                </ul>
                <button class="btn btn-primary rounded-pill px-4" onclick="subscribe('family')">Souscrire</button>
            </div>
        </div>
    `;
}

function loadCourses() {
    const courses = [
        {
            id: 1,
            title: "Initiation à Arduino",
            description: "Apprenez les bases de l'électronique et programmez votre première carte Arduino",
            image: "https://images.unsplash.com/photo-1562408590-e32931084e23",
            level: "Débutant",
            duration: "8h",
            lessons: 12,
            price: 75000,
            popular: true
        },
        {
            id: 2,
            title: "Scratch pour les enfants",
            description: "Créez des jeux et animations avec Scratch, le langage visuel de MIT",
            image: "https://images.unsplash.com/photo-1516321318423-f06f85e504b3",
            level: "Débutant",
            duration: "6h",
            lessons: 10,
            price: 50000,
            popular: false
        },
        {
            id: 3,
            title: "elearning avec Arduino",
            description: "Construisez votre premier robot pas à pas avec Arduino",
            image: "https://images.unsplash.com/photo-1485827404703-89b55fcc595e",
            level: "Intermédiaire",
            duration: "12h",
            lessons: 15,
            price: 100000,
            popular: true
        },
        {
            id: 4,
            title: "Introduction à l'IA pour enfants",
            description: "Découvrez l'intelligence artificielle de façon ludique",
            image: "https://images.unsplash.com/photo-1677442136019-21780ecad995",
            level: "Intermédiaire",
            duration: "10h",
            lessons: 14,
            price: 85000,
            popular: false
        },
        {
            id: 5,
            title: "Programmation Python",
            description: "Les bases de Python adaptées aux jeunes apprenants",
            image: "https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5",
            level: "Avancé",
            duration: "15h",
            lessons: 20,
            price: 90000,
            popular: false
        },
        {
            id: 6,
            title: "Internet des Objets (IoT)",
            description: "Connectez vos objets à Internet et créez des projets connectés",
            image: "https://images.unsplash.com/photo-1558346490-a72e53ae2d4f",
            level: "Avancé",
            duration: "14h",
            lessons: 18,
            price: 110000,
            popular: true
        }
    ];
    
    const container = document.getElementById('coursesContainer');
    if (!container) return;
    
    container.innerHTML = courses.map(course => `
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
            <div class="course-card">
                <div class="course-image">
                    <img src="${course.image}" alt="${course.title}">
                    ${course.popular ? '<span class="course-badge">Populaire</span>' : ''}
                    <span class="course-level">${course.level}</span>
                </div>
                <div class="course-content">
                    <h5 class="course-title">${course.title}</h5>
                    <p class="course-description">${course.description}</p>
                    <div class="course-meta">
                        <span><i class="far fa-clock"></i> ${course.duration}</span>
                        <span><i class="fas fa-video"></i> ${course.lessons} leçons</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 mb-0 text-primary">${formatPrice(course.price)}</span>
                        <button class="btn-buy" onclick="addToCart(${course.id})">
                            <i class="fas fa-shopping-cart"></i> Acheter
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

function addToCart(courseId) {
    // Récupérer les infos du cours
    const courses = getCoursesList();
    const course = courses.find(c => c.id === courseId);
    
    if (course) {
        cart.push({
            id: course.id,
            title: course.title,
            price: course.price,
            quantity: 1
        });
        
        saveCart();
        updateCartCount();
        showNotification('Cours ajouté au panier !', 'success');
        openCart();
    }
}

function getCoursesList() {
    return [
        { id: 1, title: "Initiation à Arduino", price: 75000 },
        { id: 2, title: "Scratch pour les enfants", price: 50000 },
        { id: 3, title: "elearning avec Arduino", price: 100000 },
        { id: 4, title: "Introduction à l'IA pour enfants", price: 85000 },
        { id: 5, title: "Programmation Python", price: 90000 },
        { id: 6, title: "Internet des Objets (IoT)", price: 110000 }
    ];
}

function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
}

function updateCartCount() {
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartCountElements = document.querySelectorAll('.cart-count');
    cartCountElements.forEach(el => {
        el.textContent = count;
        el.style.display = count > 0 ? 'inline-block' : 'none';
    });
}

function openCart() {
    const sidebar = document.getElementById('cartSidebar');
    const overlay = document.getElementById('cartOverlay');
    
    if (sidebar && overlay) {
        renderCart();
        sidebar.classList.add('open');
        overlay.classList.add('open');
    }
}

function closeCart() {
    const sidebar = document.getElementById('cartSidebar');
    const overlay = document.getElementById('cartOverlay');
    
    if (sidebar && overlay) {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
    }
}

function renderCart() {
    const cartItemsContainer = document.getElementById('cartItems');
    const cartTotalContainer = document.getElementById('cartTotal');
    
    if (!cartItemsContainer) return;
    
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = '<div class="text-center p-4">Votre panier est vide</div>';
        if (cartTotalContainer) cartTotalContainer.innerHTML = '';
        return;
    }
    
    cartItemsContainer.innerHTML = cart.map(item => `
        <div class="cart-item">
            <div>
                <h6 class="mb-0">${item.title}</h6>
                <small class="text-muted">${formatPrice(item.price)}</small>
            </div>
            <div>
                <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${item.id})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `).join('');
    
    const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    
    if (cartTotalContainer) {
        cartTotalContainer.innerHTML = `
            <div class="d-flex justify-content-between mb-2">
                <span>Sous-total:</span>
                <span>${formatPrice(total)}</span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span>Taxes (18%):</span>
                <span>${formatPrice(total * 0.18)}</span>
            </div>
            <div class="d-flex justify-content-between mb-3 fw-bold">
                <span>Total:</span>
                <span>${formatPrice(total * 1.18)}</span>
            </div>
            <a href="/pages/checkout.php" class="btn btn-primary w-100 rounded-pill">Procéder au paiement</a>
        `;
    }
}

function removeFromCart(courseId) {
    cart = cart.filter(item => item.id !== courseId);
    saveCart();
    updateCartCount();
    renderCart();
}

function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR').format(price) + ' GNF';
}

function subscribe(plan) {
    // Rediriger vers la page d'inscription avec le plan choisi
    window.location.href = `/pages/checkout.php?plan=${plan}&type=${currentSubscription}`;
}

function showNotification(message, type = 'info') {
    // Créer une notification simple
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'info'} position-fixed bottom-0 end-0 m-3`;
    notification.style.zIndex = '10001';
    notification.innerHTML = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Ajouter un bouton panier flottant
function addCartButton() {
    const cartButton = document.createElement('div');
    cartButton.className = 'position-fixed bottom-0 end-0 m-4';
    cartButton.style.zIndex = '1000';
    cartButton.innerHTML = `
        <button class="btn btn-primary rounded-circle p-3 shadow" onclick="openCart()" style="width: 60px; height: 60px;">
            <i class="fas fa-shopping-cart fa-2x"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count" style="display: none;">0</span>
        </button>
    `;
    document.body.appendChild(cartButton);
}

// Ajouter la structure du panier
function addCartStructure() {
    const cartHTML = `
        <div id="cartOverlay" class="cart-overlay"></div>
        <div id="cartSidebar" class="cart-sidebar">
            <div class="cart-header">
                <h5 class="mb-0">Mon Panier</h5>
                <button class="btn btn-sm btn-light" onclick="closeCart()">&times;</button>
            </div>
            <div id="cartItems" class="cart-items"></div>
            <div id="cartTotal" class="cart-total"></div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', cartHTML);
}

// Initialiser la structure du panier
addCartStructure();
addCartButton();