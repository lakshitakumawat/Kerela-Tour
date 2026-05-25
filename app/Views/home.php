<?php $title = "Kerala Tours - God's Own Country"; ?>
<?= view('layouts/header') ?>

<!-- ============ HERO SECTION ============ -->
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6 col-12 hero-content">
        <div class="hero-badge">
          <i class="fas fa-star text-warning"></i>
          <span>4.9</span> Rated Tour Company in Kerala
        </div>

        <h1 class="hero-title">
          Discover the Magic of<br>
          <span class="highlight">God's Own Country</span>
        </h1>

        <p class="hero-desc">
          Immerse yourself in Kerala's breathtaking landscapes — from the emerald tea gardens of Munnar to the tranquil backwaters of Alleppey. Your dream vacation starts here.
        </p>

        <div class="hero-buttons">
          <a href="#packages" class="btn-hero-primary">
            <i class="fas fa-map-marked-alt"></i>
            Explore Packages
          </a>
          <a href="#destinations" class="btn-hero-secondary">
            <i class="fas fa-play-circle"></i>
            View Destinations
          </a>
        </div>

        <div class="hero-stats">
          <div class="hero-stat">
            <span class="number" data-count="5000">0</span>
            <span class="label">Happy Travelers</span>
          </div>
          <div class="hero-stat">
            <span class="number" data-count="50">0</span>
            <span class="label">Tour Packages</span>
          </div>
          <div class="hero-stat">
            <span class="number" data-count="5">0</span>
            <span class="label">Destinations</span>
          </div>
        </div>
      </div>

      <div class="col-lg-6 d-none d-lg-block">
        <div class="hero-image-side">
          <img src="https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=600&q=80"
               alt="Kerala Backwaters" class="hero-img-main"
               onerror="this.src='https://picsum.photos/seed/kerala1/600/750'">
          <img src="https://images.unsplash.com/photo-1587474260584-136574528ed5?w=300&q=80"
               alt="Munnar Tea Gardens" class="hero-img-floating"
               onerror="this.src='https://picsum.photos/seed/kerala2/300/300'">
          <div class="floating-card">
            <div class="dot"></div>
            Best Time to Visit Now!
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scroll indicator -->
  <div class="scroll-indicator">
    <div class="scroll-mouse"><div class="scroll-wheel"></div></div>
    <span>Scroll Down</span>
  </div>
</section>

<!-- ============ ABOUT STRIP ============ -->
<section class="about-strip">
  <div class="container">
    <div class="row g-3 justify-content-center">
      <div class="col-6 col-lg-3">
        <div class="about-strip-item animate-on-scroll">
          <div class="about-strip-icon">🏆</div>
          <div class="about-strip-text">
            <h4>Award Winning</h4>
            <p>Certified by Kerala Tourism Board</p>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="about-strip-item animate-on-scroll">
          <div class="about-strip-icon">💳</div>
          <div class="about-strip-text">
            <h4>Easy Booking</h4>
            <p>Simple cash payment on arrival</p>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="about-strip-item animate-on-scroll">
          <div class="about-strip-icon">🛡️</div>
          <div class="about-strip-text">
            <h4>Safe & Secure</h4>
            <p>100% verified tour operators</p>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="about-strip-item animate-on-scroll">
          <div class="about-strip-icon">📞</div>
          <div class="about-strip-text">
            <h4>24/7 Support</h4>
            <p>Always here to help you</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ DESTINATIONS ============ -->
<section class="destinations-section" id="destinations">
  <div class="container">
    <div class="row justify-content-between align-items-end mb-5">
      <div class="col-lg-7 animate-on-scroll">
        <div class="section-badge"><i class="fas fa-map-pin"></i> Top Destinations</div>
        <h2 class="section-title">Explore Kerala's <span>Most Loved</span> Places</h2>
        <div class="section-divider"></div>
        <p class="section-text">From hill stations to beaches, backwaters to wildlife — Kerala has it all. Dive into these iconic destinations.</p>
      </div>
    </div>

    <div class="row g-3">
      <!-- Munnar -->
      <div class="col-lg-4 col-md-6 animate-on-scroll">
        <div class="destination-card" onclick="filterPackages('Munnar')">
          <img src="https://images.unsplash.com/photo-1571406252241-db0280bd36cd?w=600&q=80"
               alt="Munnar" onerror="this.src='https://picsum.photos/seed/munnar/600/400'">
          <div class="destination-overlay">
            <h3>🌿 Munnar</h3>
            <p>Tea Gardens • Hill Station • Trekking</p>
          </div>
          <span class="destination-count">3 Packages</span>
        </div>
      </div>

      <!-- Alleppey -->
      <div class="col-lg-4 col-md-6 animate-on-scroll">
        <div class="destination-card" onclick="filterPackages('Alleppey')">
          <img src="https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=600&q=80"
               alt="Alleppey" onerror="this.src='https://picsum.photos/seed/alleppey/600/400'">
          <div class="destination-overlay">
            <h3>🚢 Alleppey</h3>
            <p>Backwaters • Houseboats • Beaches</p>
          </div>
          <span class="destination-count">3 Packages</span>
        </div>
      </div>

      <!-- Wayanad -->
      <div class="col-lg-4 col-md-6 animate-on-scroll">
        <div class="destination-card" onclick="filterPackages('Wayanad')">
          <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=80"
               alt="Wayanad" onerror="this.src='https://picsum.photos/seed/wayanad/600/400'">
          <div class="destination-overlay">
            <h3>🌲 Wayanad</h3>
            <p>Wildlife • Caves • Coffee Estates</p>
          </div>
          <span class="destination-count">3 Packages</span>
        </div>
      </div>

      <!-- Kochi -->
      <div class="col-lg-6 col-md-6 animate-on-scroll">
        <div class="destination-card" onclick="filterPackages('Kochi')">
          <img src="https://images.unsplash.com/photo-1609140137049-10f4be0cf3d2?w=600&q=80"
               alt="Kochi" onerror="this.src='https://picsum.photos/seed/kochi/600/400'">
          <div class="destination-overlay">
            <h3>⚓ Kochi</h3>
            <p>Heritage • Culture • Cuisine</p>
          </div>
          <span class="destination-count">3 Packages</span>
        </div>
      </div>

      <!-- Kovalam -->
      <div class="col-lg-6 col-md-6 animate-on-scroll">
        <div class="destination-card" onclick="filterPackages('Kovalam')">
          <img src="https://images.unsplash.com/photo-1519046904884-53103b34b206?w=600&q=80"
               alt="Kovalam" onerror="this.src='https://picsum.photos/seed/kovalam/600/400'">
          <div class="destination-overlay">
            <h3>🏖️ Kovalam</h3>
            <p>Beach • Ayurveda • Lighthouse</p>
          </div>
          <span class="destination-count">3 Packages</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ PACKAGES ============ -->
<section class="packages-section" id="packages">
  <div class="container">
    <div class="row align-items-end mb-4">
      <div class="col-lg-7 animate-on-scroll">
        <div class="section-badge"><i class="fas fa-suitcase"></i> Tour Packages</div>
        <h2 class="section-title">Our <span>Best Selling</span> Tour Packages</h2>
        <div class="section-divider"></div>
        <p class="section-text">Handcrafted itineraries for every kind of traveler — adventure seekers, honeymooners, families, and solo explorers.</p>
      </div>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs mb-4">
      <button class="filter-tab active" data-filter="all">🌏 All Packages</button>
      <button class="filter-tab" data-filter="Munnar">🌿 Munnar</button>
      <button class="filter-tab" data-filter="Alleppey">🚢 Alleppey</button>
      <button class="filter-tab" data-filter="Wayanad">🌲 Wayanad</button>
      <button class="filter-tab" data-filter="Kochi">⚓ Kochi</button>
      <button class="filter-tab" data-filter="Kovalam">🏖️ Kovalam</button>
    </div>

    <div class="row g-4" id="packages-grid">
      <?php if (!empty($packages)): ?>
        <?php foreach ($packages as $i => $pkg): ?>
          <?php
            $images = json_decode($pkg['images'] ?? '[]', true);
            $firstImg = !empty($images[0]) ? $images[0] : 'https://picsum.photos/seed/pkg'.$pkg['id'].'/600/400';
            $locationIcons = ['Munnar'=>'🌿','Alleppey'=>'🚢','Wayanad'=>'🌲','Kochi'=>'⚓','Kovalam'=>'🏖️'];
            $icon = $locationIcons[$pkg['location']] ?? '📍';
          ?>
          <div class="col-lg-4 col-md-6 package-item animate-on-scroll" data-location="<?= esc($pkg['location']) ?>">
            <div class="package-card">
              <div class="package-img-wrap">
                <img src="<?= esc($firstImg) ?>" alt="<?= esc($pkg['title']) ?>"
                     loading="lazy"
                     onerror="this.src='https://picsum.photos/seed/pkg<?= $pkg['id'] ?>/600/400'">
                <span class="package-location-badge"><?= $icon ?> <?= esc($pkg['location']) ?></span>
                <span class="package-price-badge">₹<?= number_format($pkg['price']) ?></span>
              </div>
              <div class="package-body">
                <h3 class="package-title"><?= esc($pkg['title']) ?></h3>
                <p class="package-desc"><?= esc($pkg['description']) ?></p>
                <div class="package-meta">
                  <div class="package-meta-item">
                    <i class="fas fa-clock"></i>
                    <span><?= esc($pkg['duration']) ?></span>
                  </div>
                  <div class="package-meta-item">
                    <i class="fas fa-rupee-sign"></i>
                    <span>Cash Payment</span>
                  </div>
                  <div class="package-meta-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Instant Booking</span>
                  </div>
                </div>
                <?php if (session()->get('user_id')): ?>
                  <a href="<?= base_url('/user/book/'.$pkg['id']) ?>" class="btn-book">
                    <i class="fas fa-calendar-check"></i> Book Now
                  </a>
                <?php else: ?>
                  <a href="<?= base_url('/login?redirect='.urlencode('/user/book/'.$pkg['id'])) ?>" class="btn-book">
                    <i class="fas fa-sign-in-alt"></i> Login to Book
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center py-5">
          <i class="fas fa-map-marked-alt fa-4x text-muted mb-3"></i>
          <h4 class="text-muted">No packages available yet.</h4>
          <p class="text-muted">Please check back soon!</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ============ WHY CHOOSE US ============ -->
<section class="section-py bg-white">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-lg-7 text-center animate-on-scroll">
        <div class="section-badge"><i class="fas fa-heart"></i> Why Choose Us</div>
        <h2 class="section-title">Why Travelers <span>Love</span> Kerala Tours</h2>
        <div class="section-divider mx-auto"></div>
      </div>
    </div>
    <div class="row g-4">
      <?php
        $features = [
          ['icon'=>'fa-route','title'=>'Curated Itineraries','desc'=>'Each package is carefully crafted by local experts who know Kerala inside out.','color'=>'var(--primary)'],
          ['icon'=>'fa-home','title'=>'Authentic Stays','desc'=>'From luxury resorts to heritage homestays, we offer accommodations that match your style.','color'=>'#e74c3c'],
          ['icon'=>'fa-utensils','title'=>'Local Cuisine','desc'=>'Savor authentic Kerala cuisine — appam, fish curry, sadya, and much more.','color'=>'var(--secondary)'],
          ['icon'=>'fa-leaf','title'=>'Eco-Friendly','desc'=>'We promote responsible tourism that respects Kerala\'s nature and local communities.','color'=>'#27ae60'],
          ['icon'=>'fa-headset','title'=>'24/7 Support','desc'=>'Our team is available round the clock to assist you during your trip.','color'=>'#3498db'],
          ['icon'=>'fa-shield-alt','title'=>'Safe Travel','desc'=>'All our packages include travel insurance and safety protocols for peace of mind.','color'=>'#9b59b6'],
        ];
      ?>
      <?php foreach ($features as $f): ?>
        <div class="col-lg-4 col-md-6 animate-on-scroll">
          <div class="p-4 rounded-3 bg-light h-100" style="border-left: 4px solid <?= $f['color'] ?>; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 15px 40px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div class="mb-3" style="width:50px;height:50px;background:<?= $f['color'] ?>20;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:<?= $f['color'] ?>">
              <i class="fas <?= $f['icon'] ?>"></i>
            </div>
            <h5 style="font-family:'Playfair Display',serif;font-size:1.1rem;margin-bottom:8px;"><?= $f['title'] ?></h5>
            <p style="font-size:0.875rem;color:#777;margin:0;line-height:1.7;"><?= $f['desc'] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ TESTIMONIALS ============ -->
<section class="testimonials-section">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-lg-7 text-center animate-on-scroll">
        <div class="section-badge"><i class="fas fa-quote-left"></i> Testimonials</div>
        <h2 class="section-title">What Our <span>Travelers</span> Say</h2>
        <div class="section-divider mx-auto"></div>
      </div>
    </div>
    <div class="row g-4">
      <?php
        $testimonials = [
          ['name'=>'Priya Sharma','from'=>'Mumbai, Maharashtra','text'=>'The Alleppey houseboat experience was absolutely magical. Watching the sunset over the backwaters while enjoying fresh Kerala fish curry — pure bliss! Kerala Tours handled everything perfectly.','img'=>'https://i.pravatar.cc/100?img=1','rating'=>5],
          ['name'=>'Rahul Verma','from'=>'Delhi, NCR','text'=>'Munnar exceeded all my expectations. The tea garden trek was breathtaking and our guide was incredibly knowledgeable. The hotel was cozy and the food was delicious. 10/10 recommend!','img'=>'https://i.pravatar.cc/100?img=3','rating'=>5],
          ['name'=>'Anita Nair','from'=>'Bangalore, Karnataka','text'=>'As a solo traveler, I was nervous, but Kerala Tours made me feel completely safe. Wayanad was stunning — the waterfalls, the tribal villages, the food. I cannot wait to come back!','img'=>'https://i.pravatar.cc/100?img=5','rating'=>5],
        ];
      ?>
      <?php foreach ($testimonials as $t): ?>
        <div class="col-lg-4 col-md-6 animate-on-scroll">
          <div class="testimonial-card h-100">
            <div class="testimonial-stars">
              <?php for ($i = 0; $i < $t['rating']; $i++): ?><i class="fas fa-star"></i><?php endfor; ?>
            </div>
            <p class="testimonial-text">"<?= $t['text'] ?>"</p>
            <div class="testimonial-author">
              <img src="<?= $t['img'] ?>" alt="<?= $t['name'] ?>"
                   onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($t['name']) ?>&background=1a6b3c&color=fff'">
              <div class="testimonial-author-info">
                <h5><?= $t['name'] ?></h5>
                <span><i class="fas fa-map-marker-alt me-1 text-danger"></i><?= $t['from'] ?></span>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ CTA SECTION ============ -->
<section class="cta-section">
  <div class="container">
    <div class="cta-content">
      <div class="row align-items-center">
        <div class="col-lg-8 mb-4 mb-lg-0">
          <h2 class="cta-title">Ready to Experience <span style="color:var(--secondary)">God's Own Country?</span></h2>
          <p class="cta-text">Join thousands of happy travelers who have explored Kerala with us. Book your package today and create memories that last a lifetime.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <?php if (session()->get('user_id')): ?>
            <a href="#packages" class="btn-cta">
              <i class="fas fa-map-marked-alt"></i> Browse Packages
            </a>
          <?php else: ?>
            <a href="<?= base_url('/register') ?>" class="btn-cta">
              <i class="fas fa-user-plus"></i> Get Started Free
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?= view('layouts/footer') ?>

<script>
// Filter packages by destination from destination cards
function filterPackages(location) {
  document.getElementById('packages').scrollIntoView({ behavior: 'smooth' });
  setTimeout(() => {
    document.querySelectorAll('.filter-tab').forEach(t => {
      t.classList.toggle('active', t.dataset.filter === location);
    });
    document.querySelectorAll('.package-item').forEach(card => {
      card.style.display = card.dataset.location === location ? 'block' : 'none';
    });
  }, 600);
}
</script>
