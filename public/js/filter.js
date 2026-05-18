/* ===================================
   LUXE ESTATES - Filter & Listing JS
=================================== */

let listingProperties = [...PROPERTIES];
let filteredProperties = [...PROPERTIES];
let currentPage = 1;
const PAGE_SIZE = 6;

// ==========================================
// LISTING PAGE INIT
// ==========================================
function initListing() {
  if (!document.getElementById('listing-grid')) return;

  filteredProperties = [...listingProperties];
  updatePriceDisplay(parseInt(document.getElementById('price-range')?.value || '5000000', 10));
  applyCurrentSort();
  renderListing();
  initFilterEvents();
  initSortingEvents();
  initViewToggle();
}

// ==========================================
// SERVER FILTER SUBMIT
// ==========================================
async function applyFilters() {
  const params = new URLSearchParams();
  const locationVal = document.getElementById('filter-location')?.value?.trim() || '';
  const priceMax = document.getElementById('price-range')?.value || '';
  const checkedTypes = [...document.querySelectorAll('.type-check:checked')].map((cb) => cb.value);
  const checkedStatus = [...document.querySelectorAll('.status-check:checked')].map((cb) => cb.value);
  const bedroomVal = document.querySelector('.bed-radio:checked')?.value || 'any';
  const applyButton = document.getElementById('apply-filters-btn');

  if (locationVal) {
    params.set('location', locationVal);
  }

  checkedTypes.forEach((type) => params.append('type', type));
  checkedStatus.forEach((status) => params.append('status', status));

  if (priceMax && priceMax !== '5000000') {
    params.set('price', priceMax);
  }

  if (bedroomVal !== 'any') {
    params.set('beds', bedroomVal);
  }

  if (applyButton) {
    applyButton.disabled = true;
    applyButton.textContent = 'Applying...';
  }

  try {
    const query = params.toString();
    const response = await fetch(query ? `/listing?${query}` : '/listing', {
      headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });

    if (!response.ok) {
      throw new Error('Unable to load filtered properties.');
    }

    const data = await response.json();
    listingProperties = Array.isArray(data.propertyData) ? data.propertyData : [];
    filteredProperties = [...listingProperties];
    currentPage = 1;
    applyCurrentSort();
    renderListing();
  } catch (error) {
    console.error(error);
    showToast('Unable to apply filters right now. Please try again.', 'error');
  } finally {
    if (applyButton) {
      applyButton.disabled = false;
      applyButton.textContent = 'Apply Filters';
    }
  }
}

// ==========================================
// RENDER LISTING PAGE
// ==========================================
function renderListing() {
  const grid = document.getElementById('listing-grid');
  const countEl = document.getElementById('listing-count');
  if (!grid) return;

  const totalResults = filteredProperties.length;
  const totalPages = Math.ceil(totalResults / PAGE_SIZE);
  const start = totalResults === 0 ? 0 : (currentPage - 1) * PAGE_SIZE;
  const end = start + PAGE_SIZE;
  const pageProps = filteredProperties.slice(start, end);

  if (countEl) {
    if (totalResults === 0) {
      countEl.innerHTML = 'Showing <strong>0</strong> properties';
    } else {
      countEl.innerHTML = `Showing <strong>${start + 1}&ndash;${Math.min(end, totalResults)}</strong> of <strong>${totalResults}</strong> properties`;
    }
  }

  if (pageProps.length === 0) {
    grid.innerHTML = `
      <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px; color: var(--text-muted);">
        <div style="font-size: 3rem; margin-bottom: 16px;">&#127962;</div>
        <h3 style="color: var(--text-primary); margin-bottom: 8px;">No properties found</h3>
        <p>Try adjusting your filters to find more results.</p>
        <button class="btn btn-outline" style="margin-top: 20px;" onclick="clearFilters()">Clear Filters</button>
      </div>
    `;
  } else {
    grid.innerHTML = pageProps.map((p, i) => {
      const card = renderPropertyCard(p);
      return card.replace('property-card fade-in', `property-card fade-in delay-${(i % 6) + 1}`);
    }).join('');
    initScrollAnimations();
  }

  renderPagination(totalPages);
}

// ==========================================
// PAGINATION
// ==========================================
function renderPagination(totalPages) {
  const container = document.getElementById('pagination');
  if (!container) return;

  if (totalPages <= 1) {
    container.innerHTML = '';
    return;
  }

  let html = `
    <button class="page-btn ${currentPage === 1 ? 'disabled' : ''}" onclick="changePage(${currentPage - 1})">&#9664;</button>
  `;
  for (let i = 1; i <= totalPages; i += 1) {
    if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
      html += `<button class="page-btn ${i === currentPage ? 'active' : ''}" onclick="changePage(${i})">${i}</button>`;
    } else if (i === currentPage - 2 || i === currentPage + 2) {
      html += `<span style="padding: 0 4px; color: var(--text-muted);">&hellip;</span>`;
    }
  }
  html += `<button class="page-btn ${currentPage === totalPages ? 'disabled' : ''}" onclick="changePage(${currentPage + 1})">&#9654</button>`;

  container.innerHTML = html;
}

function changePage(page) {
  const total = Math.ceil(filteredProperties.length / PAGE_SIZE);
  if (page < 1 || page > total) return;
  currentPage = page;
  renderListing();
  document.getElementById('listing-grid')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// ==========================================
// FILTER EVENTS
// ==========================================
function initFilterEvents() {
  const priceRange = document.getElementById('price-range');
  if (priceRange) {
    priceRange.addEventListener('input', () => {
      updatePriceDisplay(parseInt(priceRange.value, 10));
    });
  }
}

function initSortingEvents() {
  const sort = document.getElementById('sort-select');

  if (!sort) return;

  sort.addEventListener('change', () => {
    applyCurrentSort();
    currentPage = 1;
    renderListing();
  });
}

function initViewToggle() {
  const gridBtn = document.getElementById('view-grid');
  const listBtn = document.getElementById('view-list');
  const grid = document.getElementById('listing-grid');

  gridBtn?.addEventListener('click', () => {
    grid.className = 'properties-grid listing-grid-4';
    gridBtn.classList.add('active');
    listBtn.classList.remove('active');
  });

  listBtn?.addEventListener('click', () => {
    grid.className = 'properties-grid listing-grid-list';
    listBtn.classList.add('active');
    gridBtn.classList.remove('active');
  });
}

function clearFilters() {
  const locationInput = document.getElementById('filter-location');
  const priceRange = document.getElementById('price-range');

  if (locationInput) {
    locationInput.value = '';
  }

  document.querySelectorAll('.type-check, .status-check').forEach((checkbox) => {
    checkbox.checked = false;
  });

  document.querySelectorAll('.bed-radio').forEach((radio) => {
    radio.checked = radio.value === 'any';
  });

  if (priceRange) {
    priceRange.value = priceRange.max;
    updatePriceDisplay(parseInt(priceRange.value, 10));
  }

  applyFilters();
}

function updatePriceDisplay(val) {
  const display = document.getElementById('price-display');
  if (display) {
    display.textContent = val >= 5000000 ? '$5M+' : '$' + (val / 1000000).toFixed(1) + 'M';
  }
}

function applyCurrentSort() {
  const sortVal = document.getElementById('sort-select')?.value || 'default';

  filteredProperties = [...listingProperties];

  if (sortVal === 'price-asc') filteredProperties.sort((a, b) => a.price - b.price);
  else if (sortVal === 'price-desc') filteredProperties.sort((a, b) => b.price - a.price);
  else if (sortVal === 'newest') filteredProperties.sort((a, b) => b.year - a.year);
  else if (sortVal === 'area') filteredProperties.sort((a, b) => b.area - a.area);
}

// ==========================================
// INIT
// ==========================================
document.addEventListener('DOMContentLoaded', initListing);
window.applyFilters = applyFilters;
window.changePage = changePage;
window.clearFilters = clearFilters;
