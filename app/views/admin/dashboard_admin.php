<?php
// Data is passed from AdminController
date_default_timezone_set('Asia/Makassar');
$hari_inggris = date('l');
$bulan_angka = date('n');

$daftar_hari = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];
$daftar_bulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

$hari_ini = $daftar_hari[$hari_inggris];
$tanggal_ini = date('d');
$bulan_ini = $daftar_bulan[$bulan_angka];
$tahun_ini = date('Y');
$tanggal_realtime = "$hari_ini, $tanggal_ini $bulan_ini $tahun_ini";

// Use data from controller
$total_gazebo = $total_gazebo ?? 0;
$gazebo_terisi = $gazebo_terisi ?? 0;
$gazebo_tersedia = $gazebo_tersedia ?? 0;
$jadwal = $jadwal ?? [];
$keyword = $search_keyword ?? '';

$persentase_okupansi = ($total_gazebo > 0) ? round(($gazebo_terisi / $total_gazebo) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Taman Salma Shofa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif']
                    },
                    colors: {
                        brand: {
                            navy: '#2B2B43',
                            orange: '#e88d57',
                            lightOrange: '#FDF3ED',
                            bgLight: '#FAFAFB',
                            textDark: '#1A1A24',
                            textMuted: '#6B7280'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .tips-bg {
            background-color: #4A4A68;
            background-image: radial-gradient(circle at 80% 120%, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 50%);
            position: relative;
            overflow: hidden;
        }

        .tips-bg::after {
            content: '';
            position: absolute;
            right: -20px;
            bottom: -30px;
            width: 150px;
            height: 150px;
            background-image: url('data:image/svg+xml;utf8,<svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M50 0C50 0 65 35 100 50C100 50 65 65 50 100C50 100 35 65 0 50C0 50 35 35 50 0Z" fill="rgba(255,255,255,0.05)"/></svg>');
            background-size: cover;
            pointer-events: none;
        }
    </style>
</head>

<body class="font-sans antialiased text-gray-800 bg-brand-bgLight flex h-screen overflow-hidden">

    <?php include __DIR__ . '/../shared/includes/sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-full overflow-hidden bg-brand-bgLight w-full">

        <header class="h-[80px] bg-white border-b border-gray-100 flex items-center justify-between px-4 md:px-8 shrink-0">

            <div class="flex items-center gap-3 md:gap-4">
                <button id="openSidebarBtn" class="lg:hidden text-gray-500 hover:text-brand-orange focus:outline-none p-2">
                    <i class="fa-solid fa-bars text-xl md:text-2xl"></i>
                </button>

                <form action="" method="GET" class="relative w-[200px] md:w-[300px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </div>
                    <input type="text" name="search_booking" value="<?= htmlspecialchars($keyword) ?>" placeholder="Cari nama tamu..." class="w-full bg-[#F4F5F7] text-[13px] rounded-lg py-2 md:py-2.5 pl-10 pr-4 outline-none focus:ring-1 focus:ring-brand-orange transition-shadow">
                </form>
            </div>

            <div class="flex items-center gap-4 md:gap-6">
                <div class="hidden lg:flex items-center gap-3">
                    <a href="/" target="_blank" class="text-[12px] font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 px-4 py-2.5 rounded-lg transition-colors"><i class="fa-solid fa-globe"></i> Lihat Website</a>
                    <button onclick="syncData(this)" id="btnSync" class="flex items-center gap-2 text-[12px] font-bold text-white bg-brand-orange hover:bg-[#d97c45] px-4 py-2.5 rounded-lg transition-all shadow-sm"><i class="fa-solid fa-arrows-rotate" id="syncIcon"></i> <span id="syncText">Sinkronkan</span></button>
                </div>

                <div class="hidden md:block h-8 w-px bg-gray-200"></div>

                <div class="flex items-center gap-4 text-gray-500">
                    <div class="relative group">
                        <button class="hover:text-brand-orange transition-colors relative"><i class="fa-regular fa-bell text-[18px]"></i><span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border border-white"></span></button>
                        <div class="absolute right-[-40px] md:right-0 mt-3 w-[280px] bg-white border border-gray-100 rounded-xl shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 p-2">
                            <div class="px-3 py-2 border-b border-gray-100 flex justify-between items-center mb-1"><span class="text-[12px] font-bold">Notifikasi</span><span class="bg-red-100 text-red-500 text-[9px] font-bold px-2 py-0.5 rounded-full">Baru</span></div>
                            <div class="p-2 flex gap-3 hover:bg-gray-50 rounded-lg cursor-pointer">
                                <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-500 shrink-0"><i class="fa-regular fa-clock text-xs"></i></div>
                                <div>
                                    <p class="text-[11px] font-bold">Cek Status Gazebo!</p>
                                    <p class="text-[10px] text-gray-500">Beberapa durasi sewa segera berakhir.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="/pengaturan_akun" class="hidden md:block hover:text-brand-orange transition-colors"><i class="fa-solid fa-gear text-[18px]"></i></a>
                </div>

                <div class="h-8 w-px bg-gray-200"></div>

                <a href="/pengaturan_akun" class="flex items-center gap-3 group">
                    <div class="text-right hidden sm:block">
                        <p class="text-[14px] font-bold text-brand-textDark group-hover:text-brand-orange transition-colors">Admin Salma</p>
                        <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">SUPER ADMIN</p>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=Admin+Salma&background=2B2B43&color=fff&rounded=true" class="w-8 h-8 md:w-10 md:h-10 rounded-full border-2 border-white shadow-sm">
                </a>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto no-scrollbar p-4 md:p-8 w-full">
            <div class="max-w-[1200px] mx-auto">

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6 md:mb-8">
                    <div>
                        <h1 class="text-[24px] md:text-[28px] font-bold text-brand-textDark mb-1">Selamat Pagi, Salma!</h1>
                        <p class="text-brand-textMuted text-[13px] md:text-[14px]">Berikut ringkasan operasional Taman Salma Shofa hari ini.</p>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-lg px-4 py-2.5 flex items-center gap-3 shadow-sm text-[12px] md:text-[13.5px] font-bold text-gray-700 w-fit">
                        <i class="fa-regular fa-calendar text-brand-orange"></i>
                        <span class="border-r border-gray-200 pr-3"><?= $tanggal_realtime; ?></span>
                        <span id="jamDigital" class="text-brand-orange pl-1 w-[60px] md:w-[70px] text-center tracking-wider">00:00:00</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 mb-8 md:mb-10">
                    <div class="bg-white rounded-xl p-5 md:p-6 shadow-sm border-l-4 border-l-brand-navy flex justify-between items-start">
                        <div>
                            <p class="text-[10px] md:text-[11px] font-bold text-gray-400 uppercase mb-1">Total Gazebo</p>
                            <h2 class="text-[32px] md:text-[42px] font-bold text-brand-textDark leading-none mb-2"><?= sprintf("%02d", $total_gazebo) ?></h2>
                            <p class="text-[11px] md:text-[12px] text-gray-400">Kapasitas Maksimal Unit</p>
                        </div>
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg bg-[#F4F5F7] flex items-center justify-center text-brand-navy"><i class="fa-solid fa-house-chimney-window text-[18px] md:text-[22px]"></i></div>
                    </div>
                    <div class="bg-white rounded-xl p-5 md:p-6 shadow-sm border-l-4 border-l-[#C2511D] flex justify-between items-start">
                        <div>
                            <p class="text-[10px] md:text-[11px] font-bold text-gray-400 uppercase mb-1">Gazebo Terisi</p>
                            <h2 class="text-[32px] md:text-[42px] font-bold text-[#C2511D] leading-none mb-2"><?= sprintf("%02d", $gazebo_terisi) ?></h2>
                            <p class="text-[11px] md:text-[12px] text-gray-400"><?= $persentase_okupansi ?>% Okupansi Hari Ini</p>
                        </div>
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg bg-brand-lightOrange flex items-center justify-center text-[#C2511D]"><i class="fa-regular fa-calendar-check text-[18px] md:text-[22px]"></i></div>
                    </div>
                    <div class="bg-[#DDEAE9] rounded-xl p-5 md:p-6 shadow-sm border-l-4 border-l-[#3B82F6] flex justify-between items-start sm:col-span-2 lg:col-span-1">
                        <div>
                            <p class="text-[10px] md:text-[11px] font-bold text-gray-600 uppercase mb-1">Siap Booking</p>
                            <h2 class="text-[32px] md:text-[42px] font-bold text-[#1E3A8A] leading-none mb-2"><?= sprintf("%02d", $gazebo_tersedia) ?></h2>
                            <p class="text-[11px] md:text-[12px] text-gray-600">Tersedia untuk walk-in</p>
                        </div>
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg bg-white/50 flex items-center justify-center text-[#1E3A8A]"><i class="fa-solid fa-clipboard-check text-[18px] md:text-[22px]"></i></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">

                    <div class="lg:col-span-2">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 md:mb-5 gap-2">
                            <h3 class="text-[16px] md:text-[18px] font-bold text-brand-textDark">
                                <?= !empty($keyword) ? "Hasil Pencarian: '$keyword'" : "Jadwal Gazebo Hari Ini" ?>
                            </h3>
                            <a href="/status_gazebo" class="text-[12px] md:text-[13px] font-bold text-[#9C4B2E] hover:underline">Lihat Semua Jadwal</a>
                        </div>

                        <div class="bg-white border border-gray-100 rounded-[14px] shadow-sm overflow-hidden overflow-x-auto w-full">
                            <div class="min-w-[500px]">
                                <div class="grid grid-cols-12 gap-4 px-4 md:px-6 py-4 bg-[#F8F9FA] border-b border-gray-100 text-[10px] md:text-[11px] font-bold text-gray-400 uppercase">
                                    <div class="col-span-2">Gazebo</div>
                                    <div class="col-span-4">Nama Tamu</div>
                                    <div class="col-span-3">Waktu</div>
                                    <div class="col-span-3 text-center">Status</div>
                                </div>
                                <div class="divide-y divide-gray-100">
                                    <?php
                                    // Filter jadwal based on keyword if exists
                                    $filtered_jadwal = $jadwal;
                                    if (!empty($keyword)) {
                                        $filtered_jadwal = array_filter($jadwal, function ($item) use ($keyword) {
                                            return stripos($item['nama_pemesan'] ?? '', $keyword) !== false;
                                        });
                                    }

                                    // Limit to 5
                                    $filtered_jadwal = array_slice($filtered_jadwal, 0, 5);

                                    if (count($filtered_jadwal) > 0):
                                        foreach ($filtered_jadwal as $row):
                                            $jam_teks = "Seharian";
                                            if (!empty($row['jam_mulai']) && !empty($row['jam_selesai'])) {
                                                $jam_teks = date('H:i', strtotime($row['jam_mulai'])) . " - " . date('H:i', strtotime($row['jam_selesai']));
                                            }
                                            $status_label = ($row['durasi'] ?? '') == 'sewa_singkat' ? "SEDANG DIGUNAKAN" : "BOOKING AKTIF";
                                            $label_class = ($row['durasi'] ?? '') == 'sewa_singkat' ? "bg-[#FEE2E2] text-[#991B1B]" : "bg-brand-lightOrange text-[#C2511D]";
                                    ?>
                                            <div class="grid grid-cols-12 gap-4 px-4 md:px-6 py-4 items-center hover:bg-gray-50 transition-colors">
                                                <div class="col-span-2 font-bold text-[13px] md:text-[14px] text-brand-textDark">G-<?= htmlspecialchars($row['nomor_gazebo'] ?? '-') ?></div>
                                                <div class="col-span-4">
                                                    <p class="font-bold text-[12px] md:text-[13.5px] truncate"><?= htmlspecialchars($row['nama_pemesan'] ?? '-') ?></p>
                                                    <p class="text-[10px] md:text-[11.5px] text-gray-400"><i class="fa-brands fa-whatsapp text-green-500 mr-1"></i><?= htmlspecialchars($row['no_whatsapp'] ?? '-') ?></p>
                                                </div>
                                                <div class="col-span-3 flex items-center gap-1 md:gap-2 text-[11px] md:text-[13px] text-gray-600"><i class="fa-regular fa-clock text-gray-400 hidden sm:inline-block"></i><?= $jam_teks ?></div>
                                                <div class="col-span-3 text-center">
                                                    <span class="<?= $label_class ?> text-[8px] md:text-[9.5px] font-bold px-2 py-1 md:px-3 md:py-1.5 rounded-full whitespace-nowrap block text-center truncate"><?= $status_label ?></span>
                                                </div>
                                            </div>
                                        <?php endforeach;
                                    else: ?>
                                        <div class="py-10 text-center text-gray-400">
                                            <i class="fa-solid fa-magnifying-glass text-3xl mb-2 opacity-50 block"></i>
                                            <p class="text-[13px]">
                                                <?= !empty($keyword) ? "Booking untuk '$keyword' tidak ditemukan." : "Belum ada jadwal hari ini." ?>
                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1 space-y-4">
                        <h3 class="text-[16px] md:text-[18px] font-bold text-brand-textDark mb-1">Akses Cepat</h3>

                        <a href="/kelola_harga" class="bg-white border border-gray-100 rounded-xl p-4 flex items-center gap-4 hover:border-gray-300 transition-all block">
                            <div class="w-10 h-10 md:w-11 md:h-11 bg-[#FDF5F2] rounded-lg flex items-center justify-center text-[#B05C38] shrink-0"><i class="fa-solid fa-money-bill-wave"></i></div>
                            <div>
                                <h4 class="font-bold text-[13px] md:text-[13.5px]">Kelola Harga</h4>
                                <p class="text-[10px] text-gray-400">Atur tarif & paket gazebo</p>
                            </div>
                        </a>

                        <a href="/kelola_fasilitas" class="bg-white border border-gray-100 rounded-xl p-4 flex items-center gap-4 hover:border-gray-300 transition-all block">
                            <div class="w-10 h-10 md:w-11 md:h-11 bg-[#F4F5F7] rounded-lg flex items-center justify-center text-gray-500 shrink-0"><i class="fa-solid fa-box-open"></i></div>
                            <div>
                                <h4 class="font-bold text-[13px] md:text-[13.5px]">Update Fasilitas</h4>
                                <p class="text-[10px] text-gray-400">Cek alat & menu tersedia</p>
                            </div>
                        </a>

                        <a href="/status_gazebo" class="bg-white border border-gray-100 rounded-xl p-4 flex items-center gap-4 hover:border-gray-300 transition-all block">
                            <div class="w-10 h-10 md:w-11 md:h-11 bg-[#F4F5F7] rounded-lg flex items-center justify-center text-gray-500 shrink-0"><i class="fa-solid fa-map-location-dot"></i></div>
                            <div>
                                <h4 class="font-bold text-[13px] md:text-[13.5px]">Cek Status Gazebo</h4>
                                <p class="text-[10px] text-gray-400">Lihat denah & ketersediaan</p>
                            </div>
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Logika Jam Digital
        function jalankanJam() {
            const waktu = new Date();
            const jam = String(waktu.getHours()).padStart(2, '0');
            const menit = String(waktu.getMinutes()).padStart(2, '0');
            const detik = String(waktu.getSeconds()).padStart(2, '0');
            document.getElementById('jamDigital').innerText = `${jam}:${menit}:${detik}`;
        }
        setInterval(jalankanJam, 1000);
        jalankanJam();

        // Logika Tombol Sinkronisasi
        function syncData(btn) {
            const icon = document.getElementById('syncIcon');
            const text = document.getElementById('syncText');
            if (btn.disabled) return;
            btn.disabled = true;
            icon.classList.add('fa-spin');
            text.textContent = 'Sinkronisasi...';
            setTimeout(() => {
                icon.classList.remove('fa-spin');
                icon.classList.replace('fa-arrows-rotate', 'fa-check');
                text.textContent = 'Selesai!';
                btn.classList.replace('bg-brand-orange', 'bg-emerald-500');
                setTimeout(() => {
                    icon.classList.replace('fa-check', 'fa-arrows-rotate');
                    text.textContent = 'Sinkronkan';
                    btn.classList.replace('bg-emerald-500', 'bg-brand-orange');
                    btn.disabled = false;
                }, 2000);
            }, 1500);
        }

        // --- LOGIKA SIDEBAR MOBILE ---
        const sidebar = document.getElementById('sidebar');
        const openBtn = document.getElementById('openSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');
        const overlay = document.getElementById('sidebarOverlay');

        // Fungsi untuk membuka sidebar
        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');

            overlay.classList.remove('hidden');
            // Sedikit delay agar transisi opasitas terlihat
            setTimeout(() => {
                overlay.classList.remove('opacity-0');
                overlay.classList.add('opacity-100');
            }, 10);
        }

        // Fungsi untuk menutup sidebar
        function closeSidebar() {
            sidebar.classList.remove('translate-x-0');
            sidebar.classList.add('-translate-x-full');

            overlay.classList.remove('opacity-100');
            overlay.classList.add('opacity-0');

            // Tunggu animasi selesai baru sembunyikan sepenuhnya
            setTimeout(() => {
                overlay.classList.add('hidden');
            }, 300);
        }

        // Event Listener
        openBtn.addEventListener('click', openSidebar);
        closeBtn.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);
    </script>
</body>

</html>