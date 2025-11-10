<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php'; 

// Cek koneksi
if ($conn->connect_error) {
    die("Error Koneksi: " . $conn->connect_error);
}


$sql = "SELECT bidang, provinsi, lat, lng, nama FROM freelancers"; 
$result = $conn->query($sql);

// Statistik
$statBidang = [];
$statProvinsi = [];
$freelancerMarkers = [];
$freelancers = []; // Inisialisasi variabel untuk menampung hasil query

if ($result && $result->num_rows > 0) {
    while($f = $result->fetch_assoc()) {
        
     
        $bidangs = json_decode($f['bidang'] ?? '[]', true);
        if (!is_array($bidangs)) $bidangs = []; // Fallback jika decode gagal
        
        //BIDANG 
        foreach (array_filter($bidangs) as $b) {
            $b = trim($b);
            if ($b === '') continue;
            $statBidang[$b] = ($statBidang[$b] ?? 0) + 1;
        }

        //PENGHITUNGAN PROVINSI
        if (!empty($f['provinsi'])) {
            $p = $f['provinsi'];
            $statProvinsi[$p] = ($statProvinsi[$p] ?? 0) + 1;
        }

        //PETA
        if (!empty($f['lat']) && !empty($f['lng'])) {
            $freelancerMarkers[] = [
                'nama' => $f['nama'] ?? 'Freelancer',
                'lat' => (float)$f['lat'],
                'lng' => (float)$f['lng'],
                'bidang' => $bidangs
            ];
        }
    }
}
$conn->close();


$labelsBidang = json_encode(array_keys($statBidang));
$valuesBidang = json_encode(array_values($statBidang));
$labelsProv = json_encode(array_keys($statProvinsi));
$valuesProv = json_encode(array_values($statProvinsi));
$freelancerMarkersJson = json_encode($freelancerMarkers);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Infografis Freelancer - Campus Freelancer Network</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.highcharts.com/highcharts.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body class="bg-blue-700 text-white font-sans">
  <?php include __DIR__ . '/nav.php'; ?>

  <main class="max-w-5xl mx-auto pt-28 px-4 sm:px-6 lg:px-8">
    <section class="mt-6 p-6 rounded-2xl shadow-xl bg-white/10">
      <h2 class="text-3xl font-bold mb-6 text-center text-white-100">Statistik Freelancer Berdasarkan Bidang</h2>
      <div id="grafikBidang" class="w-full h-96"></div>
    </section>

    <section class="mt-8 p-6 rounded-2xl shadow-xl bg-white/10">
      <h2 class="text-3xl font-bold mb-6 text-center text-blue-100">Peta Persebaran Kampus Freelancer</h2>
      <div id="map" class="w-full h-96 rounded-lg"></div>
    </section>
  </main>

  <footer class="text-center py-6 bg-blue-900 text-blue-100 mt-12">© 2025 Campus Freelancer Network</footer>
<script>
    // Data PHP 
    const bidangLabels = <?= $labelsBidang ?>;
    const bidangValues = <?= $valuesBidang ?>;
    const provLabels = <?= $labelsProv ?>;
    const provValues = <?= $valuesProv ?>;
    const freelancerMarkers = <?= $freelancerMarkersJson ?>;

   
    const formatSeriesData = (values) => values.map(v => parseInt(v));

    // Chart Bidang
    const bidangDataFormatted = formatSeriesData(bidangValues);

    if (bidangLabels.length > 0) {
      Highcharts.chart('grafikBidang', {
        chart: {type: 'column', backgroundColor: '#ffffff'},
        title: {text: 'Distribusi Freelancer per Bidang', style: {color: '#111827'}},
        xAxis: {categories: bidangLabels, labels: {style: {color: '#111827'}}, title: {text: 'Bidang Keahlian', style: {color: '#111827'}}},
        yAxis: {min: 0, title: {text: 'Jumlah Freelancer', style: {color: '#111827'}}, labels: {style: {color: '#111827'}}, gridLineColor: '#e5e7eb'},
        series: [{name: 'Jumlah', data: bidangDataFormatted, color: '#0f2c7b'}], // Menggunakan warna utama proyek Anda
        legend: {itemStyle: {color: '#111827'}}
      });
    } else {
      document.getElementById('grafikBidang').innerHTML = '<div class="text-center text-xl text-gray-400 p-10">Belum ada data bidang keahlian untuk ditampilkan. Coba isi formulir pendaftaran!</div>';
    }


    // ===========================================
    // PROVINSI CHART 
    

    /*
    const provContainer = document.getElementById('grafikProvinsi');
    if (provLabels.length) {
      Highcharts.chart('grafikProvinsi', {
        // ... (Logika chart pie) ...
      });
    } else if (provContainer) {
      provContainer.innerHTML = '<div class="text-center text-xl text-gray-400 p-10">Data provinsi belum tersedia di database.</div>';
    }
    */
    
    
    //MAP
    var map = L.map('map').setView([-2.5489, 118.0149], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 18}).addTo(map);

    //Data kampus 
    const kampusData = [
  { nama: "Universitas Indonesia", lat: -6.3628, lon: 106.8267 },
  { nama: "Universitas Kebangsaan Republik Indonesia", lat: -6.927163, lon: 107.626359, prov: 'Jawa Barat' },,
  { nama: "Institut Teknologi Bandung", lat: -6.8915, lon: 107.6107, prov: 'Jawa Barat' },
  { nama: "Universitas Padjadjaran", lat: -6.9753, lon: 107.6304, prov: 'Jawa Barat' },
  { nama: "Universitas Airlangga", lat: -7.2720, lon: 112.7940 }
  
    ];

    // Tambahkan marker kampus
    kampusData.forEach(k => {
L.circleMarker([k.lat, k.lon], {
      radius: 8, 
      color: '#FF0000', 
      fillColor: '#FF0000', 
      fillOpacity: 0.8
  }).addTo(map).bindPopup("<b>" + k.nama + "</b><br>" + (k.prov ? k.prov : ''));
});

    // Tambahkan marker dari data freelancer (database)
    freelancerMarkers.forEach(f => {
      L.marker([f.lat, f.lng], {icon: L.divIcon({className: 'custom-marker', html: '<div style="background-color:#0f2c7b; color:white; padding: 4px 8px; border-radius: 5px; font-weight: bold; font-size: 12px;">F</div>', iconSize: [30, 30], iconAnchor: [15, 30]})})
        .addTo(map)
        .bindPopup('<b>' + (f.nama || 'Freelancer') + '</b><br>' + (f.bidang || []).join(', '));
    });

    // Sesuaikan view peta jika ada marker freelancer
    if (freelancerMarkers.length > 0) {
      const group = new L.featureGroup(freelancerMarkers.map(f => L.marker([f.lat, f.lng])));
      map.fitBounds(group.getBounds().pad(0.5)); // Zoom agar semua marker terlihat
    }
</script>
</body>
</html>
