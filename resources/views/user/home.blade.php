@extends('user.layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/home.css') }}?v={{ time() }}">
@endsection

@section('content')
<!-- ===== HERO ===== -->
<section class="hero">
  <span class="hero-badge">Platform Laundry Digital No.1</span>
  <h1 class="hero-title">
    Laundry Jadi Lebih<br>
    <span class="highlight">Mudah</span> dan Cepat
  </h1>
  <p class="hero-sub">
    Pesan laundry terdekat, pilih antar jemput, dan pantau status cucian Anda secara real-time. Semua dalam satu aplikasi.
  </p>
  <div class="hero-cta">
    <a href="{{ route('cari-laundry') }}" class="btn-big primary">Cari Laundry Terdekat</a>
    <a href="#proses-kerja" class="btn-big outline">Lihat Cara Kerja</a>
  </div>
  <div class="stats-bar">
    <div class="stat-item">
      <span class="stat-num">1.000+</span>
      <span class="stat-label">Mitra Laundry</span>
    </div>
    <div class="stat-item">
      <span class="stat-num">50K+</span>
      <span class="stat-label">Pengguna Aktif</span>
    </div>
    <div class="stat-item">
      <span class="stat-num">4.9 ★</span>
      <span class="stat-label">Rating Rata-rata</span>
    </div>
    <div class="stat-item">
      <span class="stat-num">30 Mnt</span>
      <span class="stat-label">Est. Penjemputan</span>
    </div>
  </div>
</section>

<!-- ===== PICKUP BANNER ===== -->
<div style="padding: 0 0 80px;" id="layanan">
  <div class="pickup-banner">
    <div class="pickup-content">
      <span class="pickup-badge">Layanan Unggulan</span>
      <h2 class="pickup-title">Antar Jemput Cepat,<br>Tanpa Ribet</h2>
      <p class="pickup-desc">Nikmati layanan antar jemput langsung ke lokasi Anda. Pilih jadwal fleksibel, biarkan kami yang urus semuanya.</p>
      {{-- <button class="btn-white">Pesan Sekarang →</button> --}}
    </div>
    <div class="pickup-visual">
      <div class="pickup-visual-inner">
        <span class="pickup-emoji">🛵</span>
      </div>
    </div>
  </div>
</div>

<!-- ===== FITUR UNGGULAN ===== -->
<section class="section">
  <div class="section-header">
    <span class="section-tag">Keunggulan</span>
    <h2 class="section-title">Fitur Unggulan Kami</h2>
    <p class="section-desc">Dirancang agar pengalaman laundry Anda lebih nyaman, transparan, dan terpercaya.</p>
  </div>
  <div class="features-grid">
    <div class="feature-card">
      <div class="feature-icon">📍</div>
      <div class="feature-title">Tracking Real-Time</div>
      <p class="feature-desc">Pantau status cucian kamu langsung, dari pengambilan, proses cuci, setrika, hingga siap antar.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon">📅</div>
      <div class="feature-title">Jadwal Fleksibel</div>
      <p class="feature-desc">Tentukan waktu penjemputan dan pengantaran sesuai aktivitasmu. Tidak perlu menunggu lama.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon">💳</div>
      <div class="feature-title">Pembayaran Fleksibel</div>
      <p class="feature-desc">Bayar di awal atau setelah selesai. Tersedia berbagai metode pembayaran digital yang aman.</p>
    </div>
  </div>
</section>

<!-- ===== PROSES KERJA ===== -->
<section class="section section-alt" id="proses-kerja">
  <div class="section-header">
    <span class="section-tag">Cara Mudah</span>
    <h2 class="section-title">Proses Kerja Kami</h2>
    <p class="section-desc">Tiga langkah simpel untuk pakaian bersih, harum, dan siap pakai.</p>
  </div>
  <div class="steps-grid">
    <div class="step-card">
      <div class="step-num">01</div>
      <div class="step-img-wrap">🧺</div>
      <div class="step-title">Pilih Laundry</div>
      <p class="step-desc">Temukan mitra laundry terdekat berdasarkan lokasi, harga, dan ulasan pengguna lain.</p>
    </div>
    <div class="step-card">
      <div class="step-num">02</div>
      <div class="step-img-wrap">👕</div>
      <div class="step-title">Pilih Layanan</div>
      <p class="step-desc">Pilih jenis layanan: cuci kiloan, satuan, setrika, atau bed cover. Semua tersedia.</p>
    </div>
    <div class="step-card">
      <div class="step-num">03</div>
      <div class="step-img-wrap">🔔</div>
      <div class="step-title">Tracking hingga Selesai</div>
      <p class="step-desc">Pantau progress cucian secara real-time dan terima notifikasi saat pakaian siap diantar.</p>
    </div>
  </div>
</section>

<!-- ===== TESTIMONIAL ===== -->
<section class="section-testimonial">
  <div class="testimonial-header">
    <span class="testimonial-tag">Ulasan Pengguna</span>
    <h2 class="testimonial-title">Apa Kata Mereka</h2>
  </div>
  <div class="testimonial-stats">
    <div class="t-stat">
      <span class="t-stat-num">5.0</span>
      <span class="t-stat-stars">★★★★★</span>
      <span class="t-stat-label">Rating Rata-rata</span>
    </div>
    <div class="t-stat">
      <span class="t-stat-num">1K+</span>
      <span class="t-stat-stars">✦✦✦✦✦</span>
      <span class="t-stat-label">Ulasan Masuk</span>
    </div>
  </div>
  <div class="testimonial-card" id="testimonialCard">
    <div class="t-stars" id="tStars">★★★★★</div>
    <p class="t-quote" id="tQuote">"Aplikasinya sangat mudah dipakai! Dijemput tepat waktu dan hasilnya bersih banget."</p>
    <div class="t-author">
      <div class="t-avatar" id="tAvatar">A</div>
      <div>
        <div class="t-name" id="tName">Andi Pratama</div>
        <div class="t-role" id="tRole">Pelanggan Demo · Bandung</div>
      </div>
    </div>
  </div>
  <div class="testimonial-nav">
    <button type="button" class="t-nav-btn" id="tPrev" aria-label="Ulasan sebelumnya">←</button>
    <div class="t-dots" role="tablist" aria-label="Pilih ulasan">
      <button type="button" class="t-dot active" data-index="0" aria-label="Ulasan 1" aria-selected="true"></button>
      <button type="button" class="t-dot" data-index="1" aria-label="Ulasan 2" aria-selected="false"></button>
      <button type="button" class="t-dot" data-index="2" aria-label="Ulasan 3" aria-selected="false"></button>
    </div>
    <button type="button" class="t-nav-btn" id="tNext" aria-label="Ulasan berikutnya">→</button>
  </div>
</section>

<!-- ===== REVIEW FORM ===== -->
<section class="section-review">
  <div class="review-card">
    <div class="review-heading">
      <h3>Bagaimana Pengalaman Anda?</h3>
      <p>Silahkan berikan rating & ulasan untuk website kami</p>
    </div>

    <form id="homeReviewForm" action="#ulasan-simulasi" method="POST">
      @csrf

      {{-- Input hidden diisi JS --}}
      <input type="hidden" name="emoji" id="emojiInput" value="5">
      <input type="hidden" name="star"  id="starInput"  value="5">

      <div class="review-rating-container">
        <div class="review-emoji-row">
          <span class="review-emoji" data-value="1" title="Sangat Buruk">😞</span>
          <span class="review-emoji" data-value="2" title="Buruk">😕</span>
          <span class="review-emoji" data-value="3" title="Biasa">😊</span>
          <span class="review-emoji" data-value="4" title="Baik">😄</span>
          <span class="review-emoji active" data-value="5" title="Sangat Baik">🤩</span>
        </div>

        <div class="review-stars">
          <button type="button" class="star-btn" data-value="1" aria-label="1 bintang">★</button>
          <button type="button" class="star-btn" data-value="2" aria-label="2 bintang">★</button>
          <button type="button" class="star-btn" data-value="3" aria-label="3 bintang">★</button>
          <button type="button" class="star-btn" data-value="4" aria-label="4 bintang">★</button>
          <button type="button" class="star-btn" data-value="5" aria-label="5 bintang">★</button>
        </div>
      </div>

      <div class="review-form">
        <textarea name="ulasan" id="homeReviewText" class="review-textarea"
                  aria-label="Tuliskan ulasan anda"
                  placeholder="Tuliskan ulasan anda di sini...."></textarea>
        <button type="submit" class="review-submit">Kirim</button>
      </div>
      <p id="reviewFeedback" class="review-feedback" role="status" aria-live="polite"></p>

    </form>

    <p class="review-note">Feedback anda sangat membantu kami menyempurnakan layanan website kami.</p>
  </div>
</section>

@endsection

@push('scripts')
<script>

// Sinkronisasi Star dan Emoji
const stars = document.querySelectorAll('.star-btn');
const emojis = document.querySelectorAll('.review-emoji');
const starInput = document.getElementById('starInput');
const emojiInput = document.getElementById('emojiInput');

function updateRating(value) {
  // Update Stars
  stars.forEach((s, j) => s.classList.toggle('lit', j < value));
  starInput.value = value;

  // Update Emoji
  emojis.forEach(x => x.classList.remove('active'));
  const activeEmoji = document.querySelector(`.review-emoji[data-value="${value}"]`);
  if (activeEmoji) activeEmoji.classList.add('active');
  emojiInput.value = value;
}

// Event Listeners for Stars
stars.forEach((star, i) => {
  star.addEventListener('click', () => updateRating(i + 1));
});

// Event Listeners for Emojis
emojis.forEach(emoji => {
  emoji.addEventListener('click', () => updateRating(emoji.dataset.value));
});

// Set Initial State (5 Bintang)
updateRating(5);

// Carousel Ulasan Pelanggan
const testimonials = [
  { stars: '★★★★★', quote: '"Aplikasinya sangat mudah dipakai! Dijemput tepat waktu dan hasilnya bersih banget."', avatar: 'A', name: 'Andi Pratama', role: 'Pelanggan Demo · Bandung' },
  { stars: '★★★★★', quote: '"Cuci express-nya beneran kilat! Pagi dijemput, sore sudah sampai rumah dalam keadaan hangat dan rapi."', avatar: 'D', name: 'Dewi Lestari', role: 'Pelanggan Demo · Bandung' },
  { stars: '★★★★☆', quote: '"Sneakers putih saya balik kinclong lagi dan parfum pakaiannya lembut tidak menyengat."', avatar: 'S', name: 'Siti Aisyah', role: 'Pelanggan Demo · Bandung' }
];
let currentT = 0;
const tStars = document.getElementById('tStars');
const tQuote = document.getElementById('tQuote');
const tAvatar = document.getElementById('tAvatar');
const tName = document.getElementById('tName');
const tRole = document.getElementById('tRole');
const tDots = document.querySelectorAll('.t-dot');

function renderTestimonial(idx) {
  currentT = (idx + testimonials.length) % testimonials.length;
  const item = testimonials[currentT];
  if (tStars) tStars.textContent = item.stars;
  if (tQuote) tQuote.textContent = item.quote;
  if (tAvatar) tAvatar.textContent = item.avatar;
  if (tName) tName.textContent = item.name;
  if (tRole) tRole.textContent = item.role;
  tDots.forEach((dot, i) => {
    const active = i === currentT;
    dot.classList.toggle('active', active);
    dot.setAttribute('aria-selected', String(active));
  });
}

document.getElementById('tPrev')?.addEventListener('click', () => renderTestimonial(currentT - 1));
document.getElementById('tNext')?.addEventListener('click', () => renderTestimonial(currentT + 1));
tDots.forEach((dot) => {
  dot.addEventListener('click', () => renderTestimonial(Number(dot.dataset.index || 0)));
});

// Validasi & konfirmasi lokal form ulasan landing (mode demo)
document.getElementById('homeReviewForm')?.addEventListener('submit', (e) => {
  e.preventDefault();
  const textEl = document.getElementById('homeReviewText');
  const fb = document.getElementById('reviewFeedback');
  if (!textEl || !fb) return;
  const val = textEl.value.trim();
  if (!val) {
    fb.className = 'review-feedback error';
    fb.textContent = 'Mohon tuliskan ulasan terlebih dahulu sebelum mengirim.';
    textEl.focus();
    return;
  }
  fb.className = 'review-feedback success';
  fb.textContent = `Terima kasih atas ulasan ${starInput.value} bintang Anda (mode simulasi portofolio).`;
  textEl.value = '';
});
</script>
@endpush
