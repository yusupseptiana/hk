<?php
require_once __DIR__ . "/../model/model_jadwal.php";

define("BATAS_MENIT", 180);
define("JUMLAH_HARI", 6);

function tampilJadwal($pesan)
{
    global $hariIni;
    $senin = mingguKerja($hariIni);

    $tugas = [];
    foreach (jadwalMinggu($senin) as $j) {
        $tugas[$j['kamar_id']] = $j;
    }

    $daftar = semuaKamar();
    $selesai = 0;
    foreach ($daftar as $i => $k) {
        $daftar[$i]['tanggal'] = $tugas[$k['id']]['tanggal'] ?? "";
        $daftar[$i]['petugas'] = $tugas[$k['id']]['nama'] ?? "-";
        $daftar[$i]['petugas_id'] = $tugas[$k['id']]['petugas_id'] ?? 0;
        $daftar[$i]['keterangan'] = keterangan($k, $senin, $hariIni);
        if ($daftar[$i]['keterangan'] == "selesai") {
            $selesai++;
        }
    }

    $petugas = semuaPetugas();
    $akhir = date("Y-m-d", strtotime($senin . " +" . (JUMLAH_HARI - 1) . " days"));
    include __DIR__ . "/../view/view_jadwal.php";
}

function tampilRekap($pesan)
{
    global $hariIni;
    $tanggal = $_GET['minggu'] ?? "";
    $cek = DateTime::createFromFormat("Y-m-d", $tanggal);
    if ($cek && $cek->format("Y-m-d") == $tanggal) {
        $senin = awalMinggu($tanggal);
    } else {
        $senin = mingguKerja($hariIni);
    }
    $mingguIni = mingguKerja($hariIni);
    $sebelum = date("Y-m-d", strtotime($senin . " -7 days"));
    $sesudah = date("Y-m-d", strtotime($senin . " +7 days"));
    $akhir = date("Y-m-d", strtotime($senin . " +" . (JUMLAH_HARI - 1) . " days"));

    $tugas = jadwalMinggu($senin);

    $perPetugas = [];
    $selesai = 0;
    foreach ($tugas as $t) {
        $id = $t['petugas_id'];
        if (!isset($perPetugas[$id])) {
            $perPetugas[$id] = ["nama" => $t['nama'], "jumlah" => 0, "selesai" => 0];
        }
        $perPetugas[$id]['jumlah']++;
        if ($t['selesai']) {
            $perPetugas[$id]['selesai']++;
            $selesai++;
        }
    }
    $total = count($tugas);
    $persen = $total > 0 ? round($selesai / $total * 100) : 0;

    $ditunda = [];
    foreach (semuaKamar() as $k) {
        if ($k['tunda_minggu'] == $senin) {
            $ditunda[] = $k['nomor'];
        }
    }

    include __DIR__ . "/../view/view_rekap.php";
}

function tampilData($pesan)
{
    global $hariIni;
    $senin = mingguKerja($hariIni);
    $kamar = semuaKamar();
    foreach ($kamar as $i => $k) {
        $kamar[$i]['minggu'] = selisihMinggu($k['terakhir_dibersihkan'], $senin);
        $kamar[$i]['skor'] = hitungSkor($k, $senin, $hariIni);
    }
    $petugas = semuaPetugas();
    $hariIni = $hariIni;
    include __DIR__ . "/../view/view_data.php";
}

function prosesAksi($aksi, $data)
{
    global $hariIni;
    $hariIni = $hariIni;
    $senin = mingguKerja($hariIni);
    $tipe = ["standar", "besar"];
    $status = ["checkout", "terisi", "kosong"];
    $id = (int) ($data['id'] ?? 0);

    if ($aksi == "susun") {
        return susunJadwal($hariIni, BATAS_MENIT, JUMLAH_HARI);
    }
    if ($aksi == "selesai") {
        selesaikan($id, $hariIni);
        return "Kamar sudah bersih.";
    }
    if ($aksi == "tunda") {
        if (tunda($data['kamar_id'] ?? 0, $senin)) {
            return "Kamar ditunda ke minggu depan.";
        }
        return "Kamar tidak bisa ditunda.";
    }
    if ($aksi == "batal_tunda") {
        batalTunda($data['kamar_id'] ?? 0, $senin);
        return "Tunda dibatalkan, klik Susun Jadwal lagi.";
    }
    if ($aksi == "keterangan") {
        return ubahKeterangan($data['kamar_id'] ?? 0, $data['keterangan'] ?? "", $senin);
    }
    if ($aksi == "tambah_kamar") {
        $nomor = trim($data['nomor'] ?? "");
        $tanggal = $data['tanggal'] ?? "";
        $cek = DateTime::createFromFormat("Y-m-d", $tanggal);

        if ($nomor == "" || strlen($nomor) > 10
            || !in_array($data['tipe'] ?? "", $tipe)
            || !in_array($data['status'] ?? "", $status)
            || !$cek || $cek->format("Y-m-d") != $tanggal || $tanggal > $hariIni) {
            return "Data kamar tidak valid.";
        }
        foreach (semuaKamar() as $k) {
            if (strtolower($k['nomor']) == strtolower($nomor)) {
                return "Nomor kamar sudah ada.";
            }
        }
        tambahKamar($nomor, $data['tipe'], $data['status'], $tanggal);
        return "Kamar ditambahkan.";
    }
    if ($aksi == "ubah_status" && in_array($data['status'] ?? "", $status)) {
        ubahStatus($id, $data['status']);
        return "Status diubah, silakan susun ulang jadwal.";
    }
    if ($aksi == "tambah_petugas") {
        $nama = trim($data['nama'] ?? "");
        if ($nama == "" || strlen($nama) > 50) {
            return "Nama tidak valid.";
        }
        tambahPetugas($nama);
        return "Petugas ditambahkan.";
    }
    if ($aksi == "hadir") {
        gantiKehadiran($id);
        return "Kehadiran diubah, silakan susun ulang jadwal.";
    }
    if ($aksi == "hapus_kamar") {
        hapusData("kamar", $id);
        return "Kamar dihapus.";
    }
    if ($aksi == "hapus_petugas") {
        hapusData("petugas", $id);
        return "Petugas dihapus.";
    }
    return "Aksi tidak dikenal.";
}

function ubahKeterangan($kamarId, $pilihan, $senin)
{
    global $hariIni;
    $kamar = null;
    foreach (semuaKamar() as $k) {
        if ($k['id'] == $kamarId) {
            $kamar = $k;
        }
    }
    if ($kamar === null) {
        return "Kamar tidak ditemukan.";
    }

    $lama = keterangan($kamar, $senin, $hariIni);
    $petugasId = (int) ($_POST['petugas_id'] ?? 0);

    if ($pilihan == $lama) {
        if ($lama == "tunda") {
            return "Kamar yang diundur tidak punya petugas minggu ini.";
        }
        aturPetugas($kamar, $petugasId, $senin, $hariIni);
        return "Data kamar " . $kamar['nomor'] . " disimpan.";
    }

    if ($pilihan == "selesai") {
        tandaiSelesai($kamarId, $senin, $hariIni);
    } elseif ($pilihan == "belum") {
        if ($lama == "tunda") {
            batalTunda($kamarId, $senin);
        } else {
            tandaiBelum($kamarId, $senin);
        }
    } elseif ($pilihan == "tunda" && $kamar['status'] == "terisi") {
        if ($lama == "selesai") {
            tandaiBelum($kamarId, $senin);
        }
        tunda($kamarId, $senin);
    } else {
        return "Pilihan tidak bisa dipakai.";
    }

    if ($pilihan != "tunda") {
        $kamar = cariKamar($kamarId);
        aturPetugas($kamar, $petugasId, $senin, $hariIni);
    }
    return "Data kamar " . $kamar['nomor'] . " disimpan.";
}