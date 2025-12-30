<!DOCTYPE html>
<html lang="id">
<?php 
session_start();

// 1. Cek Keamanan (Sama seperti file utama)
if (empty($_SESSION['role'])) {
    echo "<script>alert('Akses ditolak.'); window.close();</script>";
    exit;
} elseif ($_SESSION['role'] == 2) {
    if (empty($_SESSION['email'])) {
        echo "<script>window.close();</script>";
        exit;
    } else {
        include "../../../koneksi.php"; // Sesuaikan path ini jika perlu
    }
}

// 2. Fungsi API (Sama seperti file utama)
function callFlaskAPI($endpoint, $data = null) {
    $api_url = "http://localhost:5003" . $endpoint; 
    $options = [
        'http' => [
            'header' => "Content-type: application/json\r\n",
            'method' => $data ? 'POST' : 'GET',
            'timeout' => 30
        ]
    ];
    if ($data) {
        $options['http']['content'] = json_encode($data);
    }
    $context = stream_context_create($options);
    try {
        $response = file_get_contents($api_url, false, $context);
        return json_decode($response, true);
    } catch (Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// 3. Ambil Data
// Default ke keuntungan jika tidak ada post
$jenis_optimasi = isset($_POST['jenis_optimasi']) ? $_POST['jenis_optimasi'] : 'keuntungan';

// Ambil data hasil optimasi dari API
$hasil_optimasi = callFlaskAPI('/api/optimasi', ['jenis_optimasi' => $jenis_optimasi]);

// Ambil info user untuk tanda tangan
$query_user = mysqli_query($koneksi, "SELECT nama_lengkap FROM users WHERE email='$_SESSION[email]'");
$user_data = mysqli_fetch_array($query_user);
$nama_pencetak = $user_data['nama_lengkap'];
?>

<head>
    <meta charset="utf-8">
    <title>Cetak Laporan Optimasi - <?php echo date('d-m-Y'); ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <style>
        body {
            background-color: white;
            font-family: "Times New Roman", Times, serif;
            color: black;
        }
        .header-laporan {
            border-bottom: 3px double black;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .table thead th {
            background-color: #f2f2f2 !important;
            color: black !important;
            border: 1px solid black !important;
            -webkit-print-color-adjust: exact; 
        }
        .table td {
            border: 1px solid black !important;
        }
        .signature-section {
            margin-top: 50px;
            page-break-inside: avoid;
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; margin: 0; }
        }
    </style>
</head>

<body>

    <div class="container mt-4">
        <div class="no-print mb-3 text-right">
            <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak Sekarang</button>
            <button onclick="window.close()" class="btn btn-danger"><i class="fas fa-times"></i> Tutup</button>
        </div>

        <div class="text-center header-laporan">
            <h2 class="font-weight-bold text-uppercase">QISTHY HIJAB</h2>
            <h5>Laporan Hasil Optimasi Produksi (Metode Simpleks)</h5>
            <small>Dicetak pada: <?php echo date('d F Y, H:i'); ?> WIB</small>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr>
                        <td width="150"><strong>Jenis Optimasi</strong></td>
                        <td>: <?php echo ucfirst($jenis_optimasi); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Status</strong></td>
                        <td>: <?php echo ($hasil_optimasi['success']) ? 'Berhasil (Optimal)' : 'Gagal'; ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6 text-right">
                <div class="alert alert-secondary p-2 d-inline-block border-dark">
                    <strong>Total <?php echo ucfirst($jenis_optimasi); ?> Maksimal:</strong><br>
                    <span style="font-size: 1.2rem;">Rp <?php echo number_format($hasil_optimasi['nilai_optimal'], 0, ',', '.'); ?></span>
                </div>
            </div>
        </div>

        <?php if ($hasil_optimasi && $hasil_optimasi['success']): ?>

            <h5 class="font-weight-bold mt-2">A. Detail Produksi Optimal</h5>
            <table class="table table-bordered table-sm text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Hijab</th>
                        <th>Nama Produk</th>
                        <th>Produksi (Kodi)</th>
                        <th>Produksi (Unit)</th>
                        <th>Subtotal <?php echo ucfirst($jenis_optimasi); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $total_produksi_unit = 0;
                    foreach ($hasil_optimasi['produksi_optimal'] as $kode => $prod): 
                        $total_produksi_unit += $prod['produksi_unit'];
                        $val = ($jenis_optimasi == 'keuntungan') ? $prod['total_keuntungan'] : $prod['total_omzet'];
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $kode; ?></td>
                        <td class="text-left"><?php echo $prod['nama_hijab']; ?></td>
                        <td><?php echo number_format($prod['produksi_kodi'], 2); ?></td>
                        <td><?php echo number_format($prod['produksi_unit'], 0, ',', '.'); ?></td>
                        <td class="text-right">Rp <?php echo number_format($val, 0, ',', '.'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="font-weight-bold" style="background-color: #f2f2f2;">
                        <td colspan="4" class="text-right">Total Keseluruhan</td>
                        <td><?php echo number_format($total_produksi_unit, 0, ',', '.'); ?> Unit</td>
                        <td class="text-right">Rp <?php echo number_format($hasil_optimasi['nilai_optimal'], 0, ',', '.'); ?></td>
                    </tr>
                </tfoot>
            </table>

            <h5 class="font-weight-bold mt-4">B. Penggunaan Sumber Daya (Analisis Slack)</h5>
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Nama Kendala</th>
                        <th class="text-center">Kapasitas Tersedia</th>
                        <th class="text-center">Terpakai</th>
                        <th class="text-center">Sisa (Slack)</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hasil_optimasi['slack_variables'] as $nama => $slack): 
                        $habis = ($slack['sisa'] <= 0.01); // Toleransi desimal
                    ?>
                    <tr>
                        <td><?php echo $nama; ?></td>
                        <td class="text-center"><?php echo number_format($slack['kapasitas'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($slack['digunakan'], 2); ?></td>
                        <td class="text-center font-weight-bold"><?php echo number_format($slack['sisa'], 2); ?></td>
                        <td class="text-center">
                            <?php echo $habis ? '<span class="badge badge-dark">Habis (Scarce)</span>' : 'Bersisa (Abundant)'; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>
            <div class="alert alert-danger">
                Data optimasi tidak dapat ditampilkan atau terjadi kesalahan perhitungan.
            </div>
        <?php endif; ?>

        <div class="row signature-section">
            <div class="col-md-8"></div>
            <div class="col-md-4 text-center">
                <p>Gresik, <?php echo date('d F Y'); ?></p>
                <p>Mengetahui/Dibuat Oleh,</p>
                <br><br><br>
                <p class="font-weight-bold text-uppercase">( <?php echo $nama_pencetak; ?> )</p>
                <p>pegawai / Manajer Produksi</p>
            </div>
        </div>

    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>