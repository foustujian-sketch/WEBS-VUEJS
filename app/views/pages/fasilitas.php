<?php
// Data passed from PageController

// Baju data
$baju = $baju ?? null;
$dokumentasi_baju = $dokumentasi_baju ?? [];
$fasilitas_utama = $fasilitas_utama ?? [];
$fasilitas_pendukung = $fasilitas_pendukung ?? [];

// Fungsi untuk membatasi jumlah kata pada deskripsi
function batasi_kata($string, $batas_kata) {
    if (empty($string)) return '';
    $string = trim(strip_tags($string)); 
    $kata = explode(" ", $string);
    if (count($kata) > $batas_kata) {
        return implode(" ", array_slice($kata, 0, $batas_kata)) . "...";
    }
    return $string;
}

$harga_baju = $baju ? ($baju['harga'] ?? 30000) : 30000;
$desk_baju = $baju ? ($baju['deskripsi'] ?? 'Abadikan momen tak terlupakan dengan mengenakan busana tradisional mancanegara. Tersedia koleksi otentik untuk foto yang estetik.') : 'Abadikan momen tak terlupakan dengan mengenakan busana tradisional mancanegara. Tersedia koleksi otentik untuk foto yang estetik.';

$local_placeholder = 'assets/homepage.jpg';

$manual_image_map = [
    'gazebo 1-6' => 'image_tss/1775453224_gazebo 1-6.JPG',
    'gazebo 7-20' => 'image_tss/1775452715_gazebo 7-20.JPG',
    'gazebo 21' => 'image_tss/1775453181_gazebo 21.JPG',
    'toilet wanita' => 'image_tss/1775452944_toilet wanita.JPG',
    'toilet pria' => 'image_tss/1775453078_toilet pria.JPG',
    'aula' => 'image_tss/1775453018_aula.JPG',
    'kolam renang balita' => 'image_tss/1775453137_k.renang balita 40 cm.JPG',
    'kolam renang anak' => 'image_tss/1775453706_k.renang anak 60cm.JPG',
    'kolam renang dewasa' => 'image_tss/1775453757_k.renang 125 cm.JPG',
    'lapangan' => 'image_tss/1775453299_lapangan.JPG',
    'taman belakang' => 'image_tss/1775453267_taman belakang.JPG',
    'taman atas bukit' => 'image_tss/1775453418_taman atas bukit.JPG',
    'museum' => 'image_tss/1775453461_museum dalam.JPG',
    'mushola' => 'image_tss/1775453508_mushola.JPG',
    'kantin' => 'image_tss/1775453583_kantin.JPG',
    'sewa baju tradisional' => 'image_tss/1776034851_0_yukata.jpg'
];

$manual_keyword_map = [
    'gazebo' => 'image_tss/1775452715_gazebo 7-20.JPG',
    'toilet wanita' => 'image_tss/1775452944_toilet wanita.JPG',
    'toilet pria' => 'image_tss/1775453078_toilet pria.JPG',
    'toilet' => 'image_tss/1775452944_toilet wanita.JPG',
    'aula' => 'image_tss/1775453018_aula.JPG',
    'balita' => 'image_tss/1775453137_k.renang balita 40 cm.JPG',
    'anak' => 'image_tss/1775453706_k.renang anak 60cm.JPG',
    'renang' => 'image_tss/1775453757_k.renang 125 cm.JPG',
    'lapangan' => 'image_tss/1775453299_lapangan.JPG',
    'taman' => 'image_tss/1775453267_taman belakang.JPG',
    'museum' => 'image_tss/1775453461_museum dalam.JPG',
    'mushola' => 'image_tss/1775453508_mushola.JPG',
    'kantin' => 'image_tss/1775453583_kantin.JPG',
    'baju' => 'image_tss/1776034851_0_yukata.jpg',
    'hanbok' => 'image_tss/1776034851_1_hanbok.webp',
    'belanda' => 'image_tss/1776034851_2_belanda.jpg'
];

$image_with_timestamp = static function ($path) {
    $path = str_replace('\\', '/', trim((string) $path));
    if ($path === '') {
        return '';
    }

    if (preg_match('/^https?:\/\//i', $path)) {
        return '';
    }

    $segments = array_map('rawurlencode', array_filter(explode('/', ltrim($path, '/')), 'strlen'));
    $path = implode('/', $segments);

    $timestamp = null;
    $filename = basename($path);

    if (preg_match('/^(\d{10})_/', $filename, $matches)) {
        $timestamp = $matches[1];
    } else {
        $absolute = realpath(__DIR__ . '/../../../' . ltrim($path, '/'));
        if ($absolute && is_file($absolute)) {
            $timestamp = (string) filemtime($absolute);
        }
    }

    if ($timestamp === null) {
        return $path;
    }

    return $path . (strpos($path, '?') !== false ? '&' : '?') . 't=' . $timestamp;
};

$resolve_manual_image = static function ($nama) use ($manual_image_map, $manual_keyword_map) {
    $nama_normalized = strtolower(trim((string) $nama));

    if ($nama_normalized === '') {
        return '';
    }

    if (isset($manual_image_map[$nama_normalized])) {
        return $manual_image_map[$nama_normalized];
    }

    foreach ($manual_keyword_map as $keyword => $path) {
        if (strpos($nama_normalized, $keyword) !== false) {
            return $path;
        }
    }

    return '';
};

$gambar_baju = [
    'image_tss/1776034851_0_yukata.jpg',
    'image_tss/1776034851_1_hanbok.webp',
    'image_tss/1776034851_2_belanda.jpg'
];
if (!empty($dokumentasi_baju)) {
    $gambar_baju = [];
    foreach ($dokumentasi_baju as $doc) {
        $gambar_path = is_array($doc) ? ($doc['gambar'] ?? '') : (string) $doc;
        if ($gambar_path !== '') {
            $gambar_baju[] = $image_with_timestamp($gambar_path);
        }
    }
    $gambar_baju = array_pad($gambar_baju, 3, $local_placeholder);
}

$gambar_baju = array_map(static function ($img) use ($local_placeholder) {
    return $img !== '' ? $img : $local_placeholder;
}, $gambar_baju);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas & Layanan - Taman Salma Shofa</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .hide-scroll::-webkit-scrollbar {
            display: none;
        }

        .hide-scroll {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-[#FAFAFB] text-gray-800 flex flex-col min-h-screen overflow-x-hidden">

    <?php include __DIR__ . '/../shared/includes/navbar.php'; ?>

    <main class="max-w-[1240px] mx-auto px-6 md:px-12 py-12 w-full flex-grow">

        <section class="mb-20">
            <div class="border-l-[4px] border-[#E88D57] pl-5 mb-10">
                <h1 class="text-[32px] md:text-[36px] font-bold text-[#1a1a24] leading-tight mb-2">Fasilitas Kami</h1>
                <p class="text-gray-500 text-[15px] max-w-3xl leading-relaxed">
                    Nikmati berbagai fasilitas menarik untuk rekreasi, bersantai, hingga acara khusus bersama keluarga dan komunitas. Tersedia fasilitas umum serta pilihan area eksklusif yang dapat disewa sesuai kebutuhan Anda.
                </p>
            </div>

            <div class="relative group">
                <button onclick="geserKiri('slider-utama')" class="absolute left-0 top-[40%] -translate-y-1/2 -translate-x-1/2 z-10 bg-white text-[#E88D57] w-12 h-12 rounded-full shadow-lg border border-gray-100 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity focus:outline-none hidden md:flex hover:bg-gray-50">
                    <i class="fa-solid fa-chevron-left text-xl"></i>
                </button>

                <div id="slider-utama" class="flex overflow-x-auto gap-6 md:gap-8 pb-8 snap-x snap-mandatory hide-scroll scroll-smooth relative">
                    <?php
                    if (!empty($fasilitas_utama)) {
                        foreach ($fasilitas_utama as $utama):
                            $img_utama = $resolve_manual_image($utama['nama'] ?? '');
                            if ($img_utama === '') {
                                $img_utama = $utama['gambar'] ?? '';
                            }
                            $img_utama = $img_utama !== '' ? $image_with_timestamp($img_utama) : '';
                            $img_utama = $img_utama !== '' ? $img_utama : $local_placeholder;
                    ?>
                            <div class="flex flex-col rounded-3xl overflow-hidden shadow-md group/card shrink-0 w-[300px] md:w-[360px] snap-start">
                                <div class="h-[250px] w-full overflow-hidden bg-gray-200 relative">
                                    <img src="<?= htmlspecialchars($img_utama) ?>" alt="<?= htmlspecialchars($utama['nama'] ?? '') ?>" class="w-full h-full object-cover group-hover/card:scale-105 transition-transform duration-700">
                                </div>
                                <div class="bg-[#E88D57] p-8 flex-grow">
                                    <h3 class="text-white text-[22px] font-bold mb-4"><?= htmlspecialchars($utama['nama'] ?? '') ?></h3>
                                    <div class="text-white/90 text-[14px] leading-relaxed">
                                        <?= htmlspecialchars(batasi_kata($utama['deskripsi'] ?? '', 15)) ?>
                                    </div>
                                </div>
                            </div>
                    <?php
                        endforeach;
                    } else {
                        echo "<p class='text-gray-400 italic'>Belum ada data fasilitas utama di database.</p>";
                    }
                    ?>
                </div>

                <button onclick="geserKanan('slider-utama')" class="absolute right-0 top-[40%] -translate-y-1/2 translate-x-1/2 z-10 bg-white text-[#E88D57] w-12 h-12 rounded-full shadow-lg border border-gray-100 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity focus:outline-none hidden md:flex hover:bg-gray-50">
                    <i class="fa-solid fa-chevron-right text-xl"></i>
                </button>
            </div>
        </section>

        <section class="mb-20">
            <div class="border-l-[4px] border-[#E88D57] pl-5 mb-10">
                <h2 class="text-[28px] md:text-[32px] font-bold text-[#1a1a24] leading-tight">Fasilitas Lainnya</h2>
            </div>

            <div class="relative group">
                <button onclick="geserKiri('slider-pendukung')" class="absolute left-0 top-[40%] -translate-y-1/2 -translate-x-1/2 z-10 bg-white text-[#E88D57] w-10 h-10 rounded-full shadow-lg border border-gray-100 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity focus:outline-none hidden md:flex hover:bg-gray-50">
                    <i class="fa-solid fa-chevron-left text-lg"></i>
                </button>

                <div id="slider-pendukung" class="flex overflow-x-auto gap-6 pb-8 snap-x snap-mandatory hide-scroll scroll-smooth relative">
                    <?php
                    if (!empty($fasilitas_pendukung)) {
                        foreach ($fasilitas_pendukung as $pendukung):
                            $img_pendukung = $resolve_manual_image($pendukung['nama'] ?? '');
                            if ($img_pendukung === '') {
                                $img_pendukung = $pendukung['gambar'] ?? '';
                            }
                            $img_pendukung = $img_pendukung !== '' ? $image_with_timestamp($img_pendukung) : '';
                            $img_pendukung = $img_pendukung !== '' ? $img_pendukung : $local_placeholder;
                    ?>
                            <div class="text-center shrink-0 w-[200px] md:w-[260px] snap-start">
                                <img src="<?= htmlspecialchars($img_pendukung) ?>" alt="<?= htmlspecialchars($pendukung['nama'] ?? '') ?>" class="w-full h-[180px] object-cover rounded-[20px] mb-4 bg-gray-200 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                <h4 class="font-bold text-[#1a1a24] text-[15px] mb-1 truncate px-2"><?= htmlspecialchars($pendukung['nama'] ?? '') ?></h4>
                                <p class="text-gray-500 text-[12px] px-2 mt-1">
                                    <?= htmlspecialchars(batasi_kata($pendukung['deskripsi'] ?? '', 8)) ?>
                                </p>
                            </div>
                    <?php
                        endforeach;
                    } else {
                        echo "<p class='text-gray-400 italic'>Belum ada data fasilitas pendukung di database.</p>";
                    }
                    ?>
                </div>

                <button onclick="geserKanan('slider-pendukung')" class="absolute right-0 top-[40%] -translate-y-1/2 translate-x-1/2 z-10 bg-white text-[#E88D57] w-10 h-10 rounded-full shadow-lg border border-gray-100 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity focus:outline-none hidden md:flex hover:bg-gray-50">
                    <i class="fa-solid fa-chevron-right text-lg"></i>
                </button>
            </div>
        </section>

        <section class="bg-[#2B2B43] rounded-[40px] p-8 md:p-14 relative overflow-hidden flex flex-col lg:flex-row gap-12 items-center mb-16 shadow-xl">
            <div class="absolute -right-10 -top-20 text-[400px] font-bold text-white/[0.03] select-none pointer-events-none leading-none font-serif">
                S
            </div>

            <div class="w-full lg:w-1/2 relative z-10">
                <span class="text-[#E88D57] text-[11px] font-bold uppercase tracking-widest mb-3 inline-block">
                    Layanan Spesial
                </span>
                <h2 class="text-white text-[36px] md:text-[46px] font-bold leading-[1.1] mb-6">
                    Sewa Baju<br>Tradisional
                </h2>
                <p class="text-gray-300 text-[15px] leading-relaxed mb-10 max-w-md">
                    <?= htmlspecialchars($desk_baju) ?>
                </p>

                <div class="bg-[#363650] border border-white/10 rounded-2xl p-5 inline-block">
                    <p class="text-gray-400 text-[12px] mb-1">Harga Sewa Flat</p>
                    <div class="flex items-end gap-2">
                        <span class="text-white text-[28px] font-bold leading-none">Rp <?= number_format((float)$harga_baju, 0, ',', '.') ?></span>
                        <span class="text-gray-400 text-[14px] mb-1">/ kostum</span>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/2 relative z-10 flex gap-4 h-[380px]">
                <div class="flex flex-col gap-4 w-1/2 h-full">
                    <div class="relative w-full h-[182px] rounded-[20px] overflow-hidden bg-gray-200 group">
                        <img src="<?= htmlspecialchars($gambar_baju[0]) ?>" onerror="this.src='assets/homepage.jpg'" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-5">
                            <span class="text-white font-semibold text-[14px]">Yukata / Kimono</span>
                        </div>
                    </div>
                    <div class="relative w-full h-[182px] rounded-[20px] overflow-hidden bg-gray-200 group">
                        <img src="<?= htmlspecialchars($gambar_baju[1]) ?>" onerror="this.src='assets/homepage.jpg'" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-5">
                            <span class="text-white font-semibold text-[14px]">Hanbok</span>
                        </div>
                    </div>
                </div>

                <div class="w-1/2 h-full">
                    <div class="relative w-full h-[380px] rounded-[20px] overflow-hidden bg-gray-200 group">
                        <img src="<?= htmlspecialchars($gambar_baju[2]) ?>" onerror="this.src='assets/homepage.jpg'" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-5">
                            <span class="text-white font-semibold text-[14px]">Noni Belanda</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php include __DIR__ . '/../shared/includes/footer.php'; ?>
    
    <script>
    function geserKiri(sliderId) {
        const slider = document.getElementById(sliderId);
        slider.scrollBy({ left: -350, behavior: 'smooth' }); 
    }

    function geserKanan(sliderId) {
        const slider = document.getElementById(sliderId);
        slider.scrollBy({ left: 350, behavior: 'smooth' });
    }
    </script>

</body>

</html>