<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Tambah Transaksi/Servis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Mengambil style body dari produk_view.php */
        body {
            min-height: 100vh;
            /* Gradien: Biru terang (#cce0ff), Putih (#ffffff), dan biru muda (#e0f7ff) */
            background: linear-gradient(120deg, #cce0ff, #ffffff, #e0f7ff);
            background-size: 300% 300%;
            animation: gradientMove 15s ease-in-out infinite;
            color: #343a40;
            overflow-x: hidden;
            font-family: 'Inter', sans-serif;
            padding: 30px 0;
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }
        
        /* Styling Card untuk menampung form agar mirip seperti elemen di dashboard */
        .form-card {
            max-width: 900px; /* Lebar lebih besar karena ada tabel */
            margin: 50px auto;
            padding: 30px;
            border-radius: 12px;
            background-color: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: none;
        }
        
        /* Style untuk Tombol Simpan */
        .btn-simpan {
            background-color: #ffc107; /* Warna Kuning/Warning untuk Servis/Transaksi */
            border-color: #ffc107;
            color: #212529;
            font-weight: 600;
        }

        .btn-simpan:hover {
            background-color: #e0a800;
            border-color: #e0a800;
            color: #212529;
        }

        /* Styling tambahan untuk tabel di dalam card */
        .table-form th, .table-form td {
            vertical-align: middle;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="form-card">
            <h3 class="fw-bold mb-3">
                <i class="bi bi-tools me-2"></i>
                + Tambah Servis Baru
            </h3>
            <hr class="mb-4">

            <form method="POST" action="index.php?action=transaksi&subaction=simpanServis">
                <!-- Input untuk Nomor Nota (id_servis) -->
                <div class="mb-3">
                    <label for="id_servis" class="form-label fw-semibold">No. Nota Servis</label>
                    <!-- Nilai 'value' hanya akan ada jika mode edit, tapi karena ini form 'tambah', diabaikan -->
                    <input type="text" name="id_servis" class="form-control" value="<?= $data['id_servis'] ?? ''; ?>"
                        required>
                </div>

                <!-- PILIH PELANGGAN -->
                <div class="mb-4">
                    <label for="id_pelanggan" class="form-label fw-semibold">Pelanggan</label>
                    <select class="form-select" id="id_pelanggan" name="id_pelanggan" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        <?php foreach ($pelanggan as $p): ?>
                            <option value="<?= $p['id_pelanggan']; ?>">
                                <?= htmlspecialchars($p['nama']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- DETAIL BARANG/PERMASALAHAN SERVIS -->
                <h5 class="fw-bold mt-4 mb-3">
                    Detail Servis
                </h5>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Kerusakan / Perangkat</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3" required></textarea>
                </div>

                <!-- TABEL BARANG (Sparepart) -->
                <h5 class="fw-bold mt-5 mb-3">
                    Sparepart yang Digunakan (Opsional)
                </h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-form">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Barang/Sparepart</th>
                                <th>Harga Satuan</th>
                                <th>Stok Tersedia</th>
                                <th style="width: 150px;">Jumlah Dipakai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($barang)): ?>
                                <?php foreach ($barang as $b): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($b['nama']); ?></td>
                                        <td>Rp <?= number_format($b['harga'], 0, ',', '.'); ?></td>
                                        <td><?= $b['stok']; ?></td>
                                        <td>
                                            <!-- Field input jumlah beli -->
                                            <input type="number" class="form-control form-control-sm text-center"
                                                name="barang[<?= $b['kode_barang']; ?>]"
                                                value="0"
                                                min="0"
                                                max="<?= $b['stok']; ?>">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Tidak ada data sparepart/barang yang tersedia.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- END TABEL BARANG -->

                <div class="d-flex justify-content-end gap-2 pt-3 mt-4 border-top">
                    <a href="index.php?action=transaksi" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-warning btn-simpan">
                        <i class="bi bi-save"></i> Simpan Servis
                    </button>
                    <!-- Tombol Reset dihapus agar lebih fokus ke Simpan dan Kembali -->
                </div>

            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>