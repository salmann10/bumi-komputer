<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi - BUMI KOMPUTER</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


    <style>
        /* -------------------------------------- */
        /* ===== BACKGROUND ANIMATED PUTIH & BIRU (BODY) ===== */
        /* -------------------------------------- */
        body {
            min-height: 100vh;
            /* Gradien: Biru terang (#cce0ff), Putih (#ffffff), dan biru muda (#e0f7ff) */
            background: linear-gradient(120deg, #cce0ff, #ffffff, #e0f7ff);
            background-size: 300% 300%;
            animation: gradientMove 15s ease-in-out infinite;
            color: #343a40; /* Font dasar gelap untuk kontras */
            overflow-x: hidden;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* -------------------------------------- */
        /* ===== NAVBAR (BIRU SOLID & FIXED TOP) ===== */
        /* -------------------------------------- */
        .top-navbar {
            background: #0d6efd !important; /* Biru Solid (Primary) */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            width: 100%;
            height: 60px;
            padding: 12px 20px;
            z-index: 3000;
            display: flex;
            align-items: center;
        }

        .navbar-brand, #sidebarToggle {
            color: white !important;
            font-weight: 700;
        }

        #sidebarToggle {
            font-size: 22px;
            cursor: pointer;
            margin-right: 15px;
            border: none;
            background: none;
        }

        /* -------------------------------------- */
        /* ===== OFFCANVAS (SIDEBAR RESPONSIVE) ===== */
        /* -------------------------------------- */
        .offcanvas {
            background: #ffffff; /* Background sidebar Putih */
            color: #343a40;
            border-right: 1px solid #dee2e6;
            width: 250px;
            z-index: 3500;
        }

        .offcanvas-header {
            border-bottom: 1px solid #dee2e6;
        }

        .offcanvas-title {
            color: #0d6efd;
            font-weight: 700;
        }

        /* Styling link menu */
        .offcanvas .nav-link {
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            color: #343a40;
            text-decoration: none;
            font-size: 15px;
            transition: 0.2s ease;
        }

        .offcanvas .nav-link:hover,
        .offcanvas .nav-link.active {
            background: #e9ecef;
            color: #0d6efd;
            border-left: 3px solid #0d6efd; /* Aksen biru */
            padding-left: 17px;
        }

        /* -------------------------------------- */
        /* ===== CONTENT & TABLE STYLING ===== */
        /* -------------------------------------- */
        .content {
            padding: 90px 40px 40px; /* Padding diatur setelah navbar (60px) */
            color: #343a40; /* Warna font konten gelap */
            transition: 0.3s ease;
        }
        
        /* Table Wrapper/Card */
        .table-wrapper {
            background: #ffffff; /* Putih Solid */
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08); /* Shadow modern */
            padding: 0;
            overflow: hidden;
            margin-top: 20px;
        }

        .table-responsive {
            padding: 20px;
        }

        .table-modern {
            width: 100%;
            margin-bottom: 0;
            color: #343a40;
        }

        .table-modern thead th {
            background: #f8f9fa; /* Header agak abu-abu muda */
            padding: 14px;
            color: #0d6efd; /* Teks header biru */
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }

        .table-modern tbody tr {
            transition: background-color 0.2s ease;
        }

        .table-modern tbody tr:hover {
            background-color: #f8f9fa; /* Hover abu-abu sangat muda */
        }

        .table-modern td {
            padding: 14px;
            border-top: 1px solid #e9ecef;
            color: #555;
        }
        
        .table-modern tbody tr:last-child td {
            border-bottom: none;
        }

        /* BUTTONS MODERN */
        .btn-add {
            background: #0d6efd;
            color: white !important;
            border-radius: 8px;
            padding: 8px 18px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            gap: 8px;
            align-items: center;
            transition: background-color 0.2s ease;
        }

        .btn-add:hover {
            background: #0b5ed7;
            color: white;
        }

        /* Action Buttons (Detail/Hapus) */
        .btn-aksi {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            margin: 0 2px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-detail {
            color: #ffc107; /* Kuning/Warning */
            background: rgba(255, 193, 7, 0.1);
        }
        .btn-detail:hover {
            background: rgba(255, 193, 7, 0.2);
            color: #e0a800; /* Kuning gelap */
        }

        .btn-hapus {
            color: #dc3545;
            background: rgba(220, 53, 69, 0.1);
        }
        .btn-hapus:hover {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
        }
    </style>
</head>

<body>

    <nav class="navbar top-navbar navbar-dark">
        <div class="container-fluid">
            <button class="btn btn-link p-0 me-3 d-flex align-items-center" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas" id="sidebarToggle">
                <i class="bi bi-list fs-4"></i>
            </button>

            <span class="navbar-brand me-auto">BUMI KOMPUTER</span>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="offcanvasLabel">

        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasLabel">BUMI KOMPUTER</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body p-0">
      <ul class="navbar-nav">
        <li>
            <a href="index.php?action=index" class="nav-link ">
              <i class="bi bi-house-door"></i><span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="index.php?action=produk" class="nav-link">
              <i class="bi bi-box-seam"></i><span>Sparepart</span>
            </a>
        </li>
        <li>
            <a href="index.php?action=pelanggan" class="nav-link">
              <i class="bi bi-people"></i><span>Customer</span>
            </a>
        </li>
        <li>
            <a href="index.php?action=transaksi" class="nav-link active">
              <i class="bi bi-receipt"></i><span>Daftar Service</span>
            </a>
        </li>
        <li>
            <a href="index.php?action=login&subaction=logout" class="nav-link">
              <i class="bi bi-box-arrow-right"></i><span>Logout</span>
            </a>
        </li>
      </ul>
    </div>
    </div>


    <div class="content">
        <h3 class="fw-bold mb-4">
            <i class="bi bi-receipt text-primary"></i> Daftar Servis Pelanggan
        </h3>

        <a href="index.php?action=transaksi&subaction=tambahServis" class="btn btn-add mb-4">
            <i class="bi bi-plus-circle"></i> Tambah Servis
        </a>

        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>No. Servis</th>
                            <th>Nama Pelanggan</th>
                            <th style="width: 150px;">Tanggal Masuk</th>
                            <th style="width: 150px;">Biaya Final</th>
                            <th style="width: 100px;">Status</th>
                            <th style="width: 220px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($data)): ?>
                            <?php $nomor = 1; ?>
                            <?php foreach ($data as $servis): ?>
                                <tr>
                                    <td><?= $nomor++; ?></td>
                                    <td><?= $servis['id_servis']; ?></td>
                                    <td><?= $servis['nama_pelanggan']; ?></td>
                                    <td><?= date('d/m/Y', strtotime($servis['tanggal_masuk'])); ?></td>
                                    <td>Rp <?= number_format($servis['total_biaya_final'], 0, ',', '.'); ?></td>
                                    <td><span class="badge bg-<?= ($servis['status_servis'] == 'Selesai' ? 'success' : ($servis['status_servis'] == 'Dikerjakan' ? 'warning' : 'primary')); ?>"><?= $servis['status_servis']; ?></span></td>
                                    <td>
                                        <a href="index.php?action=transaksi&subaction=detailServis&id=<?= $servis['id_servis']; ?>"
                                            class="btn btn-aksi btn-detail">Detail Servis</a>

                                        <a href="index.php?action=transaksi&subaction=hapusServis&id=<?= $servis['id_servis']; ?>"
                                            class="btn btn-aksi btn-hapus" onclick="return confirm('Yakin ingin menghapus Servis No. <?= $servis['id_servis']; ?>?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data servis.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Opsional: Menutup Offcanvas setelah mengklik salah satu tautan menu
        document.querySelectorAll('.offcanvas-body .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.bootstrap) {
                    const offcanvasElement = document.getElementById('sidebarOffcanvas');
                    const offcanvas = bootstrap.Offcanvas.getInstance(offcanvasElement);
                    if (offcanvas) {
                        offcanvas.hide();
                    }
                }
            });
        });
    </script>

</body>

</html>