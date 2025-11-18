<?php require_once 'config/database.php';
class Transaksi
{
    private $conn;
    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    // 1. Tampilkan Semua Servis (Header)
    public function tampilkanSemuaServis()
    {
        $sql = "SELECT 
                s.id_servis,
                s.tanggal_masuk,
                s.biaya_jasa,
                s.total_biaya_final,
                s.status_servis,
                p.nama AS nama_pelanggan
            FROM servis s
            JOIN pelanggan p ON s.id_pelanggan = p.id_pelanggan
            ORDER BY s.id_servis DESC";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // 2. Tambah Servis Header (Simpan ke tabel servis)
    public function tambahServisHeader($data) 
    {
        $query = "INSERT INTO servis (id_pelanggan, deskripsi_masalah, biaya_jasa, total_biaya_final, status_servis) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        $stmt->bind_param(
            "isdss", // i=int, s=string, d=decimal
            $data['id_pelanggan'],
            $data['deskripsi_masalah'],
            $data['biaya_jasa'],
            $data['total_biaya_final'],
            $data['status_servis']
        );

        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            return $this->conn->insert_id; // Mengembalikan ID servis yang baru dibuat
        } else {
            // Handle error in model and log it
            error_log("Gagal tambah Servis Header: " . $stmt->error);
            return false;
        }
    }
    
    // 3. Tambah Servis Detail (Simpan sparepart ke tabel servis_detail)
    public function tambahServisDetail($id_servis, $kode_barang, $jumlah, $total_harga_sparepart) 
    {
        // tabel lama 'transaksi' kini menjadi 'servis_detail'
        $query = "INSERT INTO servis_detail (id_servis, kode_barang, jumlah, total_harga) 
                  VALUES (?, ?, ?, ?)"; 
        $stmt = $this->conn->prepare($query);

        $stmt->bind_param(
            "iiid", // i=int, d=decimal
            $id_servis,
            $kode_barang,
            $jumlah,
            $total_harga_sparepart
        );

        return $stmt->execute(); // Mengembalikan true/false
    }
    
    public function updateServisHeader($id_servis, $data)
    {
        $query = "UPDATE servis SET 
                  id_pelanggan = ?, 
                  deskripsi_masalah = ?, 
                  biaya_jasa = ?, 
                  total_biaya_final = ?, 
                  status_servis = ? 
                  WHERE id_servis = ?";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bind_param(
            "isdsdi", // i=int, s=string, d=decimal, i=int (id_servis)
            $data['id_pelanggan'],
            $data['deskripsi_masalah'],
            $data['biaya_jasa'],
            $data['total_biaya_final'],
            $data['status_servis'],
            $id_servis
        );

        return $stmt->execute(); // Mengembalikan true/false
    }

    // 5. Hapus Detail Servis (Semua item sparepart untuk Servis tertentu)
    public function hapusDetailServisByIdServis($id_servis)
    {
        $query = "DELETE FROM servis_detail WHERE id_servis = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id_servis);
        return $stmt->execute();
    }

    // 6. Hapus Servis (Hapus Detail dulu, baru Hapus Header)
    public function hapusServis($id)
    {
        // ... (Fungsi ini sama seperti sebelumnya, menggunakan transaksi database) ...
        $this->conn->begin_transaction();
        try {
            // Hapus detail servis (dari tabel servis_detail)
            $query_detail = "DELETE FROM servis_detail WHERE id_servis = ?";
            $stmt_detail = $this->conn->prepare($query_detail);
            $stmt_detail->bind_param("i", $id);
            $stmt_detail->execute();

            // Hapus header servis (dari tabel servis)
            $query_header = "DELETE FROM servis WHERE id_servis = ?";
            $stmt_header = $this->conn->prepare($query_header);
            $stmt_header->bind_param("i", $id);
            $stmt_header->execute();

            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            $this->conn->rollback();
            // log error
            error_log("Error saat menghapus Servis: " . $e->getMessage());
            return false;
        }
    }

    // 7. Ambil Detail Servis Lengkap (Header dan Semua Detail Sparepart)
    public function getServisById($id)
    {
        $query = "SELECT s.*, 
                         p.nama AS nama_pelanggan,
                         p.telepon AS telepon_pelanggan,
                         p.alamat AS alamat_pelanggan
                  FROM servis s
                  JOIN pelanggan p ON s.id_pelanggan = p.id_pelanggan
                  WHERE s.id_servis = '$id'";

        $header = $this->conn->query($query)->fetch_assoc();

        // Ambil detail sparepart
        $query_detail = "SELECT sd.*, 
                                b.nama AS nama_barang, 
                                b.harga AS harga_satuan
                         FROM servis_detail sd
                         JOIN barang b ON sd.kode_barang = b.kode_barang
                         WHERE sd.id_servis = '$id'";
        
        $detail = $this->conn->query($query_detail)->fetch_all(MYSQLI_ASSOC);

        return [
            'header' => $header,
            'detail' => $detail
        ];
    }
    
    // 8. Ambil Detail Sparepart (Hanya untuk membandingkan stok saat update)
    public function getServisDetailById($id_servis)
    {
        $query = "SELECT kode_barang, jumlah FROM servis_detail WHERE id_servis = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id_servis);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function countServis()
    {
        $sql = "SELECT COUNT(*) AS total FROM servis";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc()['total'];
    }
}