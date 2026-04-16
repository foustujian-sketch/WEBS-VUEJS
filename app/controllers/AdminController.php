<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../models/GazebroModel.php';
require_once __DIR__ . '/../models/FasilitasModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class AdminController extends Controller
{
    private $gazebroModel;
    private $fasilitasModel;
    private $userModel;

    public function __construct()
    {
        $this->gazebroModel = new GazebroModel();
        $this->fasilitasModel = new FasilitasModel();
        $this->userModel = new UserModel();
    }

    public function dashboard()
    {
        date_default_timezone_set('Asia/Makassar');
        
        $data = [
            'total_gazebo' => $this->gazebroModel->getTotalCount(),
            'gazebo_terisi' => $this->gazebroModel->getTerisilToday(),
            'jadwal' => $this->gazebroModel->getJadwal(date('Y-m-d')),
            'search_keyword' => $_GET['search_booking'] ?? ''
        ];
        
        $data['gazebo_tersedia'] = $data['total_gazebo'] - $data['gazebo_terisi'];
        
        $this->view('admin/dashboard_admin', $data);
    }

    public function statusGazebo()
    {
        date_default_timezone_set('Asia/Makassar');
        $tanggal_filter = $_GET['tanggal'] ?? date('Y-m-d');
        
        $data = [
            'gazebos' => $this->gazebroModel->getAllGazebos(),
            'bookings' => $this->gazebroModel->getBookingsByDate($tanggal_filter),
            'booked_gazebos' => $this->gazebroModel->getBookedGazebosforDate($tanggal_filter),
            'tanggal_filter' => $tanggal_filter
        ];
        
        $this->view('admin/status_gazebo', $data);
    }

    public function kelolaHarga()
    {
        $data = [
            'columns' => $this->fasilitasModel->getTableColumns(),
            'fasilitas' => $this->fasilitasModel->getAllFasilitas()
        ];
        
        $this->view('admin/kelola_harga', $data);
    }

    public function kelolaFasilitas()
    {
        $data = [
            'fasilitas_utama' => $this->fasilitasModel->getFasilitasUtama(),
            'fasilitas_pendukung' => $this->fasilitasModel->getFasilitasPendukung()
        ];
        
        $this->view('admin/kelola_fasilitas', $data);
    }

    public function pengaturanAkun()
    {
        session_start();
        $user_id = $_SESSION['user_id'] ?? null;
        
        $data = [
            'user' => $this->userModel->getUserById($user_id),
            'username' => $this->userModel->getUserById($user_id)['username'] ?? ''
        ];
        
        $this->view('admin/pengaturan_akun', $data);
    }

    public function editHarga()
    {
        $id = $_GET['id'] ?? null;
        
        $data = [
            'fasilitas' => $this->fasilitasModel->getFasilitasById($id),
            'columns' => $this->fasilitasModel->getTableColumns()
        ];
        
        $this->view('admin/edit_harga', $data);
    }

    public function editFasilitas()
    {
        $id = $_GET['id'] ?? null;
        
        $data = [
            'fasilitas' => $this->fasilitasModel->getFasilitasById($id),
            'dokumentasi' => $this->fasilitasModel->getDokumentasi($id, 3)
        ];
        
        $this->view('admin/edit_fasilitas', $data);
    }

    public function prosesGazebo()
    {
        $this->view('admin/proses_gazebo');
    }

    public function prosesFasilitas()
    {
        $this->view('admin/proses_fasilitas');
    }
}
