<?php
// --- INISIALISASI VARIABEL AGAR TIDAK ERROR DAN MEMILIKI NILAI AWAL ---
$final = null;              // Menyimpan nilai akhir
$grade = "-";               // Menyimpan huruf grade
$status = "-";              // Menyimpan status kelulusan
$alert = "";                // Menyimpan pesan error
$cardClass = "bg-light";    // Warna background card default
$buttonClass = "btn-secondary"; // Warna tombol default

// Mengecek apakah tombol "proses" ditekan
if (isset($_POST["proses"])) {

    // CEK APAKAH ADA INPUT YANG KOSONG
    if (
        $_POST["nama"] == "" ||
        $_POST["nim"] == "" ||
        $_POST["absen"] == "" ||
        $_POST["tugas"] == "" ||
        $_POST["uts"] == "" ||
        $_POST["uas"] == ""
    ) {

        // Jika ada yang kosong, tampilkan alert error
        $alert = '
            <div class="alert alert-danger mt-3">
                Semua kolom harus diisi!
            </div>
        ';
    } else {

        // --- AMBIL DATA DARI FORM ---
        $nama  = $_POST["nama"];     // Nama mahasiswa
        $nim   = $_POST["nim"];      // NIM mahasiswa
        $absen = (int) $_POST["absen"]; // Nilai kehadiran
        $tugas = (int) $_POST["tugas"]; // Nilai tugas
        $uts   = (int) $_POST["uts"];   // Nilai UTS
        $uas   = (int) $_POST["uas"];   // Nilai UAS

        // --- HITUNG NILAI AKHIR (DENGAN BOBOT) ---
        // Absen 10%, Tugas 20%, UTS 30%, UAS 40%
        $final = ($absen * 0.10) + ($tugas * 0.20) + ($uts * 0.30) + ($uas * 0.40);

        // --- TENTUKAN GRADE BERDASARKAN NILAI AKHIR ---
        if ($final >= 85)       $grade = "A";
        elseif ($final >= 70)  $grade = "B";
        elseif ($final >= 55)  $grade = "C";
        elseif ($final >= 40)  $grade = "D";
        else                   $grade = "E";

        // --- CEK KELULUSAN DENGAN SYARAT TAMBAHAN ---
        // Harus nilai final >= 60 dan nilai komponen tidak terlalu rendah
        $lulus = (
            $final >= 60 &&
            $absen > 70 &&
            $tugas >= 40 &&
            $uts >= 40 &&
            $uas >= 40
        );

        // Jika kehadiran ≤ 70 otomatis gagal
        if ($absen <= 70) {
            $status = "TIDAK LULUS";
            $cardClass = "bg-danger text-white";   // Warna merah
            $buttonClass = "btn-danger";
        }
        // Jika memenuhi semua syarat lulus
        elseif ($lulus) {
            $status = "LULUS";
            $cardClass = "bg-success text-white";  // Warna hijau
            $buttonClass = "btn-success";
        }
        // Jika nilai ada yang kurang tapi tidak nol
        else {
            $status = "TIDAK LULUS";
            $cardClass = "bg-warning";             // Warna kuning
            $buttonClass = "btn-warning";
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Penilaian Mahasiswa</title>

    <!-- Import CSS Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="p-4">

<div class="container">

    <!-- Judul Form -->
    <h4 class="mb-3 text-center bg-primary text-white p-2 rounded">
        Form Penilaian Mahasiswa
    </h4>

    <!-- FORM INPUT DATA -->
    <form method="post" class="card p-3">

        <!-- Input Nama -->
        <label class="form-label fw-bold">Masukkan Nama</label>
        <input type="text" name="nama" class="form-control mb-2" placeholder="Agus">

        <!-- Input NIM -->
        <label class="form-label fw-bold">Masukkan NIM</label>
        <input type="text" name="nim" class="form-control mb-3" placeholder="202332xxx">

        <!-- Input Nilai Kehadiran -->
        <label class="form-label fw-bold">Nilai Kehadiran (10%)</label>
        <input type="number" name="absen" class="form-control mb-2" placeholder="Untuk lulus minimal 70%">

        <!-- Input Nilai Tugas -->
        <label class="form-label fw-bold">Nilai Tugas (20%)</label>
        <input type="number" name="tugas" class="form-control mb-2" placeholder="0-100">

        <!-- Input Nilai UTS -->
        <label class="form-label fw-bold">Nilai UTS (30%)</label>
        <input type="number" name="uts" class="form-control mb-2" placeholder="0-100">

        <!-- Input Nilai UAS -->
        <label class="form-label fw-bold">Nilai UAS (40%)</label>
        <input type="number" name="uas" class="form-control mb-3" placeholder="0-100">

        <!-- Tombol Kirim -->
        <button class="btn btn-primary" name="proses">Proses</button>

        <!-- Tampilkan pesan error jika ada -->
        <?php echo $alert; ?>

    </form>

    <!-- Bagian hasil hanya muncul jika nilai final sudah dihitung -->
    <?php if ($final !== null): ?>

        <div class="card mt-4">

            <!-- Header card menunjukkan warna sesuai status -->
            <div class="card-header fw-bold text-white <?php echo ($status == 'LULUS') ? 'bg-success' : 'bg-danger'; ?>">
                Hasil Penilaian
            </div>

            <div class="card-body">

                <!-- Baris nama & nim -->
                <div class="d-flex justify-content-between fw-bold mb-3">
                    <span>Nama: <?php echo $nama; ?></span>
                    <span>NIM: <?php echo $nim; ?></span>
                </div>

                <!-- Tampilkan nilai-nilai -->
                <p><strong>Nilai Kehadiran:</strong> <?php echo $absen; ?>%</p>
                <p><strong>Nilai Tugas:</strong> <?php echo $tugas; ?></p>
                <p><strong>Nilai UTS:</strong> <?php echo $uts; ?></p>
                <p><strong>Nilai UAS:</strong> <?php echo $uas; ?></p>

                <!-- Nilai akhir & grade -->
                <p><strong>Nilai Akhir:</strong> <?php echo number_format($final, 2); ?></p>
                <p><strong>Grade:</strong> <?php echo $grade; ?></p>

                <!-- Status kelulusan -->
                <p><strong>Status:</strong>
                    <?php if ($lulus): ?>
                        <span class="text-success"><?php echo $status; ?></span>
                    <?php else: ?>
                        <span class="text-danger"><?php echo $status; ?></span>
                    <?php endif; ?>
                </p>

                <!-- Tombol Selesai -->
                <a
                href="<?php echo $_SERVER['PHP_SELF']; ?>"
                class="btn <?php echo ($status == 'LULUS') ? 'btn-success' : 'btn-danger'; ?> w-100 mt-2">
                Selesai
                </a>


            </div>
        </div>

    <?php endif; ?>

</div>

<!-- Script bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>