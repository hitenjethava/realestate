/* ===================================
   LUXE ESTATES â€” Main JavaScript
=================================== */

// === PROPERTY DATA ===
const PROPERTIES = Array.isArray(window.PROPERTIES) ? window.PROPERTIES : [];
const AUTH_STATE = window.APP_AUTH || {
  isAuthenticated: false,
  favorites: [],
  loginUrl: '/login',
  csrfToken: '',
};

// ==========================================
// NAVBAR: Scroll Effect + Hamburger + Active
// ==========================================
function initNavbar() {
  const navbar = document.querySelector('.navbar');
  const hamburger = document.querySelector('.hamburger');
  const mobileMenu = document.querySelector('.mobile-menu');

  if (!navbar) return;

  // Scroll effect
  function handleScroll() {
    if (window.scrollY > 60) {
      navbar.classList.remove('transparent');
      navbar.classList.add('solid');
    } else {
      navbar.classList.remove('solid');
      navbar.classList.add('transparent');
    }
  }
  window.addEventListener('scroll', handleScroll);
  handleScroll();

  // Hamburger toggle
  if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', () => {
      hamburger.classList.toggle('open');
      mobileMenu.classList.toggle('open');
      document.body.style.overflow = mobileMenu.classList.contains('open') ? 'hidden' : '';
    });
    mobileMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        hamburger.classList.remove('open');
        mobileMenu.classList.remove('open');
        document.body.style.overflow = '';
      });
    });
  }

  // Active link
  const currentPage = window.location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.navbar-nav a, .mobile-menu a').forEach(a => {
    if (a.getAttribute('href') === currentPage || (currentPage === '' && a.getAttribute('href') === 'index.html')) {
      a.classList.add('active');
    }
  });
}

// ==========================================
// DARK MODE TOGGLE
// ==========================================
// Dark mode removed: theme toggle UI and script eliminated.

// ==========================================
// SCROLL ANIMATIONS
// ==========================================
function initScrollAnimations() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

  document.querySelectorAll('.fade-in, .fade-in-left, .fade-in-right').forEach(el => {
    observer.observe(el);
  });
}

// ==========================================
// PROPERTY CARD RENDERER
// ==========================================
function renderPropertyCard(property, options = {}) {
  const favs = getFavorites();
  const isFav = favs.includes(property.id);
  const priceNote = property.priceNote || '';
  return `
    <div class="property-card fade-in" data-id="${property.id}" onclick="viewProperty(${property.id})">
      <div class="card-image">
        <img src="${property.images[0]}" alt="${property.title}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=600&q=60'">
        <div class="card-badges">
          <span class="badge badge-accent">${property.status}</span>
          <span class="badge badge-dark">${property.type}</span>
        </div>
        <button class="card-fav ${isFav ? 'active' : ''}" onclick="toggleFavorite(event, ${property.id})" title="Save property">
          ${isFav ? '❤️' : '🤍'}
        </button>
      </div>
      <div class="card-body">
        <div class="card-price">${property.priceDisplay}<span>${priceNote}</span></div>
        <h3 class="card-title">${property.title}</h3>
        <p class="card-location">&#128205; ${property.location}</p>
        <div class="card-meta">
          ${property.beds > 0 ? `<div class="meta-item"><i>&#128719;</i> ${property.beds} Beds</div>` : ''}
          <div class="meta-item"><i>&#128703;</i> ${property.baths} Baths</div>
          <div class="meta-item"><i>&#128208;</i> ${property.area.toLocaleString()} ft&sup2;</div>
        </div>
      </div>
    </div>
  `;
}

// Navigate to property details
function viewProperty(id) {
  addRecentlyViewed(id);
  const property = PROPERTIES.find(item => item.id === id);
  window.location.href = property?.url || `/details?id=${id}`;
}

// ==========================================
// FAVORITES (localStorage)
// ==========================================
function getFavorites() {
  if (AUTH_STATE.isAuthenticated) {
    return Array.isArray(AUTH_STATE.favorites) ? AUTH_STATE.favorites : [];
  }

  return JSON.parse(localStorage.getItem('luxe_favorites') || '[]');
}

function isFavorite(id) {
  return getFavorites().includes(id);
}

function setFavorites(nextFavorites) {
  if (AUTH_STATE.isAuthenticated) {
    AUTH_STATE.favorites = nextFavorites;
    return;
  }

  localStorage.setItem('luxe_favorites', JSON.stringify(nextFavorites));
}

async function persistFavorite(id, shouldAdd) {
  const response = await fetch(`/favorites/${id}`, {
    method: shouldAdd ? 'POST' : 'DELETE',
    headers: {
      'X-CSRF-TOKEN': AUTH_STATE.csrfToken,
      'X-Requested-With': 'XMLHttpRequest',
      Accept: 'application/json',
    },
  });

  if (!response.ok) {
    throw new Error('Unable to update favorites.');
  }

  return response.json();
}

async function toggleFavorite(event, id) {
  event.stopPropagation();
  const btn = event.currentTarget || event.target?.closest('.card-fav');

  if (AUTH_STATE.isAuthenticated) {
    const currentFavorites = getFavorites();
    const shouldAdd = !currentFavorites.includes(id);

    try {
      const result = await persistFavorite(id, shouldAdd);
      setFavorites(result.favorites || []);
      if (btn) {
        btn.classList.toggle('active', shouldAdd);
        btn.innerHTML = shouldAdd ? '❤️' : '🤍';
      }
      showToast(shouldAdd ? '❤️ Added to favorites' : 'Removed from favorites', shouldAdd ? 'success' : 'info');
    } catch (error) {
      console.log(error);
      showToast('Please try again in a moment.', 'error');
    }

    return;
  }

  const favs = getFavorites();
  const idx = favs.indexOf(id);
  let added;
  if (idx > -1) {
    favs.splice(idx, 1);
    added = false;
  } else {
    favs.push(id);
    added = true;
  }
  setFavorites(favs);
  // Update button
  if (btn) {
    btn.classList.toggle('active', added);
    btn.innerHTML = added ? '❤️' : '🤍';
  }
  showToast(added ? '❤️ Added to favorites' : 'Removed from favorites', added ? 'success' : 'info');
}

// ==========================================
// RECENTLY VIEWED (localStorage)
// ==========================================
function addRecentlyViewed(id) {
  let recent = JSON.parse(localStorage.getItem('luxe_recent') || '[]');
  recent = [id, ...recent.filter(r => r !== id)].slice(0, 5);
  localStorage.setItem('luxe_recent', JSON.stringify(recent));
}

// ==========================================
// TOAST NOTIFICATION
// ==========================================
function showToast(message, type = 'info') {
  const container = document.querySelector('.toast-container') || (() => {
    const c = document.createElement('div');
    c.className = 'toast-container';
    document.body.appendChild(c);
    return c;
  })();

  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  const icons = { success: '✅', error: '❌', info: 'ℹ️', warning: '⚠️' };
  toast.innerHTML = `<i>${icons[type] || 'ℹ️'}</i> ${message}`;
  container.appendChild(toast);

  setTimeout(() => toast.classList.add('show'), 10);
  setTimeout(() => {
    toast.classList.remove('show');
    setTimeout(() => toast.remove(), 400);
  }, 6000);
}

// ==========================================
// MODAL SYSTEM
// ==========================================
function openModal(id) {
  const overlay = document.getElementById(id);
  if (overlay) {
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
}

function closeModal(id) {
  const overlay = document.getElementById(id);
  if (overlay) {
    overlay.classList.remove('open');
    document.body.style.overflow = '';
  }
}

// Close modal on overlay click
document.addEventListener('click', e => {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.classList.remove('open');
    document.body.style.overflow = '';
  }
});

// ==========================================
// HERO SEARCH
// ==========================================
function initHeroSearch() {
  const tabs = document.querySelectorAll('.search-tab');
  const form = document.querySelector('.hero-search form');
  const statusInput = form?.querySelector('[name="status"]');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      if (statusInput) {
        statusInput.value = tab.dataset.status || 'For Sale';
      }
    });
  });

  const activeTab = document.querySelector('.search-tab.active');
  if (statusInput && activeTab) {
    statusInput.value = activeTab.dataset.status || 'For Sale';
  }

  if (form) {
    form.addEventListener('submit', e => {
      e.preventDefault();
      const location = form.querySelector('[name="location"]')?.value || '';
      const type = form.querySelector('[name="type"]')?.value || '';
      const price = form.querySelector('[name="price"]')?.value || '';
      const status = form.querySelector('[name="status"]')?.value || 'For Sale';
      window.location.href = `/listing?location=${encodeURIComponent(location)}&type=${encodeURIComponent(type)}&price=${encodeURIComponent(price)}&status=${encodeURIComponent(status)}`;
    });
  }

  // Hero bg parallax on load
  const heroBg = document.querySelector('.hero-bg');
  if (heroBg) setTimeout(() => heroBg.classList.add('loaded'), 100);
}

// ==========================================
// TESTIMONIALS CAROUSEL
// ==========================================
function initTestimonials() {
  const track = document.querySelector('.testimonials-track');
  if (!track) return;

  const cards = track.querySelectorAll('.testimonial-card');
  if (!cards.length) return;

  const dotsContainer = document.querySelector('.t-dots');
  const prevBtn = document.querySelector('.t-nav-btn.prev');
  const nextBtn = document.querySelector('.t-nav-btn.next');
  let current = 0;
  const pageSize = 3;
  const pageCount = Math.max(1, Math.ceil(cards.length / pageSize));
  const max = pageCount - 1;

  if (dotsContainer) {
    dotsContainer.innerHTML = Array.from({ length: pageCount }, (_, index) => {
      return `<div class="t-dot ${index === 0 ? 'active' : ''}"></div>`;
    }).join('');
  }

  const dots = document.querySelectorAll('.t-dot');

  if (pageCount <= 1) {
    prevBtn?.setAttribute('hidden', 'hidden');
    nextBtn?.setAttribute('hidden', 'hidden');
    dotsContainer?.setAttribute('hidden', 'hidden');
    return;
  }

  function goTo(idx) {
    current = Math.max(0, Math.min(idx, max));
    const cardWidth = cards[0].offsetWidth + 24;
    track.style.transform = `translateX(-${current * cardWidth * pageSize}px)`;
    dots.forEach((d, i) => d.classList.toggle('active', i === current));
  }

  prevBtn?.addEventListener('click', () => goTo(current - 1));
  nextBtn?.addEventListener('click', () => goTo(current + 1));
  dots.forEach((d, i) => d.addEventListener('click', () => goTo(i)));

  // Auto-advance
  setInterval(() => goTo(current < max ? current + 1 : 0), 5000);
}

// ==========================================
// FEATURED PROPERTIES (Home Page)
// ==========================================
function renderFeatured() {
  const grid = document.getElementById('featured-grid');
  if (!grid) return;

  const featured = PROPERTIES.filter(p => p.featured).slice(0, 3);
  grid.innerHTML = featured.map((p, i) => {
    const card = renderPropertyCard(p);
    // Add delay class
    return card.replace('property-card fade-in', `property-card fade-in delay-${i + 1}`);
  }).join('');

  // Re-init scroll animations for new elements
  initScrollAnimations();
}

// ==========================================
// INIT ON DOM READY
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initScrollAnimations();
  initHeroSearch();
  renderFeatured();
  initTestimonials();
});

// Expose for other scripts
window.PROPERTIES = PROPERTIES;
window.renderPropertyCard = renderPropertyCard;
window.toggleFavorite = toggleFavorite;
window.isFavorite = isFavorite;
window.viewProperty = viewProperty;
window.getFavorites = getFavorites;
window.showToast = showToast;
window.openModal = openModal;
window.closeModal = closeModal;
