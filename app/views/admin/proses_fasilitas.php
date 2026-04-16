<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../models/FasilitasModel.php';

$fasilitasModel = new FasilitasModel();

// Cek apakah folder 'image_tss' sudah ada
if (!is_dir('../../image_tss')) {
    mkdir('../../image_tss', 0777, true);
}

// Logic 1: UPDATE facility (EDIT)
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];

    $updateData = [
        'nama' => $nama,
        'kategori' => $kategori,
        'deskripsi' => $deskripsi
    ];
    
    $fasilitasModel->updateFasilitas($id, $updateData);
    
    // Handle 3 image slots
    for ($i = 0; $i < 3; $i++) {
        $input_name = 'gambar_' . $i;
        $img_id_name = 'img_id_' . $i;
        $existing_id = isset($_POST[$img_id_name]) ? $_POST[$img_id_name] : '';

        if (!empty($_FILES[$input_name]['name'])) {
            $nama_file = time() . "_" . $i . "_" . $_FILES[$input_name]['name'];
            $folder = "../../image_tss/" . $nama_file;

            if (move_uploaded_file($_FILES[$input_name]['tmp_name'], $folder)) {
                if (!empty($existing_id)) {
                    // Update existing image
                    $fasilitasModel->updateDokumentasi($existing_id, "image_tss/" . $nama_file);
                } else {
                    // Insert new image
                    $fasilitasModel->insertDokumentasi($id, "image_tss/" . $nama_file);
                }
            }
        }
    }
    
    // REDIRECT SETELAH UPDATE BERHASIL
    echo "<script>
        alert('Data fasilitas berhasil diupdate!');
        window.location.replace('/index.php?route=kelola_fasilitas');
    </script>";
    exit;
}

// Logic 2: CREATE new facility (SIMPAN)
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];

    $data = [
        'nama' => $nama,
        'jenis' => $kategori, // Catatan: pastikan di model memang pakainya 'jenis' bukan 'kategori'
        'deskripsi' => $deskripsi
    ];
    
    $fasilitasModel->createFasilitas($data);
    
    // Get newly created fasilitas ID
    $newFasilitas = $fasilitasModel->getLatestFasilitasByName($nama);
    $fasilitas_id = $newFasilitas['id'];

    if (!empty($_FILES['gambar']['name'])) {
        $nama_file = time() . "_" . $_FILES['gambar']['name'];
        $folder = "../../image_tss/" . $nama_file;
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $folder)) {
            $fasilitasModel->insertDokumentasi($fasilitas_id, "image_tss/" . $nama_file);
        }
    }
    
    // REDIRECT SETELAH SIMPAN BERHASIL
    echo "<script>
        alert('Data fasilitas baru berhasil disimpan!');
        window.location.replace('/index.php?route=kelola_fasilitas');
    </script>";
    exit;
}

// Logic 3: DELETE facility
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'] ?? '';
    
    if ($id) {
        // PROSES HAPUS GAMBAR FISIK & DATABASE DULU
        $images = $fasilitasModel->getDokumentasiImages($id);
        foreach ($images as $image_path) {
            $full_path = "../../" . $image_path;
            if (file_exists($full_path)) {
                unlink($full_path);
            }
        }

        // Delete dokumentasi records
        $fasilitasModel->deleteDokumentasiByFasilitas($id);
        
        // Delete facility record
        $fasilitasModel->deleteFasilitas($id);
        
        // SETELAH DATA TERHAPUS, BARU MUNCULKAN ALERT & REDIRECT
        echo "<script>
            alert('Fasilitas berhasil dihapus!');
            window.location.replace('/index.php?route=kelola_fasilitas');
        </script>";
        exit;
    }
}

// JIKA MENGAKSES FILE TANPA POST/GET, KEMBALIKAN KE HALAMAN KELOLA FASILITAS
echo "<script>window.location.replace('/index.php?route=kelola_fasilitas');</script>";
exit;
?>