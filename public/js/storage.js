/* ===================================
   LUXE ESTATES â€” Details & Storage JS
=================================== */

// ==========================================
// PROPERTY DETAILS PAGE
// ==========================================
function initDetails() {
  if (!document.getElementById('details-content')) return;

  const params = new URLSearchParams(window.location.search);
  const id = window.CURRENT_PROPERTY_ID || parseInt(params.get('id') || '1');
  const property = PROPERTIES.find(p => p.id === id) || PROPERTIES[0];

  renderDetails(property);
  initGallery(property);
  initEMICalculator(property.price);
  initContactAgent(property);
}

function renderDetails(property) {
  // Header
  const h1 = document.getElementById('detail-title');
  const loc = document.getElementById('detail-location');
  const price = document.getElementById('detail-price');
  const type = document.getElementById('detail-type');
  const breadTitle = document.getElementById('bread-title');

  if (h1) h1.textContent = property.title;
  if (loc) loc.textContent = property.location;
  if (price) price.textContent = property.priceDisplay + (property.priceNote || '');
  if (type) type.innerHTML = `<span class="badge badge-accent">${property.status}</span> <span class="badge badge-dark">${property.type}</span>`;
  if (breadTitle) breadTitle.textContent = property.title;
  document.title = `${property.title} - Luxe Estates`;

  // Specs
  const specs = document.getElementById('detail-specs');
  if (specs) {
    specs.innerHTML = `
      ${property.beds > 0 ? `<div class="spec-item fade-in"><div class="spec-icon">🛏</div><div class="spec-value">${property.beds}</div><div class="spec-label">Bedrooms</div></div>` : ''}
      <div class="spec-item fade-in delay-1"><div class="spec-icon">🚿</div><div class="spec-value">${property.baths}</div><div class="spec-label">Bathrooms</div></div>
      <div class="spec-item fade-in delay-2"><div class="spec-icon">📐</div><div class="spec-value">${property.area.toLocaleString()}</div><div class="spec-label">Sq. Ft.</div></div>
      <div class="spec-item fade-in delay-3"><div class="spec-icon">📅</div><div class="spec-value">${property.year}</div><div class="spec-label">Year Built</div></div>
      ${property.garage ? `<div class="spec-item fade-in delay-4"><div class="spec-icon">🚗</div><div class="spec-value">${property.garage}</div><div class="spec-label">Garage</div></div>` : ''}
    `;
  }

  // Description
  const desc = document.getElementById('detail-description');
  if (desc) desc.textContent = property.description;

  // Amenities
  const amenities = document.getElementById('detail-amenities');
  if (amenities) {
    amenities.innerHTML = property.amenities.map(amenity => {
      const icon = amenity.icon || '✨';
      const label = amenity.label || amenity.key || '';
      return `<div class="amenity"><i>${icon}</i><span>${label}</span></div>`;
    }).join('');
  }

  // Agent
  const agentCard = document.getElementById('agent-card');
  if (agentCard) {
    agentCard.innerHTML = `
      <div class="agent-card">
        <img class="agent-avatar" src="${property.agent.avatar}" alt="${property.agent.name}" onerror="this.src='https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=100'">
        <div>
          <div class="agent-name">${property.agent.name}</div>
          <div class="agent-title">${property.agent.title}</div>
          <div class="agent-rating">⭐ ${property.agent.rating} · Top Rated Agent</div>
        </div>
      </div>
      <button class="btn btn-primary" style="width:100%; justify-content: center; margin-bottom: 12px;" onclick="openModal('contact-modal')">
        📞 Contact Agent
      </button>
      <button class="btn btn-outline" style="width:100%; justify-content: center;">
        📅 Schedule Tour
      </button>
    `;
  }

  // Favorite button
  const favBtn = document.getElementById('detail-fav');
  if (favBtn) {
    const isFav = getFavorites().includes(property.id);
    favBtn.classList.toggle('active', isFav);
    favBtn.innerHTML = isFav ? '❤️ Saved' : '🤍 Save';
    favBtn.addEventListener('click', async () => {
      if (window.APP_AUTH?.isAuthenticated) {
        try {
          const shouldAdd = !window.isFavorite(property.id);
          const response = await fetch(`/favorites/${property.id}`, {
            method: shouldAdd ? 'POST' : 'DELETE',
            headers: {
              'X-CSRF-TOKEN': window.APP_AUTH.csrfToken,
              'X-Requested-With': 'XMLHttpRequest',
              Accept: 'application/json',
            },
          });

          if (!response.ok) {
            throw new Error('Unable to update favorites.');
          }

          const result = await response.json();
          window.APP_AUTH.favorites = result.favorites || [];
          favBtn.innerHTML = shouldAdd ? '❤️ Saved' : '🤍 Save';
          favBtn.classList.toggle('active', shouldAdd);
          showToast(shouldAdd ? '❤️ Added to favorites' : 'Removed from favorites', shouldAdd ? 'success' : 'info');
        } catch (error) {
          showToast('Please try again in a moment.', 'error');
        }

        return;
      }

      const favs = getFavorites();
      const idx = favs.indexOf(property.id);
      if (idx > -1) {
        favs.splice(idx, 1);
        favBtn.innerHTML = '🤍 Save';
        favBtn.classList.remove('active');
        showToast('Removed from favorites');
      } else {
        favs.push(property.id);
        favBtn.innerHTML = '❤️ Saved';
        favBtn.classList.add('active');
        showToast('❤️ Added to favorites', 'success');
      }
      localStorage.setItem('luxe_favorites', JSON.stringify(favs));
    });
  }
}

// ==========================================
// GALLERY
// ==========================================
function initGallery(property) {
  const mainImg = document.getElementById('gallery-main-img');
  const thumbsContainer = document.getElementById('gallery-thumbs');
  if (!mainImg || !thumbsContainer) return;

  mainImg.src = property.images[0];
  mainImg.alt = property.title;

  thumbsContainer.innerHTML = property.images.map((src, i) => `
    <div class="gallery-thumb ${i === 0 ? 'active' : ''}" onclick="setMainImage('${src}', this)">
      <img src="${src}" alt="View ${i + 1}" loading="lazy">
    </div>
  `).join('');
}

function setMainImage(src, thumbEl) {
  const mainImg = document.getElementById('gallery-main-img');
  if (mainImg) {
    mainImg.style.opacity = '0';
    setTimeout(() => {
      mainImg.src = src;
      mainImg.style.opacity = '1';
    }, 200);
  }
  document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
  thumbEl.classList.add('active');
}

// ==========================================
// EMI CALCULATOR
// ==========================================
function initEMICalculator(defaultPrice) {
  const calc = document.getElementById('emi-calc');
  if (!calc) return;

  const loanInput = calc.querySelector('#emi-loan');
  const rateInput = calc.querySelector('#emi-rate');
  const tenureInput = calc.querySelector('#emi-tenure');
  const resultEl = calc.querySelector('#emi-result');

  if (loanInput) loanInput.value = Math.round(defaultPrice * 0.8);

  function calculateEMI() {
    const P = parseFloat(loanInput?.value || 0);
    const r = parseFloat(rateInput?.value || 7) / 12 / 100;
    const n = parseFloat(tenureInput?.value || 20) * 12;

    if (P && r && n) {
      const emi = (P * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
      const totalPay = emi * n;
      const totalInterest = totalPay - P;

      if (resultEl) {
        resultEl.innerHTML = `
          <div class="emi-monthly">$${Math.round(emi).toLocaleString()}<span style="font-size:0.9rem; font-weight:400;">/mo</span></div>
          <div class="emi-label" style="margin-top:8px;">Estimated Monthly EMI</div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:16px;">
            <div style="text-align:center; padding:10px; background:rgba(201,168,76,0.1); border-radius:8px;">
              <div style="font-weight:700; font-size:0.9rem; color:var(--text-primary);">$${Math.round(P).toLocaleString()}</div>
              <div style="font-size:0.75rem; color:var(--text-muted);">Principal</div>
            </div>
            <div style="text-align:center; padding:10px; background:rgba(201,168,76,0.1); border-radius:8px;">
              <div style="font-weight:700; font-size:0.9rem; color:var(--text-primary);">$${Math.round(totalInterest).toLocaleString()}</div>
              <div style="font-size:0.75rem; color:var(--text-muted);">Total Interest</div>
            </div>
          </div>
        `;
      }
    }
  }

  [loanInput, rateInput, tenureInput].forEach(el => {
    el?.addEventListener('input', calculateEMI);
  });
  calculateEMI();
}

// ==========================================
// CONTACT AGENT MODAL FORM
// ==========================================
function initContactAgent(property) {
  const form = document.getElementById('contact-agent-form');
  if (!form) return;

  // Pre-fill property info
  const propInfo = form.querySelector('#contact-property');
  if (propInfo) propInfo.value = property.title;

  form.addEventListener('submit', e => {
    e.preventDefault();
    const name = form.querySelector('#ca-name')?.value;
    const email = form.querySelector('#ca-email')?.value;
    if (!name || !email) {
      showToast('Please fill in all required fields', 'error');
      return;
    }
    closeModal('contact-modal');
    showToast('✅ Message sent! The agent will contact you shortly.', 'success');
    form.reset();
    if (propInfo) propInfo.value = property.title;
  });
}

// ==========================================
// RELATED PROPERTIES
// ==========================================
function renderRelated() {
  const container = document.getElementById('related-grid');
  if (!container) return;

  const params = new URLSearchParams(window.location.search);
  const currentId = window.CURRENT_PROPERTY_ID || parseInt(params.get('id') || '1');
  const current = PROPERTIES.find(p => p.id === currentId);

  const related = PROPERTIES.filter(p =>
    p.id !== currentId && (p.type === current?.type || p.location === current?.location)
  ).slice(0, 3);

  container.innerHTML = related.map(p => renderPropertyCard(p)).join('');
  initScrollAnimations();
}

function shareProperty() {
  if (navigator.share) {
    navigator.share({
      title: document.getElementById('detail-title')?.textContent || 'Property',
      url: window.location.href,
    }).catch(() => {});
    return;
  }

  navigator.clipboard?.writeText(window.location.href);
  showToast('Property link copied to clipboard.', 'success');
}

// ==========================================
// CONTACT PAGE FORM
// ==========================================
function initContactForm() {
  const form = document.getElementById('contact-form');
  if (!form) return;
  if (typeof window.$ === 'undefined') return;

  const submitButton = form.querySelector('button[type="submit"]');

  function setFieldError(fieldName, message) {
    const field = form.querySelector(`[name="${fieldName}"]`);
    const group = field?.closest('.form-group');
    const error = form.querySelector(`[data-field-error="${fieldName}"]`);

    if (!field || !group || !error) return;

    group.classList.add('input-has-error');
    error.textContent = message;
    error.classList.add('show');
    error.style.display = 'block';
  }

  function clearFieldError(field) {
    const group = field.closest('.form-group');
    const error = form.querySelector(`[data-field-error="${field.name}"]`);

    group?.classList.remove('input-has-error');

    if (error) {
      error.textContent = '';
      error.classList.remove('show');
      error.style.display = '';
    }
  }

  function clearFormErrors() {
    form.querySelectorAll('input, textarea, select').forEach(field => {
      clearFieldError(field);
    });
  }

  form.addEventListener('submit', e => {
    let valid = true;

    form.querySelectorAll('[required]').forEach(field => {
      const group = field.closest('.form-group');
      const error = form.querySelector(`[data-field-error="${field.name}"]`);
      const value = typeof field.value === 'string' ? field.value.trim() : '';

      if (!value) {
        group?.classList.add('input-has-error');
        if (error) {
          error.textContent = 'This field is required.';
          error.classList.add('show');
          error.style.display = 'block';
        }
        valid = false;
      } else {
        clearFieldError(field);
      }
    });

    if (!valid) {
      e.preventDefault();
      showToast('Please fill in all required fields.', 'error');
      return;
    }

    e.preventDefault();
    clearFormErrors();

    const originalButtonText = submitButton?.textContent;
    if (submitButton) {
      submitButton.disabled = true;
      submitButton.textContent = 'Submitting...';
    }

    $.ajax({
      url: form.action,
      method: 'POST',
      data: $(form).serialize(),
      headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
      success(response) {
        form.reset();
        clearFormErrors();
        showToast(response.message || 'Message sent successfully!', 'success');
      },
      error(xhr) {

        if (xhr.status === 422 && xhr.responseJSON?.errors) {
          Object.entries(xhr.responseJSON.errors).forEach(([fieldName, messages]) => {
            setFieldError(fieldName, Array.isArray(messages) ? messages[0] : messages);
          });
          showToast('Please correct the highlighted fields.', 'error');
          return;
        }
        showToast('Unable to submit the form right now. Please try again.', 'error');
      },
      complete() {
        if (submitButton) {
          submitButton.disabled = false;
          submitButton.textContent = originalButtonText || 'Submit Inquiry';
        }
      },
    });
  });

  // Real-time validation
  form.querySelectorAll('input, textarea, select').forEach(field => {
    field.addEventListener('blur', () => {
      if (field.required && !field.value.trim()) {
        setFieldError(field.name, 'This field is required.');
      } else {
        clearFieldError(field);
      }
    });
  });
}

// ==========================================
// AUTH PAGE
// ==========================================
function initAuth() {
  const tabs = document.querySelectorAll('.auth-tab');
  const forms = document.querySelectorAll('.auth-form');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      forms.forEach(f => f.classList.remove('active'));
      tab.classList.add('active');
      document.getElementById(tab.dataset.target)?.classList.add('active');
    });
  });

  // Password strength
  const pwInput = document.getElementById('reg-password');
  const strengthBar = document.getElementById('strength-bar');
  if (pwInput && strengthBar) {
    pwInput.addEventListener('input', () => {
      const pw = pwInput.value;
      let score = 0;
      if (pw.length >= 8) score++;
      if (/[A-Z]/.test(pw)) score++;
      if (/[0-9]/.test(pw)) score++;
      if (/[^a-zA-Z0-9]/.test(pw)) score++;

      const colors = ['#e05555', '#e07a55', '#e8c97a', '#2d9e6b'];
      const widths = ['25%', '50%', '75%', '100%'];
      strengthBar.style.width = score > 0 ? widths[score - 1] : '0';
      strengthBar.style.background = score > 0 ? colors[score - 1] : 'transparent';
    });
  }

  // Login form
  const loginForm = document.getElementById('login-form-el');
  loginForm?.addEventListener('submit', e => {
    const email = loginForm.querySelector('#login-email')?.value;
    const pw = loginForm.querySelector('#login-pw')?.value;

    if (!email || !pw) {
      e.preventDefault();
      showToast('Please enter your credentials.', 'error');
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      e.preventDefault();
      showToast('Please enter a valid email address.', 'error');
      return;
    }
  });

  // Register form
  const regForm = document.getElementById('register-form-el');
  regForm?.addEventListener('submit', e => {
    const name = regForm.querySelector('#reg-name')?.value;
    const email = regForm.querySelector('#reg-email')?.value;
    const pw = regForm.querySelector('#reg-password')?.value;
    const confirm = regForm.querySelector('#reg-confirm')?.value;

    if (!name || !email || !pw || !confirm) {
      e.preventDefault();
      showToast('Please fill in all fields.', 'error');
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      e.preventDefault();
      showToast('Please enter a valid email.', 'error');
      return;
    }
    if (pw.length < 8) {
      e.preventDefault();
      showToast('Password must be at least 8 characters.', 'error');
      return;
    }
    if (pw !== confirm) {
      e.preventDefault();
      showToast('Passwords do not match.', 'error');
      return;
    }
  });
}

// ==========================================
// INIT ON DOM READY
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
  initDetails();
  renderRelated();
  initContactForm();
  initAuth();
});

window.shareProperty = shareProperty;

window.setMainImage = setMainImage;
