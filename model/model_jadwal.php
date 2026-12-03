<?php
function ambilData($sql)
{
    global $koneksi;
    return mysqli_fetch_all(mysqli_query($koneksi, $sql), MYSQLI_ASSOC);
}

function semuaKamar()
{
    return ambilData("SELECT * FROM kamar ORDER BY nomor");
}

function cariKamar($id)
{
    $hasil = ambilData("SELECT * FROM kamar WHERE id = " . (int) $id);
    return $hasil[0] ?? null;
}

function semuaPetugas()
{
    return ambilData("SELECT * FROM petugas ORDER BY id");
}

function jadwalMinggu($senin)
{
    global $koneksi;
    $senin = mysqli_real_escape_string($koneksi, $senin);
    return ambilData("SELECT jadwal.*, kamar.nomor, kamar.tipe, kamar.status, petugas.nama
        FROM jadwal
        JOIN kamar ON kamar.id = jadwal.kamar_id
        JOIN petugas ON petugas.id = jadwal.petugas_id
        WHERE tanggal BETWEEN '$senin' AND DATE_ADD('$senin', INTERVAL 6 DAY)
        ORDER BY tanggal, petugas.nama, skor DESC, kamar.nomor");
}

function tambahKamar($nomor, $tipe, $status, $tanggal)
{
    global $koneksi;
    $q = mysqli_prepare($koneksi, "INSERT INTO kamar (nomor, tipe, status, terakhir_dibersihkan) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($q, "ssss", $nomor, $tipe, $status, $tanggal);
    mysqli_stmt_execute($q);
}

function ubahStatus($id, $status)
{
    global $koneksi;
    $q = mysqli_prepare($koneksi, "UPDATE kamar SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($q, "si", $status, $id);
    mysqli_stmt_execute($q);
}

function tambahPetugas($nama)
{
    global $koneksi;
    $q = mysqli_prepare($koneksi, "INSERT INTO petugas (nama) VALUES (?)");
    mysqli_stmt_bind_param($q, "s", $nama);
    mysqli_stmt_execute($q);
}

function gantiKehadiran($id)
{
    global $koneksi;
    mysqli_query($koneksi, "UPDATE petugas SET hadir = 1 - hadir WHERE id = " . (int) $id);
}

function hapusData($tabel, $id)
{
    global $koneksi;
    mysqli_query($koneksi, "DELETE FROM $tabel WHERE id = " . (int) $id);
}

function hapusBelumSelesai($senin)
{
    global $koneksi;
    $senin = mysqli_real_escape_string($koneksi, $senin);
    mysqli_query($koneksi, "DELETE FROM jadwal WHERE selesai = 0
        AND tanggal BETWEEN '$senin' AND DATE_ADD('$senin', INTERVAL 6 DAY)");
}

function simpanJadwal($tanggal, $kamarId, $petugasId, $skor, $menit)
{
    global $koneksi;
    $q = mysqli_prepare($koneksi, "INSERT INTO jadwal (tanggal, kamar_id, petugas_id, skor, menit) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($q, "siiii", $tanggal, $kamarId, $petugasId, $skor, $menit);
    mysqli_stmt_execute($q);
}

function selesaikan($id, $tanggal)
{
    global $koneksi;
    $id = (int) $id;
    $tanggal = mysqli_real_escape_string($koneksi, $tanggal);

    mysqli_query($koneksi, "UPDATE jadwal JOIN kamar ON kamar.id = jadwal.kamar_id
        SET jadwal.selesai = 1,
            kamar.terakhir_dibersihkan = '$tanggal',
            kamar.status = IF(kamar.status = 'checkout', 'kosong', kamar.status),
            kamar.tunda_minggu = NULL,
            kamar.jumlah_tunda = 0
        WHERE jadwal.id = $id AND jadwal.selesai = 0");
}

function tunda($kamarId, $senin)
{
    global $koneksi;
    $kamarId = (int) $kamarId;
    $senin = mysqli_real_escape_string($koneksi, $senin);
    mysqli_query($koneksi, "UPDATE kamar SET tunda_minggu = '$senin', jumlah_tunda = jumlah_tunda + 1
        WHERE id = $kamarId AND status = 'terisi'
        AND (tunda_minggu IS NULL OR tunda_minggu <> '$senin')");

    if (mysqli_affected_rows($koneksi) == 0) {
        return false;
    }
    mysqli_query($koneksi, "DELETE FROM jadwal WHERE kamar_id = $kamarId AND selesai = 0
        AND tanggal BETWEEN '$senin' AND DATE_ADD('$senin', INTERVAL 6 DAY)");
    return true;
}

function batalTunda($kamarId, $senin)
{
    global $koneksi;
    $kamarId = (int) $kamarId;
    $senin = mysqli_real_escape_string($koneksi, $senin);
    mysqli_query($koneksi, "UPDATE kamar SET tunda_minggu = NULL, jumlah_tunda = jumlah_tunda - 1
        WHERE id = $kamarId AND tunda_minggu = '$senin'");
}

function tandaiSelesai($kamarId, $senin, $tanggal)
{
    global $koneksi;
    $kamarId = (int) $kamarId;
    $senin = mysqli_real_escape_string($koneksi, $senin);
    $tanggal = mysqli_real_escape_string($koneksi, $tanggal);

    mysqli_query($koneksi, "UPDATE jadwal SET selesai = 1 WHERE kamar_id = $kamarId
        AND tanggal BETWEEN '$senin' AND DATE_ADD('$senin', INTERVAL 6 DAY)");
    mysqli_query($koneksi, "UPDATE kamar SET terakhir_dibersihkan = '$tanggal',
        status = IF(status = 'checkout', 'kosong', status),
        tunda_minggu = NULL, jumlah_tunda = 0
        WHERE id = $kamarId");
}

function tandaiBelum($kamarId, $senin)
{
    global $koneksi;
    $kamarId = (int) $kamarId;
    $senin = mysqli_real_escape_string($koneksi, $senin);

    mysqli_query($koneksi, "UPDATE jadwal SET selesai = 0 WHERE kamar_id = $kamarId
        AND tanggal BETWEEN '$senin' AND DATE_ADD('$senin', INTERVAL 6 DAY)");

    mysqli_query($koneksi, "UPDATE kamar SET terakhir_dibersihkan =
        DATE_SUB('$senin', INTERVAL IF(status = 'kosong', 14, 7) DAY)
        WHERE id = $kamarId");
}

function aturPetugas($kamar, $petugasId, $senin, $hariIni)
{
    global $koneksi;
    $kamarId = (int) $kamar['id'];
    $petugasId = (int) $petugasId;
    $senin = mysqli_real_escape_string($koneksi, $senin);
    $akhir = "DATE_ADD('$senin', INTERVAL 6 DAY)";

    if ($petugasId == 0) {
        mysqli_query($koneksi, "DELETE FROM jadwal WHERE kamar_id = $kamarId AND tanggal BETWEEN '$senin' AND $akhir");
        return;
    }

    mysqli_query($koneksi, "UPDATE jadwal SET petugas_id = $petugasId
        WHERE kamar_id = $kamarId AND tanggal BETWEEN '$senin' AND $akhir");
    if (mysqli_affected_rows($koneksi) > 0) {
        return;
    }
    $cek = mysqli_query($koneksi, "SELECT id FROM jadwal WHERE kamar_id = $kamarId AND petugas_id = $petugasId
        AND tanggal BETWEEN '$senin' AND $akhir");
    if (mysqli_num_rows($cek) > 0) {
        return;
    }

    $tanggal = $hariIni;
    if ($tanggal < $senin || date("N", strtotime($tanggal)) == 7) {
        $tanggal = $senin;
    }
    $selesai = selisihMinggu($kamar['terakhir_dibersihkan'], $senin) == 0 ? 1 : 0;
    $skor = max(1, hitungSkor($kamar, $senin, $hariIni));
    simpanJadwal($tanggal, $kamarId, $petugasId, $skor, hitungMenit($kamar));
    if ($selesai) {
        mysqli_query($koneksi, "UPDATE jadwal SET selesai = 1 WHERE kamar_id = $kamarId
            AND tanggal BETWEEN '$senin' AND $akhir");
    }
}


function keterangan($kamar, $senin, $hariIni)
{
    if ($kamar['tunda_minggu'] == $senin) {
        return "tunda";
    }
    if (hitungSkor($kamar, $senin, $hariIni) > 0) {
        return "belum";
    }
    if (selisihMinggu($kamar['terakhir_dibersihkan'], $senin) == 0) {
        return "selesai";
    }
    return "belum_perlu";
}

function awalMinggu($tanggal)
{
    $urutanHari = date("N", strtotime($tanggal));
    return date("Y-m-d", strtotime($tanggal . " -" . ($urutanHari - 1) . " days"));
}

function mingguKerja($hariIni)
{
    if (date("N", strtotime($hariIni)) == 7) {
        $hariIni = date("Y-m-d", strtotime($hariIni . " +1 day"));
    }
    return awalMinggu($hariIni);
}

function selisihMinggu($terakhir, $senin)
{
    $selisih = strtotime($senin) - strtotime(awalMinggu($terakhir));
    return max(0, (int) round($selisih / (7 * 86400)));
}

function hitungSkor($kamar, $senin, $hariIni)
{
    if ($kamar['tunda_minggu'] == $senin) {
        return 0;
    }

    $minggu = selisihMinggu($kamar['terakhir_dibersihkan'], $senin);

    if ($kamar['status'] == 'checkout') {
        return $kamar['terakhir_dibersihkan'] >= $hariIni ? 0 : 100 + ($minggu * 10);
    }
    if ($kamar['status'] == 'terisi' && $minggu >= 1) {
        
        return 50 + ($minggu * 10) + ($kamar['jumlah_tunda'] * 30);
    }
    if ($kamar['status'] == 'kosong' && $minggu >= 2) {
        return 20 + $minggu;
    }
    return 0;
}

function hitungMenit($kamar)
{
    if ($kamar['status'] == 'checkout') {
        $menit = 45;
    } elseif ($kamar['status'] == 'terisi') {
        $menit = 30;
    } else {
        $menit = 15;
    }
    if ($kamar['tipe'] == 'besar') {
        $menit += 15;
    }
    return $menit;
}

function susunJadwal($hariIni, $batas, $jumlahHari)
{
    $senin = mingguKerja($hariIni);

    $hariKerja = [];
    for ($i = 0; $i < $jumlahHari; $i++) {
        $tanggal = date("Y-m-d", strtotime($senin . " +$i days"));
        if ($tanggal >= $hariIni) {
            $hariKerja[] = $tanggal;
        }
    }

    $petugas = [];
    foreach (semuaPetugas() as $p) {
        if ($p['hadir'] == 1) {
            $petugas[] = $p['id'];
        }
    }
    if (count($petugas) == 0) {
        return "Tidak ada petugas yang aktif.";
    }
    if (count($hariKerja) == 0) {
        return "Hari kerja minggu ini sudah habis.";
    }

    hapusBelumSelesai($senin);

    $beban = [];
    foreach ($hariKerja as $tanggal) {
        foreach ($petugas as $id) {
            $beban[$tanggal][$id] = 0;
        }
    }

    foreach (jadwalMinggu($senin) as $j) {
        if (isset($beban[$j['tanggal']][$j['petugas_id']])) {
            $beban[$j['tanggal']][$j['petugas_id']] += $j['menit'];
        }
    }

    $antrian = [];
    foreach (semuaKamar() as $kamar) {
        $kamar['skor'] = hitungSkor($kamar, $senin, $hariIni);
        if ($kamar['skor'] > 0) {
            $antrian[] = $kamar;
        }
    }

    for ($i = 0; $i < count($antrian) - 1; $i++) {
        for ($j = 0; $j < count($antrian) - 1 - $i; $j++) {
            if ($antrian[$j]['skor'] < $antrian[$j + 1]['skor']) {
                $sementara = $antrian[$j];
                $antrian[$j] = $antrian[$j + 1];
                $antrian[$j + 1] = $sementara;
            }
        }
    }

    $dapat = 0;
    $sisa = 0;
    foreach ($antrian as $kamar) {
        $menit = hitungMenit($kamar);
        $masuk = false;

        foreach ($hariKerja as $tanggal) {
            $pilih = null;
            foreach ($beban[$tanggal] as $id => $total) {
                if ($pilih === null || $total < $beban[$tanggal][$pilih]) {
                    $pilih = $id;
                }
            }
            if ($beban[$tanggal][$pilih] + $menit <= $batas) {
                $beban[$tanggal][$pilih] += $menit;
                simpanJadwal($tanggal, $kamar['id'], $pilih, $kamar['skor'], $menit);
                $masuk = true;
                break;
            }
        }

        if ($masuk) {
            $dapat++;
        } else {
            $sisa++;
        }
    }

    return "$dapat kamar dijadwalkan, $sisa kamar tidak kebagian.";
}