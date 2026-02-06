<?php use yii\widgets\ActiveForm; ?>
<?php $form = ActiveForm::begin(); ?>

<input type="hidden" name="FormData[id_registrasi]" value="<?= $model->id_registrasi ?>">

<style>
table{width:100%;border-collapse:collapse;font-size:12px}
td,th{border:1px solid #000;padding:4px;vertical-align:top}
input[type=text],input[type=number]{width:100%;border:0;border-bottom:1px solid #000}
.center{text-align:center}
.hide{display:none}
</style>

<h4 class="center">PENGKAJIAN PASIEN SAAT DATANG</h4>

<table>
<tr>
<td colspan="3">
<b>1. Cara Masuk</b><br>
<label><input type="radio" name="FormData[cara_masuk]" value="jalan"> Jalan tanpa bantuan</label>
<label><input type="radio" name="FormData[cara_masuk]" value="kursi"> Kursi roda</label>
<label><input type="radio" name="FormData[cara_masuk]" value="ttd"> Tempat tidur dorong</label>
<label><input type="radio" name="FormData[cara_masuk]" value="lain"> Lain-lain</label>
</td>
</tr>

<tr>
<td width="35%">
<b>2. Anamnesis</b><br>
<label><input type="radio" name="FormData[anamnesis]" value="auto"> Autoanamnesis</label><br>
<label><input type="radio" name="FormData[anamnesis]" value="allo"> Alloanamnesis</label><br><br>
Diperoleh dari:
<input type="text" name="FormData[diperoleh]">
</td>
<td colspan="2">
<b>3. Keluhan Utama</b>
<input type="text" name="FormData[keluhan]">
</td>
</tr>

<tr>
<td>
<b>4. Pemeriksaan Fisik</b><br><br>
<b>a. Keadaan Umum</b><br>
<label><input type="radio" name="FormData[keadaan]" value="tidak"> Tidak tampak sakit</label><br>
<label><input type="radio" name="FormData[keadaan]" value="ringan"> Ringan</label><br>
<label><input type="radio" name="FormData[keadaan]" value="sedang"> Sedang</label><br>
<label><input type="radio" name="FormData[keadaan]" value="berat"> Berat</label>
</td>

<td>
<b>b. Warna Kulit</b><br>
<label><input type="radio" name="FormData[warna]" value="normal"> Normal</label><br>
<label><input type="radio" name="FormData[warna]" value="pucat"> Pucat</label><br>
<label><input type="radio" name="FormData[warna]" value="sianosis"> Sianosis</label><br>
<label><input type="radio" name="FormData[warna]" value="kemerahan"> Kemerahan</label>
</td>

<td>
<b>c. Status Gizi</b><br>
<label><input type="radio" name="FormData[status_gizi]" value="ideal"> Ideal</label><br>
<label><input type="radio" name="FormData[status_gizi]" value="kurang"> Kurang</label><br>
<label><input type="radio" name="FormData[status_gizi]" value="overweight"> Overweight / Obesitas</label>
</td>
</tr>

<tr>
<td>
<b>Kesadaran</b><br>
<label><input type="radio" name="FormData[kesadaran]" value="cm"> Compos mentis</label><br>
<label><input type="radio" name="FormData[kesadaran]" value="apatis"> Apatis</label><br>
<label><input type="radio" name="FormData[kesadaran]" value="somnolen"> Somnolen</label><br>
<label><input type="radio" name="FormData[kesadaran]" value="sopor"> Sopor</label><br>
<label><input type="radio" name="FormData[kesadaran]" value="koma"> Koma</label>
</td>

<td>
<b>Tanda Vital</b><br>
TD <input name="FormData[td]"> mmHg<br>
N <input name="FormData[nadi]"> x/menit<br>
RR <input name="FormData[rr]"> x/menit<br>
S <input name="FormData[suhu]"> °C
</td>

<td>
<b>Antropometri</b><br>
BB <input id="bb" name="FormData[bb]"> Kg<br>
TB <input id="tb" name="FormData[tb]"> Cm<br>
IMT <input id="imt" name="FormData[imt]" readonly>
</td>
</tr>

<tr><td colspan="3"><b>5. Riwayat Penyakit Sekarang</b><input type="text" name="FormData[rps]"></td></tr>

<tr>
<td colspan="3"><b>6. Riwayat Penyakit Sebelumnya</b><br>
<label><input type="checkbox" name="FormData[rpd][]" value="dm"> DM</label>
<label><input type="checkbox" name="FormData[rpd][]" value="ht"> Hipertensi</label>
<label><input type="checkbox" name="FormData[rpd][]" value="jantung"> Jantung</label>
<label><input type="checkbox" name="FormData[rpd][]" value="lain"> Lain-lain</label>
</td>
</tr>

<tr>
<td colspan="3"><b>7. Riwayat Penyakit</b>
<label><input type="radio" name="FormData[rawat]" value="0"> Tidak</label>
<label><input type="radio" name="FormData[rawat]" value="1"> Ya</label>
</td>
</tr>

<tr><td colspan="3"><b>8. Riwayat Penyakit Keluarga</b><input type="text" name="FormData[rpk]"></td></tr>

<tr>
<td colspan="3"><b>9. Riwayat Operasi</b>
<label><input type="radio" name="FormData[operasi]" value="0" onclick="toggle('op',0)"> Tidak</label>
<label><input type="radio" name="FormData[operasi]" value="1" onclick="toggle('op',1)"> Ya</label>
<div id="op" class="hide">
Jenis: <input name="FormData[operasi_jenis]"> Tahun: <input name="FormData[operasi_tahun]">
</div>
</td>
</tr>

<tr>
<td colspan="3"><b>10. Pernah Dirawat di RS</b>
<label><input type="radio" name="FormData[rs]" value="0" onclick="toggle('rs',0)"> Tidak</label>
<label><input type="radio" name="FormData[rs]" value="1" onclick="toggle('rs',1)"> Ya</label>
<div id="rs" class="hide">
Diagnosa: <input name="FormData[rs_dx]"> Tahun: <input name="FormData[rs_th]">
</div>
</td>
</tr>
</table>

<br>

<h4 class="center">15. PENGKAJIAN RISIKO JATUH (MORSE FALL SCALE)</h4>

<table>
<tr><th>No</th><th>Risiko</th><th>Skala</th><th>Nilai</th></tr>

<tr><td class="center">1</td><td>Riwayat jatuh 3 bulan terakhir</td><td>Ya=25 Tidak=0</td><td><input name="FormData[rj1]"></td></tr>
<tr><td class="center">2</td><td>Diagnosa sekunder &gt;1</td><td>Ya=15 Tidak=0</td><td><input name="FormData[rj2]"></td></tr>
<tr><td class="center">3</td><td>Alat bantu berjalan</td><td>0 / 15 / 30</td><td><input name="FormData[rj3]"></td></tr>
<tr><td class="center">4</td><td>Terapi IV / infus</td><td>Ya=20 Tidak=0</td><td><input name="FormData[rj4]"></td></tr>
<tr><td class="center">5</td><td>Gaya berjalan</td><td>0 / 10 / 20</td><td><input name="FormData[rj5]"></td></tr>
<tr><td class="center">6</td><td>Status mental</td><td>0 / 15</td><td><input name="FormData[rj6]"></td></tr>

</table>

<br>
<button class="btn btn-success">💾 Simpan</button>

<?php ActiveForm::end(); ?>

<script>
function hitungIMT(){
 let bb=document.getElementById('bb').value;
 let tb=document.getElementById('tb').value/100;
 if(bb && tb) imt.value=(bb/(tb*tb)).toFixed(1);
}
bb.oninput=hitungIMT; 
tb.oninput=hitungIMT;

function toggle(id,v){
 document.getElementById(id).style.display = v ? 'block' : 'none';
}

/* ===============================
   HITUNG TOTAL RISIKO JATUH
   =============================== */
function hitungRisikoJatuh(){
 let total = 0;
 document.querySelectorAll('.rj').forEach(function(el){
   total += parseInt(el.value) || 0;
 });
 document.getElementById('rj_total').value = total;
}

// trigger realtime
document.querySelectorAll('.rj').forEach(function(el){
 el.addEventListener('input', hitungRisikoJatuh);
});
</script>
