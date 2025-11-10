<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Freelancer Network</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-blue-700 text-white font-sans min-h-screen">
  <?php include __DIR__ . '/nav.php'; ?>

  <!-- Hero -->
  <section class="pt-28 pb-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 items-center gap-6">
        <!-- Image (3-photo slider) -->
      <div class="order-1 md:order-2">
    <div class="relative overflow-hidden animate-fadeIn p-1">
      <div class="relative h-56 sm:h-64 md:h-96 overflow-hidden rounded-lg glass-card">
              <img src="images/coding.jpg" alt="Coding" class="w-full h-64 md:h-96 object-cover slide active rounded-lg" onerror="this.onerror=null;this.src='https://picsum.photos/id/1005/1400/800'">
              <img src="images/design.jpg" alt="Design" class="w-full h-64 md:h-96 object-cover slide rounded-lg" onerror="this.onerror=null;this.src='https://picsum.photos/id/1011/1400/800'">
              <img src="images/writing.jpg" alt="Writing" class="w-full h-64 md:h-96 object-cover slide rounded-lg" onerror="this.onerror=null;this.src='https://picsum.photos/id/1015/1400/800'">
              <div class="absolute inset-0" style="background:linear-gradient(180deg, rgba(0,0,0,0.45), rgba(0,0,0,0.12));"></div>
            <button class="hero-nav left" data-action="prev" style="left:0.5rem;">‹</button>
            <button class="hero-nav right" data-action="next" style="right:0.5rem;">›</button>
            <div class="hero-controls" id="heroImageDots" style="bottom:0.75rem"></div>
          </div>
        </div>
      </div>

      <!-- About (left on desktop) -->
      <div class="order-2 md:order-1 text-left md:pr-8">
        <div class="bg-white/10 backdrop-blur-sm p-6 rounded-lg border border-white/10">
          <h2 class="text-2xl md:text-3xl font-bold mb-3 hero-title">Tentang Campus Freelancer Network</h2>
          <p class="text-blue-100 mb-3">Platform yang menghubungkan mahasiswa berbakat di bidang desain, penulisan, dan coding dengan klien yang membutuhkan jasa profesional. Kami membantu membangun portofolio dan pengalaman nyata bagi mahasiswa.</p>
          <p class="text-blue-100 mb-4">Tujuan kami adalah menciptakan ekosistem kolaboratif di mana talent kampus dapat ditemukan dan dipercaya.</p>

          <ul class="list-disc list-inside text-gray-400 mb-4">
            <li>Pendaftaran mudah untuk mahasiswa</li>
            <li>Database transparan dan mudah dicari</li>
            <li>Infografis untuk melihat tren & keahlian</li>
          </ul>

          <div class="flex flex-col sm:flex-row gap-3">
            <a href="about.php">
              <button type="button" class="bg-white text-blue-700 px-4 py-2 rounded-lg font-semibold hover:bg-blue-50 transition w-full sm:w-auto">Selengkapnya</button>
            </a>
            <a href="daftar.php">
              <button type="button" class="bg-white text-blue-700 px-6 py-2 rounded-lg font-semibold hover:bg-blue-50 transition w-full sm:w-auto">Daftarkan Sekarang</button>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Fitur -->
  <section class="grid grid-cols-1 md:grid-cols-3 gap-6 px-10 pb-20">
  <div class="bg-white/10 border border-white/10 p-6 rounded-lg shadow-md hover:scale-105 transition transform-gpu motion-safe:transition-all flex flex-col justify-between">
      <div>
  <h3 class="text-xl font-bold mb-3">📞 Butuh Bantuan atau Pesanan?</h3>
  <p class="text-blue-100 mb-6">Hubungi tim kami untuk konsultasi kebutuhan proyekmu — cepat, ramah, dan gratis.</p>
      </div>
  <a href="about.php" class="mt-4 w-full py-2 bg-white text-blue-700 rounded-lg font-semibold hover:bg-blue-50 transition text-center">Hubungi Sekarang</a>
    </div>
    <div class="bg-white/10 border border-white/10 p-6 rounded-lg shadow-md hover:scale-105 transition flex flex-col justify-between">
      <div>
  <h3 class="text-xl font-bold mb-3">📊 Statistik Freelancer</h3>
  <p class="text-blue-100 mb-6">Lihat tren bidang yang paling banyak diminati oleh mahasiswa freelancer.</p>
      </div>
  <a href="infografis.php" class="mt-4 w-full py-2 bg-white text-blue-700 rounded-lg font-semibold hover:bg-blue-50 transition text-center">Infografis</a>
    </div>
    <div class="bg-white/10 border border-white/10 p-6 rounded-lg shadow-md hover:scale-105 transition flex flex-col justify-between">
      <div>
  <h3 class="text-xl font-bold mb-3">🧠 Berbagi Keahlian</h3>
  <p class="text-blue-100 mb-6">Bergabung dalam komunitas mahasiswa produktif dan inspiratif.</p>
      </div>
  <a href="database.php" class="mt-4 w-full py-2 bg-white text-blue-700 rounded-lg font-semibold hover:bg-blue-50 transition text-center">Database</a>
    </div>
  </section>

  <footer class="text-center py-6 bg-blue-900 text-blue-100 mt-12">
    © 2025 Campus Freelancer Network
  </footer>
  <script>
    (function(){
      const slides = document.querySelectorAll('.slide');
      if (!slides.length) return;
      const dotsContainer = document.getElementById('heroImageDots');
      let cur = 0, t;
      function show(i){
        slides.forEach((s,idx)=> s.classList.toggle('active', idx===i));
        [...dotsContainer.children].forEach((d,idx)=> d.classList.toggle('active', idx===i));
        cur = i;
      }
      slides.forEach((_,i)=>{
        const d = document.createElement('div'); d.className='hero-dot'+(i===0?' active':''); d.onclick=()=>{ clearInterval(t); show(i); start(); };
        dotsContainer.appendChild(d);
      });
      document.querySelectorAll('.hero-nav').forEach(btn=> btn.addEventListener('click', ()=>{
        clearInterval(t);
        if (btn.dataset.action==='prev') show((cur-1+slides.length)%slides.length); else show((cur+1)%slides.length);
        start();
      }));
      function start(){ t = setInterval(()=> show((cur+1)%slides.length), 4000); }
      start();
    })();

    
  </script>
</body>
</html>