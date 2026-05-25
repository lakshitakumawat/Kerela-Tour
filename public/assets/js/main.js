/* Kerala Tours - Main JavaScript */
'use strict';

// ============ NAVBAR SCROLL EFFECT ============
const navbar = document.querySelector('.navbar-kerala');
if (navbar) {
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 50);
  });
}

// ============ SCROLL ANIMATIONS ============
const animatedEls = document.querySelectorAll('.animate-on-scroll');
if (animatedEls.length) {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add('visible'), i * 100);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  animatedEls.forEach(el => observer.observe(el));
}

// ============ PACKAGE FILTER TABS ============
const filterTabs = document.querySelectorAll('.filter-tab');
const packageCards = document.querySelectorAll('.package-item');

filterTabs.forEach(tab => {
  tab.addEventListener('click', () => {
    filterTabs.forEach(t => t.classList.remove('active'));
    tab.classList.add('active');

    const filter = tab.dataset.filter;
    packageCards.forEach(card => {
      const loc = card.dataset.location;
      if (filter === 'all' || loc === filter) {
        card.style.display = 'block';
        card.style.animation = 'fadeIn 0.4s ease';
      } else {
        card.style.display = 'none';
      }
    });
  });
});

// ============ COUNTER ANIMATION ============
function animateCounter(el, target, duration = 1500) {
  let start = 0;
  const step = target / (duration / 16);
  const update = () => {
    start += step;
    if (start < target) {
      el.textContent = Math.floor(start);
      requestAnimationFrame(update);
    } else {
      el.textContent = target;
    }
  };
  requestAnimationFrame(update);
}

const counters = document.querySelectorAll('[data-count]');
if (counters.length) {
  const cObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target, parseInt(entry.target.dataset.count));
        cObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });
  counters.forEach(c => cObserver.observe(c));
}

// ============ IMAGE FALLBACK ============
document.querySelectorAll('img[data-src]').forEach(img => {
  img.addEventListener('error', function () {
    this.src = 'https://picsum.photos/seed/' + Math.random().toString(36).substr(2, 5) + '/800/600';
  });
});

// ============ SMOOTH SCROLLING ============
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const target = document.querySelector(a.getAttribute('href'));
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});

// ============ BOOKING DATE VALIDATION ============
const bookingDateInput = document.getElementById('booking_date');
if (bookingDateInput) {
  const today = new Date().toISOString().split('T')[0];
  bookingDateInput.setAttribute('min', today);
  bookingDateInput.addEventListener('change', function () {
    if (this.value < today) {
      this.value = today;
      showAlert('Please select a future date.', 'warning');
    }
  });
}

// ============ ALERT HELPER ============
function showAlert(msg, type = 'info') {
  const alert = document.createElement('div');
  alert.className = `alert alert-${type} alert-dismissible fade show alert-kerala`;
  alert.innerHTML = `${msg}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
  const container = document.querySelector('.alert-container') || document.querySelector('main') || document.body;
  container.prepend(alert);
  setTimeout(() => alert.remove(), 5000);
}

// ============ AUTO-DISMISS ALERTS ============
document.querySelectorAll('.alert-auto-dismiss').forEach(alert => {
  setTimeout(() => {
    alert.classList.remove('show');
    setTimeout(() => alert.remove(), 300);
  }, 4000);
});

// ============ PROFILE IMAGE PREVIEW ============
const profileImgInput = document.getElementById('profile_image');
const profilePreview = document.getElementById('profile_preview');
if (profileImgInput && profilePreview) {
  profileImgInput.addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = e => profilePreview.src = e.target.result;
      reader.readAsDataURL(file);
    }
  });
}

// ============ PACKAGE IMAGE PREVIEW (ADMIN) ============
const packageImagesInput = document.getElementById('images');
const packageImgPreview = document.getElementById('img-preview-grid');
if (packageImagesInput && packageImgPreview) {
  packageImagesInput.addEventListener('change', function () {
    packageImgPreview.innerHTML = '';
    Array.from(this.files).forEach(file => {
      const reader = new FileReader();
      reader.onload = e => {
        const div = document.createElement('div');
        div.className = 'img-preview-item';
        div.innerHTML = `<img src="${e.target.result}" alt="preview">`;
        packageImgPreview.appendChild(div);
      };
      reader.readAsDataURL(file);
    });
  });
}

// ============ ADMIN SIDEBAR TOGGLE ============
const sidebarToggle = document.getElementById('sidebar-toggle');
const adminSidebar = document.querySelector('.admin-sidebar');
if (sidebarToggle && adminSidebar) {
  sidebarToggle.addEventListener('click', () => {
    adminSidebar.classList.toggle('open');
    // Add/remove overlay
    let overlay = document.getElementById('sidebar-overlay');
    if (adminSidebar.classList.contains('open')) {
      if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'sidebar-overlay';
        overlay.className = 'sidebar-overlay';
        document.body.appendChild(overlay);
        overlay.addEventListener('click', () => {
          adminSidebar.classList.remove('open');
          overlay.remove();
        });
      }
    } else if (overlay) {
      overlay.remove();
    }
  });
}

// ============ TOOLTIP INIT ============
if (typeof bootstrap !== 'undefined') {
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    new bootstrap.Tooltip(el);
  });
}

// ============ CONFIRM DELETE ============
document.querySelectorAll('.confirm-delete').forEach(btn => {
  btn.addEventListener('click', function (e) {
    if (!confirm('Are you sure you want to delete this? This action cannot be undone.')) {
      e.preventDefault();
    }
  });
});
