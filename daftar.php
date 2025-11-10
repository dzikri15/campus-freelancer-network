<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'config.php';

// Pastikan koneksi database berhasil sebelum melanjutkan
if (!isset($conn) || $conn->connect_error) {
    die("Koneksi Database Gagal: " . ($conn->connect_error ?? 'Tidak ada koneksi'));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Ambil dan Proses Input
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $nim = $_POST['nim'] ?? ''; // Menggunakan 'nim' sesuai nama kolom
    $universitas = $_POST['universitas'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $portfolio = $_POST['portfolio'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    
    // Proses Bidang Keahlian: Gabungkan checkbox dan input "Lainnya"
    $bidang = $_POST['bidang'] ?? [];
    $bidang_other = trim($_POST['bidang_other'] ?? '');

    if (!empty($bidang_other)) $bidang[] = $bidang_other;
    $bidang = array_values(array_filter($bidang, function($v) { return trim($v) !== ''; })); // Filter nilai kosong
    
    // Karena kolom di database Anda adalah JSON, kita langsung encode ke JSON.
    $bidang_value = json_encode($bidang);
    
    // Jika JSON encode gagal, default ke string kosong
    if ($bidang_value === false) $bidang_value = '[]'; 

    // --- Validasi server-side tambahan untuk mencegah pelanggaran constraint DB ---
    // Pastikan minimal satu bidang keahlian dipilih/diisi
    if (!is_array($bidang) || count($bidang) === 0) {
        echo "<script>alert('Harap memilih minimal satu bidang keahlian.'); window.location='daftar.php';</script>";
        exit;
    }

    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Alamat email tidak valid.'); window.location='daftar.php';</script>";
        exit;
    }

    // Validasi NIM: umum NIM hanya angka; sesuaikan aturan jika kampus Anda pakai format berbeda
    $nim_clean = preg_replace('/\s+/', '', $nim);
    if (!preg_match('/^[0-9]{4,20}$/', $nim_clean)) {
        echo "<script>alert('NIM harus berupa angka (4-20 digit).'); window.location='daftar.php';</script>";
        exit;
    }
    // Gunakan nim yang sudah dibersihkan
    $nim = $nim_clean;

    // Validasi portfolio (jika diisi)
    if (!empty($portfolio) && !filter_var($portfolio, FILTER_VALIDATE_URL)) {
        echo "<script>alert('URL portfolio tidak valid. Gunakan format lengkap termasuk https://'); window.location='daftar.php';</script>";
        exit;
    }


    // 2. Handle File Upload
    $photoFilename = '';
    $uploadDir = __DIR__ . '/data/uploads/';
    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        // Batasi ukuran file (misal 2MB)
        if ($_FILES['photo']['size'] > 2000000) { 
            echo "<script>alert('Gagal menyimpan: Ukuran file terlalu besar (Maks 2MB).'); window.location='daftar.php';</script>";
            exit;
        }

        $photoFilename = uniqid('photo_') . '.' . $ext;
        $target = $uploadDir . $photoFilename;
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            // Jika upload gagal, kosongkan nama file dan berikan notifikasi
            $photoFilename = '';
            echo "<script>alert('Peringatan: Pendaftaran berhasil, tapi gagal mengunggah foto.');</script>";
        }
    }


    // 3. Keamanan: Escape semua input untuk SQL Injection (tetap penting untuk fallback)
    $esc = function($v) use ($conn) { 
        return method_exists($conn, 'real_escape_string') ? $conn->real_escape_string($v) : addslashes($v); 
    };
    $nama_sql = $esc($nama);
    $email_sql = $esc($email);
    $nim_sql = $esc($nim);
    $universitas_sql = $esc($universitas);
    $phone_sql = $esc($phone);
    $portfolio_sql = $esc($portfolio);
    $deskripsi_sql = $esc($deskripsi);
    // Untuk parameter prepared statement jangan lakukan escaping manual pada JSON;
    // passing nilai JSON asli agar CHECK (json_valid(...)) di DB tidak gagal karena double-escape.
    $bidang_value_sql = $bidang_value; // gunakan JSON asli (tidak di-escape)
    $photoFilename_sql = $esc($photoFilename);


    // 4. Cek duplikat NIM
    $duplicate = false;
    // Menggunakan Prepared Statement (lebih aman dan disarankan)
    if ($stmt = $conn->prepare('SELECT id FROM freelancers WHERE nim = ? LIMIT 1')) {
        $stmt->bind_param('s', $nim_sql);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) $duplicate = true;
        $stmt->close();
    } else {
        // Fallback jika prepared statement gagal (misalnya PDO wrapper)
        $res = $conn->query("SELECT id FROM freelancers WHERE nim = '" . $nim_sql . "' LIMIT 1");
        if ($res && method_exists($res, 'fetch_assoc')) {
            $row = $res->fetch_assoc();
            if ($row) $duplicate = true;
        }
    }

    if ($duplicate) {
        // Hapus file foto jika duplikat
        if (!empty($photoFilename) && file_exists($uploadDir . $photoFilename)) {
            @unlink($uploadDir . $photoFilename);
        }
        $conn->close();
        echo "<script>alert('NIM/NPM sudah terdaftar. Jika Anda yakin ini kesalahan, hubungi admin.'); window.location='daftar.php';</script>";
        exit;
    }

        // 4.1 Cek duplikat EMAIL juga
        $duplicateEmail = false;
        if (isset($conn) && $conn instanceof mysqli) {
            $stmt2 = $conn->prepare('SELECT id FROM freelancers WHERE email = ? LIMIT 1');
            if ($stmt2) {
                $stmt2->bind_param('s', $email_sql);
                $stmt2->execute();
                $stmt2->store_result();
                if ($stmt2->num_rows > 0) $duplicateEmail = true;
                $stmt2->close();
            }
        } else {
            $safeEmail = method_exists($conn, 'real_escape_string') ? $conn->real_escape_string($email_sql) : addslashes($email_sql);
            $res2 = $conn->query("SELECT id FROM freelancers WHERE email = '" . $safeEmail . "' LIMIT 1");
            if ($res2 && method_exists($res2, 'fetch_assoc')) {
                $row2 = $res2->fetch_assoc();
                if ($row2) $duplicateEmail = true;
            }
        }

        if ($duplicateEmail) {
            if (!empty($photoFilename) && file_exists($uploadDir . $photoFilename)) {
                @unlink($uploadDir . $photoFilename);
            }
            if (isset($conn) && method_exists($conn, 'close')) $conn->close();
            echo "<script>alert('Email sudah terdaftar. Silakan gunakan email lain atau hubungi admin.'); window.location='daftar.php';</script>";
            exit;
        }

    // 5. Perintah SQL INSERT
    $insertOk = false;
    // Menggunakan Prepared Statement (mysqli)
    if ($stmt = $conn->prepare('INSERT INTO freelancers (nama, email, nim, universitas, phone, portfolio, deskripsi, bidang, photo, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())')) {
        $stmt->bind_param('sssssssss', $nama_sql, $email_sql, $nim_sql, $universitas_sql, $phone_sql, $portfolio_sql, $deskripsi_sql, $bidang_value_sql, $photoFilename_sql);
        
        try {
            if ($stmt->execute()) $insertOk = true;
        } catch (Exception $e) {
            $err = $e->getMessage();
            // Cleanup uploaded file and show detailed error
            if (!empty($photoFilename) && file_exists($uploadDir . $photoFilename)) @unlink($uploadDir . $photoFilename);
            $conn->close();
            echo "<script>alert('Gagal menyimpan ke database: " . addslashes($err) . "'); window.location='daftar.php';</script>";
            exit;
        }
        $stmt->close();

    } else {
        // Fallback untuk PDO wrapper atau mysqli tanpa prepare
        $sql = "INSERT INTO freelancers (nama, email, nim, universitas, phone, portfolio, deskripsi, bidang, photo, created_at) VALUES ('" .
            $nama_sql . "', '" . $email_sql . "', '" . $nim_sql . "', '" . $universitas_sql . "', '" . $phone_sql . "', '" . 
            $portfolio_sql . "', '" . $deskripsi_sql . "', '" . $bidang_value_sql . "', '" . $photoFilename_sql . "', NOW())";
        
        $res = $conn->query($sql);
        if ($res === true) $insertOk = true;
        
        if (!$insertOk) {
            $err = isset($conn->error) ? $conn->error : 'gagal menyimpan data (fallback)';
            if (!empty($photoFilename) && file_exists($uploadDir . $photoFilename)) @unlink($uploadDir . $photoFilename);
            $conn->close();
            echo "<script>alert('Error saat menyimpan ke database: " . addslashes($err) . "'); window.location='daftar.php';</script>";
            exit;
        }
    }

    // 6. Hasil Akhir
    if ($insertOk) {
        $conn->close();
        echo "<script>alert('Pendaftaran berhasil! Data kamu telah tersimpan di database.'); window.location='daftar.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Freelancer - Campus Freelancer Network</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-blue-700 text-white font-sans relative form-bg">

    <?php include __DIR__ . '/nav.php'; ?>

    <main class="max-w-4xl mx-auto pt-28 p-6 form-main-wrapper">
        <section class="p-6 rounded-2xl shadow-xl bg-white/10 backdrop-blur-sm" style="position:relative; z-index:1;">
            <div class="p-4 bg-white/90 rounded-lg">
                <h2 class="text-3xl font-bold mb-6 text-center text-blue-700">Formulir Pendaftaran Freelancer</h2>
                <form method="POST" action="" class="space-y-4" enctype="multipart/form-data">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 text-gray-600 mt-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 12c2.761 0 5-2.239 5-5s-2.239-5-5-5-5 2.239-5 5 2.239 5 5 5zM3 21a9 9 0 0118 0"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <label class="block mb-1 text-gray-800">Nama Lengkap</label>
                                <input type="text" name="nama" required class="w-full p-3 rounded bg-white text-black border border-gray-300 focus:outline-none focus:border-gray-600">
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 text-gray-600 mt-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <label class="block mb-1 text-gray-800">Email</label>
                                <input type="email" name="email" required class="w-full p-3 rounded bg-white text-black border border-gray-300 focus:outline-none focus:border-gray-600">
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 text-gray-600 mt-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7h16M4 11h16M4 15h16M4 19h16"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <label class="block mb-1 text-gray-800">NIM / NPM</label>
                                <input type="text" name="nim" required class="w-full p-3 rounded bg-white text-black border border-gray-300 focus:outline-none focus:border-gray-600">
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 text-gray-600 mt-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 2l9 4-9 4-9-4 9-4zM4 10v6a8 8 0 008 8 8 8 0 008-8v-6"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <label class="block mb-1 text-gray-800">Universitas</label>
                                <input type="text" name="universitas" required class="w-full p-3 rounded bg-white text-black border border-gray-300 focus:outline-none focus:border-gray-600">
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 text-gray-600 mt-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5h2l2 5-2 2v3l3 3 3-1 2 2 4-4 2-5V5H3z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <label class="block mb-1 text-gray-800">No. HP / WhatsApp</label>
                                <input type="text" name="phone" class="w-full p-3 rounded bg-white text-black border border-gray-300 focus:outline-none focus:border-gray-600">
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 text-gray-600 mt-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 13a5 5 0 007.07 0l1.414-1.414a5 5 0 00-7.07-7.07L10 5"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <label class="block mb-1 text-gray-800">Portfolio / Link</label>
                                <input type="url" name="portfolio" placeholder="https://" class="w-full p-3 rounded bg-white text-black border border-gray-300 focus:outline-none focus:border-gray-600">
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-start gap-3 md:col-span-2">
                            <div class="w-8 text-gray-600 mt-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 7a5 5 0 017.07 0L21 13l-4 4-6.93-6.93A5 5 0 017 7z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <label class="block mb-2 text-gray-800">Bidang Keahlian (pilih sebanyak yang relevan)</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <label class="flex items-start whitespace-normal text-gray-800"><input type="checkbox" name="bidang[]" value="Desain" class="mr-2 flex-shrink-0"> Desain</label>
                                    <label class="flex items-start whitespace-normal text-gray-800"><input type="checkbox" name="bidang[]" value="UI/UX" class="mr-2 flex-shrink-0"> UI/UX</label>
                                    <label class="flex items-start whitespace-normal text-gray-800"><input type="checkbox" name="bidang[]" value="Frontend" class="mr-2 flex-shrink-0"> Frontend</label>
                                    <label class="flex items-start whitespace-normal text-gray-800"><input type="checkbox" name="bidang[]" value="Backend" class="mr-2 flex-shrink-0"> Backend</label>
                                    <label class="flex items-start whitespace-normal text-gray-800"><input type="checkbox" name="bidang[]" value="Fullstack" class="mr-2 flex-shrink-0"> Fullstack</label>
                                    <label class="flex items-start whitespace-normal text-gray-800"><input type="checkbox" name="bidang[]" value="Menulis" class="mr-2 flex-shrink-0"> Menulis</label>
                                    <label class="flex items-start whitespace-normal text-gray-800"><input type="checkbox" name="bidang[]" value="Penerjemahan" class="mr-2 flex-shrink-0"> Penerjemahan</label>
                                    <label class="flex items-start whitespace-normal text-gray-800"><input type="checkbox" name="bidang[]" value="SEO" class="mr-2 flex-shrink-0"> SEO</label>
                                    <label class="flex items-start whitespace-normal text-gray-800"><input type="checkbox" name="bidang[]" value="Video Editing" class="mr-2 flex-shrink-0"> Video Editing</label>
                                    <label class="flex items-start whitespace-normal text-gray-800"><input type="checkbox" name="bidang[]" value="Social Media" class="mr-2 flex-shrink-0"> Social Media</label>
                                </div>
                                <div class="mt-3">
                                    <label class="block mb-2 text-gray-800">Lainnya (isi jika tidak ada pada pilihan di atas)</label>
                                    <input type="text" name="bidang_other" placeholder="Contoh: Data Science, Illustrasi, dll." class="w-full p-3 rounded bg-white text-black placeholder-gray-500 border border-gray-300 focus:outline-none focus:border-gray-600">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-2 text-gray-800">Deskripsi Singkat</label>
                            <textarea name="deskripsi" rows="4" required class="w-full p-3 rounded bg-white text-black placeholder-gray-500 border border-gray-300 focus:outline-none focus:border-gray-600"></textarea>
                        </div>
                        <div>
                            <label class="block mb-2 text-gray-800">Foto Profil (jpg/png/webp, max 2MB)</label>
                            <input type="file" name="photo" accept="image/*" class="w-full text-sm text-black">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 bg-blue-700 text-white rounded-lg font-semibold hover:bg-blue-800 transition">Kirim Pendaftaran</button>
                </form>
            </div>
        </section>
    </main>

    <footer class="text-center py-6 bg-blue-900 text-blue-100 mt-12">© 2025 Campus Freelancer Network</footer>
</body>
</html>