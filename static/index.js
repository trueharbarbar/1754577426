// Global variables for cart and products
let cartItems = [];
let products = [];
// --- Cookie Consent Logic ---
document.addEventListener('DOMContentLoaded', () => {

    const cookieBanner = document.getElementById('cookie-banner');
    const acceptAllBtn = document.getElementById('accept-all-cookies');
    const customizeBtn = document.getElementById('customize-cookies');
    const cookieCustomizationModal = new bootstrap.Modal(document.getElementById('cookie-banner'));
    // cookieCustomizationModal.show();
    const saveCookiePreferencesBtn = document.getElementById('save-cookie-preferences');


    const cookieAnalyticsCheckbox = document.getElementById('cookie-analytics');
    const cookieMarketingCheckbox = document.getElementById('cookie-marketing');

    const hasConsent = localStorage.getItem('cookieConsent');
    const consentPreferences = JSON.parse(localStorage.getItem('cookiePreferences')) || { analytics: false, marketing: false };

    // Set initial checkbox states in modal
    if (cookieAnalyticsCheckbox) cookieAnalyticsCheckbox.checked = consentPreferences.analytics;
    if (cookieMarketingCheckbox) cookieMarketingCheckbox.checked = consentPreferences.marketing;

    // Adjust body padding based on banner height
    const adjustBodyPadding = () => {
        if (cookieBanner && !cookieBanner.classList.contains('hidden')) {
            const bannerHeight = cookieBanner.offsetHeight;
            document.documentElement.style.setProperty('--cookie-banner-height', `${bannerHeight}px`);
        } else {
            document.documentElement.style.setProperty('--cookie-banner-height', '0px');
        }
    };

    // Show banner if no consent
    if (!hasConsent) {
        if (cookieBanner) {
            cookieBanner.classList.remove('hidden');
            setTimeout(adjustBodyPadding, 100); // Give browser time to render banner
        }
    } else {
        if (cookieBanner) {
            cookieBanner.classList.add('hidden');
        }
    }
    if (acceptAllBtn) {
        acceptAllBtn.addEventListener('click', () => {
            localStorage.setItem('cookieConsent', 'accepted');
            localStorage.setItem('cookiePreferences', JSON.stringify({ obligatory: true, analytics: true, marketing: true }));
            if (cookieBanner) {
                cookieBanner.classList.add('hidden');
                adjustBodyPadding();
            }
        });
    }

    if (customizeBtn) {
        customizeBtn.addEventListener('click', () => {
            cookieCustomizationModal.show();
        });
    }

    if (saveCookiePreferencesBtn) {
        saveCookiePreferencesBtn.addEventListener('click', () => {
            const preferences = {
                obligatory: true,
                analytics: cookieAnalyticsCheckbox ? cookieAnalyticsCheckbox.checked : false,
                marketing: cookieMarketingCheckbox ? cookieMarketingCheckbox.checked : false,
            };
            localStorage.setItem('cookieConsent', 'customized');
            localStorage.setItem('cookiePreferences', JSON.stringify(preferences));
            cookieCustomizationModal.hide();
            if (cookieBanner) {
                cookieBanner.classList.add('hidden');
                adjustBodyPadding();
            }
        });
    }

    // Re-adjust padding on window resize
    window.addEventListener('resize', adjustBodyPadding);

    // Ensure padding is correct on page load, even if banner is hidden by JS
    setTimeout(adjustBodyPadding, 200);
});


// --- Product Data ---
products = [
    {
        id: 'prod001',
        name: 'Ovos Caipiras Grandes (Dúzia)',
        description: 'Ovos frescos de galinhas criadas soltas, com gemas vibrantes e sabor inigualável. Perfeitos para qualquer receita.',
        advantages: ['Rico em nutrientes', 'Galinhas livres de gaiolas', 'Sabor autêntico'],
        price: 22.50,
        oldPrice: 25.00,
        image: 'static/static/graphics/eggs-dozen.jpg',
        category: 'ovos',
        attributes: ['promocao']
    },
    {
        id: 'prod002',
        name: 'Frango Caipira Inteiro (aprox. 2kg)',
        description: 'Frango de corte criado em sistema caipira, com carne firme e suculenta. Ideal para assados e ensopados.',
        advantages: ['Carne saborosa', 'Criação natural', 'Sem hormônios'],
        price: 45.00,
        oldPrice: null,
        image: 'static/static/graphics/whole-chicken.jpg',
        category: 'carnes',
        attributes: ['novo']
    },
    {
        id: 'prod003',
        name: 'Filé de Peito de Frango (500g)',
        description: 'Cortes nobres de peito de frango, sem osso e sem pele. Prático e saudável para o dia a dia.',
        advantages: ['Versátil', 'Magro e saudável', 'Fácil preparo'],
        price: 18.90,
        oldPrice: null,
        image: 'static/static/graphics/chicken-breast.jpg',
        category: 'carnes',
        attributes: []
    },
    {
        id: 'prod004',
        name: 'Coxa e Sobrecoxa (1kg)',
        description: 'Suculentas coxas e sobrecoxas de frango caipira, com pele. Ideal para grelhados e ensopados.',
        advantages: ['Maciez garantida', 'Sabor intenso', 'Para receitas especiais'],
        price: 28.00,
        oldPrice: null,
        image: 'static/static/graphics/chicken-thigh.jpeg',
        category: 'carnes',
        attributes: []
    },
    {
        id: 'prod005',
        name: 'Ovos de Codorna (Bandeja com 30)',
        description: 'Pequenos e delicados ovos de codorna, perfeitos para petiscos e saladas. Frescor garantido.',
        advantages: ['Rico em vitaminas', 'Ideal para aperitivos', 'Produto diferenciado'],
        price: 15.00,
        oldPrice: null,
        image: 'static/static/graphics/quail-eggs.jpg',
        category: 'ovos',
        attributes: []
    },
    {
        id: 'prod006',
        name: 'Coração de Frango (500g)',
        description: 'Corações de frango frescos, ideais para churrascos e petiscos. Sabor marcante.',
        advantages: ['Excelente para churrasco', 'Fonte de proteína', 'Sabor único'],
        price: 12.50,
        oldPrice: null,
        image: 'static/static/graphics/chicken-heart.jpg',
        category: 'carnes',
        attributes: []
    },
    {
        id: 'prod007',
        name: 'Kit Churrasco da Fazenda (2kg)',
        description: 'Seleção especial de cortes para o seu churrasco: coxa, sobrecoxa e coração. Tudo fresco e pronto para o fogo.',
        advantages: ['Praticidade', 'Variedade de cortes', 'Sabor garantido'],
        price: 65.00,
        oldPrice: 70.00,
        image: 'static/static/graphics/bbq-chicken-kit.webp',
        category: 'kits',
        attributes: ['promocao']
    },
    {
        id: 'prod008',
        name: 'Cesta de Produtos Essenciais (P)',
        description: 'Uma cesta com 6 ovos caipiras, 500g de filé de peito e 500g de coxa/sobrecoxa. Perfeita para começar.',
        advantages: ['Ideal para pequenos lares', 'Variedade', 'Economia'],
        price: 55.00,
        oldPrice: null,
        image: 'static/static/graphics/farm-basket.jpg',
        category: 'kits',
        attributes: []
    },
    {
        id: 'prod009',
        name: 'Frango Desossado e Recheado (1.5kg)',
        description: 'Frango caipira desossado e pronto para rechear. Uma opção prática e deliciosa para refeições especiais.',
        advantages: ['Pronto para rechear', 'Sem ossos', 'Perfeito para eventos'],
        price: 58.00,
        oldPrice: null,
        image: 'static/static/graphics/boneless-chicken.jpg',
        category: 'carnes',
        attributes: ['novo']
    }
];

// --- Cart Management ---
const CART_STORAGE_KEY = 'granja_frangos_cart_' + Math.random().toString(36).substring(2, 15); // Unique random key

const saveCart = () => {
    localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cartItems));
};

const loadCart = () => {
    const storedCart = localStorage.getItem(CART_STORAGE_KEY);
    if (storedCart) {
        cartItems = JSON.parse(storedCart);
    } else {
        cartItems = [];
    }
    updateCartCount();
};

const updateCartCount = () => {
    const cartCountElement = document.getElementById('cart-count');
    if (cartCountElement) {
        const totalItems = cartItems.reduce((sum, item) => sum + item.quantity, 0);
        cartCountElement.textContent = totalItems;
    }
};

const renderCart = () => {
    const cartItemsContainer = document.getElementById('cart-items-container');
    const cartTotalElement = document.getElementById('cart-total');
    const checkoutBtn = document.getElementById('checkout-btn');
    const cartEmptyMessage = document.getElementById('cart-empty-message');
    const checkoutFormContainer = document.getElementById('checkout-form-container');
    if (!cartItemsContainer || !cartTotalElement || !checkoutBtn || !cartEmptyMessage) {
        console.error('One or more cart elements are missing in the DOM.');
        return;
    }

    cartItemsContainer.innerHTML = '';
    let total = 0;

    if (cartItems.length === 0) {
        cartEmptyMessage.style.display = 'block'; // Виправлено: використовуємо display: 'block'
        checkoutBtn.disabled = true;
        checkoutFormContainer.style.display = 'none';
        checkoutBtn.style.display = 'block';
        
    } else {
        cartEmptyMessage.style.display = 'none'; // Виправлено: використовуємо display: 'none'
        checkoutBtn.disabled = false;


        cartItems.forEach(item => {
            const product = products.find(p => p.id === item.productId);
            if (!product) return;

            const itemTotal = item.quantity * product.price;
            total += itemTotal;

            const cartItemDiv = document.createElement('div');
            cartItemDiv.classList.add('cart-item');
            cartItemDiv.innerHTML = `
                <img src="${product.image}" alt="${product.name}" class="cart-item-img">
                <div class="cart-item-details">
                    <h6 class="cart-item-name mb-1">${product.name}</h6>
                    <p class="cart-item-price mb-0">R$ ${product.price.toFixed(2)}</p>
                </div>
                <span class="cart-item-subtotal">R$ ${itemTotal.toFixed(2)}</span>
                <button class="btn btn-sm btn-danger ms-3 remove-from-cart" data-id="${item.productId}"><i class="bi bi-trash"  data-id="${item.productId}"></i></button>
            `;
            cartItemsContainer.appendChild(cartItemDiv);
        });
    }
    
    cartTotalElement.textContent = `R$ ${total.toFixed(2)}`;
    saveCart();
    updateCartCount();
};

const addToCart = (productId, quantity = 1) => {
    const existingItem = cartItems.find(item => item.productId === productId);
    if (existingItem) {
        existingItem.quantity += quantity;
    } else {
        cartItems.push({ productId, quantity });
    }
    renderCart();
};

const removeFromCart = (productId) => {
    cartItems = cartItems.filter(item => item.productId !== productId);
  
    renderCart();
};

const updateQuantity = (productId, newQuantity) => {

    const item = cartItems.find(item => item.productId === productId);
    if (item) {
        item.quantity = parseInt(newQuantity);
        if (item.quantity <= 0) {
            removeFromCart(productId);
        } else {
            renderCart();
        }
    }
};

// --- Product List Rendering & Filtering ---
const renderProducts = (filteredProducts) => {
    const productListContainer = document.getElementById('product-list');
    if (!productListContainer) return;

    productListContainer.innerHTML = '';

    filteredProducts.forEach(product => {
        const productCard = document.createElement('div');
        productCard.classList.add('col');
        productCard.innerHTML = `
            <div class="card h-100 shadow-sm border-0">
                <img src="${product.image}" class="card-img-top" alt="${product.name}">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-green">${product.name}</h5>
                    <p class="card-text small text-muted">${product.description}</p>
                    <ul class="list-unstyled small mb-3 text-dark-gray">
                        ${product.advantages.map(adv => `<li><i class="bi bi-check-circle-fill text-success me-2"></i>${adv}</li>`).join('')}
                    </ul>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <div>
                            ${product.oldPrice ? `<p class="product-old-price mb-0">R$ ${product.oldPrice.toFixed(2)}</p>` : ''}
                            <p class="product-price mb-0">R$ ${product.price.toFixed(2)}</p>
                        </div>
                        <button class="btn btn-success add-to-cart-btn" data-id="${product.id}">Adicionar ao Carrinho <i class="bi bi-cart-plus"></i></button>
                    </div>
                </div>
            </div>
        `;
        productListContainer.appendChild(productCard);
    });

    // Attach event listeners to new 'Add to Cart' buttons
    document.querySelectorAll('.add-to-cart-btn').forEach(button => {
        button.addEventListener('click', (event) => {
            const productId = event.currentTarget.dataset.id;
            addToCart(productId);
            const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
            cartModal.show();
        });
    });
};

const applyFiltersAndSort = () => {
    let currentProducts = [...products];

    // Category Filter
    const selectedCategories = Array.from(document.querySelectorAll('.filter-category:checked'))
                                .map(cb => cb.value)
                                .filter(val => val !== 'all');

    if (selectedCategories.length > 0) {
        currentProducts = currentProducts.filter(product => selectedCategories.includes(product.category));
    }

    // Attribute Filter (e.g., promoção, novo)
    const selectedAttributes = Array.from(document.querySelectorAll('.filter-attribute:checked'))
                                .map(cb => cb.value);

    if (selectedAttributes.length > 0) {
        currentProducts = currentProducts.filter(product => 
            selectedAttributes.every(attr => product.attributes.includes(attr))
        );
    }

    // Sorting
    const sortValue = document.getElementById('sort-products')?.value || 'default';
    switch (sortValue) {
        case 'price-asc':
            currentProducts.sort((a, b) => a.price - b.price);
            break;
        case 'price-desc':
            currentProducts.sort((a, b) => b.price - a.price);
            break;
        case 'name-asc':
            currentProducts.sort((a, b) => a.name.localeCompare(b.name));
            break;
        case 'name-desc':
            currentProducts.sort((a, b) => b.name.localeCompare(a.name));
            break;
        default:
            // No specific sort, keep original order or default order
            break;
    }

    renderProducts(currentProducts);
};

// --- Event Listeners ---
document.addEventListener('DOMContentLoaded', () => {
    loadCart(); // Load cart on page load
    renderProducts(products); // Initial render of all products

    // Event listener for opening cart modal
    const openCartBtn = document.getElementById('open-cart-btn');
    const cartModalElement = document.getElementById('cartModal');
    if (openCartBtn && cartModalElement) {
        const cartModal = new bootstrap.Modal(cartModalElement);
        openCartBtn.addEventListener('click', () => {
            renderCart(); // Re-render cart content every time it's opened
            cartModal.show();
        });
    }

    // Event listeners for cart item quantity change and remove
    const cartItemsContainer = document.getElementById('cart-items-container');
    if (cartItemsContainer) {
        cartItemsContainer.addEventListener('click', (event) => {
            const target = event.target;
            if (
                target.classList.contains('remove-from-cart') || 
                target.classList.contains('bi-trash') 
            ) {
                const productId = target.dataset.id;
                removeFromCart(productId);
            } else if (target.classList.contains('increase-quantity')) {
                const productId = target.dataset.id;
                const input = target.previousElementSibling;
                if (input) {
                    updateQuantity(productId, parseInt(input.value) + 1);
                }
            } else if (target.classList.contains('decrease-quantity')) {
                const productId = target.dataset.id;
                const input = target.nextElementSibling;
                if (input) {
                    updateQuantity(productId, parseInt(input.value) - 1);
                }
            }
        });

        cartItemsContainer.addEventListener('change', (event) => {
            const target = event.target;
            if (target.tagName === 'INPUT' && target.type === 'number') {
                const productId = target.dataset.id;
                updateQuantity(productId, target.value);
            }
        });
    }

    // Event listeners for product filters and sort
    document.getElementById('sort-products')?.addEventListener('change', applyFiltersAndSort);
    document.querySelectorAll('.filter-category, .filter-attribute').forEach(checkbox => {
        checkbox.addEventListener('change', (event) => {
            if (event.target.id === 'category-all') {
                // If 'Todas as Categorias' is checked, uncheck others and vice-versa
                document.querySelectorAll('.filter-category').forEach(cb => {
                    if (cb.id !== 'category-all') {
                        cb.checked = false;
                    }
                });
            } else {
                document.getElementById('category-all').checked = false;
            }
            applyFiltersAndSort();
        });
    });

    // --- Checkout Form Logic ---
    const checkoutBtn = document.getElementById('checkout-btn');
    const formcheckoutBtn = document.getElementById('form-submit-btn');
    const checkoutFormContainer = document.getElementById('checkout-form-container');
    const checkoutForm = document.getElementById('checkout-form');
    const orderConfirmationModalElement = document.getElementById('orderConfirmationModal');
    const orderIdSpan = document.getElementById('order-id');
    const selectedDeliveryServiceInput = document.getElementById('selected-delivery-service');

    if (checkoutBtn && checkoutFormContainer) {
        checkoutBtn.addEventListener('click', () => {
            if (cartItems.length > 0) {
                checkoutFormContainer.style.display = 'block';
                checkoutBtn.style.display = 'none'; 
                checkoutFormContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                alert('Seu carrinho está vazio. Adicione produtos antes de finalizar o pedido.');
            }
        });
    }

    if (checkoutForm && orderConfirmationModalElement && orderIdSpan && selectedDeliveryServiceInput) {
        const orderConfirmationModal = new bootstrap.Modal(orderConfirmationModalElement);
        checkoutForm.addEventListener('submit', (event) => {
            event.preventDefault(); // Prevent default form submission
            event.stopPropagation();

            let formIsValid = true;
            const formInputs = checkoutForm.querySelectorAll('input, select, textarea');

            formInputs.forEach(input => {
                if (input.hasAttribute('required') && !input.value.trim()) {
                    input.classList.add('is-invalid');
                    formIsValid = false;
                } else if (input.hasAttribute('pattern') && input.value.trim() && !new RegExp(input.pattern).test(input.value.trim())) {
                    input.classList.add('is-invalid');
                    formIsValid = false;
                } else if (input.type === 'email' && input.value.trim() && !/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(input.value.trim())) {
                    input.classList.add('is-invalid');
                    formIsValid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            if (formIsValid) {
                // Populate hidden input for delivery service
                const deliveryServiceSelect = document.getElementById('delivery-service');
                if (deliveryServiceSelect) {
                    selectedDeliveryServiceInput.value = deliveryServiceSelect.options[deliveryServiceSelect.selectedIndex].text;
                }

                // Simulate order processing
                const orderId = 'ORD-' + Math.random().toString(36).substring(2, 11).toUpperCase();
                orderIdSpan.textContent = orderId;

                // Clear cart and close cart modal
                cartItems = [];
                saveCart();
                renderCart();
                const cartModal = bootstrap.Modal.getInstance(document.getElementById('cartModal'));
                if (cartModal) cartModal.hide();

                // Show confirmation modal
                orderConfirmationModal.show();

                // Reset form
                checkoutForm.reset();
                checkoutFormContainer.style.display = 'none';
                checkoutBtn.style.display = 'block'; // Show checkout button again
            } else {
                // If validation fails, scroll to the first invalid field
                const firstInvalid = checkoutForm.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });

        // Real-time validation feedback for input fields
        checkoutForm.querySelectorAll('input, select, textarea').forEach(input => {
            input.addEventListener('input', () => {
                if (input.hasAttribute('required') && !input.value.trim()) {
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                } else if (input.hasAttribute('pattern') && input.value.trim() && !new RegExp(input.pattern).test(input.value.trim())) {
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                } else if (input.type === 'email' && input.value.trim() && !/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(input.value.trim())) {
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                }
            });
        });
    }

    // Initialize Bootstrap Tooltips
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl, { animation: false }));
});
