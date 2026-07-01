// Logique interactive du site : chargement du menu, panier, formulaires et animations.
const menuGrid = document.getElementById('menuGrid');
const cartCount = document.getElementById('cartCount');
const cartDrawer = document.getElementById('cartDrawer');
const cartBackdrop = document.getElementById('cartBackdrop');
const cartDrawerBody = document.getElementById('cartDrawerBody');
const drawerTotal = document.getElementById('drawerTotal');
const panierListe = document.getElementById('panierListe');
const panierTotal = document.getElementById('panierTotal');
const reservationForm = document.getElementById('reservationForm');
const orderForm = document.getElementById('orderForm');
const burgerBtn = document.getElementById('burgerBtn');
const navLinks = document.getElementById('navLinks');
const toast = document.getElementById('toast');

let cart = [];
let menuItems = [];

function formatPrice(value) {
  return `${Number(value).toFixed(2)} €`;
}

function showToast(message) {
  toast.textContent = message;
  toast.classList.add('show');
  clearTimeout(showToast.timeout);
  showToast.timeout = setTimeout(() => toast.classList.remove('show'), 2200);
}

function renderMenu(items = menuItems) {
  if (!menuGrid) return;
  if (!items.length) {
    menuGrid.innerHTML = '<div class="menu-loading">Aucun plat disponible pour cette catégorie.</div>';
    return;
  }

  menuGrid.innerHTML = items.map(item => `
    <article class="plat-card" data-animate="fade-up">
      <div class="plat-image">
        <img src="${item.image_url || 'images/default.svg'}" alt="${item.name}" />
        <span class="plat-badge">${item.category}</span>
      </div>
      <div class="plat-body">
        <div class="plat-top">
          <h3 class="plat-nom">${item.name}</h3>
          <span class="plat-prix">${formatPrice(item.price)}</span>
        </div>
        <p class="plat-desc">${item.description}</p>
        <button class="btn-ajouter" data-id="${item.id}" type="button">
          <i class="fa-solid fa-plus"></i> Ajouter au panier
        </button>
      </div>
    </article>
  `).join('');

  document.querySelectorAll('.btn-ajouter').forEach(button => {
    button.addEventListener('click', () => addToCart(Number(button.dataset.id)));
  });
}

async function loadMenu() {
  try {
    const response = await fetch('backend/get_menu.php');
    const data = await response.json();
    menuItems = data.items || [];
    renderMenu();
  } catch (error) {
    console.error(error);
    menuGrid.innerHTML = '<div class="menu-loading">Impossible de charger le menu pour le moment.</div>';
  }
}

function addToCart(id) {
  const item = menuItems.find(entry => entry.id === id);
  if (!item) return;

  const existing = cart.find(entry => entry.id === id);
  if (existing) {
    existing.quantity += 1;
  } else {
    cart.push({ ...item, quantity: 1 });
  }

  renderCart();
  showToast(`${item.name} ajouté au panier`);
}

function updateQuantity(id, amount) {
  cart = cart.map(entry => entry.id === id ? { ...entry, quantity: Math.max(1, entry.quantity + amount) } : entry).filter(entry => entry.quantity > 0);
  renderCart();
}

function removeFromCart(id) {
  cart = cart.filter(entry => entry.id !== id);
  renderCart();
}

function renderCart() {
  const total = cart.reduce((sum, entry) => sum + entry.price * entry.quantity, 0);
  cartCount.textContent = cart.reduce((sum, entry) => sum + entry.quantity, 0);
  drawerTotal.textContent = formatPrice(total);
  panierTotal.textContent = formatPrice(total);

  if (!cart.length) {
    panierListe.innerHTML = `
      <div class="panier-vide">
        <i class="fa-solid fa-bag-shopping"></i>
        <p>Votre panier est vide.</p>
        <p>Ajoutez un plat pour commencer.</p>
      </div>
    `;
    cartDrawerBody.innerHTML = '<div class="panier-vide-mini">Votre panier est vide.</div>';
    return;
  }

  panierListe.innerHTML = cart.map(item => `
    <div class="panier-item">
      <div class="panier-item-info">
        <span class="panier-item-nom">${item.name}</span>
        <span class="panier-item-prix">${formatPrice(item.price)} x ${item.quantity}</span>
      </div>
      <div class="qte-control">
        <button type="button" data-action="decrease" data-id="${item.id}">−</button>
        <span>${item.quantity}</span>
        <button type="button" data-action="increase" data-id="${item.id}">+</button>
        <button type="button" class="retirer-item" data-action="remove" data-id="${item.id}">Retirer</button>
      </div>
    </div>
  `).join('');

  cartDrawerBody.innerHTML = cart.map(item => `
    <div class="panier-item">
      <div class="panier-item-info">
        <span class="panier-item-nom">${item.name}</span>
        <span class="panier-item-prix">${formatPrice(item.price)} x ${item.quantity}</span>
      </div>
      <div class="qte-control">
        <button type="button" data-action="decrease" data-id="${item.id}">−</button>
        <span>${item.quantity}</span>
        <button type="button" data-action="increase" data-id="${item.id}">+</button>
      </div>
    </div>
  `).join('');

  document.querySelectorAll('[data-action="increase"]').forEach(button => {
    button.addEventListener('click', () => updateQuantity(Number(button.dataset.id), 1));
  });
  document.querySelectorAll('[data-action="decrease"]').forEach(button => {
    button.addEventListener('click', () => updateQuantity(Number(button.dataset.id), -1));
  });
  document.querySelectorAll('[data-action="remove"]').forEach(button => {
    button.addEventListener('click', () => removeFromCart(Number(button.dataset.id)));
  });
}

function openCart() {
  cartDrawer.classList.add('open');
  cartBackdrop.classList.add('visible');
}

function closeCart() {
  cartDrawer.classList.remove('open');
  cartBackdrop.classList.remove('visible');
}

function validateField(input) {
  const errorBox = document.querySelector(`[data-error-for="${input.name}"]`);
  let valid = true;
  let message = '';

  if (!input.value.trim()) {
    valid = false;
    message = 'Ce champ est obligatoire.';
  } else if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value)) {
    valid = false;
    message = 'Veuillez saisir un email valide.';
  } else if (input.name === 'phone' && !/^\+?[0-9\s-]{7,15}$/.test(input.value)) {
    valid = false;
    message = 'Veuillez saisir un numéro valide.';
  } else if (input.name === 'guests' && Number(input.value) < 1) {
    valid = false;
    message = 'Le nombre de personnes doit être supérieur à 0.';
  }

  input.classList.toggle('invalide', !valid);
  if (errorBox) errorBox.textContent = message;
  return valid;
}

function validateForm(form) {
  let valid = true;
  const fields = form.querySelectorAll('input[required]');
  fields.forEach(field => {
    if (!validateField(field)) valid = false;
  });
  return valid;
}

async function submitReservation(event) {
  event.preventDefault();
  const feedback = document.getElementById('reservationFeedback');
  if (!validateForm(reservationForm)) {
    feedback.textContent = 'Veuillez corriger les erreurs du formulaire.';
    feedback.className = 'form-feedback erreur';
    return;
  }

  const formData = new FormData(reservationForm);
  try {
    const response = await fetch('backend/submit_reservation.php', {
      method: 'POST',
      body: formData
    });
    const result = await response.json();
    feedback.textContent = result.message;
    feedback.className = `form-feedback ${result.success ? 'succes' : 'erreur'}`;
    if (result.success) reservationForm.reset();
  } catch (error) {
    feedback.textContent = 'Une erreur est survenue.';
    feedback.className = 'form-feedback erreur';
  }
}

async function submitOrder(event) {
  event.preventDefault();
  const feedback = document.getElementById('orderFeedback');
  if (!cart.length) {
    feedback.textContent = 'Votre panier est vide.';
    feedback.className = 'form-feedback erreur';
    return;
  }
  if (!validateForm(orderForm)) {
    feedback.textContent = 'Veuillez corriger les erreurs du formulaire.';
    feedback.className = 'form-feedback erreur';
    return;
  }

  const formData = new FormData(orderForm);
  formData.append('cart', JSON.stringify(cart));
  try {
    const response = await fetch('backend/submit_order.php', {
      method: 'POST',
      body: formData
    });
    const result = await response.json();
    feedback.textContent = result.message;
    feedback.className = `form-feedback ${result.success ? 'succes' : 'erreur'}`;
    if (result.success) {
      cart = [];
      renderCart();
      orderForm.reset();
    }
  } catch (error) {
    feedback.textContent = 'Une erreur est survenue.';
    feedback.className = 'form-feedback erreur';
  }
}

function initAnimations() {
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('in-view');
    });
  }, { threshold: 0.15 });

  document.querySelectorAll('[data-animate]').forEach(element => observer.observe(element));
}

function initTabs() {
  document.querySelectorAll('.tab-btn').forEach(button => {
    button.addEventListener('click', () => {
      document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
      button.classList.add('active');
      const category = button.dataset.category;
      const filtered = category === 'Tous' ? menuItems : menuItems.filter(item => item.category === category);
      renderMenu(filtered);
    });
  });
}

function initNavigation() {
  const handleScroll = () => {
    const header = document.querySelector('.nav-header');
    header.classList.toggle('scrolled', window.scrollY > 20);
  };
  window.addEventListener('scroll', handleScroll);
  handleScroll();

  burgerBtn.addEventListener('click', () => {
    navLinks.classList.toggle('open');
    burgerBtn.setAttribute('aria-expanded', navLinks.classList.contains('open'));
  });

  document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => navLinks.classList.remove('open'));
  });
}

function initCartUI() {
  document.getElementById('cartToggle').addEventListener('click', openCart);
  document.getElementById('closeCartBtn').addEventListener('click', closeCart);
  cartBackdrop.addEventListener('click', closeCart);
  document.getElementById('goToCheckout').addEventListener('click', closeCart);
}

function initForms() {
  reservationForm.addEventListener('submit', submitReservation);
  orderForm.addEventListener('submit', submitOrder);
  reservationForm.querySelectorAll('input').forEach(input => input.addEventListener('blur', () => validateField(input)));
  orderForm.querySelectorAll('input').forEach(input => input.addEventListener('blur', () => validateField(input)));
}

window.addEventListener('DOMContentLoaded', () => {
  initAnimations();
  initTabs();
  initNavigation();
  initCartUI();
  initForms();
  renderCart();
  loadMenu();
});
