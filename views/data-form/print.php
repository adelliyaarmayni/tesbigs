<?php
/** @var array $data */

/* ===============================
   HELPER CHECKLIST
   =============================== */
function cekRadio($value, $expected)
{
    return ((string)$value === (string)$expected) ? '☑' : '☐';
}

function cekCheckbox($array, $value)
{
    return (is_array($array) && in_array($value, $array)) ? '☑' : '☐';
}
?>

<style>
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}
td, th {
    border: 1px solid #000;
    padding: 4px;
    vertical-align: top;
}
.center {
    text-align: center;
}
</style>

<h4 class="center">PENGKAJIAN PASIEN SAAT DATANG</h4>

<table>
<tr>
    <td colspan="3">
        <b>1. Cara Masuk</b><br>
        <?= cekRadio($data['cara_masuk'] ?? '', 'jalan') ?> Jalan tanpa bantuan &nbsp;
        <?= cekRadio($data['cara_masuk'] ?? '', 'kursi') ?> Kursi roda &nbsp;
        <?= cekRadio($data['cara_masuk'] ?? '', 'ttd') ?> Tempat tidur dorong &nbsp;
        <?= cekRadio($data['cara_masuk'] ?? '', 'lain') ?> Lain-lain
    </td>
</tr>

<tr>
    <td width="35%">
        <b>2. Anamnesis</b><br>
        <?= cekRadio($data['anamnesis'] ?? '', 'auto') ?> Autoanamnesis<br>
        <?= cekRadio($data['anamnesis'] ?? '', 'allo') ?> Alloanamnesis<br><br>
        Diperoleh dari: <?= $data['diperoleh'] ?? '-' ?>
    </td>

    <td colspan="2">
        <b>3. Keluhan Utama</b><br>
        <?= $data['keluhan'] ?? '-' ?>
    </td>
</tr>

<tr>
    <td>
        <b>4.a Keadaan Umum</b><br>
        <?= cekRadio($data['keadaan'] ?? '', 'tidak') ?> Tidak tampak sakit<br>
        <?= cekRadio($data['keadaan'] ?? '', 'ringan') ?> Ringan<br>
        <?= cekRadio($data['keadaan'] ?? '', 'sedang') ?> Sedang<br>
        <?= cekRadio($data['keadaan'] ?? '', 'berat') ?> Berat
    </td>

    <td>
        <b>4.b Warna Kulit</b><br>
        <?= cekRadio($data['warna'] ?? '', 'normal') ?> Normal<br>
        <?= cekRadio($data['warna'] ?? '', 'pucat') ?> Pucat<br>
        <?= cekRadio($data['warna'] ?? '', 'sianosis') ?> Sianosis<br>
        <?= cekRadio($data['warna'] ?? '', 'kemerahan') ?> Kemerahan
    </td>

    <td>
        <b>4.c Status Gizi</b><br>
        <?= cekRadio($data['status_gizi'] ?? '', 'ideal') ?> Ideal<br>
        <?= cekRadio($data['status_gizi'] ?? '', 'kurang') ?> Kurang<br>
        <?= cekRadio($data['status_gizi'] ?? '', 'overweight') ?> Overweight / Obesitas
    </td>
</tr>

<tr>
    <td>
        <b>Kesadaran</b><br>
        <?= cekRadio($data['kesadaran'] ?? '', 'cm') ?> Compos mentis<br>
        <?= cekRadio($data['kesadaran'] ?? '', 'apatis') ?> Apatis<br>
        <?= cekRadio($data['kesadaran'] ?? '', 'somnolen') ?> Somnolen<br>
        <?= cekRadio($data['kesadaran'] ?? '', 'sopor') ?> Sopor<br>
        <?= cekRadio($data['kesadaran'] ?? '', 'koma') ?> Koma
    </td>

    <td>
        <b>Tanda Vital</b><br>
        TD <?= $data['td'] ?? '-' ?> mmHg<br>
        N <?= $data['nadi'] ?? '-' ?> x/menit<br>
        RR <?= $data['rr'] ?? '-' ?> x/menit<br>
        S <?= $data['suhu'] ?? '-' ?> °C
    </td>

    <td>
        <b>Antropometri</b><br>
        BB <?= $data['bb'] ?? '-' ?> Kg<br>
        TB <?= $data['tb'] ?? '-' ?> Cm<br>
        IMT <?= $data['imt'] ?? '-' ?>
    </td>
</tr>

<tr>
    <td colspan="3">
        <b>5. Riwayat Penyakit Sekarang</b><br>
        <?= $data['rps'] ?? '-' ?>
    </td>
</tr>

<tr>
    <td colspan="3">
        <b>6. Riwayat Penyakit Sebelumnya</b><br>
        <?= cekCheckbox($data['rpd'] ?? [], 'dm') ?> DM &nbsp;
        <?= cekCheckbox($data['rpd'] ?? [], 'ht') ?> Hipertensi &nbsp;
        <?= cekCheckbox($data['rpd'] ?? [], 'jantung') ?> Jantung &nbsp;
        <?= cekCheckbox($data['rpd'] ?? [], 'lain') ?> Lain-lain
    </td>
</tr>

<tr>
    <td colspan="3">
        <b>7. Riwayat Penyakit</b><br>
        <?= cekRadio($data['rawat'] ?? '', '0') ?> Tidak &nbsp;
        <?= cekRadio($data['rawat'] ?? '', '1') ?> Ya
    </td>
</tr>

<tr>
    <td colspan="3">
        <b>8. Riwayat Penyakit Keluarga</b><br>
        <?= $data['rpk'] ?? '-' ?>
    </td>
</tr>

<tr>
    <td colspan="3">
        <b>9. Riwayat Operasi</b><br>
        <?= cekRadio($data['operasi'] ?? '', '0') ?> Tidak &nbsp;
        <?= cekRadio($data['operasi'] ?? '', '1') ?> Ya

        <?php if (($data['operasi'] ?? '0') == '1'): ?>
            <br>Jenis: <?= $data['operasi_jenis'] ?? '-' ?>
            &nbsp; Tahun: <?= $data['operasi_tahun'] ?? '-' ?>
        <?php endif; ?>
    </td>
</tr>

<tr>
    <td colspan="3">
        <b>10. Pernah Dirawat di RS</b><br>
        <?= cekRadio($data['rs'] ?? '', '0') ?> Tidak &nbsp;
        <?= cekRadio($data['rs'] ?? '', '1') ?> Ya

        <?php if (($data['rs'] ?? '0') == '1'): ?>
            <br>Diagnosa: <?= $data['rs_dx'] ?? '-' ?>
            &nbsp; Tahun: <?= $data['rs_th'] ?? '-' ?>
        <?php endif; ?>
    </td>
</tr>
</table>

<br>

<h4 class="center">15. PENGKAJIAN RISIKO JATUH (MORSE FALL SCALE)</h4>

<table>
<tr><th>No</th><th>Risiko</th><th>Nilai</th></tr>
<tr><td class="center">1</td><td>Riwayat jatuh</td><td><?= $data['rj1'] ?? 0 ?></td></tr>
<tr><td class="center">2</td><td>Diagnosa sekunder</td><td><?= $data['rj2'] ?? 0 ?></td></tr>
<tr><td class="center">3</td><td>Alat bantu berjalan</td><td><?= $data['rj3'] ?? 0 ?></td></tr>
<tr><td class="center">4</td><td>Terapi IV / infus</td><td><?= $data['rj4'] ?? 0 ?></td></tr>
<tr><td class="center">5</td><td>Gaya berjalan</td><td><?= $data['rj5'] ?? 0 ?></td></tr>
<tr><td class="center">6</td><td>Status mental</td><td><?= $data['rj6'] ?? 0 ?></td></tr>
</table>

<br>

<table style="width:50%">
<tr>
    <th>Tanggal / Pukul</th>
    <th>Petugas</th>
</tr>
<tr>
    <td>
        <?= isset($data['created_at'])
            ? date('d/m/Y H:i', strtotime($data['created_at']))
            : '-' ?>
    </td>
    <td rowspan="2">
        Nama Lengkap:<br><br>
        <?= $data['petugas'] ?? '-' ?><br><br>
        Tanda Tangan:
    </td>
</tr>
<tr><td></td></tr>
</table>
