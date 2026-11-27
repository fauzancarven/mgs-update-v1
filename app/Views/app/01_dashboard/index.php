<?php $this->extend('app/template/main'); ?>

<?php $this->section('content'); ?>
<?php
$rp  = static fn($v) => 'Rp. ' . number_format((int) $v, 0, ',', '.');
$tgl = static function ($d) {
    $t = strtotime((string) $d);
    return $t ? date('d/m/Y', $t) : '-';
};
$inisial = static function ($n) {
    $n = trim((string) $n);
    return $n === '' ? '?' : mb_strtoupper(mb_substr($n, 0, 1));
};
$warna = ['bg-primary-light text-primary-600', 'bg-success-focus text-success-main', 'bg-warning-focus text-warning-main', 'bg-info-focus text-info-main', 'bg-purple-light text-purple'];
$badgeSph = [0 => ['New', 'bg-info-focus text-info-main'], 1 => ['Proses', 'bg-warning-focus text-warning-main']];
$badgeBayar = ['lunas' => ['Lunas', 'bg-success-focus text-success-main'], 'sebagian' => ['Sebagian', 'bg-warning-focus text-warning-main'], 'belum' => ['Belum Bayar', 'bg-danger-focus text-danger-main']];
$avatar = static function ($nama, $i) use ($inisial, $warna) {
    return '<span class="flex-shrink-0 me-12 radius-8 w-40-px h-40-px d-inline-flex align-items-center justify-content-center fw-bold ' . $warna[$i % count($warna)] . '">' . esc($inisial($nama)) . '</span>';
};
$periode = $periode ?? null;
?>

<div class="d-flex flex-wrap align-items-center gap-3 mb-24">
  <h6 class="fw-semibold mb-0 d-none d-md-flex align-items-center gap-2">Dashboard</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="<?= base_url() ?>" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="material-symbols-light:dashboard-outline-rounded" class="icon text-lg">
        </iconify-icon>
        Dashboard
      </a>
    </li>
  </ul>
</div>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= esc($error) ?></div>
<?php endif; ?>
<?php if ($periode): ?>
<div class="row gy-4">
  <div class="col-xxl-12">
    <div class="card radius-8 border-0">
      <div class="row">
        <div class="col-xxl-6 pe-xxl-0">
          <div class="card-body p-24">
            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between">
              <h6 class="mb-2 fw-bold text-lg">Report Penjualan <span class="text-secondary-light text-sm fw-medium" id="d-label">(<?= esc($periode['label']) ?>)</span></h6>
            </div>
            <ul class="d-flex flex-wrap align-items-center mt-3 gap-3">
              <li class="d-flex align-items-center gap-2">
                <span class="w-12-px h-12-px radius-2 bg-primary-600"></span>
                <span class="text-secondary-light text-sm fw-semibold">Penjualan (invoice):
                  <span class="text-primary-light fw-bold" id="d-total-jual"><?= $rp($periode['total_penjualan']) ?></span>
                </span>
              </li>
              <li class="d-flex align-items-center gap-2">
                <span class="w-12-px h-12-px radius-2 bg-yellow"></span>
                <span class="text-secondary-light text-sm fw-semibold">Pembayaran masuk:
                  <span class="text-primary-light fw-bold" id="d-total-bayar"><?= $rp($periode['total_pembayaran']) ?></span>
                </span>
              </li>
            </ul>
            <div class="mt-40">
              <div id="paymentStatusChart" class="margin-16-minus"></div>
            </div>
          </div>
        </div>
        <div class="col-xxl-6">
          <div class="row h-100 g-0">
            <div class="col-12 p-0 m-0">
              <div class="card-body p-24 h-100 d-flex flex-column justify-content-center border border-top-0">
                <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between">
                  <h6 class="mb-2 fw-bold text-lg">Periode</h6>
                  <div class="">
                    <select id="d-periode" class="form-select form-select-sm w-auto bg-base border text-secondary-light">
                      <option value="yearly">Yearly</option>
                      <option value="monthly">Monthly</option>
                      <option value="weekly">Weekly</option>
                      <option value="today">Today</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-6 p-0 m-0">
              <div class="card-body p-24 h-100 d-flex flex-column justify-content-center border border-top-0">
                <span class="mb-12 w-44-px h-44-px text-primary-600 bg-primary-light border border-primary-light-white flex-shrink-0 d-flex justify-content-center align-items-center radius-8 h6 mb-12">
                  <iconify-icon icon="fa-solid:box-open" class="icon"></iconify-icon>
                </span>
                <span class="mb-1 fw-medium text-secondary-light text-md">Total Produk</span>
                <h6 class="fw-semibold text-primary-light mb-1"><?= number_format($master['produk'], 0, ',', '.') ?></h6>
              </div>
            </div>
            <div class="col-6 p-0 m-0">
              <div class="card-body p-24 h-100 d-flex flex-column justify-content-center border border-top-0 border-start-0 border-end-0">
                <span class="mb-12 w-44-px h-44-px text-yellow bg-yellow-light border border-yellow-light-white flex-shrink-0 d-flex justify-content-center align-items-center radius-8 h6 mb-12">
                  <iconify-icon icon="flowbite:users-group-solid" class="icon"></iconify-icon>
                </span>
                <span class="mb-1 fw-medium text-secondary-light text-md">Total Customer</span>
                <h6 class="fw-semibold text-primary-light mb-1"><?= number_format($master['customer'], 0, ',', '.') ?></h6>
              </div>
            </div>
            <div class="col-6 p-0 m-0">
              <div class="card-body p-24 h-100 d-flex flex-column justify-content-center border border-top-0 border-bottom-0">
                <span class="mb-12 w-44-px h-44-px text-lilac bg-lilac-light border border-lilac-light-white flex-shrink-0 d-flex justify-content-center align-items-center radius-8 h6 mb-12">
                  <iconify-icon icon="majesticons:shopping-cart" class="icon"></iconify-icon>
                </span>
                <span class="mb-1 fw-medium text-secondary-light text-md">Total Invoice <span class="text-sm" id="d-label2">(<?= esc($periode['label']) ?>)</span></span>
                <h6 class="fw-semibold text-primary-light mb-1" id="d-order"><?= number_format($periode['total_order'], 0, ',', '.') ?></h6>
              </div>
            </div>
            <div class="col-6 p-0 m-0">
              <div class="card-body p-24 h-100 d-flex flex-column justify-content-center border border-top-0 border-start-0 border-end-0 border-bottom-0">
                <span class="mb-12 w-44-px h-44-px text-pink bg-pink-light border border-pink-light-white flex-shrink-0 d-flex justify-content-center align-items-center radius-8 h6 mb-12">
                  <iconify-icon icon="ri:discount-percent-fill" class="icon"></iconify-icon>
                </span>
                <span class="mb-1 fw-medium text-secondary-light text-md">Total Penjualan</span>
                <h6 class="fw-semibold text-primary-light mb-1" id="d-jual"><?= $rp($periode['total_penjualan']) ?></h6>
                <p class="text-sm mb-0 text-secondary-light">Sisa tagihan semua invoice: <span class="fw-semibold text-danger-main"><?= $rp($piutang) ?></span></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Penawaran Aktif -->
  <div class="col-xxl-6 col-lg-6">
    <div class="card h-100">
      <div class="card-body p-24">
        <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between mb-20">
          <h6 class="mb-2 fw-bold text-lg mb-0 d-flex align-items-center"><iconify-icon icon="ic:outline-handshake" class="menu-icon d-inline-block pe-8"></iconify-icon>Penawaran Aktif</h6>
          <a href="<?= base_url('admin/sales/penawaran') ?>" class="text-primary-600 hover-text-primary d-flex align-items-center gap-1">
            View All <iconify-icon icon="solar:alt-arrow-right-linear" class="icon"></iconify-icon>
          </a>
        </div>
        <div class="table-responsive scroll-sm">
          <table class="table bordered-table mb-0">
            <thead><tr>
              <th scope="col">Customer</th><th scope="col">Penawaran</th><th scope="col">Items</th>
              <th scope="col">Qty</th><th scope="col">Nilai</th><th scope="col" class="text-center">Status</th>
            </tr></thead>
            <tbody>
              <?php if (!$penawaran): ?>
                <tr><td colspan="6" class="text-center text-secondary-light py-4">Tidak ada penawaran aktif.</td></tr>
              <?php endif; ?>
              <?php foreach ($penawaran as $gi => $g):
                $multi = $g['jumlah'] > 1; $gid = 'pg' . $gi; ?>
                <?php if ($multi): ?>
                  <tr class="grup-head" data-grup="<?= $gid ?>" style="cursor:pointer">
                    <td><div class="d-flex align-items-center"><?= $avatar($g['nama'], $gi) ?>
                      <div><span class="text-md text-secondary-light fw-semibold text-truncate d-inline-block" style="max-width:150px" title="<?= esc($g['nama'], 'attr') ?>"><?= esc($g['nama'] ?: '-') ?></span>
                      <br><span class="badge text-bg-primary"><?= $g['jumlah'] ?> penawaran</span></div></div></td>
                    <td><span class="text-xs text-secondary-light">terbaru</span><br><?= $tgl($g['terbaru']) ?></td>
                    <td class="text-xs text-secondary-light"><iconify-icon icon="solar:alt-arrow-down-linear" class="icon grup-chev"></iconify-icon> klik untuk rincian</td>
                    <td>-</td>
                    <td class="fw-semibold"><?= $rp($g['total']) ?></td>
                    <td class="text-center">
                      <?php if ($g['new']): ?><span class="bg-info-focus text-info-main px-12 py-4 rounded-pill fw-medium text-xs"><?= $g['new'] ?> New</span><?php endif; ?>
                      <?php if ($g['proses']): ?><span class="bg-warning-focus text-warning-main px-12 py-4 rounded-pill fw-medium text-xs"><?= $g['proses'] ?> Proses</span><?php endif; ?>
                    </td>
                  </tr>
                <?php endif; ?>
                <?php foreach ($g['docs'] as $r): $b = $badgeSph[(int) $r['SphStatus']] ?? ['-', '']; ?>
                  <tr class="<?= $multi ? 'grup-child d-none bg-neutral-50' : '' ?>" data-parent="<?= $multi ? $gid : '' ?>">
                    <td><?php if ($multi): ?><span class="ps-4 text-secondary-light">&#8627;</span><?php else: ?><div class="d-flex align-items-center"><?= $avatar($g['nama'], $gi) ?>
                      <span class="text-md text-secondary-light fw-semibold text-truncate d-inline-block" style="max-width:150px" title="<?= esc($g['nama'], 'attr') ?>"><?= esc($g['nama'] ?: '-') ?></span></div><?php endif; ?></td>
                    <td><a href="<?= base_url('admin/sales/penawaran/edit/' . (int) $r['SphId']) ?>"><?= esc($r['SphCode']) ?></a><br><span class="text-xs text-secondary-light"><?= $tgl($r['SphDate']) ?></span></td>
                    <td><span class="d-inline-block text-truncate" style="max-width:170px" title="<?= esc($r['items'], 'attr') ?>"><?= esc($r['items']) ?></span></td>
                    <td><?= rtrim(rtrim(number_format((float) $r['qty'], 2, ',', '.'), '0'), ',') ?></td>
                    <td><?= $rp($r['SphGrandTotal']) ?></td>
                    <td class="text-center"><span class="<?= $b[1] ?> px-24 py-4 rounded-pill fw-medium text-sm"><?= $b[0] ?></span></td>
                  </tr>
                <?php endforeach; ?>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Penjualan Aktif -->
  <div class="col-xxl-6 col-lg-6">
    <div class="card h-100">
      <div class="card-body p-24">
        <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between mb-20">
          <h6 class="mb-2 fw-bold text-lg mb-0 d-flex align-items-center"><iconify-icon icon="hugeicons:invoice-03" class="menu-icon d-inline-block pe-8"></iconify-icon>Penjualan Aktif</h6>
          <a href="<?= base_url('admin/sales/invoice') ?>" class="text-primary-600 hover-text-primary d-flex align-items-center gap-1">
            View All <iconify-icon icon="solar:alt-arrow-right-linear" class="icon"></iconify-icon>
          </a>
        </div>
        <div class="table-responsive scroll-sm">
          <table class="table bordered-table mb-0">
            <thead><tr>
              <th scope="col">Customer</th><th scope="col">Invoice</th><th scope="col">Items</th>
              <th scope="col">Qty</th><th scope="col">Nilai</th><th scope="col" class="text-center">Pembayaran</th>
            </tr></thead>
            <tbody>
              <?php if (!$penjualan): ?>
                <tr><td colspan="6" class="text-center text-secondary-light py-4">Tidak ada invoice aktif.</td></tr>
              <?php endif; ?>
              <?php foreach ($penjualan as $gi => $g):
                $multi = $g['jumlah'] > 1; $gid = 'jg' . $gi; $bg = $badgeBayar[$g['bayar_status']]; ?>
                <?php if ($multi): ?>
                  <tr class="grup-head" data-grup="<?= $gid ?>" style="cursor:pointer">
                    <td><div class="d-flex align-items-center"><?= $avatar($g['nama'], $gi) ?>
                      <div><span class="text-md text-secondary-light fw-semibold text-truncate d-inline-block" style="max-width:150px" title="<?= esc($g['nama'], 'attr') ?>"><?= esc($g['nama'] ?: '-') ?></span>
                      <br><span class="badge text-bg-primary"><?= $g['jumlah'] ?> invoice</span></div></div></td>
                    <td><span class="text-xs text-secondary-light">terbaru</span><br><?= $tgl($g['terbaru']) ?></td>
                    <td class="text-xs text-secondary-light"><iconify-icon icon="solar:alt-arrow-down-linear" class="icon grup-chev"></iconify-icon> klik untuk rincian</td>
                    <td>-</td>
                    <td class="fw-semibold"><?= $rp($g['total']) ?><br><span class="text-xs text-secondary-light">terbayar <?= $rp($g['dibayar']) ?></span></td>
                    <td class="text-center"><span class="<?= $bg[1] ?> px-24 py-4 rounded-pill fw-medium text-sm"><?= $bg[0] ?></span></td>
                  </tr>
                <?php endif; ?>
                <?php foreach ($g['docs'] as $r): $b = $badgeBayar[$r['bayar_status']]; ?>
                  <tr class="<?= $multi ? 'grup-child d-none bg-neutral-50' : '' ?>" data-parent="<?= $multi ? $gid : '' ?>">
                    <td><?php if ($multi): ?><span class="ps-4 text-secondary-light">&#8627;</span><?php else: ?><div class="d-flex align-items-center"><?= $avatar($g['nama'], $gi) ?>
                      <span class="text-md text-secondary-light fw-semibold text-truncate d-inline-block" style="max-width:150px" title="<?= esc($g['nama'], 'attr') ?>"><?= esc($g['nama'] ?: '-') ?></span></div><?php endif; ?></td>
                    <td><a href="<?= base_url('admin/sales/invoice/edit/' . (int) $r['InvId']) ?>"><?= esc($r['InvCode']) ?></a><br><span class="text-xs text-secondary-light"><?= $tgl($r['InvDate']) ?></span></td>
                    <td><span class="d-inline-block text-truncate" style="max-width:170px" title="<?= esc($r['items'], 'attr') ?>"><?= esc($r['items']) ?></span></td>
                    <td><?= rtrim(rtrim(number_format((float) $r['qty'], 2, ',', '.'), '0'), ',') ?></td>
                    <td><?= $rp($r['InvGrandTotal']) ?></td>
                    <td class="text-center"><span class="<?= $b[1] ?> px-24 py-4 rounded-pill fw-medium text-sm"><?= $b[0] ?></span></td>
                  </tr>
                <?php endforeach; ?>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Jadwal Pengiriman -->
  <div class="col-xxl-6">
    <div class="card h-100">
      <div class="card-body p-24">
        <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between mb-20">
          <h6 class="mb-2 fw-bold text-lg mb-0">Jadwal Pengiriman</h6>
          <a href="<?= base_url('admin/sales/pengiriman') ?>" class="text-primary-600 hover-text-primary d-flex align-items-center gap-1">
            View All <iconify-icon icon="solar:alt-arrow-right-linear" class="icon"></iconify-icon>
          </a>
        </div>
        <div class="table-responsive scroll-sm">
          <table class="table bordered-table mb-0">
            <thead><tr>
              <th scope="col">Pengiriman</th><th scope="col">Tujuan</th><th scope="col">Armada</th>
              <th scope="col">Tanggal</th><th scope="col" class="text-center">Status</th>
            </tr></thead>
            <tbody>
              <?php if (!$pengiriman): ?>
                <tr><td colspan="5" class="text-center text-secondary-light py-4">Tidak ada pengiriman yang belum selesai.</td></tr>
              <?php endif; ?>
              <?php foreach ($pengiriman as $r):
                $late = (int) $r['terlambat'] === 1;
                $lbl = $late ? ['Terlambat', 'bg-danger-focus text-danger-main'] : ((int) $r['DeliveryStatus'] === 1 ? ['Proses', 'bg-warning-focus text-warning-main'] : ['Terjadwal', 'bg-info-focus text-info-main']); ?>
                <tr>
                  <td class="fw-semibold"><?= esc($r['DeliveryCode']) ?></td>
                  <td><?= esc($r['DeliveryToName'] !== '0' ? $r['DeliveryToName'] : '-') ?></td>
                  <td><?= esc($r['DeliveryArmada'] !== '0' ? $r['DeliveryArmada'] : '-') ?></td>
                  <td><?= $tgl($r['DeliveryDate']) ?></td>
                  <td class="text-center"><span class="<?= $lbl[1] ?> px-24 py-4 rounded-pill fw-medium text-sm"><?= $lbl[0] ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Sisa Pembayaran -->
  <div class="col-xxl-6">
    <div class="card h-100">
      <div class="card-body p-24">
        <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between mb-20">
          <h6 class="mb-2 fw-bold text-lg mb-0">Sisa Pembayaran</h6>
          <a href="<?= base_url('admin/sales/invoice') ?>" class="text-primary-600 hover-text-primary d-flex align-items-center gap-1">
            View All <iconify-icon icon="solar:alt-arrow-right-linear" class="icon"></iconify-icon>
          </a>
        </div>
        <div class="table-responsive scroll-sm">
          <table class="table bordered-table mb-0">
            <thead><tr>
              <th scope="col">Invoice</th><th scope="col">Sisa Tagihan</th>
              <th scope="col"><div class="max-w-112 mx-auto"><span>Terbayar</span></div></th>
            </tr></thead>
            <tbody>
              <?php if (!$sisa): ?>
                <tr><td colspan="3" class="text-center text-secondary-light py-4">Semua invoice sudah lunas.</td></tr>
              <?php endif; ?>
              <?php foreach ($sisa as $r):
                $warnaBar = $r['persen'] >= 70 ? 'bg-success-main' : ($r['persen'] >= 30 ? 'bg-warning-main' : 'bg-danger-main'); ?>
                <tr>
                  <td><a href="<?= base_url('admin/sales/invoice/edit/' . (int) $r['InvId']) ?>" class="fw-semibold"><?= esc($r['InvCode']) ?></a>
                    <br><span class="text-xs text-secondary-light"><?= esc($r['InvCustName'] ?: '-') ?></span></td>
                  <td class="fw-semibold"><?= $rp($r['sisa']) ?><br><span class="text-xs text-secondary-light">dari <?= $rp($r['InvGrandTotal']) ?></span></td>
                  <td>
                    <div class="max-w-112 mx-auto">
                      <div class="w-100">
                        <div class="progress progress-sm rounded-pill" role="progressbar" aria-valuenow="<?= (int) $r['persen'] ?>" aria-valuemin="0" aria-valuemax="100">
                          <div class="progress-bar <?= $warnaBar ?> rounded-pill" style="width: <?= (int) $r['persen'] ?>%;"></div>
                        </div>
                      </div>
                      <span class="mt-12 text-secondary-light text-sm fw-medium"><?= (int) $r['persen'] ?>% terbayar</span>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<?php $this->endSection(); ?>
<?php $this->section('scriptjs'); ?>
<?php if ($periode): ?>
<script>
(function () {
  var awal = <?= json_encode($periode, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
  var rp = function (v) { return 'Rp. ' + Number(v || 0).toLocaleString('id-ID'); };
  var chart = new ApexCharts(document.querySelector('#paymentStatusChart'), {
    series: [{ name: 'Penjualan', data: awal.penjualan }, { name: 'Pembayaran masuk', data: awal.pembayaran }],
    colors: ['#487FFF', '#FF9F29'],
    legend: { show: false },
    chart: { type: 'bar', height: 250, toolbar: { show: false } },
    grid: { show: true, borderColor: '#D1D5DB', strokeDashArray: 4, position: 'back' },
    plotOptions: { bar: { borderRadius: 4, columnWidth: '45%' } },
    dataLabels: { enabled: false },
    stroke: { show: true, width: 2, colors: ['transparent'] },
    xaxis: { categories: awal.kategori },
    yaxis: { labels: { formatter: function (v) {
      v = Number(v);
      if (v >= 1e9) return (v / 1e9).toFixed(1).replace('.0', '') + ' M';
      if (v >= 1e6) return (v / 1e6).toFixed(1).replace('.0', '') + ' jt';
      if (v >= 1e3) return (v / 1e3).toFixed(0) + ' rb';
      return v;
    } } },
    tooltip: { y: { formatter: function (v) { return rp(v); } } },
    fill: { opacity: 1 }
  });
  chart.render();

  // Buka/tutup rincian dokumen per customer
  document.querySelectorAll('tr.grup-head').forEach(function (h) {
    h.addEventListener('click', function () {
      var id = h.getAttribute('data-grup');
      var buka = h.getAttribute('data-buka') !== '1';
      h.setAttribute('data-buka', buka ? '1' : '0');
      var chev = h.querySelector('.grup-chev');
      if (chev) { chev.style.transform = buka ? 'rotate(180deg)' : ''; }
      document.querySelectorAll('tr[data-parent="' + id + '"]').forEach(function (c) { c.classList.toggle('d-none', !buka); });
    });
  });

  document.getElementById('d-periode').addEventListener('change', function () {
    var sel = this; sel.disabled = true;
    fetch('<?= base_url('admin/dashboard/data') ?>?periode=' + encodeURIComponent(sel.value), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (!d.status) { return; }
        chart.updateOptions({ xaxis: { categories: d.kategori } }, false, false);
        chart.updateSeries([{ name: 'Penjualan', data: d.penjualan }, { name: 'Pembayaran masuk', data: d.pembayaran }]);
        document.getElementById('d-total-jual').textContent = rp(d.total_penjualan);
        document.getElementById('d-total-bayar').textContent = rp(d.total_pembayaran);
        document.getElementById('d-jual').textContent = rp(d.total_penjualan);
        document.getElementById('d-order').textContent = Number(d.total_order).toLocaleString('id-ID');
        document.getElementById('d-label').textContent = '(' + d.label + ')';
        document.getElementById('d-label2').textContent = '(' + d.label + ')';
      })
      .finally(function () { sel.disabled = false; });
  });
})();
</script>
<?php endif; ?>
<?php $this->endSection(); ?>