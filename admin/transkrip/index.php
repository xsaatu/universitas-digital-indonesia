<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/auth/check.php';
require_once dirname(__DIR__, 2) . '/config/database.php';

function h_transkrip($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$students = $pdo->query("SELECT id_mahasiswa,nim,nama_mahasiswa,angkatan,status FROM mahasiswa ORDER BY nama_mahasiswa")->fetchAll();
$studentId = filter_input(INPUT_GET, 'mahasiswa', FILTER_VALIDATE_INT) ?: 0;
$selected = null; $periods = []; $totalSks = 0; $totalBobot = 0.0;
if ($studentId) {
    $st = $pdo->prepare("SELECT m.id_mahasiswa,m.nim,m.nama_mahasiswa,m.angkatan,m.status,p.nama_prodi,p.jenjang,f.nama_fakultas
        FROM mahasiswa m JOIN program_studi p ON p.id_prodi=m.id_prodi JOIN fakultas f ON f.id_fakultas=p.id_fakultas
        WHERE m.id_mahasiswa=:id");
    $st->execute(['id'=>$studentId]); $selected = $st->fetch();
    if ($selected) {
        $q = $pdo->prepare("SELECT t.tahun,t.semester,mk.kode_mk,mk.nama_mk,mk.sks,n.nilai_angka,n.nilai_huruf,d.nama_dosen
            FROM krs k JOIN tahun_akademik t ON t.id_tahun_akademik=k.id_tahun_akademik
            JOIN krs_detail kd ON kd.id_krs=k.id_krs JOIN jadwal_kuliah j ON j.id_jadwal=kd.id_jadwal
            JOIN mata_kuliah mk ON mk.id_mk=j.id_mk JOIN dosen d ON d.id_dosen=j.id_dosen
            LEFT JOIN nilai n ON n.id_krs_detail=kd.id_krs_detail
            WHERE k.id_mahasiswa=:id AND k.status='Disetujui'
            ORDER BY t.tahun,FIELD(t.semester,'Ganjil','Genap','Pendek'),mk.semester,mk.kode_mk");
        $q->execute(['id'=>$studentId]); $rows=$q->fetchAll();
        $weights=['A'=>4.0,'A-'=>3.7,'B+'=>3.3,'B'=>3.0,'B-'=>2.7,'C+'=>2.3,'C'=>2.0,'D'=>1.0,'E'=>0.0];
        foreach($rows as $r) {
            $key=$r['tahun'].'|'.$r['semester'];
            if(!isset($periods[$key])) $periods[$key]=['tahun'=>$r['tahun'],'semester'=>$r['semester'],'rows'=>[],'sks'=>0,'bobot'=>0.0,'sks_dinilai'=>0];
            $periods[$key]['rows'][]=$r;
            if($r['nilai_huruf']!==null && isset($weights[$r['nilai_huruf']])) {
                $b=$weights[$r['nilai_huruf']]; $s=(int)$r['sks'];
                $periods[$key]['sks'] += $s; $periods[$key]['bobot'] += $s*$b; $periods[$key]['sks_dinilai'] += $s;
                $totalSks += $s; $totalBobot += $s*$b;
            }
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Transkrip Nilai - UDI</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#183047;font-family:Arial,sans-serif}header{background:#123f69;color:#fff;padding:18px 5%;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}header a{color:#fff}main{max-width:1100px;margin:28px auto;padding:0 18px}.panel{background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 16px #17324d0d;margin:18px 0}.muted{color:#64748b}label{display:block;font-weight:bold;margin:8px 0 5px}select{padding:10px;border:1px solid #cbd5e1;border-radius:7px;min-width:280px}button,.btn{border:0;background:#145da0;color:#fff;padding:10px 14px;border-radius:7px;cursor:pointer;text-decoration:none;display:inline-block}.tablewrap{overflow:auto}table{border-collapse:collapse;width:100%;min-width:650px}th,td{text-align:left;padding:10px;border-bottom:1px solid #e2e8f0}th{background:#f8fafc}.summary{display:flex;gap:12px;flex-wrap:wrap}.stat{background:#eff6ff;border-radius:8px;padding:13px 18px;min-width:145px}.stat strong{display:block;font-size:22px;color:#145da0;margin-top:5px}.period{margin-top:24px}.identity{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px}.identity div{padding:8px;background:#f8fafc;border-radius:6px}.actions{display:flex;gap:8px;flex-wrap:wrap}
@media print{body{background:#fff;color:#000;font-size:11px}header,.filter-panel,.no-print{display:none!important}main{max-width:none;margin:0;padding:0}.panel{box-shadow:none;border:0;padding:0;margin:0}.period{break-inside:avoid}.stat{background:#fff;border:1px solid #bbb}th{background:#eee!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}table{min-width:0}th,td{padding:6px}}
</style></head><body>
<header><strong>UDI | Transkrip Nilai</strong><span><a href="../dashboard.php">Dashboard</a> · <a href="../logout.php">Keluar</a></span></header>
<main><div class="no-print"><h1>Transkrip Nilai Mahasiswa</h1><p class="muted">Pilih mahasiswa untuk melihat nilai dari KRS yang berstatus Disetujui.</p></div>
<section class="panel filter-panel"><form method="get"><label for="mahasiswa">Pilih Mahasiswa</label><select id="mahasiswa" name="mahasiswa" required><option value="">-- Pilih mahasiswa --</option><?php foreach($students as $s): ?><option value="<?=$s['id_mahasiswa']?>" <?=$studentId===(int)$s['id_mahasiswa']?'selected':''?>><?=h_transkrip($s['nim'].' - '.$s['nama_mahasiswa'])?></option><?php endforeach; ?></select> <button type="submit">Tampilkan Transkrip</button></form></section>
<?php if($studentId && !$selected): ?><section class="panel">Data mahasiswa tidak ditemukan.</section>
<?php elseif($selected): ?>
<section class="panel"><h2 style="text-align:center;margin-bottom:5px">TRANSKRIP NILAI AKADEMIK</h2><p style="text-align:center;margin-top:0">UNIVERSITAS</p>
<div class="identity"><div><b>NIM</b><br><?=h_transkrip($selected['nim'])?></div><div><b>Nama</b><br><?=h_transkrip($selected['nama_mahasiswa'])?></div><div><b>Program Studi</b><br><?=h_transkrip($selected['jenjang'].' - '.$selected['nama_prodi'])?></div><div><b>Fakultas</b><br><?=h_transkrip($selected['nama_fakultas'])?></div><div><b>Angkatan</b><br><?=h_transkrip($selected['angkatan'])?></div><div><b>Status</b><br><?=h_transkrip($selected['status'])?></div></div>
<?php if(!$periods): ?><p class="muted">Belum ada nilai dari KRS yang berstatus Disetujui untuk mahasiswa ini.</p><?php else: ?>
<?php foreach($periods as $period): ?><div class="period"><h3><?=h_transkrip($period['tahun'].' - Semester '.$period['semester'])?></h3><div class="tablewrap"><table><thead><tr><th>No.</th><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Dosen</th><th>Nilai Angka</th><th>Nilai Huruf</th></tr></thead><tbody>
<?php $i=1; foreach($period['rows'] as $r): ?><tr><td><?=$i++?></td><td><?=h_transkrip($r['kode_mk'])?></td><td><?=h_transkrip($r['nama_mk'])?></td><td><?=$r['sks']?></td><td><?=h_transkrip($r['nama_dosen'])?></td><td><?= $r['nilai_angka']===null?'—':h_transkrip($r['nilai_angka']) ?></td><td><?=h_transkrip($r['nilai_huruf'] ?? '—')?></td></tr><?php endforeach; ?>
</tbody></table></div><p><b>IP Semester:</b> <?=$period['sks_dinilai'] ? number_format($period['bobot']/$period['sks_dinilai'],2,',','.') : '—'?> <span class="muted">(SKS bernilai: <?=$period['sks_dinilai']?>)</span></p></div><?php endforeach; ?>
<hr><div class="summary"><div class="stat">Total SKS dinilai<strong><?=$totalSks?></strong></div><div class="stat">IPK<strong><?=$totalSks ? number_format($totalBobot/$totalSks,2,',','.') : '—'?></strong></div></div>
<?php endif; ?><p class="muted"><small>Perhitungan menggunakan bobot: A=4,00; A-=3,70; B+=3,30; B=3,00; B-=2,70; C+=2,30; C=2,00; D=1,00; E=0,00. Hanya mata kuliah dengan nilai huruf yang dihitung.</small></p>
<div class="actions no-print"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button><a class="btn" href="index.php">Pilih Mahasiswa Lain</a></div></section>
<?php endif; ?></main></body></html>
