<?php
// ... (Kode PHP yang sudah ada) ...
// require_once 'config.php'; // Pastikan ini sudah ada
// ...

// --- BLOK PENANGANAN STATUS HAPUS BARU ---
$alert_message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'deleted') {
        $alert_message = 'Data berhasil dihapus.';
    } elseif ($_GET['status'] == 'error' && isset($_GET['msg'])) {
        $error_details = urldecode($_GET['msg']);
        // Pesan Gagal Hapus:
        $alert_message = 'Gagal menghapus data: ' . htmlspecialchars($error_details);
    } elseif ($_GET['status'] == 'error') {
        // Pesan Gagal Hapus ID invalid
        $alert_message = 'Gagal menghapus data: ID data tidak ditemukan atau tidak valid.';
    }
    // Hapus parameter status dari URL setelah ditampilkan (opsional, tapi disarankan)
    // header('Location: database.php'); // Jangan gunakan ini karena bisa menyebabkan redirect loop
}
// --- AKHIR BLOK PENANGANAN STATUS HAPUS BARU ---

// Ambil data dari database...
// ...
ini_set('display_errors', 1); 
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'config.php'; 
if ($conn->connect_error) {
    die("Fatal Error Koneksi: " . $conn->connect_error);
}

$sql = "SELECT id, nama, email, nim, universitas, phone, portfolio, deskripsi, bidang, photo, created_at FROM freelancers ORDER BY created_at DESC";
$result = $conn->query($sql);


$freelancers = []; // Inisialisasi variabel $freelancers
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $row['bidang'] = json_decode($row['bidang'] ?? '[]', true);
        if (!is_array($row['bidang'])) $row['bidang'] = [];
        $freelancers[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Database Freelancer - Campus Freelancer Network</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<body class="bg-blue-700 text-white font-sans min-h-screen flex flex-col">
<body class="bg-gradient-to-b from-blue-800 via-blue-700 to-blue-600 text-white font-sans min-h-screen flex flex-col">

  <?php include __DIR__ . '/nav.php'; ?>

  <!-- Section: Gallery -->
  <?php if (isset($_GET['deleted'])): ?>
    <?php if ($_GET['deleted'] == '1'): ?>
      <div id="statusBanner" class="max-w-7xl mx-auto mt-6 p-4 rounded-lg bg-green-600 text-white">Data freelancer berhasil dihapus. <button onclick="document.getElementById('statusBanner').remove()" class="ml-4 underline">Tutup</button></div>
    <?php else: ?>
      <div id="statusBanner" class="max-w-7xl mx-auto mt-6 p-4 rounded-lg bg-red-600 text-white">Gagal menghapus data. <?php if (!empty($_GET['error'])) echo htmlspecialchars($_GET['error']); ?> <button onclick="document.getElementById('statusBanner').remove()" class="ml-4 underline">Tutup</button></div>
    <?php endif; ?>
  <?php endif; ?>
  <main class="w-full max-w-7xl mx-auto pt-28 p-4 flex-grow">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-3xl font-bold text-white-800">Database Freelancer Mahasiswa</h2>
      <div class="text-sm text-white-600">Total: <strong><?= count($freelancers) ?></strong></div>
    </div>

    <?php if (count($freelancers) === 0): ?>
      <div class="p-8 bg-gray-50 rounded-lg text-center text-gray-600">Belum ada freelancer terdaftar.</div>
    <?php else: ?>
      <!-- Masonry-like columns (CSS columns for simplicity) -->
      <div class="columns-1 sm:columns-2 lg:columns-3 gap-4 space-y-4 masonry">
        <?php foreach ($freelancers as $f):
          $bidangArr = is_array($f['bidang']) ? $f['bidang'] : (empty($f['bidang'])?[]:explode(',', $f['bidang']));
          $photoUrl = (!empty($f['photo']) ? 'data/uploads/' . basename($f['photo']) : null);
          $displayName = htmlspecialchars($f['nama'] ?? 'Tidak diketahui');
        ?>
        <article class="break-inside-avoid rounded-lg overflow-hidden bg-white shadow-md gallery-article relative">
          <?php if ($photoUrl && file_exists(__DIR__ . '/' . $photoUrl)): ?>
              <div class="gallery-img-wrap block relative">
                <a href="#" onclick="openPhotoModal('<?= $photoUrl ?>', '<?= addslashes($displayName) ?>'); return false;">
                  <img src="<?= $photoUrl ?>" alt="<?= $displayName ?>" class="gallery-img">
                </a>
              </div>
          <?php else: ?>
            <div class="w-full bg-gray-100 flex items-center justify-center text-gray-500" style="height:280px;">No Photo</div>
          <?php endif; ?>

          <div class="p-4">
            <div class="flex items-start justify-between">
              <div>
                <h3 class="text-lg font-semibold text-gray-800"><?= $displayName ?></h3>
                <div class="text-sm text-gray-500"><?= htmlspecialchars($f['universitas'] ?? ''); ?></div>
              </div>
              <div class="text-xs text-gray-400"><?= htmlspecialchars(date('d M Y', strtotime($f['created_at'] ?? 'now'))); ?></div>
            </div>

            <p class="mt-3 text-sm text-gray-600 line-clamp-3"><?= htmlspecialchars($f['deskripsi'] ?? ''); ?></p>

            <div class="mt-4 flex flex-wrap gap-2">
              <?php foreach ($bidangArr as $b): if(trim($b)==='') continue; ?>
                <span class="text-xs px-2 py-1 bg-gray-100 text-gray-700 rounded-full"><?= htmlspecialchars(trim($b)); ?></span>
              <?php endforeach; ?>
            </div>

            <div class="mt-4 flex items-center justify-between">
              <div class="flex items-center gap-3">
                <?php if (!empty($f['portfolio'])): ?>
                  <a href="#" onclick="openPortfolioModal('<?= htmlspecialchars($f['portfolio']) ?>'); return false;" class="text-sm text-blue-600 hover:underline">Lihat Portofolio</a>
                <?php endif; ?>
              </div>

              <div class="flex items-center gap-2">
                <?php if (!empty($f['phone'])): ?>
                  <a href="https://wa.me/<?= rawurlencode(preg_replace('/[^0-9]/','',$f['phone'])) ?>" target="_blank" class="text-sm px-3 py-1 rounded bg-green-600 text-white">Hubungi</a>
                <?php else: ?>
                  <span class="text-sm px-3 py-1 rounded bg-gray-200 text-gray-600">No Contact</span>
                <?php endif; ?>
                
                <!-- Delete action (form POST) -->
                <form method="post" action="delete.php" onsubmit="return confirm('Yakin ingin menghapus freelancer ini? Tindakan tidak dapat dibatalkan.');" style="display:inline;">
                  <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                  <button type="submit" class="text-sm px-3 py-1 rounded bg-red-600 hover:bg-red-700 text-white">Hapus</button>
                </form>
              </div>
            </div>
            
            <!-- overlay CTA -->
          
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    </section>

  </main>

    <!-- Modal for portfolio preview -->
    <div id="portfolioModal" style="display:none; position:fixed; inset:0; z-index:60; background:rgba(0,0,0,0.85);" class="flex items-center justify-center">
      <div style="position:absolute;top:2rem;left:2rem;z-index:61;">
        <button onclick="closePortfolioModal()" class="px-5 py-2 bg-white text-gray-800 rounded shadow hover:bg-gray-200 text-base font-semibold">Kembali</button>
      </div>
      <div style="max-width:90vw; max-height:90vh; position:relative; display:flex; flex-direction:column; align-items:center; justify-content:center;">
        <div id="portfolioFrameWrap" style="padding:1rem; background:linear-gradient(135deg,#e0e7ef 0%,#f3f4f6 100%); border-radius:1.5rem; box-shadow:0 8px 32px rgba(0,0,0,0.18); border:6px solid #60a5fa; display:inline-block;">
          <iframe id="portfolioIframe" src="" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen style="width:70vw; height:70vh; border-radius:1rem; border:4px solid #fff; box-shadow:0 4px 18px rgba(59,130,246,0.18); background:#fff;" frameborder="0"></iframe>
          <div id="portfolioBlocked" style="display:none; text-align:center; padding:2rem;">
            <div class="text-lg text-gray-700 mb-4">Portofolio tidak bisa ditampilkan di sini.</div>
            <button onclick="window.open(window.lastPortfolioUrl,'_blank');" class="px-5 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700 text-base font-semibold">Buka di Tab Baru</button>
          </div>
        </div>
      </div>
    </div>

    <script>
      window.lastPortfolioUrl = '';
      function openPortfolioModal(url) {
        window.lastPortfolioUrl = url;
        document.getElementById('portfolioBlocked').style.display = 'none';
        var iframe = document.getElementById('portfolioIframe');
        iframe.style.display = 'none';
        document.getElementById('portfolioModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';

        // Fetch metadata preview from server
        fetch('preview.php?url=' + encodeURIComponent(url))
          .then(r => r.json())
          .then(data => {
            if (!data || data.error) {
              document.getElementById('portfolioBlocked').style.display = 'block';
              return;
            }

            // If not blocked by X-Frame and looks embeddable (Vimeo or same-origin), try iframe
            if (!data.blocked_by_xframe) {
              var embedUrl = url;
              try {
                var u = new URL(url);
                var host = u.hostname.replace('www.','');
                if (host.indexOf('youtube.com') !== -1) {
                  var v = u.searchParams.get('v');
                  if (v) embedUrl = 'https://www.youtube-nocookie.com/embed/' + v + '?rel=0';
                } else if (host.indexOf('youtu.be') !== -1) {
                  var vid = u.pathname.split('/').pop();
                  if (vid) embedUrl = 'https://www.youtube-nocookie.com/embed/' + vid + '?rel=0';
                } else if (host.indexOf('vimeo.com') !== -1) {
                  var vid = u.pathname.split('/').pop();
                  if (vid) embedUrl = 'https://player.vimeo.com/video/' + vid;
                }
              } catch(e) {}

              iframe.src = embedUrl;
              iframe.style.display = '';
              iframe.onload = function(){ document.getElementById('portfolioBlocked').style.display = 'none'; };
              setTimeout(function(){ if (iframe.style.display === '') { /* allow time to load */ } }, 500);
              return;
            }

            // Blocked by X-Frame: show a temporary preview card (don't remove iframe DOM)
            var wrap = document.getElementById('portfolioFrameWrap');
            // remove any previous preview card
            var existingPreview = document.getElementById('portfolioPreviewCard');
            if (existingPreview) existingPreview.remove();
            // hide iframe, we'll show the preview card instead
            iframe.style.display = 'none';
            document.getElementById('portfolioBlocked').style.display = 'none';
            var card = document.createElement('div');
            card.id = 'portfolioPreviewCard';
            card.style.padding = '1rem';
            card.style.background = '#fff';
            card.style.borderRadius = '0.75rem';
            card.style.maxWidth = '70vw';
            card.style.boxShadow = '0 6px 24px rgba(0,0,0,0.12)';
            card.innerHTML = `
              <div style="display:flex;gap:1rem;align-items:center;">
                ${data.meta.image ? `<img src="${data.meta.image}" style="width:160px;height:90px;object-fit:cover;border-radius:6px;">` : ''}
                <div style="flex:1">
                  <div style="font-weight:600;color:#0f172a;margin-bottom:6px;">${data.meta.title ? data.meta.title : 'Preview'}</div>
                  <div style="color:#475569;font-size:0.95rem;">${data.meta.description ? data.meta.description : ''}</div>
                  <div style="margin-top:10px;text-align:left;"><button onclick="window.open(window.lastPortfolioUrl,'_blank');" class="px-4 py-2 bg-blue-600 text-white rounded">Buka di Tab Baru</button></div>
                </div>
              </div>
            `;
            wrap.appendChild(card);
          })
          .catch(()=>{
            document.getElementById('portfolioBlocked').style.display = 'block';
          });
      }
      function closePortfolioModal() {
        document.getElementById('portfolioModal').style.display = 'none';
        var iframe = document.getElementById('portfolioIframe');
        // clear iframe src and onload handler
        if (iframe) {
          iframe.src = '';
          iframe.onload = null;
          // hide iframe by default; will be shown again when needed
          iframe.style.display = 'none';
        }
        // remove any temporary preview card
        var existingPreview = document.getElementById('portfolioPreviewCard');
        if (existingPreview) existingPreview.remove();
        // ensure blocked message hidden
        var blocked = document.getElementById('portfolioBlocked');
        if (blocked) blocked.style.display = 'none';
        document.body.style.overflow = '';
      }
    </script>
    <!-- Modal for photo preview -->
    <div id="photoModal" style="display:none; position:fixed; inset:0; z-index:50; background:rgba(0,0,0,0.85);" class="flex items-center justify-center">
      <div style="position:absolute;top:2rem;left:2rem;z-index:51;">
        <button onclick="closePhotoModal()" class="px-5 py-2 bg-white text-gray-800 rounded shadow hover:bg-gray-200 text-base font-semibold">Kembali</button>
      </div>
      <div style="max-width:90vw; max-height:90vh; position:relative; display:flex; flex-direction:column; align-items:center; justify-content:center;">
        <div style="padding:1rem; background:linear-gradient(135deg,#e0e7ef 0%,#f3f4f6 100%); border-radius:1.5rem; box-shadow:0 8px 32px rgba(0,0,0,0.18); border:6px solid #60a5fa; display:inline-block;">
          <img id="modalImg" src="" alt="Preview" style="max-width:70vw;max-height:70vh;border-radius:1rem;box-shadow:0 4px 18px rgba(59,130,246,0.18); border:4px solid #fff;">
        </div>
        <div id="modalCaption" class="mt-4 text-center text-white font-semibold text-lg"></div>
      </div>
    </div>

   

    <script>
      function openPhotoModal(url, caption) {
        document.getElementById('modalImg').src = url;
        document.getElementById('modalCaption').textContent = caption;
        document.getElementById('photoModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
      }
      function closePhotoModal() {
        document.getElementById('photoModal').style.display = 'none';
        document.getElementById('modalImg').src = '';
        document.body.style.overflow = '';
      }
    </script>
  <footer class="text-center py-6 bg-blue-900 text-blue-100 mt-auto">
  <footer class="text-center py-6 text-blue-100 mt-auto">
    © 2025 Campus Freelancer Network
  </footer>

  <!-- DataTables -->
   
  <script>
    $(document).ready(function() {
      
      <?php if (count($freelancers) > 0): ?> 
        $('#freelancerTable').DataTable({
          pageLength: 10,
          language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            paginate: {
              first: "Awal", last: "Akhir", next: "›", previous: "‹"
            },
            zeroRecords: "Tidak ada hasil ditemukan"
          }
        });
      <?php endif; ?>
      
    });
  </script>
    <!-- Using simple form POST for delete (no AJAX) -->
</body>
</html>