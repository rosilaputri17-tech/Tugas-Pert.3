<?php
// Data Anggota
$nama_anggota = "Budi Santoso";
$total_pinjaman = 2;
$buku_terlambat = 1;
$hari_keterlambatan = 5; // hari

// Aturan
$max_pinjaman = 3;
$denda_per_hari = 1000;
$max_denda = 50000;

// Hitung denda
$total_denda = $buku_terlambat * $hari_keterlambatan * $denda_per_hari;

// Batasi maksimal denda
if ($total_denda > $max_denda) {
    $total_denda = $max_denda;
}

// Cek status peminjaman (IF-ELSEIF-ELSE)
echo "<h2>Informasi Anggota</h2>";
echo "Nama: $nama_anggota <br>";
echo "Total Pinjaman: $total_pinjaman <br>";
echo "Buku Terlambat: $buku_terlambat <br><br>";

echo "<h3>Status Peminjaman:</h3>";

if ($buku_terlambat > 0) {
    echo "Tidak bisa meminjam buku karena ada keterlambatan.<br>";
} elseif ($total_pinjaman >= $max_pinjaman) {
    echo "Tidak bisa meminjam buku karena sudah mencapai batas maksimal.<br>";
} else {
    echo "Boleh meminjam buku.<br>";
}

// Tampilkan denda jika ada keterlambatan
if ($buku_terlambat > 0) {
    echo "<br>Peringatan: Anda memiliki keterlambatan!<br>";
    echo "Total denda: Rp " . number_format($total_denda, 0, ',', '.') . "<br>";
}

// Tentukan level member (SWITCH)
echo "<br><h3>Level Member:</h3>";

switch (true) {
    case ($total_pinjaman >= 0 && $total_pinjaman <= 5):
        echo "Bronze";
        break;
    case ($total_pinjaman >= 6 && $total_pinjaman <= 15):
        echo "Silver";
        break;
    case ($total_pinjaman > 15):
        echo "Gold";
        break;
    default:
        echo "Tidak diketahui";
        break;
}
?>