<?php
// Shared responsive navbar for Campus Freelancer Network
$wa_number = getenv('WA_HELP_NUMBER') ?: '6285603738266';
$wa_message = rawurlencode('Halo, saya butuh bantuan dengan Campus Freelancer Network.');
$current_page = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<nav class="bg-white/95 text-blue-700 shadow-md fixed top-4 left-1/2 transform -translate-x-1/2 w-11/12 md:w-10/12 rounded-xl z-50">
  <div class="max-w-6xl mx-auto px-4 md:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">
      <div class="flex items-center gap-3">
        <a href="index.php" class="flex items-center gap-3">
          <img src="images/graduate.png" alt="CampusFreelancer Icon" class="h-12 w-12 sm:h-16 sm:w-16 md:h-20 md:w-20 inline-block align-middle mr-1">
          <h1 class="text-xl md:text-2xl font-bold text-blue-700 inline-block align-middle">CampusFreelancer</h1>
        </a>
      </div>

      <!-- Desktop links -->
      <div class="hidden md:flex items-center gap-6">
        <a href="index.php" class="text-blue-700 hover:text-blue-900 font-semibold <?php echo ($current_page==='index.php')?'underline':''; ?>">Beranda</a>
        <?php if ($current_page !== 'index.php'): ?>
          <a href="about.php" class="text-blue-700 hover:text-blue-900 font-semibold <?php echo ($current_page==='about.php')?'underline':''; ?>">About</a>
          <a href="infografis.php" class="text-blue-700 hover:text-blue-900 <?php echo ($current_page==='infografis.php')?'underline':''; ?>">Infografis</a>
          <a href="daftar.php" class="text-blue-700 hover:text-blue-900 <?php echo ($current_page==='daftar.php')?'underline':''; ?>">Daftar</a>
          <a href="database.php" class="text-blue-700 hover:text-blue-900 <?php echo ($current_page==='database.php')?'underline':''; ?>">Database</a>
        <?php endif; ?>
      </div>

      <!-- Mobile hamburger -->
      <div class="md:hidden flex items-center">
        <button id="navToggle" aria-label="Toggle menu" aria-expanded="false" class="p-2 rounded-md text-blue-700 hover:bg-blue-100">
          <svg id="hamburgerIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobileMenu" class="md:hidden mt-2 pb-4 overflow-hidden max-h-0 transition-all duration-300">
      <a href="index.php" class="block px-3 py-2 rounded-md text-blue-700 hover:bg-blue-50 <?php echo ($current_page==='index.php')?'underline':''; ?>">Beranda</a>
      <?php if ($current_page !== 'index.php'): ?>
        <a href="about.php" class="block px-3 py-2 rounded-md text-blue-700 hover:bg-blue-50 <?php echo ($current_page==='about.php')?'underline':''; ?>">About</a>
        <a href="infografis.php" class="block px-3 py-2 rounded-md text-blue-700 hover:bg-blue-50 <?php echo ($current_page==='infografis.php')?'underline':''; ?>">Infografis</a>
        <a href="daftar.php" class="block px-3 py-2 rounded-md text-blue-700 hover:bg-blue-50 <?php echo ($current_page==='daftar.php')?'underline':''; ?>">Daftar</a>
        <a href="database.php" class="block px-3 py-2 rounded-md text-blue-700 hover:bg-blue-50 <?php echo ($current_page==='database.php')?'underline':''; ?>">Database</a>
      <?php endif; ?>
      <div class="border-t border-white/20 mt-2 pt-2">
        <a href="https://wa.me/<?php echo $wa_number; ?>?text=<?php echo $wa_message; ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 px-3 py-2 text-blue-700 hover:bg-blue-50">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-green-500"><path d="M20.52 3.48A11.9 11.9 0 0012 .5C6.21.5 1.5 5.21 1.5 11c0 1.95.5 3.85 1.46 5.53L1 23l6.72-1.76A11.9 11.9 0 0012 22.5c5.79 0 10.5-4.71 10.5-10.5 0-1.99-.59-3.83-1.98-5.52zM12 20.5c-1.08 0-2.14-.22-3.12-.65l-.22-.1-3.99 1.05 1.07-3.9-.13-.25A8.38 8.38 0 013 11c0-4.66 3.84-8.5 8.5-8.5s8.5 3.84 8.5 8.5-3.84 8.5-8.5 8.5zm4.43-6.97c-.24-.12-1.42-.7-1.64-.78-.22-.09-.38-.12-.54.12-.16.24-.62.78-.76.94-.14.16-.29.18-.53.06-.24-.12-1.01-.37-1.92-1.18-.71-.63-1.19-1.41-1.33-1.65-.14-.24-.02-.37.1-.49.1-.1.24-.27.36-.4.12-.12.16-.21.24-.36.08-.16.04-.29-.02-.41-.06-.12-.54-1.3-.74-1.78-.2-.47-.41-.41-.56-.41-.15 0-.33-.02-.51-.02s-.41.06-.63.29c-.22.24-.86.84-.86 2.05 0 1.21.88 2.38 1.01 2.55.12.16 1.75 2.67 4.24 3.74 2.48 1.07 2.48.71 2.92.67.44-.04 1.42-.58 1.62-1.14.2-.56.2-1.03.14-1.14-.06-.12-.24-.18-.48-.3z"/></svg>
          <span class="text-sm">Hubungi via WhatsApp</span>
        </a>
      </div>
    </div>
  </div>
</nav>
<script>
  // Mobile menu toggle (centralized in nav.php so every page works)
  (function(){
    const btn = document.getElementById('navToggle');
    const menu = document.getElementById('mobileMenu');
    const icon = document.getElementById('hamburgerIcon');
    if (!btn || !menu || !icon) return;
    function openMenu(){
      btn.setAttribute('aria-expanded','true');
      menu.style.maxHeight = menu.scrollHeight + 'px';
      icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />';
    }
    function closeMenu(){
      btn.setAttribute('aria-expanded','false');
      menu.style.maxHeight = '0px';
      icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />';
    }
    // ensure initial state
    menu.style.maxHeight = '0px';
    btn.addEventListener('click', ()=>{
      const expanded = btn.getAttribute('aria-expanded') === 'true';
      if (expanded) closeMenu(); else openMenu();
    });
    window.addEventListener('resize', ()=>{
      if (window.innerWidth >= 768){
        menu.style.maxHeight = null;
        btn.setAttribute('aria-expanded','false');
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />';
      } else {
        menu.style.maxHeight = '0px';
      }
    });
  })();
</script>
