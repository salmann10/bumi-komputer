<?php 
require_once 'app/models/Transaksi.php'; // Masih menggunakan nama file lama
require_once 'config/database.php';
require_once 'app/models/Produk.php'; // Asumsi Produk.php tetap ada untuk kurangiStok

class TransaksiController
{
    // UBAH FUNGSI: daftarTransaksi -> daftarServis
    public function daftarServis()
    {
        $transaksi = new Transaksi();
        $data = $transaksi->tampilkanSemuaServis(); // Mengambil data dari tabel 'servis'
        
        // MEMBUTUHKAN View baru: servis_view.php (sebelumnya transaksi_view.php)
        require 'app/views/transaksi_view.php'; 
    }

    // UBAH FUNGSI: tambah -> tambahServis
    public function tambahServis()
    {
        $database = new Database();
        $conn = $database->getConnection();

        // Ambil data Barang
        $barang = [];
        $result = $conn->query("SELECT * FROM barang WHERE stok > 0"); // Hanya tampilkan yang ready
        if ($result && $result->num_rows > 0) {
            $barang = $result->fetch_all(MYSQLI_ASSOC);
        }

        // Ambil data Pelanggan
        $pelanggan = [];
        $result2 = $conn->query("SELECT * FROM pelanggan");
        if ($result2 && $result2->num_rows > 0) {
            $pelanggan = $result2->fetch_all(MYSQLI_ASSOC);
        }

        // MEMBUTUHKAN Form View baru: servis_form.php (sebelumnya transaksi_form.php)
        require 'app/Views/transaksi_form.php'; 
    }
    
    // UBAH FUNGSI: simpan -> simpanServis (Menggunakan 2-Step Insert)
    public function simpanServis()
    {
        $transaksi = new Transaksi();
        $produk = new Produk(); // Asumsi class Produk memiliki fungsi kurangiStok

        // Data Servis Header
        $id_servis = $_POST['id_servis'];
        $id_pelanggan = $_POST['id_pelanggan'];
        $deskripsi_masalah = $_POST['deskripsi_masalah']; // Input baru
        $biaya_jasa = (float) ($_POST['biaya_jasa'] ?? 0); // Input baru
        $status_servis = $_POST['status_servis'] ?? 'Menunggu'; // Input baru/default

        // Data Servis Detail
        $barang_dibeli = $_POST['barang'];

        $database = new Database();
        $conn = $database->getConnection();

        $dataBarang = [];
        $result = $conn->query("SELECT kode_barang, harga FROM barang");
        while ($row = $result->fetch_assoc()) {
            $dataBarang[$row['kode_barang']] = (float) $row['harga'];
        }

        // 1. Hitung Total Harga Sparepart & Kurangi Stok
        $total_sparepart_price = 0;
        $details = [];

        foreach ($barang_dibeli as $kode_barang => $jumlah) {
            $jumlah = (int) $jumlah;
            if ($jumlah > 0 && isset($dataBarang[$kode_barang])) {
                $harga_satuan = $dataBarang[$kode_barang];
                $total_harga_barang = $harga_satuan * $jumlah;
                
                $total_sparepart_price += $total_harga_barang;

                $details[] = [
                    'kode_barang' => $kode_barang,
                    'jumlah' => $jumlah,
                    'total_harga' => $total_harga_barang
                ];
                
                // Kurangi Stok Barang
                $produk->kurangiStok($kode_barang, $jumlah);
            }
        }
        
        // Hitung Total Biaya Final
        $total_biaya_final = $biaya_jasa + $total_sparepart_price;


        // 2. Simpan Servis Header
        $id_servis = $transaksi->tambahServisHeader([

            'id_servis'         => $id_servis,
            'id_pelanggan'      => $id_pelanggan,
            'deskripsi_masalah' => $deskripsi_masalah,
            'biaya_jasa'        => $biaya_jasa,
            'total_biaya_final' => $total_biaya_final,
            'status_servis'     => $status_servis 
        ]);

        if ($id_servis) {
            // 3. Simpan Servis Detail
            foreach ($details as $d) {
                $transaksi->tambahServisDetail(
                    $id_servis ['id_servis'],
                    $d['kode_barang'],
                    $d['jumlah'],
                    $d['total_harga']
                );
            }
        }
        
        header('Location: index.php?action=transaksi'); 
        exit;
    }

    // FUNGSI edit & update LAMA DIHAPUS karena memerlukan logic yang jauh lebih kompleks untuk Servis

    // UBAH FUNGSI: hapus -> hapusServis
    public function hapusServis($id)
    {
        $transaksi = new Transaksi();
        $transaksi->hapusServis($id); // Memanggil fungsi baru di Model
        header('Location: index.php?action=transaksi');
    }

    // UBAH FUNGSI: detail -> detailServis
    public function detailServis()
    {
        $model = new Transaksi();
        $id = $_GET['id'];
        $data = $model->getServisById($id); // Memanggil fungsi baru di Model
        
        // MEMBUTUHKAN View detail baru: detail_servis.php (sebelumnya detail_transaksi.php)
        require 'app/views/detail_transaksi.php'; 
    }
}