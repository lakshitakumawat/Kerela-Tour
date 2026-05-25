<!-- FOOTER -->
<footer class="footer" id="contact">
  <div class="container">
    <div class="row g-4">
      <!-- Brand -->
      <div class="col-lg-4 col-md-6">
        <a class="navbar-brand footer-logo" href="<?= base_url('/') ?>">
          <div style="display:flex;align-items:center;gap:12px;">
            <div class="logo-icon">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="white">
                <path d="M12 2C8 2 5 5 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-4-3-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
              </svg>
            </div>
            <div class="logo-text">
              <span class="line1" style="color:white!important">Kerala Tours</span>
              <span class="line2">God's Own Country</span>
            </div>
          </div>
        </a>
        <p class="footer-about mt-3">
          Discover the magic of Kerala — from the misty hills of Munnar to the serene backwaters of Alleppey. We craft unforgettable experiences in God's Own Country.
        </p>
        <div class="footer-social">
          <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
          <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-2 col-md-6">
        <h6 class="footer-heading">Quick Links</h6>
        <ul class="footer-links">
          <li><a href="<?= base_url('/') ?>"><i class="fas fa-chevron-right fa-xs"></i> Home</a></li>
          <li><a href="<?= base_url('/#packages') ?>"><i class="fas fa-chevron-right fa-xs"></i> Tour Packages</a></li>
          <li><a href="<?= base_url('/#destinations') ?>"><i class="fas fa-chevron-right fa-xs"></i> Destinations</a></li>
          <li><a href="<?= base_url('/register') ?>"><i class="fas fa-chevron-right fa-xs"></i> Register</a></li>
          <li><a href="<?= base_url('/login') ?>"><i class="fas fa-chevron-right fa-xs"></i> Login</a></li>
        </ul>
      </div>

      <!-- Destinations -->
      <div class="col-lg-2 col-md-6">
        <h6 class="footer-heading">Destinations</h6>
        <ul class="footer-links">
          <li><a href="#"><i class="fas fa-map-pin fa-xs"></i> Munnar</a></li>
          <li><a href="#"><i class="fas fa-map-pin fa-xs"></i> Alleppey</a></li>
          <li><a href="#"><i class="fas fa-map-pin fa-xs"></i> Wayanad</a></li>
          <li><a href="#"><i class="fas fa-map-pin fa-xs"></i> Kochi</a></li>
          <li><a href="#"><i class="fas fa-map-pin fa-xs"></i> Kovalam</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-lg-4 col-md-6">
        <h6 class="footer-heading">Contact Us</h6>
        <div class="footer-contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <span>MG Road, Kochi, Kerala 682035, India</span>
        </div>
        <div class="footer-contact-item">
          <i class="fas fa-phone-alt"></i>
          <span>+91 484 123 4567</span>
        </div>
        <div class="footer-contact-item">
          <i class="fas fa-envelope"></i>
          <span>info@keralatour.online</span>
        </div>
        <div class="footer-contact-item">
          <i class="fas fa-clock"></i>
          <span>Mon - Sat: 9:00 AM – 6:00 PM</span>
        </div>

        <!-- Newsletter -->
        <div class="mt-3">
          <div class="input-group">
            <input type="email" class="form-control" placeholder="Your email..."
                   style="border-radius:25px 0 0 25px; border-color:#333; background:#2a2a40; color:white; border:1px solid rgba(255,255,255,0.15);">
            <button class="btn" style="background:var(--primary);color:white;border-radius:0 25px 25px 0;padding:0 18px;">
              <i class="fas fa-paper-plane"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer Bottom -->
  <div class="footer-bottom mt-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <p>&copy; <?= date('Y') ?> Kerala Tours. All rights reserved.</p>
        </div>
        <div class="col-md-6 text-md-end">
          <p class="credit">Design and Developed by <span>Neha And Lakshita</span></p>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Main JS -->
<script src="<?= base_url('assets/js/main.js') ?>"></script>

<!-- ========== PROMO MODAL ========== -->
<div class="modal fade" id="promoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content promo-modal-content">
      <button type="button" class="promo-close-btn" data-bs-dismiss="modal" aria-label="Close">
        <i class="fas fa-times"></i>
      </button>

      <div class="promo-modal-body">
        <!-- Left Side -->
        <div class="promo-left">
          <div class="promo-badge-tag">
            <i class="fas fa-graduation-cap"></i> Lachoo Memorial College Special
          </div>
          <h2 class="promo-heading">
            Exam khatam? Dimag free? 🎓 <br>
            <span class="promo-highlight">Kerala Ghoomne Chalo!</span>
          </h2>
          <p class="promo-sub">
            Bhai, assignment submit kar diya — ab backwater mein pair daalo! 🌊<br>
            <strong>College ke baad pachtaoge agar nahi gaye, professor se nahi! 😂</strong>
          </p>

          <div class="promo-features">
            <div class="promo-feature-item">
              <i class="fas fa-users"></i>
              <span>College group ke saath double masti</span>
            </div>
            <div class="promo-feature-item">
              <i class="fas fa-camera"></i>
              <span>Instagram worthy photos — seniors jalenge 🔥</span>
            </div>
            <div class="promo-feature-item">
              <i class="fas fa-piggy-bank"></i>
              <span>Student-friendly budget, luxury feel</span>
            </div>
          </div>

          <div class="promo-discount-badge">
            <span class="discount-num">20%</span>
            <span class="discount-text">OFF — Lachoo College gang ke liye!</span>
          </div>

          <a href="<?= base_url('packages') ?>" class="btn promo-cta-btn" data-bs-dismiss="modal">
            <i class="fas fa-plane-departure"></i>
            Haan Bhai, Chal Kerala! 🌴
          </a>
          <p class="promo-urgency">
            <i class="fas fa-bolt"></i> Seats kam hain — Lachoo waale jaldi karo!
          </p>
        </div>

        <!-- Right Side -->
        <div class="promo-right">
          <div class="promo-img-collage">
            <div class="collage-img collage-img-1">
              <img src="<?= base_url('assets/images/munnar.jpg') ?>" alt="Munnar" onerror="this.src='https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=300&q=80'">
              <span class="img-label">Munnar</span>
            </div>
            <div class="collage-img collage-img-2">
              <img src="<?= base_url('assets/images/alleppey.jpg') ?>" alt="Alleppey" onerror="this.src='https://images.unsplash.com/photo-1593693411515-c20261bcad6e?w=300&q=80'">
              <span class="img-label">Alleppey</span>
            </div>
            <div class="collage-img collage-img-3">
              <img src="<?= base_url('assets/images/kovalam.jpg') ?>" alt="Kovalam" onerror="this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=300&q=80'">
              <span class="img-label">Kovalam Beach</span>
            </div>
          </div>
          <div class="promo-rating">
            <div class="stars">★★★★★</div>
            <p>"Best trip of my life!" — <strong>Rahul, Delhi</strong></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.promo-modal-content {
  border: none;
  border-radius: 20px;
  overflow: hidden;
  background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  color: white;
  position: relative;
}

.promo-close-btn {
  position: absolute;
  top: 14px;
  right: 16px;
  background: rgba(255,255,255,0.15);
  border: none;
  color: white;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  cursor: pointer;
  z-index: 10;
  font-size: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.2s;
}
.promo-close-btn:hover { background: rgba(255,255,255,0.3); }

.promo-modal-body {
  display: flex;
  gap: 0;
}

.promo-left {
  flex: 1.1;
  padding: 40px 32px;
}

.promo-badge-tag {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: linear-gradient(90deg, #ff6b35, #f7c59f);
  color: #1a1a1a;
  font-weight: 700;
  font-size: 12px;
  padding: 5px 14px;
  border-radius: 20px;
  margin-bottom: 16px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.promo-heading {
  font-size: 26px;
  font-weight: 800;
  line-height: 1.3;
  margin-bottom: 12px;
}

.promo-highlight {
  background: linear-gradient(90deg, #56ab2f, #a8e063);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.promo-sub {
  font-size: 14px;
  color: rgba(255,255,255,0.85);
  margin-bottom: 20px;
  line-height: 1.6;
}

.promo-features {
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-bottom: 20px;
}

.promo-feature-item {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  color: rgba(255,255,255,0.9);
}

.promo-feature-item i {
  color: #56ab2f;
  font-size: 14px;
}

.promo-discount-badge {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: rgba(255, 107, 53, 0.2);
  border: 2px solid #ff6b35;
  border-radius: 12px;
  padding: 10px 20px;
  margin-bottom: 22px;
}

.discount-num {
  font-size: 32px;
  font-weight: 900;
  color: #ff6b35;
  line-height: 1;
}

.discount-text {
  font-size: 13px;
  color: rgba(255,255,255,0.85);
  line-height: 1.3;
  max-width: 100px;
}

.promo-cta-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: linear-gradient(90deg, #56ab2f, #a8e063);
  color: #1a1a1a !important;
  font-weight: 800;
  font-size: 15px;
  padding: 13px 28px;
  border-radius: 50px;
  border: none;
  text-decoration: none;
  transition: transform 0.2s, box-shadow 0.2s;
  box-shadow: 0 6px 20px rgba(86, 171, 47, 0.4);
  animation: pulse-btn 2s infinite;
}

.promo-cta-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 30px rgba(86, 171, 47, 0.5);
}

@keyframes pulse-btn {
  0%, 100% { box-shadow: 0 6px 20px rgba(86, 171, 47, 0.4); }
  50% { box-shadow: 0 6px 30px rgba(86, 171, 47, 0.7); }
}

.promo-urgency {
  margin-top: 10px;
  font-size: 12px;
  color: #f7c59f;
  display: flex;
  align-items: center;
  gap: 5px;
}

/* Right side */
.promo-right {
  flex: 0.9;
  background: rgba(0,0,0,0.2);
  padding: 24px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.promo-img-collage {
  display: grid;
  grid-template-columns: 1fr 1fr;
  grid-template-rows: auto auto;
  gap: 8px;
  height: 240px;
}

.collage-img {
  position: relative;
  border-radius: 10px;
  overflow: hidden;
}

.collage-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.collage-img-1 { grid-column: 1 / 3; height: 130px; }
.collage-img-2, .collage-img-3 { height: 100px; }

.img-label {
  position: absolute;
  bottom: 6px;
  left: 8px;
  font-size: 11px;
  font-weight: 700;
  color: white;
  background: rgba(0,0,0,0.55);
  padding: 2px 8px;
  border-radius: 10px;
}

.promo-rating {
  margin-top: 14px;
  text-align: center;
}

.stars {
  color: #ffd700;
  font-size: 20px;
  letter-spacing: 2px;
}

.promo-rating p {
  font-size: 12px;
  color: rgba(255,255,255,0.75);
  margin-top: 4px;
}

@media (max-width: 576px) {
  .promo-modal-body { flex-direction: column; }
  .promo-right { display: none; }
  .promo-left { padding: 30px 20px; }
  .promo-heading { font-size: 20px; }
}
</style>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
      var el = document.getElementById('promoModal');
      if (el && typeof bootstrap !== 'undefined') {
        var modal = new bootstrap.Modal(el);
        modal.show();
      }
    }, 10000);
  });
</script>

</body>
</html>
