<?php
$fmt = static fn($n, $d = 2) => number_format((float) $n, $d, ',', '.');
$rp = static fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$tgl = static function ($d) {
    if (!$d) return '-';
    $bln = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($d);
    return date('j', $t) . ' ' . $bln[(int) date('n', $t)] . ' ' . date('Y', $t);
};
$unit = $op['UnitName'] ?: 'm2';
$unitLbl = $unit === 'm2' ? 'm²' : $unit;
$photosByItem = [];
foreach ($op['photos'] as $ph) {
    $photosByItem[(int) $ph['ItemId']][] = $ph;
}
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Opname Pekerjaan</title>
<style>
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #1e293b; line-height: 1.4; }
    h1 { font-size: 15px; text-align: center; margin: 0 0 2px; color: #1b365d; letter-spacing: 1px; }
    .sub { text-align: center; font-size: 10px; margin-bottom: 10px; border-bottom: 2px solid #1b365d; padding-bottom: 8px; }
    table.meta { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
    table.meta td { padding: 2px 4px; vertical-align: top; }
    .sec { font-weight: bold; font-size: 10.5px; color: #1b365d; margin: 12px 0 5px; border-left: 3px solid #2563eb; padding-left: 6px; }
    table.dt { width: 100%; border-collapse: collapse; }
    table.dt th { background: #1b365d; color: #fff; padding: 4px 5px; font-size: 9px; border: 1px solid #1b365d; }
    table.dt td { border: 1px solid #cbd5e1; padding: 3px 5px; }
    table.dt tr.grp td { background: #e8eef7; font-weight: bold; }
    table.dt tr.tot td { background: #f1f5f9; font-weight: bold; }
    .r { text-align: right; } .c { text-align: center; }
    table.sign { width: 100%; border-collapse: collapse; margin-top: 18px; }
    table.sign td { width: 33%; text-align: center; vertical-align: top; padding: 4px; }
    .photo-cell { width: 50%; text-align: center; padding: 6px; vertical-align: top; }
    .photo-cell img { max-width: 100%; max-height: 190px; border: 1px solid #cbd5e1; }
    .cap { font-size: 9px; margin-top: 3px; }
</style>
</head>
<body>
<h1>LAPORAN OPNAME PEKERJAAN</h1>
<div class="sub"><?= esc($op['OpnameTitle']) ?> &mdash; Opname <?= (int) $op['OpnameNo'] ?></div>

<table class="meta">
    <tr><td width="22%">Project</td><td width="2%">:</td><td><?= esc($project->ProjectName ?? '-') ?></td>
        <td width="18%">Tanggal Opname</td><td width="2%">:</td><td><?= esc($tgl($op['OpnameDate'])) ?></td></tr>
    <tr><td>Kode Project</td><td>:</td><td><?= esc($project->ProjectCode ?? '-') ?></td>
        <td>Periode</td><td>:</td><td><?= esc($op['PeriodeLabel'] ?: '-') ?></td></tr>
    <tr><td>Volume Kontrak</td><td>:</td><td><?= $fmt($op['ContractQty']) ?> <?= $unitLbl ?></td>
        <td>Harga Satuan</td><td>:</td><td><?= $op['UnitPrice'] > 0 ? $rp($op['UnitPrice']) . ' / ' . $unitLbl : '-' ?></td></tr>
</table>

<div class="sec">A. Perhitungan Volume Pekerjaan</div>
<table class="dt">
    <thead><tr>
        <th width="5%">No</th><th>Bidang</th><th width="11%">Panjang (m)</th><th width="11%">Tinggi (m)</th>
        <th width="12%">Volume (<?= $unitLbl ?>)</th><th width="9%"><?= esc($op['Stage1Name']) ?></th>
        <th width="9%"><?= esc($op['Stage2Name']) ?></th><th width="13%">Progres (<?= $unitLbl ?>)</th>
    </tr></thead>
    <tbody>
    <?php $no = 0; $lastGrp = null; foreach ($op['items'] as $it): ?>
        <?php if (($it['GroupName'] ?? '') !== '' && $it['GroupName'] !== $lastGrp): $lastGrp = $it['GroupName']; ?>
            <tr class="grp"><td colspan="8"><?= esc($it['GroupName']) ?></td></tr>
        <?php endif; ?>
        <tr>
            <td class="c"><?= ++$no ?></td>
            <td><?= esc($it['ItemName']) ?><?= $it['Remark'] ? '<br><span style="font-size:8.5px;color:#64748b">' . esc($it['Remark']) . '</span>' : '' ?></td>
            <td class="r"><?= $fmt($it['Length']) ?></td><td class="r"><?= $fmt($it['Height']) ?></td>
            <td class="r"><?= $fmt($it['Volume']) ?></td>
            <td class="c"><?= $it['Stage1Done'] ? '&#10003;' : '-' ?></td><td class="c"><?= $it['Stage2Done'] ? '&#10003;' : '-' ?></td>
            <td class="r"><?= $fmt($it['ProgressQty']) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($op['items'])): ?><tr><td colspan="8" class="c">Belum ada bidang.</td></tr><?php endif; ?>
        <tr class="tot"><td colspan="4" class="r">TOTAL</td><td class="r"><?= $fmt($op['TotalVolume']) ?></td><td></td><td></td><td class="r"><?= $fmt($op['TotalProgress']) ?></td></tr>
    </tbody>
</table>
<div class="cap">Bobot tahap: <?= esc($op['Stage1Name']) ?> <?= $fmt($op['Stage1Weight'], 0) ?>% + <?= esc($op['Stage2Name']) ?> <?= $fmt($op['Stage2Weight'], 0) ?>%. Progres = Volume &times; bobot tahap yang selesai.</div>

<div class="sec">B. Rekapitulasi Progres &amp; Nilai</div>
<table class="dt">
    <thead><tr><th>Uraian</th><th width="20%">Volume (<?= $unitLbl ?>)</th><th width="14%">% Kontrak</th><th width="24%">Nilai (Rp)</th></tr></thead>
    <tbody>
    <?php $cq = (float) $op['ContractQty']; $pc = static fn($v) => $cq > 0 ? number_format($v / $cq * 100, 2, ',', '.') . '%' : '-'; ?>
        <tr><td>Volume kontrak</td><td class="r"><?= $fmt($cq) ?></td><td class="r">100,00%</td><td class="r"><?= $rp($cq * $op['UnitPrice']) ?></td></tr>
        <tr><td>Progres opname sebelumnya</td><td class="r"><?= $fmt($op['PrevProgress']) ?></td><td class="r"><?= $pc($op['PrevProgress']) ?></td><td class="r"><?= $rp($op['PrevProgress'] * $op['UnitPrice']) ?></td></tr>
        <tr><td>Progres periode ini</td><td class="r"><?= $fmt($op['ThisPeriod']) ?></td><td class="r"><?= $pc($op['ThisPeriod']) ?></td><td class="r"><?= $rp($op['ThisValue']) ?></td></tr>
        <tr class="tot"><td>Progres kumulatif</td><td class="r"><?= $fmt($op['TotalProgress']) ?></td><td class="r"><?= $pc($op['TotalProgress']) ?></td><td class="r"><?= $rp($op['CumValue']) ?></td></tr>
        <tr><td>Sisa pekerjaan</td><td class="r"><?= $fmt(max(0, $cq - $op['TotalProgress'])) ?></td><td class="r"><?= $pc(max(0, $cq - $op['TotalProgress'])) ?></td><td class="r"><?= $rp(max(0, $cq - $op['TotalProgress']) * $op['UnitPrice']) ?></td></tr>
    </tbody>
</table>

<div class="sec">C. Catatan</div>
<div><?= $op['OpnameNote'] ? nl2br(esc($op['OpnameNote'])) : '-' ?></div>

<table class="sign">
    <tr>
        <td>Pelaksana<br><br><br><br><br><b><u><?= esc($op['PelaksanaName'] ?: '.....................') ?></u></b></td>
        <td>Pengawas Lapangan<br><br><br><br><br><b><u><?= esc($op['PengawasName'] ?: '.....................') ?></u></b></td>
        <td>Pemberi Tugas<br><br><br><br><br><b><u><?= esc($op['PemberiTugasName'] ?: '.....................') ?></u></b></td>
    </tr>
</table>

<?php
$photoRows = [];
$no = 0;
foreach ($op['items'] as $it) {
    foreach ($photosByItem[(int) $it['ItemId']] ?? [] as $ph) {
        $photoRows[] = [$ph, 'Foto ' . $it['ItemName'] . ($ph['Caption'] ? ' — ' . $ph['Caption'] : '') . ': ' . $fmt($it['Length']) . ' m × ' . $fmt($it['Height']) . ' m = ' . $fmt($it['Volume']) . ' ' . $unitLbl];
    }
}
foreach ($photosByItem[0] ?? [] as $ph) {
    $photoRows[] = [$ph, $ph['Caption'] ?: 'Foto dokumentasi'];
}
if (!empty($photoRows)): ?>
<pagebreak />
<div class="sec">LAMPIRAN FOTO HASIL PEMASANGAN</div>
<table width="100%" style="border-collapse:collapse">
<?php foreach (array_chunk($photoRows, 2) as $pair): ?>
    <tr>
    <?php foreach ($pair as [$ph, $cap]): $file = FCPATH . $ph['FilePath']; ?>
        <td class="photo-cell">
            <?php if (is_file($file)): ?><img src="<?= $file ?>"><?php endif; ?>
            <div class="cap"><?= esc($cap) ?></div>
        </td>
    <?php endforeach; ?>
    <?php if (count($pair) < 2): ?><td class="photo-cell"></td><?php endif; ?>
    </tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</body>
</html>
