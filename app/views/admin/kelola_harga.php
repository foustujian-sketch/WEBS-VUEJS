<?php
$columns = $columns ?? [];
$fasilitas = $fasilitas ?? [];

// Extract column names
$col_kurang = '';
$col_lebih = '';
foreach ($columns as $col) {
    if (strpos($col['Field'], '4jam') !== false) {
        if ($col_kurang == '') $col_kurang = $col['Field'];
        else $col_lebih = $col['Field'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Harga - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Poppins', 'sans-serif'] }, colors: { brand: { navy: '#2B2B43', orange: '#E88D57', bgLight: '#FAFAFB', textDark: '#1A1A24' } } } } }
    </script>
    <style> 
        body { font-family: 'Poppins', sans-serif; } 
        .no-scrollbar::-webkit-scrollbar { display: none; } 
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; } 
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-brand-bgLight flex h-screen overflow-hidden">

    <?php include __DIR__ . '/../shared/includes/sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-full overflow-hidden bg-brand-bgLight w-full relative z-0">
        
        <header class="h-[80px] bg-white border-b border-gray-100 flex items-center justify-between px-4 md:px-8 shrink-0">
            <div class="flex items-center gap-3 md:gap-4">
                <button id="openSidebarBtn" class="lg:hidden text-gray-500 hover:text-brand-orange focus:outline-none p-2">
                    <i class="fa-solid fa-bars text-xl md:text-2xl"></i>
                </button>
            </div>

            <div class="flex items-center gap-4 md:gap-6">
                <a href="/" target="_blank" class="hidden md:flex text-[12px] font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 px-4 py-2.5 rounded-lg transition-colors items-center gap-2">
                    <i class="fa-solid fa-globe"></i> Lihat Website
                </a>
                <div class="hidden md:block h-8 w-px bg-gray-200"></div>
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
            <div class="max-w-[1100px] mx-auto">
                
                <a href="index.php?route=dashboard_admin" class="inline-flex items-center gap-2 text-[13px] font-bold text-gray-400 hover:text-brand-orange transition-colors mb-6 md:mb-8">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard Utama
                </a>

                <div class="flex justify-between items-start mb-8 md:mb-10">
                    <div>
                        <h1 class="text-[28px] md:text-[36px] font-extrabold text-brand-textDark mb-2 tracking-tight">Kelola Harga</h1>
                        <p class="text-gray-500 text-[13px] md:text-[14.5px] leading-relaxed max-w-[650px]">Atur dan perbarui daftar harga fasilitas.</p>
                    </div>
                </div>

                <div class="mb-20 overflow-x-auto no-scrollbar w-full">
                    <div class="bg-white border border-gray-100 rounded-[24px] shadow-sm overflow-hidden min-w-[700px]">
                        <div class="grid grid-cols-12 gap-4 px-4 md:px-8 py-5 bg-[#F8F9FA] text-[10px] md:text-[11px] font-extrabold text-gray-400 uppercase tracking-widest border-b border-gray-100">
                            <div class="col-span-5">Nama Layanan</div>
                            <div class="col-span-2">Kategori</div>
                            <div class="col-span-3">Detail Harga</div>
                            <div class="col-span-2 text-center">Aksi</div>
                        </div>
                        
                        <?php
                        if(!empty($fasilitas)) {
                            foreach ($fasilitas as $row) : 
                                $nama = $row['nama']; 
                                $nama_lower = strtolower($nama);

                                // KATEGORI UI
                                if (strpos($nama_lower, 'gazebo') !== false) {
                                    $kategori = 'Gazebo';
                                    $theme = ['bg'=>'bg-[#FEF0E6]', 'text'=>'text-[#E88D57]', 'icon'=>'fa-house-chimney-window'];
                                } elseif (strpos($nama_lower, 'tiket') !== false || strpos($nama_lower, 'renang') !== false) {
                                    $kategori = 'Area/Tiket';
                                    $theme = ['bg'=>'bg-[#E6F3F8]', 'text'=>'text-[#4589A9]', 'icon'=>'fa-ticket'];
                                } elseif (strpos($nama_lower, 'kantin') !== false || strpos($nama_lower, 'lapangan') !== false) {
                                    $kategori = 'Fasilitas';
                                    $theme = ['bg'=>'bg-[#EAE6F8]', 'text'=>'text-[#7A5CA8]', 'icon'=>'fa-map-location-dot'];
                                } else {
                                    $kategori = 'Umum';
                                    $theme = ['bg'=>'bg-[#F4F5F7]', 'text'=>'text-gray-500', 'icon'=>'fa-box-open'];
                                }

                                // Variabel Harga
                                $harga = $row['harga'];
                                $harga_kurang_4jam = $row[$col_kurang]; 
                                $harga_lebih_4jam = $row[$col_lebih];
                        ?>
                        
                        <div class="grid grid-cols-12 items-center gap-4 px-4 md:px-8 py-5 border-b border-gray-50 hover:bg-[#FAFAFB] transition-colors last:border-0">
                            <div class="col-span-5 flex items-center gap-3 md:gap-4">
                                <div class="w-9 h-9 md:w-11 md:h-11 rounded-xl <?= $theme['bg'] ?> flex items-center justify-center <?= $theme['text'] ?> shrink-0">
                                    <i class="fa-solid <?= $theme['icon'] ?> text-[14px] md:text-[18px]"></i>
                                </div>
                                <span class="font-extrabold text-[13px] md:text-[14px] text-brand-textDark truncate"><?= htmlspecialchars($nama); ?></span>
                            </div>
                            <div class="col-span-2 flex items-center">
                                <span class="<?= $theme['bg'] ?> <?= $theme['text'] ?> text-[9px] md:text-[10px] font-extrabold px-2 py-1 md:px-3 md:py-1.5 rounded-full uppercase tracking-wider"><?= $kategori; ?></span>
                            </div>
                            <div class="col-span-3 flex flex-col justify-center">
                                <?php if (strpos($nama_lower, 'gazebo') !== false) : ?>
                                    <div class="text-[11px] md:text-[12px] text-gray-500 font-medium mb-1">
                                        < 4 Jam: <span class="font-extrabold text-brand-textDark text-[12px] md:text-[13px]"><?= ($harga_kurang_4jam !== null) ? 'Rp ' . number_format((float)$harga_kurang_4jam, 0, ',', '.') : '-'; ?></span>
                                    </div>
                                    <div class="text-[11px] md:text-[12px] text-gray-500 font-medium">
                                        Seharian: <span class="font-extrabold text-brand-textDark text-[12px] md:text-[13px]"><?= ($harga_lebih_4jam !== null) ? 'Rp ' . number_format((float)$harga_lebih_4jam, 0, ',', '.') : '-'; ?></span>
                                    </div>
                                <?php elseif ($harga !== null) : ?>
                                    <span class="font-extrabold text-[14px] md:text-[15px] text-brand-textDark">Rp <?= number_format((float)$harga, 0, ',', '.'); ?></span>
                                <?php else : ?>
                                    <span class="font-extrabold text-[12px] md:text-[13px] text-gray-400 italic">Gratis / Belum Diatur</span>
                                <?php endif; ?>
                            </div>
                            <div class="col-span-2 flex items-center justify-center">
                                <a href="index.php?route=edit_harga&id=<?= $row['id']; ?>" class="block text-center bg-white border border-gray-200 text-gray-700 hover:text-white hover:bg-brand-orange hover:border-brand-orange font-bold text-[11px] md:text-[12px] px-3 py-2 md:px-5 md:py-2.5 rounded-lg transition-all w-full md:w-[120px]">Ubah Harga</a>
                            </div>
                        </div>
                        <?php endforeach; } ?>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const openBtn = document.getElementById('openSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');
        const overlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
            overlay.classList.remove('hidden');
            setTimeout(() => {
                overlay.classList.remove('opacity-0');
                overlay.classList.add('opacity-100');
            }, 10);
        }

        function closeSidebar() {
            sidebar.classList.remove('translate-x-0');
            sidebar.classList.add('-translate-x-full');
            overlay.classList.remove('opacity-100');
            overlay.classList.add('opacity-0');
            setTimeout(() => {
                overlay.classList.add('hidden');
            }, 300);
        }

        if(openBtn) openBtn.addEventListener('click', openSidebar);
        if(closeBtn) closeBtn.addEventListener('click', closeSidebar);
        if(overlay) overlay.addEventListener('click', closeSidebar);
    </script>
</body>
</html>