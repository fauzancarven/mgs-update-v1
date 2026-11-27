<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Project - <?= esc($project->ProjectName ?? '-') ?></title>
    <style>
        @page {
            margin: 14mm 12mm 14mm 12mm;
        }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 9.5px;
            color: #1e293b;
            line-height: 1.35;
        }
        .header-box {
            border-bottom: 2px solid #1b365d;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header-title {
            font-size: 14px;
            font-weight: bold;
            color: #1b365d;
            margin: 0 0 2px 0;
        }
        .header-sub {
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 6px 0;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.8px;
        }
        .meta-table td {
            padding: 2px 4px;
            vertical-align: top;
        }
        .section-title {
            font-size: 10.5px;
            font-weight: bold;
            color: #1b365d;
            border-left: 3px solid #2563eb;
            padding-left: 6px;
            margin: 12px 0 6px 0;
            text-transform: uppercase;
            page-break-after: avoid;
            break-after: avoid;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        table.data-table thead {
            display: table-header-group;
        }
        table.data-table tfoot {
            display: table-row-group;
        }
        table.data-table tr {
            page-break-inside: avoid;
        }
        table.data-table th {
            background-color: #1b365d;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 5px 6px;
            border: 1px solid #1b365d;
            font-size: 8.5px;
        }
        table.data-table td {
            padding: 4px 6px;
            border: 1px solid #cbd5e1;
            font-size: 8.6px;
            vertical-align: top;
        }
        table.data-table tfoot td {
            background-color: #e2e8f0;
            font-weight: bold;
            border: 1px solid #94a3b8;
        }
        .text-end { text-align: right !important; }
        .text-center { text-align: center !important; }
        .text-danger { color: #dc2626 !important; }
        .text-success { color: #16a34a !important; }
        .text-primary { color: #1d4ed8 !important; }
        .text-muted { color: #64748b !important; }
        .fw-bold { font-weight: bold; }
        .detail-list {
            margin: 3px 0 0 8px;
            padding: 0;
            list-style: none;
            font-size: 8px;
            color: #475569;
        }
        .detail-list li {
            margin-bottom: 1px;
        }
        .badge {
            display: inline-block;
            padding: 1px 5px;
            border-radius: 3px;
            font-size: 7.8px;
            font-weight: bold;
            background: #e2e8f0;
            color: #1e293b;
        }
        .footer-note {
            margin-top: 12px;
            font-size: 8px;
            color: #64748b;
            border-top: 1px solid #cbd5e1;
            padding-top: 5px;
        }
    </style>
</head>
<body>
<?php
$fmt = static function ($num) {
    $n = (float) $num;
    if (abs($n) < 0.001) {
        return '-';
    }
    return number_format($n, 0, ',', '.');
};
$fmtDate = static function ($str) {
    if (empty($str)) {
        return '-';
    }
    $ts = strtotime(substr((string) $str, 0, 10));
    return $ts ? date('d M Y', $ts) : $str;
};
$tp = $total_proyek ?? [];
?>

<div class="header-box">
    <div class="header-title">LAPORAN KEUANGAN &amp; PROGRESS LAPANGAN PROYEK</div>
    <div class="header-sub">
        <?= esc($project->ProjectCode ? '[' . $project->ProjectCode . '] ' : '') ?><?= esc($project->ProjectName ?? '-') ?>
    </div>
    <table class="meta-table">
        <tr>
            <td style="width:14%;">Customer / Klien</td>
            <td style="width:36%;">: <?= esc($project->CustomerName ?: '-') ?></td>
            <td style="width:14%;">Tanggal Mulai</td>
            <td style="width:36%;">: <?= $fmtDate($project->ProjectDate ?? '') ?></td>
        </tr>
        <tr>
            <td>Lokasi Proyek</td>
            <td>: <?= esc($project->ProjectLocation ?: '-') ?></td>
            <td>Status Proyek</td>
            <td>: <span class="badge"><?= esc($project->ProjectStatus ?: 'Berjalan') ?></span></td>
        </tr>
        <tr>
            <td>Dicetak Pada</td>
            <td colspan="3">: <?= date('d M Y H:i') ?></td>
        </tr>
    </table>
</div>

<!-- 1. RINGKASAN TOTAL PROYEK -->
<div class="section-title">1. Ringkasan Keuangan Proyek</div>
<table class="data-table" style="width: 58%;">
    <thead>
        <tr>
            <th>Kategori</th>
            <th class="text-end" style="width: 38%;">Jumlah (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>0. MODAL MASUK</td>
            <td class="text-end fw-bold"><?= $fmt($tp['modal'] ?? 0) ?></td>
        </tr>
        <tr>
            <td>A. PEMBELIAN MATERIAL</td>
            <td class="text-end"><?= $fmt($tp['material'] ?? 0) ?></td>
        </tr>
        <tr>
            <td>B. BIAYA OPERASIONAL HARIAN</td>
            <td class="text-end"><?= $fmt($tp['operasional'] ?? 0) ?></td>
        </tr>
        <tr>
            <td>C. PEMBAYARAN TUKANG</td>
            <td class="text-end"><?= $fmt($tp['pekerja'] ?? 0) ?></td>
        </tr>
    </tbody>
    <tfoot>
        <tr>
            <td>SISA DANA PROYEK</td>
            <td class="text-end <?= ($tp['sisa'] ?? 0) < 0 ? 'text-danger' : 'text-success' ?>">
                <?= $fmt($tp['sisa'] ?? 0) ?>
            </td>
        </tr>
    </tfoot>
</table>

<!-- 2. POSISI SALDO PER REKENING -->
<div class="section-title">2. Posisi Saldo Per Rekening</div>
<table class="data-table">
    <thead>
        <tr>
            <th>Rekening</th>
            <th class="text-end">Modal Masuk</th>
            <th class="text-end">Trf Masuk</th>
            <th class="text-end">Trf Keluar</th>
            <th class="text-end">Material</th>
            <th class="text-end">Operasional</th>
            <th class="text-end">Pekerja</th>
            <th class="text-end">Saldo</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($posisi_rekening ?? [] as $rk): ?>
            <tr>
                <td class="fw-bold"><?= esc($rk['RekName']) ?></td>
                <td class="text-end"><?= $fmt($rk['modal_masuk']) ?></td>
                <td class="text-end"><?= $fmt($rk['transfer_masuk']) ?></td>
                <td class="text-end"><?= $fmt($rk['transfer_keluar']) ?></td>
                <td class="text-end"><?= $fmt($rk['material']) ?></td>
                <td class="text-end"><?= $fmt($rk['operasional']) ?></td>
                <td class="text-end"><?= $fmt($rk['pekerja']) ?></td>
                <td class="text-end fw-bold <?= $rk['saldo'] < 0 ? 'text-danger' : '' ?>">
                    <?= $fmt($rk['saldo']) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td>TOTAL</td>
            <td class="text-end"><?= $fmt($tp['modal'] ?? 0) ?></td>
            <td class="text-end"><?= $fmt($tp['transfer_masuk'] ?? 0) ?></td>
            <td class="text-end"><?= $fmt($tp['transfer_keluar'] ?? 0) ?></td>
            <td class="text-end"><?= $fmt($tp['material'] ?? 0) ?></td>
            <td class="text-end"><?= $fmt($tp['operasional'] ?? 0) ?></td>
            <td class="text-end"><?= $fmt($tp['pekerja'] ?? 0) ?></td>
            <td class="text-end <?= ($tp['total_saldo_rekening'] ?? 0) < 0 ? 'text-danger' : 'text-success' ?>">
                <?= $fmt($tp['total_saldo_rekening'] ?? 0) ?>
            </td>
        </tr>
    </tfoot>
</table>
<div style="font-size: 8px; margin-bottom: 8px;">
    Status Sinkronisasi:
    <strong class="<?= !empty($tp['is_synced']) ? 'text-success' : 'text-danger' ?>">
        <?= !empty($tp['is_synced']) ? 'OK - SINKRON' : 'PERLU CEK - TIDAK SINKRON' ?>
    </strong>
</div>

<!-- 3. PROGRESS HASIL DI LAPANGAN -->
<div class="section-title">3. Progress Hasil di Lapangan (Rata-rata: <?= esc($avg_progress ?? 0) ?>%)</div>
<table class="data-table">
    <thead>
        <tr>
            <th style="width: 13%;">Tanggal</th>
            <th style="width: 34%;">Item Pekerjaan</th>
            <th class="text-center" style="width: 11%;">Progres</th>
            <th style="width: 16%;">PIC / Mandor</th>
            <th style="width: 26%;">Catatan</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($progress)): ?>
            <tr><td colspan="5" class="text-center text-muted">Belum ada catatan progress lapangan.</td></tr>
        <?php else: ?>
            <?php foreach ($progress as $pr): ?>
                <tr>
                    <td><?= $fmtDate($pr->ProgressDate) ?></td>
                    <td class="fw-bold"><?= esc($pr->ProgressItem) ?></td>
                    <td class="text-center fw-bold"><?= esc((float) $pr->ProgressPct) ?>%</td>
                    <td><?= esc($pr->ProgressPic ?: '-') ?></td>
                    <td><?= esc($pr->ProgressNote ?: '-') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<!-- 4. MODAL & TRANSFER -->
<div class="section-title">4. Modal &amp; Transfer Antar Rekening</div>
<table class="data-table">
    <thead>
        <tr>
            <th style="width: 13%;">Tanggal</th>
            <th style="width: 33%;">Keterangan</th>
            <th style="width: 10%;">Jenis</th>
            <th style="width: 14%;">Dari Rekening</th>
            <th style="width: 14%;">Ke Rekening</th>
            <th class="text-end" style="width: 16%;">Jumlah (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($mutasis)): ?>
            <tr><td colspan="6" class="text-center text-muted">Belum ada data modal / transfer.</td></tr>
        <?php else: ?>
            <?php foreach ($mutasis as $m): ?>
                <tr>
                    <td><?= $fmtDate($m->MutasiDate) ?></td>
                    <td><?= esc($m->MutasiDesc) ?></td>
                    <td><?= esc($m->MutasiType) ?></td>
                    <td><?= $m->MutasiType === 'Transfer' ? esc($m->FromRekName ?: '-') : '-' ?></td>
                    <td><?= esc($m->ToRekName ?: '-') ?></td>
                    <td class="text-end fw-bold"><?= $fmt($m->MutasiAmount) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5" class="text-end">TOTAL MODAL MASUK</td>
            <td class="text-end"><?= $fmt($tp['modal'] ?? 0) ?></td>
        </tr>
    </tfoot>
</table>

<?php
$renderExpenseSection = static function ($title, $rows, $totalAmt) use ($fmt, $fmtDate) {
    ?>
    <div class="section-title"><?= $title ?></div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 13%;">Tanggal</th>
                <th style="width: 51%;">Keterangan / Rincian Nota</th>
                <th style="width: 18%;">Dibayar dari Rekening</th>
                <th class="text-end" style="width: 18%;">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr><td colspan="4" class="text-center text-muted">Belum ada transaksi.</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?= $fmtDate($r->ExpenseDate) ?></td>
                        <td>
                            <div class="fw-bold"><?= esc($r->ExpenseDesc) ?></div>
                            <?php if (!empty($r->details)): ?>
                                <ul class="detail-list">
                                    <?php foreach ($r->details as $d): ?>
                                        <li>
                                            - <?= esc($d->ItemName) ?>
                                            (<?= (float) $d->ItemQty ?> <?= esc($d->ItemUnit ?: 'pcs') ?>
                                            &times; <?= $fmt($d->ItemPrice) ?>
                                            = <strong><?= $fmt($d->ItemSubtotal) ?></strong>)
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($r->RekName ?: '-') ?></td>
                        <td class="text-end fw-bold"><?= $fmt($r->ExpenseAmount) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end">TOTAL</td>
                <td class="text-end"><?= $fmt($totalAmt) ?></td>
            </tr>
        </tfoot>
    </table>
    <?php
};

$renderExpenseSection('5. A. Pembelian Material', $material ?? [], $tp['material'] ?? 0);
$renderExpenseSection('6. B. Biaya Operasional Harian', $operasional ?? [], $tp['operasional'] ?? 0);
$renderExpenseSection('7. C. Pembayaran Tukang (Gaji / Upah / Kasbon)', $pekerja ?? [], $tp['pekerja'] ?? 0);
?>

<div class="footer-note">
    Dokumen ini digenerate otomatis oleh sistem MGS ERP &mdash; Project Keuangan &amp; Progress Lapangan.
</div>
</body>
</html>
