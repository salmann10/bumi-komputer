<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once 'config/database.php';
require_once 'app/Controllers/LoginController.php';
require_once 'app/Controllers/ProdukController.php';
require_once 'app/Controllers/PelangganController.php';
require_once 'app/Controllers/TransaksiController.php';
require_once 'app/Controllers/HomeController.php';


$db = (new Database())->getConnection();

$action = isset($_GET['action']) ? $_GET['action'] : 'login';

if (!isset($_SESSION['user'])) {
    if ($action !== 'login' && $action !== 'prosesLogin') {
        header("Location: index.php?action=login");
        exit;
    }
}

switch ($action) {
    case 'login':
        $controller = new LoginController($db);
        $controller->index();
        break;

    case 'prosesLogin':
        $controller = new LoginController($db);
        $controller->prosesLogin();
        break;

    case 'logout':
        $controller = new LoginController($db);
        $controller->logout();
        break;

    case 'produk':
        $controller = new ProdukController();
        $subaction = isset($_GET['subaction']) ? $_GET['subaction'] : 'daftarProduk';

        switch ($subaction) {
            case 'daftarProduk':
                $controller->daftarProduk();
                break;
            case 'tambah':
                $controller->tambah();
                break;
            case 'simpan':
                $controller->simpan();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'update':
                $controller->update();
                break;
            case 'hapus':
                $controller->hapus();
                break;
            default:
                echo "Aksi produk tidak ditemukan!";
        }
        break;

    case 'pelanggan':
        $controller = new PelangganController();
        $subaction = isset($_GET['subaction']) ? $_GET['subaction'] : 'daftarPelanggan';

        switch ($subaction) {
            case 'daftarPelanggan':
                $controller->daftarPelanggan();
                break;
            case 'tambah':
                $controller->tambah();
                break;
            case 'simpan':
                $controller->simpan();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'update':
                $controller->update();
                break;
            case 'hapus':
                $controller->hapus();
                break;
            default:
                echo "Aksi pelanggan tidak ditemukan!";
        }
        break;

    case 'transaksi':
        $controller = new TransaksiController();
        // Mengganti default dari 'daftarTransaksi' menjadi 'daftarServis'
        $subaction = isset($_GET['subaction']) ? $_GET['subaction'] : 'daftarServis';

        switch ($subaction) {
            // Aksi lama: daftarTransaksi, diganti menjadi daftarServis
            case 'daftarServis':
                $controller->daftarServis();
                break;

            // Aksi lama: tambah, diganti menjadi tambahServis
            case 'tambahServis':
                $controller->tambahServis();
                break;

            // Aksi lama: simpan, diganti menjadi simpanServis
            case 'simpanServis':
                $controller->simpanServis();
                break;

            // Aksi lama: hapus, diganti menjadi hapusServis
            case 'hapusServis':
                if (isset($_GET['id'])) {
                    $controller->hapusServis($_GET['id']);
                }
                break;

            default:
                // Default diarahkan ke daftar Servis
                $controller->daftarServis();
                break;
        }
        break;

    // Menghapus case 'detail_transaksi' karena detail akan dihandle di bawah 'transaksi'
    /*
    case 'detail_transaksi':
        $controller = new TransaksiController();
        $controller->detailServis(); // Mengganti detail()
        break;
    */
    
    // TAMBAHAN: Handle detail Servis, walaupun bisa dihandle di case 'transaksi'
    case 'detailServis': 
        $controller = new TransaksiController();
        $controller->detailServis();
        break;


    case 'dashboard':
        $controller = new HomeController();
        $controller->index();
        break;


    case 'index':
    default:
        $controller = new HomeController();
        $controller->index();
        break;
}