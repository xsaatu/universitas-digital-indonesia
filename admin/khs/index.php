<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/auth/check.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
function h_khs($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$students=$pdo->query("SELECT id_mahasiswa,nim,nama_mahasiswa FROM mahasiswa ORDER BY nama_mahasiswa")->fetchAll();
$periods=$pdo->query("SELECT id_tahun_akademik,tahun,semester FROM tahun_akademik ORDER BY tahun DESC,FIELD(semester,'Ganjil','Genap','Pendek')")->fetchAll();
$studentId=filter_input(INPUT_GET,'mahasiswa',FILTER_VALIDATE_INT) ?: 0;
$periodId=filter_input(INPUT_GET,'periode',FILTER_VALIDATE_INT) ?: 0;
$student=null; $period=null; $rows=[]; $totalSks=0; $totalBobot=0.0; $sksDinilai=0;
if($studentId && $periodId){
    $s=$pdo->prepare("SELECT nim,nama_mahasiswa FROM mahasiswa WHERE id_mahasiswa=:id");
    $s->execute(['id'=>$studentId]); $student=$s->fetch();
    $p=$pdo->prepare("SELECT tahun,semester FROM tahun_akademik WHERE id_tahun_akademik=:id");
    $p->execute(['id'=>$periodId]); $period=$p->fetch();
    if($student && $period){
        $q=$pdo->prepare("SELECT mk.kode_mk,mk.nama_mk,mk.sks,d.nama_dosen,j.hari,j.jam_mulai,j.jam_selesai,j.ruang,n.nilai_angka,n.nilai_huruf
          FROM krs k JOIN krs_detail kd ON kd.id_krs=k.id_krs
          JOIN jadwal_kuliah j ON j.id_jadwal=kd.id_jadwal
          JOIN mata_kuliah mk ON mk.id_mk=j.id_mk JOIN dosen d ON d.id_dosen=j.id_dosen
          LEFT JOIN nilai n ON n.id_krs_detail=kd.id_krs_detail
          WHERE k.id_mahasiswa=:mahasiswa AND k.id_tahun_akademik=:periode AND k.status='Disetujui'
          ORDER BY FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'),j.jam_mulai,mk.kode_mk");
        $q->execute(['mahasiswa'=>$studentId,'periode'=>$periodId]); $rows=$q->fetchAll();
        $weights=['A'=>4.0,'A-'=>3.7,'B+'=>3.3,'B'=>3.0,'B-'=>2.7,'C+'=>2.3,'C'=>2.0,'D'=>1.0,'E'=>0.0];
        foreach($rows as $r){ if($r['nilai_huruf']!==null && isset($weights[$r['nilai_huruf']])){$sks=(int)$r['sks'];$totalSks+=$sks;$sksDinilai+=$sks;$totalBobot+=$sks*$weights[$r['nilai_huruf']];}}
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>KHS Mahasiswa</title>
<style>*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#183047;font-family:Arial,sans-serif}header{background:#123f69;color:#fff;padding:18px 5%;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}header a{color:#fff}main{max-width:1100px;margin:28px auto;padding:0 18px}.panel{background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 16px #17324d0d;margin:18px 0}.muted{color:#64748b}label{display:block;font-weight:bold;margin:8px 0 5px}select{padding:10px;border:1px solid #cbd5e1;border-radius:7px;min-width:260px}button,.btn{border:0;background:#145da0;color:#fff;padding:10px 14px;border-radius:7px;cursor:pointer;text-decoration:none;display:inline-block}.tablewrap{overflow:auto}table{border-collapse:collapse;width:100%;min-width:750px}th,td{text-align:left;padding:10px;border-bottom:1px solid #e2e8f0}th{background:#f8fafc}.identity{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px}.identity div{padding:9px;background:#f8fafc;border-radius:6px}.summary{display:flex;gap:12px;flex-wrap:wrap}.stat{background:#eff6ff;border-radius:8px;padding:13px 18px;min-width:150px}.stat strong{display:block;font-size:22px;color:#145da0;margin-top:5px}.actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:18px}@media print{body{background:#fff;color:#000;font-size:11px}header,.filter-panel,.no-print{display:none!important}main{max-width:none;margin:0;padding:0}.panel{box-shadow:none;border:0;padding:0;margin:0}table{min-width:0}th,td{padding:6px}th{background:#eee!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}.stat{background:#fff;border:1px solid #bbb}}</style></head><body>
<header><strong>UDI | Kartu Hasil Studi</strong><span><a href="../dashboard.php">Dashboard</a> · <a href="../logout.php">Keluar</a></span></header><main>
<div class="no-print"><h1>Kartu Hasil Studi (KHS)</h1><p class="muted">Pilih mahasiswa dan semester untuk melihat hasil studi.</p></div>
<section class="panel filter-panel"><form method="get"><label for="mahasiswa">Mahasiswa</label><select id="mahasiswa" name="mahasiswa" required><option value="">-- Pilih mahasiswa --</option><?php foreach($students as $s):?><option value="<?=$s['id_mahasiswa']?>" <?=$studentId===(int)$s['id_mahasiswa']?'selected':''?>><?=h_khs($s['nim'].' - '.$s['nama_mahasiswa'])?></option><?php endforeach;?></select>
<label for="periode">Tahun Akademik / Semester</label><select id="periode" name="periode" required><option value="">-- Pilih periode --</option><?php foreach($periods as $p):?><option value="<?=$p['id_tahun_akademik']?>" <?=$periodId===(int)$p['id_tahun_akademik']?'selected':''?>><?=h_khs($p['tahun'].' - '.$p['semester'])?></option><?php endforeach;?></select> <button type="submit">Tampilkan KHS</button></form></section>
<?php if($studentId && $periodId && (!$student || !$period)):?><section class="panel">Mahasiswa atau periode akademik tidak ditemukan.</section>
<?php elseif($student && $period):?><section class="panel"><h2 style="text-align:center;margin:0 0 4px">KARTU HASIL STUDI</h2><p style="text-align:center;margin:0 0 20px">UNIVERSITAS</p>
<div class="identity"><div><b>NIM</b><br><?=h_khs($student['nim'])?></div><div><b>Nama Mahasiswa</b><br><?=h_khs($student['nama_mahasiswa'])?></div><div><b>Tahun Akademik</b><br><?=h_khs($period['tahun'])?></div><div><b>Semester</b><br><?=h_khs($period['semester'])?></div></div>
<h3>Daftar Mata Kuliah</h3><?php if(!$rows):?><p class="muted">Belum ada mata kuliah pada KRS yang berstatus Disetujui untuk periode ini.</p><?php else:?><div class="tablewrap"><table><thead><tr><th>No.</th><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Dosen</th><th>Jadwal</th><th>Nilai Angka</th><th>Huruf</th></tr></thead><tbody><?php foreach($rows as $i=>$r):?><tr><td><?=$i+1?></td><td><?=h_khs($r['kode_mk'])?></td><td><?=h_khs($r['nama_mk'])?></td><td><?=$r['sks']?></td><td><?=h_khs($r['nama_dosen'])?></td><td><?=h_khs($r['hari'].' '.substr($r['jam_mulai'],0,5).'-'.substr($r['jam_selesai'],0,5).' / '.$r['ruang'])?></td><td><?=$r['nilai_angka']===null?'—':h_khs($r['nilai_angka'])?></td><td><?=h_khs($r['nilai_huruf']??'—')?></td></tr><?php endforeach;?></tbody></table></div><?php endif;?>
<div class="summary" style="margin-top:18px"><div class="stat">Total SKS bernilai<strong><?=$totalSks?></strong></div><div class="stat">IP Semester<strong><?=$sksDinilai?number_format($totalBobot/$sksDinilai,2,',','.'):'—'?></strong></div></div><p class="muted"><small>IP semester dihitung dari mata kuliah yang memiliki nilai huruf, menggunakan bobot A=4,00; A-=3,70; B+=3,30; B=3,00; B-=2,70; C+=2,30; C=2,00; D=1,00; E=0,00. KHS hanya menampilkan KRS berstatus Disetujui.</small></p>
<div class="actions no-print"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button><a class="btn" href="index.php">Pilih Periode Lain</a></div></section><?php endif;?>
</main></body></html>
