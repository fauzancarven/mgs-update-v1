<?php $this->extend('app/template/main'); ?>

<?php $this->section('content'); ?>

<style>
    .pv2-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        background: #ffffff;
    }
    .pv2-project-table tbody tr {
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .pv2-project-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .pv2-project-table tbody tr.active {
        background-color: #eff6ff !important;
        box-shadow: inset 3px 0 0 #2563eb;
    }
    .pv2-project-table th {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #64748b;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 8px 10px;
        white-space: nowrap;
    }
    .pv2-project-table td {
        padding: 9px 10px;
        font-size: 0.8rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    .pv2-thead-navy th {
        background-color: #1b365d !important;
        color: #ffffff !important;
        font-weight: 600;
        font-size: 0.76rem;
        vertical-align: middle;
        white-space: nowrap;
        padding: 8px 10px;
    }
    .pv2-table td {
        font-size: 0.8rem;
        vertical-align: middle;
        padding: 7px 10px;
    }
    .pv2-input-row {
        background-color: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 14px;
    }
    .pv2-nav-tabs {
        gap: 4px;
        background-color: #f8fafc;
        padding: 8px 14px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    .pv2-nav-tabs .nav-link {
        font-size: 0.81rem;
        font-weight: 600;
        color: #64748b;
        padding: 9px 14px;
        border: 1px solid transparent;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }
    .pv2-nav-tabs .nav-link:hover {
        color: #1e293b;
        background-color: #f1f5f9;
    }
    .pv2-nav-tabs .nav-link.active {
        color: #1d4ed8;
        background-color: #ffffff;
        border-color: #e2e8f0 #e2e8f0 #ffffff;
    }
    .pv2-kpi-card {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        background: #ffffff;
        height: 100%;
    }
    .pv2-kpi-label {
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #64748b;
        margin-bottom: 4px;
    }
    .pv2-kpi-value {
        font-size: 1.08rem;
        font-weight: 700;
        line-height: 1.2;
    }
    .pv2-section-title {
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #334155;
    }
</style>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
    <div>
        <h6 class="fw-bold mb-0 text-dark">Project Keuangan &amp; Progress Lapangan</h6>
        <small class="text-muted">Kelola daftar project, arus kas per rekening, material, operasional, gaji tukang, dan progress lapangan</small>
    </div>
    <ul class="d-flex align-items-center gap-2 mb-0">
        <li class="fw-medium">
            <a href="<?= base_url() ?>" class="d-flex align-items-center gap-1 hover-text-primary">
                <iconify-icon icon="material-symbols-light:dashboard-outline-rounded" class="icon text-lg"></iconify-icon>
                Dashboard
            </a>
        </li>
        <li>-</li>
        <li class="fw-medium text-primary">Project Keuangan</li>
    </ul>
</div>

<div class="row g-3 align-items-start">
    <!-- Panel Kiri: Tabel Daftar Project -->
    <div class="col-xl-4 col-lg-5">
        <div class="pv2-card overflow-hidden">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center gap-2 bg-white">
                <div class="d-flex align-items-center gap-2">
                    <iconify-icon icon="solar:folder-with-files-bold-duotone" class="text-primary text-xl"></iconify-icon>
                    <span class="fw-bold text-dark" style="font-size:0.9rem;">Daftar Project</span>
                    <span class="badge bg-primary-subtle text-primary rounded-pill" id="pv2-total-badge">0</span>
                </div>
                <button class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" type="button" onclick="pv2OpenProjectModal()">
                    <iconify-icon icon="ic:round-plus"></iconify-icon>
                    Tambah Project
                </button>
            </div>

            <div class="p-2 border-bottom bg-light">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <iconify-icon icon="ion:search-outline"></iconify-icon>
                    </span>
                    <input type="text" class="form-control border-start-0" id="pv2-search" placeholder="Cari nama, kode, customer, lokasi...">
                    <button class="btn btn-outline-secondary" type="button" id="pv2-btn-search">Cari</button>
                </div>
            </div>

            <div class="table-responsive" style="max-height: 580px; overflow-y: auto;">
                <table class="table table-sm pv2-project-table mb-0">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Customer / Tgl</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width:68px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="pv2-project-list">
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Memuat daftar project...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="p-2 border-top d-flex justify-content-between align-items-center bg-white">
                <button class="btn btn-sm btn-outline-secondary py-1 px-2" id="pv2-prev-page" disabled>&lsaquo; Prev</button>
                <span class="small text-muted fw-medium" id="pv2-page-info">Hal 1 / 1</span>
                <button class="btn btn-sm btn-outline-secondary py-1 px-2" id="pv2-next-page" disabled>Next &rsaquo;</button>
            </div>
        </div>
    </div>

    <!-- Panel Kanan: Workspace Detail 5 Tab -->
    <div class="col-xl-8 col-lg-7">
        <div class="pv2-card overflow-hidden" id="pv2-detail-card">
            <div class="card-body text-center py-5 px-4 text-muted" id="pv2-empty-state">
                <iconify-icon icon="solar:documents-bold-duotone" class="text-primary mb-2" style="font-size: 3rem; opacity: 0.75;"></iconify-icon>
                <h6 class="fw-semibold text-dark mb-1">Belum Ada Project Dipilih</h6>
                <p class="small mb-3">Pilih salah satu project dari tabel di sebelah kiri, atau buat project baru untuk mulai mencatat keuangan dan progress lapangan.</p>
                <button class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" type="button" onclick="pv2OpenProjectModal()">
                    <iconify-icon icon="ic:round-plus"></iconify-icon>
                    Buat Project Baru
                </button>
            </div>

            <div id="pv2-workspace" style="display: none;">
                <!-- Header Project Aktif -->
                <div class="bg-white border-bottom p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge bg-dark-subtle text-dark fw-semibold" id="pv2-active-code">-</span>
                            <h6 class="fw-bold mb-0 text-primary" id="pv2-active-title">-</h6>
                            <span class="badge rounded-pill" id="pv2-active-status">-</span>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-3 text-muted small">
                            <span class="d-inline-flex align-items-center gap-1">
                                <iconify-icon icon="solar:user-outline"></iconify-icon>
                                <span id="pv2-active-customer">-</span>
                            </span>
                            <span class="d-inline-flex align-items-center gap-1">
                                <iconify-icon icon="solar:map-point-outline"></iconify-icon>
                                <span id="pv2-active-location">-</span>
                            </span>
                            <span class="d-inline-flex align-items-center gap-1">
                                <iconify-icon icon="solar:calendar-outline"></iconify-icon>
                                <span id="pv2-active-date">-</span>
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1" type="button" onclick="pv2ExportPdf()">
                            <iconify-icon icon="solar:file-text-outline"></iconify-icon> Export PDF
                        </button>
                        <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" type="button" onclick="pv2EditActiveProject()">
                            <iconify-icon icon="solar:pen-outline"></iconify-icon> Edit
                        </button>
                        <button class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1" type="button" onclick="pv2LoadDetail(pv2CurrentProjectId)">
                            <iconify-icon icon="solar:refresh-outline"></iconify-icon> Refresh
                        </button>
                    </div>
                </div>

                <!-- 5 Tab Navigasi -->
                <ul class="nav nav-tabs pv2-nav-tabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-ringkasan" type="button">
                            <iconify-icon icon="solar:chart-square-outline"></iconify-icon>
                            Ringkasan Project
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-modal" type="button">
                            <iconify-icon icon="solar:transfer-horizontal-outline"></iconify-icon>
                            0. Modal &amp; Transfer
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-material" type="button">
                            <iconify-icon icon="solar:box-outline"></iconify-icon>
                            A. Pembelian Material
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-operasional" type="button">
                            <iconify-icon icon="solar:wallet-money-outline"></iconify-icon>
                            B. Operasional Harian
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pekerja" type="button">
                            <iconify-icon icon="solar:users-group-rounded-outline"></iconify-icon>
                            C. Pembayaran Tukang
                        </button>
                    </li>
                </ul>

                <div class="p-3 tab-content bg-white">
                    <!-- TAB 1: RINGKASAN PROJECT -->
                    <div class="tab-pane fade show active" id="tab-ringkasan">
                        <!-- KPI Strip -->
                        <div class="row g-2 mb-3">
                            <div class="col-6 col-md-3">
                                <div class="pv2-kpi-card border-start border-4 border-primary">
                                    <div class="pv2-kpi-label">0. Total Modal</div>
                                    <div class="pv2-kpi-value text-primary" id="pv2-kpi-modal">-</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="pv2-kpi-card border-start border-4 border-warning">
                                    <div class="pv2-kpi-label">Total Pengeluaran</div>
                                    <div class="pv2-kpi-value text-dark" id="pv2-kpi-keluar">-</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="pv2-kpi-card border-start border-4 border-success">
                                    <div class="pv2-kpi-label">Sisa Dana Proyek</div>
                                    <div class="pv2-kpi-value" id="pv2-kpi-sisa">-</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="pv2-kpi-card border-start border-4 border-info">
                                    <div class="pv2-kpi-label">Progress Lapangan</div>
                                    <div class="pv2-kpi-value text-info" id="pv2-kpi-progress">0%</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h6 class="fw-bold mb-0" style="font-size:0.95rem;">RINGKASAN KEUANGAN PROYEK</h6>
                            <small class="text-muted fst-italic">Semua angka dihitung otomatis dari tab lain. Nama rekening dapat diubah/ditambah di bawah.</small>
                        </div>

                        <div class="row g-3 mb-4">
                            <!-- Daftar Rekening -->
                            <div class="col-md-5">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="pv2-section-title">Daftar Rekening</span>
                                    <button class="btn btn-sm btn-outline-primary py-0 px-2" type="button" onclick="pv2AddRekeningPrompt()">+ Rekening</button>
                                </div>
                                <div class="table-responsive border rounded-2">
                                    <table class="table table-sm table-bordered pv2-table mb-0">
                                        <tbody id="pv2-rekening-list"></tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Total Proyek -->
                            <div class="col-md-7">
                                <div class="pv2-section-title mb-2">Total Proyek</div>
                                <div class="table-responsive border rounded-2">
                                    <table class="table table-sm table-bordered pv2-table mb-0">
                                        <tbody>
                                            <tr>
                                                <td style="width: 55%;">0. MODAL</td>
                                                <td class="text-end fw-semibold" id="pv2-tot-modal">-</td>
                                            </tr>
                                            <tr>
                                                <td>A. MATERIAL</td>
                                                <td class="text-end fw-semibold" id="pv2-tot-material">-</td>
                                            </tr>
                                            <tr>
                                                <td>B. Operasional</td>
                                                <td class="text-end fw-semibold" id="pv2-tot-operasional">-</td>
                                            </tr>
                                            <tr>
                                                <td>C. Pekerja</td>
                                                <td class="text-end fw-semibold" id="pv2-tot-pekerja">-</td>
                                            </tr>
                                            <tr class="table-primary">
                                                <td class="fw-bold">SISA</td>
                                                <td class="text-end fw-bold" id="pv2-tot-sisa">-</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Posisi Saldo Per Rekening -->
                        <div class="mb-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                <span class="pv2-section-title">Posisi Saldo Per Rekening</span>
                                <span id="pv2-sync-status" class="badge rounded-pill"></span>
                            </div>
                            <div class="table-responsive border rounded-2">
                                <table class="table table-sm table-bordered pv2-table mb-0">
                                    <thead class="pv2-thead-navy">
                                        <tr>
                                            <th>Rekening</th>
                                            <th class="text-end">Modal Masuk</th>
                                            <th class="text-end">Transfer Masuk</th>
                                            <th class="text-end">Transfer Keluar</th>
                                            <th class="text-end">Material</th>
                                            <th class="text-end">Operasional</th>
                                            <th class="text-end">Pekerja</th>
                                            <th class="text-end">Saldo</th>
                                        </tr>
                                    </thead>
                                    <tbody id="pv2-saldo-rekening-body"></tbody>
                                    <tfoot id="pv2-saldo-rekening-foot"></tfoot>
                                </table>
                            </div>
                            <div class="small text-muted fst-italic mt-1">
                                Catatan: saldo berwarna merah = rekening minus (pengeluaran melebihi dana).
                            </div>
                        </div>

                        <!-- Progress Hasil di Lapangan -->
                        <div class="border-top pt-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                <div>
                                    <span class="pv2-section-title d-block">Progress Hasil di Lapangan</span>
                                    <small class="text-muted">Rata-rata Progres: <strong class="text-primary" id="pv2-avg-progress">0%</strong></small>
                                </div>
                            </div>
                            <div class="pv2-input-row">
                                <input type="hidden" id="prog-id" value="0">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2">
                                        <label class="form-label small mb-1 fw-semibold">Tanggal</label>
                                        <input type="date" class="form-control form-control-sm" id="prog-date" value="<?= date('Y-m-d') ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small mb-1 fw-semibold">Item Pekerjaan Lapangan</label>
                                        <input type="text" class="form-control form-control-sm" id="prog-item" placeholder="Contoh: Pemasangan Bata Lt. 1">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small mb-1 fw-semibold">Progres (%)</label>
                                        <input type="number" min="0" max="100" step="0.5" class="form-control form-control-sm" id="prog-pct" value="0">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small mb-1 fw-semibold">PIC / Mandor</label>
                                        <input type="text" class="form-control form-control-sm" id="prog-pic" placeholder="Nama PIC">
                                    </div>
                                    <div class="col-md-2 d-flex gap-1">
                                        <button class="btn btn-sm btn-primary flex-grow-1" type="button" id="prog-save-btn" onclick="pv2SaveProgress()">+ Simpan</button>
                                        <button class="btn btn-sm btn-outline-secondary" type="button" id="prog-cancel-btn" style="display:none;" onclick="pv2ResetProgressForm()" title="Batal Edit">&times;</button>
                                    </div>
                                    <div class="col-12">
                                        <input type="text" class="form-control form-control-sm" id="prog-note" placeholder="Catatan hasil lapangan (opsional)">
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive border rounded-2">
                                <table class="table table-sm table-bordered pv2-table mb-0">
                                    <thead class="pv2-thead-navy">
                                        <tr>
                                            <th style="width:110px;">Tgl</th>
                                            <th>Item Pekerjaan Lapangan</th>
                                            <th class="text-center" style="width:130px;">Progres (%)</th>
                                            <th>PIC / Mandor</th>
                                            <th>Catatan</th>
                                            <th class="text-center" style="width:80px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="pv2-progress-body"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: 0. MODAL & TRANSFER ANTAR REKENING -->
                    <div class="tab-pane fade" id="tab-modal">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h6 class="fw-bold mb-0">0. MODAL &amp; TRANSFER ANTAR REKENING</h6>
                                <small class="text-muted fst-italic">Modal Masuk: pilih 'Ke Rekening'. Transfer: pilih 'Dari' dan 'Ke' Rekening.</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <div class="bg-primary-subtle text-primary px-3 py-1 rounded-2">
                                    <span class="small me-1">TOTAL MODAL MASUK:</span>
                                    <span class="fw-bold" id="pv2-tab-total-modal">-</span>
                                </div>
                                <button class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" type="button" onclick="pv2OpenMutasiModal()">
                                    <iconify-icon icon="ic:round-plus"></iconify-icon> Tambah Modal / Transfer
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive border rounded-2">
                            <table class="table table-sm table-bordered pv2-table mb-0">
                                <thead class="pv2-thead-navy">
                                    <tr>
                                        <th style="width:105px;">Tgl</th>
                                        <th>Keterangan</th>
                                        <th style="width:90px;">Jenis</th>
                                        <th style="width:120px;">Dari Rekening</th>
                                        <th style="width:120px;">Ke Rekening</th>
                                        <th class="text-center" style="width:85px;">Lampiran</th>
                                        <th class="text-end" style="width:125px;">Jumlah</th>
                                        <th class="text-center" style="width:80px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="pv2-mutasi-body"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 3: A. PEMBELIAN MATERIAL -->
                    <div class="tab-pane fade" id="tab-material">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h6 class="fw-bold mb-0">A. MATERIAL (PEMBELIAN MATERIAL)</h6>
                                <small class="text-muted fst-italic">1 nota bisa berisi beberapa item (mis. pasir, semen, besi) dan melampirkan foto/PDF nota.</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <div class="bg-danger-subtle text-danger px-3 py-1 rounded-2">
                                    <span class="small me-1">TOTAL:</span>
                                    <span class="fw-bold" id="pv2-tab-total-material">-</span>
                                </div>
                                <button class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" type="button" onclick="pv2OpenExpenseModal('material')">
                                    <iconify-icon icon="ic:round-plus"></iconify-icon> Tambah Material
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive border rounded-2">
                            <table class="table table-sm table-bordered pv2-table mb-0">
                                <thead class="pv2-thead-navy">
                                    <tr>
                                        <th style="width:105px;">Tgl</th>
                                        <th>Nama Material / Keterangan Nota</th>
                                        <th style="width:150px;">Dibayar dari Rekening</th>
                                        <th class="text-center" style="width:90px;">Lampiran</th>
                                        <th class="text-end" style="width:130px;">Jumlah</th>
                                        <th class="text-center" style="width:80px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="pv2-material-body"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 4: B. OPERASIONAL HARIAN -->
                    <div class="tab-pane fade" id="tab-operasional">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h6 class="fw-bold mb-0">B. OPERASIONAL (BIAYA OPERASIONAL HARIAN)</h6>
                                <small class="text-muted fst-italic">Catat biaya operasional harian beserta rincian item dan lampiran bukti jika ada.</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <div class="bg-danger-subtle text-danger px-3 py-1 rounded-2">
                                    <span class="small me-1">TOTAL:</span>
                                    <span class="fw-bold" id="pv2-tab-total-operasional">-</span>
                                </div>
                                <button class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" type="button" onclick="pv2OpenExpenseModal('operasional')">
                                    <iconify-icon icon="ic:round-plus"></iconify-icon> Tambah Operasional
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive border rounded-2">
                            <table class="table table-sm table-bordered pv2-table mb-0">
                                <thead class="pv2-thead-navy">
                                    <tr>
                                        <th style="width:105px;">Tgl</th>
                                        <th>Keterangan Operasional</th>
                                        <th style="width:150px;">Dibayar dari Rekening</th>
                                        <th class="text-center" style="width:90px;">Lampiran</th>
                                        <th class="text-end" style="width:130px;">Jumlah</th>
                                        <th class="text-center" style="width:80px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="pv2-operasional-body"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 5: C. PEMBAYARAN TUKANG -->
                    <div class="tab-pane fade" id="tab-pekerja">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h6 class="fw-bold mb-0">C. PEKERJA (GAJI / UPAH / KASBON TUKANG)</h6>
                                <small class="text-muted fst-italic">Catat pembayaran gaji/kasbon tukang beserta rincian dan lampiran bukti transfer/kwitansi.</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <div class="bg-danger-subtle text-danger px-3 py-1 rounded-2">
                                    <span class="small me-1">TOTAL:</span>
                                    <span class="fw-bold" id="pv2-tab-total-pekerja">-</span>
                                </div>
                                <button class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" type="button" onclick="pv2OpenExpenseModal('pekerja')">
                                    <iconify-icon icon="ic:round-plus"></iconify-icon> Tambah Pembayaran Tukang
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive border rounded-2">
                            <table class="table table-sm table-bordered pv2-table mb-0">
                                <thead class="pv2-thead-navy">
                                    <tr>
                                        <th style="width:105px;">Tgl</th>
                                        <th>Nama Pekerja / Keterangan</th>
                                        <th style="width:150px;">Dibayar dari Rekening</th>
                                        <th class="text-center" style="width:90px;">Lampiran</th>
                                        <th class="text-end" style="width:130px;">Jumlah</th>
                                        <th class="text-center" style="width:80px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="pv2-pekerja-body"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit Project -->
<div class="modal fade" id="pv2ProjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="pv2ModalTitle">Tambah Project Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="pm-id" value="0">
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">Kode Project</label>
                        <input type="text" class="form-control form-control-sm" id="pm-code" placeholder="Otomatis jika kosong">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold mb-1">Nama Project <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="pm-name" placeholder="Contoh: Renovasi Kantor / Spin Narogong">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Customer / Klien</label>
                        <input type="text" class="form-control form-control-sm" id="pm-customer" placeholder="Nama customer / PT">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Lokasi</label>
                        <input type="text" class="form-control form-control-sm" id="pm-location" placeholder="Kota / Alamat proyek">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Tanggal Mulai</label>
                        <input type="date" class="form-control form-control-sm" id="pm-date" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Status</label>
                        <select class="form-select form-select-sm" id="pm-status">
                            <option value="Berjalan">Berjalan</option>
                            <option value="Pending">Pending</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold mb-1">Catatan</label>
                        <textarea class="form-control form-control-sm" id="pm-note" rows="2" placeholder="Keterangan tambahan (opsional)"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-primary" onclick="pv2SaveProject()">Simpan Project</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit Modal & Transfer -->
<div class="modal fade" id="pv2MutasiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="pv2MutasiModalTitle">Tambah Modal / Transfer</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="mut-id" value="0">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Tanggal</label>
                        <input type="date" class="form-control form-control-sm" id="mut-date" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Jenis</label>
                        <select class="form-select form-select-sm" id="mut-type" onchange="pv2ToggleFromRek()">
                            <option value="Modal">Modal</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="col-md-6" id="mut-from-wrap" style="display:none;">
                        <label class="form-label small fw-semibold mb-1">Dari Rekening</label>
                        <select class="form-select form-select-sm pv2-rek-select" id="mut-from"></select>
                    </div>
                    <div class="col-md-6" id="mut-to-wrap">
                        <label class="form-label small fw-semibold mb-1">Ke Rekening</label>
                        <select class="form-select form-select-sm pv2-rek-select" id="mut-to"></select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold mb-1">Keterangan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="mut-desc" placeholder="Contoh: MODAL CV1 / Transfer ke Fauzan">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Jumlah (Rp) <span class="text-danger">*</span></label>
                        <input type="number" min="0" step="1" class="form-control form-control-sm text-end" id="mut-amount" placeholder="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Lampiran (Foto / PDF)</label>
                        <input type="file" class="form-control form-control-sm" id="mut-file" accept=".jpg,.jpeg,.png,.webp,.pdf">
                    </div>
                    <div class="col-12" id="mut-existing-file-wrap" style="display:none;">
                        <div class="d-flex align-items-center justify-content-between bg-light border rounded px-2 py-1 small">
                            <a href="#" target="_blank" id="mut-existing-file-link" class="text-primary text-decoration-none">Lihat lampiran saat ini</a>
                            <label class="form-check-label text-danger mb-0" style="cursor:pointer;">
                                <input type="checkbox" class="form-check-input me-1" id="mut-remove-file"> Hapus lampiran
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-primary" onclick="pv2SaveMutasi()">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit Pengeluaran (Material / Operasional / Tukang) + Detail Item Nota -->
<div class="modal fade" id="pv2ExpenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="pv2ExpenseModalTitle">Tambah Pengeluaran</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="exp-id" value="0">
                <input type="hidden" id="exp-cat" value="material">
                <div class="row g-2 mb-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Tanggal</label>
                        <input type="date" class="form-control form-control-sm" id="exp-date" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold mb-1">Keterangan / Nama Nota <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="exp-desc" placeholder="Contoh: Nota Toko Bangunan / Kasbon Andri">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">Dibayar dari Rekening</label>
                        <select class="form-select form-select-sm pv2-rek-select" id="exp-rek"></select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">
                            Total Jumlah (Rp) <span class="text-danger">*</span>
                            <span class="badge bg-info-subtle text-info ms-1" id="exp-auto-badge" style="display:none;">Otomatis dari detail nota</span>
                        </label>
                        <input type="number" min="0" step="1" class="form-control form-control-sm text-end fw-bold" id="exp-amount" placeholder="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Lampiran Nota (Foto / PDF)</label>
                        <input type="file" class="form-control form-control-sm" id="exp-file" accept=".jpg,.jpeg,.png,.webp,.pdf">
                    </div>
                    <div class="col-12" id="exp-existing-file-wrap" style="display:none;">
                        <div class="d-flex align-items-center justify-content-between bg-light border rounded px-2 py-1 small">
                            <a href="#" target="_blank" id="exp-existing-file-link" class="text-primary text-decoration-none">Lihat lampiran saat ini</a>
                            <label class="form-check-label text-danger mb-0" style="cursor:pointer;">
                                <input type="checkbox" class="form-check-input me-1" id="exp-remove-file"> Hapus lampiran
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Detail Item Nota -->
                <div class="border rounded-2 p-2 bg-light">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                        <div>
                            <span class="fw-bold small text-dark">Detail Item Nota (Opsional)</span>
                            <div class="text-muted" style="font-size:0.72rem;">Jika diisi (mis. Pasir, Semen, Besi), Total Jumlah otomatis mengikuti total dari semua item di bawah.</div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="pv2AddExpenseDetailRow()">+ Tambah Item</button>
                    </div>
                    <div class="table-responsive bg-white rounded border">
                        <table class="table table-sm table-bordered mb-0 pv2-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Item</th>
                                    <th style="width:75px;">Qty</th>
                                    <th style="width:85px;">Satuan</th>
                                    <th style="width:120px;">Harga Satuan</th>
                                    <th class="text-end" style="width:120px;">Subtotal</th>
                                    <th class="text-center" style="width:45px;"></th>
                                </tr>
                            </thead>
                            <tbody id="exp-detail-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-primary" onclick="pv2SaveExpense()">Simpan Pengeluaran</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Lihat Detail Nota & Lampiran -->
<div class="modal fade" id="pv2DetailViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="pv2DetailViewTitle">Detail Nota &amp; Lampiran</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="pv2DetailViewBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
let pv2CurrentPage = 1;
let pv2TotalPages = 1;
let pv2CurrentProjectId = 0;
let pv2ProjectCache = {};
let pv2ActiveProject = null;
let pv2MutasiCache = {};
let pv2ExpenseCache = {};
let pv2ProgressCache = {};
const pv2BaseUrl = '<?= base_url() ?>';

function pv2Fmt(num) {
    let n = parseFloat(num) || 0;
    if (n === 0) return '-';
    return n.toLocaleString('en-US', { maximumFractionDigits: 0 });
}

function pv2FmtDate(str) {
    if (!str) return '-';
    let d = new Date(str + 'T00:00:00');
    if (isNaN(d.getTime())) return str;
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
}

function pv2Esc(text) {
    return $('<div>').text(text || '').html();
}

function pv2StatusBadge(status) {
    if (status === 'Selesai') return 'bg-success-subtle text-success';
    if (status === 'Pending') return 'bg-warning-subtle text-warning';
    return 'bg-primary-subtle text-primary';
}

function pv2LoadList(page) {
    pv2CurrentPage = page || 1;
    $.post('<?= base_url('project-v2/list') ?>', {
        search: $('#pv2-search').val(),
        page: pv2CurrentPage
    }, function(res) {
        pv2TotalPages = res.total_pages || 1;
        $('#pv2-total-badge').text(res.total || 0);
        $('#pv2-page-info').text('Hal ' + res.page + ' / ' + pv2TotalPages);
        $('#pv2-prev-page').prop('disabled', res.page <= 1);
        $('#pv2-next-page').prop('disabled', res.page >= pv2TotalPages);

        pv2ProjectCache = {};
        let html = '';
        if (!res.rows || res.rows.length === 0) {
            html = '<tr><td colspan="4" class="text-center text-muted py-4">Belum ada data project. Klik <strong>+ Tambah Project</strong> untuk membuat.</td></tr>';
            if (pv2CurrentProjectId === 0) {
                $('#pv2-workspace').hide();
                $('#pv2-empty-state').show();
            }
        } else {
            res.rows.forEach(function(r) {
                pv2ProjectCache[r.ProjectId] = r;
                let active = (parseInt(r.ProjectId) === parseInt(pv2CurrentProjectId)) ? 'active' : '';
                let badgeCls = pv2StatusBadge(r.ProjectStatus);
                html += `
                <tr class="${active}" data-id="${r.ProjectId}" onclick="pv2SelectProject(${r.ProjectId}, this)">
                    <td>
                        <div class="fw-semibold text-dark text-truncate" style="max-width: 155px;" title="${pv2Esc(r.ProjectName)}">${pv2Esc(r.ProjectName)}</div>
                        <div class="text-muted" style="font-size:0.7rem;">
                            <span class="badge bg-light text-dark border me-1">${pv2Esc(r.ProjectCode || '-')}</span>
                            ${pv2Esc(r.ProjectLocation || '')}
                        </div>
                    </td>
                    <td>
                        <div class="text-dark text-truncate" style="max-width: 110px;">${pv2Esc(r.CustomerName || '-')}</div>
                        <div class="text-muted" style="font-size:0.7rem;">${pv2FmtDate((r.ProjectDate || '').substring(0, 10))}</div>
                    </td>
                    <td class="text-center">
                        <span class="badge ${badgeCls} rounded-pill" style="font-size:0.68rem;">${pv2Esc(r.ProjectStatus || 'Berjalan')}</span>
                    </td>
                    <td class="text-center" onclick="event.stopPropagation();">
                        <button class="btn btn-sm btn-link p-0 me-1 text-primary" type="button" title="Edit" onclick="pv2OpenProjectModal(${r.ProjectId})">
                            <iconify-icon icon="solar:pen-outline"></iconify-icon>
                        </button>
                        <button class="btn btn-sm btn-link p-0 text-danger" type="button" title="Hapus" onclick="pv2DeleteProject(${r.ProjectId})">
                            <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                        </button>
                    </td>
                </tr>`;
            });
        }
        $('#pv2-project-list').html(html);

        if (pv2CurrentProjectId === 0 && res.rows && res.rows.length > 0) {
            pv2SelectProject(res.rows[0].ProjectId, $('#pv2-project-list tr').first());
        }
    }, 'json');
}

function pv2SelectProject(projectId, el) {
    pv2CurrentProjectId = parseInt(projectId);
    $('#pv2-project-list tr').removeClass('active');
    if (el) {
        $(el).addClass('active');
    } else {
        $('#pv2-project-list tr[data-id="' + pv2CurrentProjectId + '"]').addClass('active');
    }
    pv2LoadDetail(pv2CurrentProjectId);
}

function pv2OpenProjectModal(projectId) {
    let p = projectId ? pv2ProjectCache[projectId] : null;
    if (p) {
        $('#pv2ModalTitle').text('Edit Project');
        $('#pm-id').val(p.ProjectId);
        $('#pm-code').val(p.ProjectCode || '');
        $('#pm-name').val(p.ProjectName || '');
        $('#pm-customer').val(p.CustomerName || '');
        $('#pm-location').val(p.ProjectLocation || '');
        $('#pm-date').val((p.ProjectDate || '').substring(0, 10) || '<?= date('Y-m-d') ?>');
        $('#pm-status').val(p.ProjectStatus || 'Berjalan');
        $('#pm-note').val(p.ProjectNote || '');
    } else {
        $('#pv2ModalTitle').text('Tambah Project Baru');
        $('#pm-id').val(0);
        $('#pm-code').val('');
        $('#pm-name').val('');
        $('#pm-customer').val('');
        $('#pm-location').val('');
        $('#pm-date').val('<?= date('Y-m-d') ?>');
        $('#pm-status').val('Berjalan');
        $('#pm-note').val('');
    }
    bootstrap.Modal.getOrCreateInstance(document.getElementById('pv2ProjectModal')).show();
}

function pv2EditActiveProject() {
    if (pv2CurrentProjectId > 0) {
        if (pv2ActiveProject) {
            pv2ProjectCache[pv2ActiveProject.ProjectId] = pv2ActiveProject;
        }
        pv2OpenProjectModal(pv2CurrentProjectId);
    }
}

function pv2ExportPdf() {
    if (!pv2CurrentProjectId) return;
    window.open('<?= base_url('project-v2/export-pdf/') ?>' + pv2CurrentProjectId, '_blank');
}

function pv2SaveProject() {
    let name = $('#pm-name').val().trim();
    if (!name) {
        Swal.fire({ icon: 'error', text: 'Nama project wajib diisi!' });
        return;
    }
    $.post('<?= base_url('project-v2/project/save') ?>', {
        ProjectId: $('#pm-id').val(),
        ProjectCode: $('#pm-code').val().trim(),
        ProjectName: name,
        CustomerName: $('#pm-customer').val().trim(),
        ProjectLocation: $('#pm-location').val().trim(),
        ProjectDate: $('#pm-date').val(),
        ProjectStatus: $('#pm-status').val(),
        ProjectNote: $('#pm-note').val().trim()
    }, function(res) {
        if (!res.status) {
            Swal.fire({ icon: 'error', text: res.message || 'Gagal menyimpan project' });
            return;
        }
        bootstrap.Modal.getOrCreateInstance(document.getElementById('pv2ProjectModal')).hide();
        pv2CurrentProjectId = parseInt(res.ProjectId || pv2CurrentProjectId);
        pv2LoadList(1);
        pv2LoadDetail(pv2CurrentProjectId);
    }, 'json');
}

function pv2DeleteProject(projectId) {
    Swal.fire({
        title: 'Hapus Project?',
        text: 'Semua data rekening, modal, material, operasional, gaji tukang, dan progress di project ini akan ikut terhapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then(function(r) {
        if (r.isConfirmed) {
            $.post('<?= base_url('project-v2/project/delete/') ?>' + projectId, {}, function() {
                if (parseInt(pv2CurrentProjectId) === parseInt(projectId)) {
                    pv2CurrentProjectId = 0;
                    $('#pv2-workspace').hide();
                    $('#pv2-empty-state').show();
                }
                pv2LoadList(pv2CurrentPage);
            }, 'json');
        }
    });
}

function pv2LoadDetail(projectId) {
    if (!projectId) return;
    $.post('<?= base_url('project-v2/detail/') ?>' + projectId, {}, function(res) {
        if (res.status === false || !res.project) {
            $('#pv2-workspace').hide();
            $('#pv2-empty-state').show();
            return;
        }

        $('#pv2-empty-state').hide();
        $('#pv2-workspace').show();

        let p = res.project;
        pv2ActiveProject = p;
        $('#pv2-active-code').text(p.ProjectCode || '-');
        $('#pv2-active-title').text(p.ProjectName || '-');
        $('#pv2-active-status')
            .text(p.ProjectStatus || 'Berjalan')
            .attr('class', 'badge rounded-pill ' + pv2StatusBadge(p.ProjectStatus));
        $('#pv2-active-customer').text(p.CustomerName || '-');
        $('#pv2-active-location').text(p.ProjectLocation || '-');
        $('#pv2-active-date').text(pv2FmtDate((p.ProjectDate || '').substring(0, 10)));

        // Rekening Dropdowns & List
        let rekOpts = '';
        let rekListHtml = '';
        (res.rekenings || []).forEach(function(rk, idx) {
            rekOpts += `<option value="${rk.RekId}">${pv2Esc(rk.RekName)}</option>`;
            rekListHtml += `
            <tr>
                <td class="bg-light text-muted" style="width:92px;">Rekening ${idx + 1}</td>
                <td class="fw-semibold text-primary" style="background:#fef9c3;">${pv2Esc(rk.RekName)}</td>
                <td class="text-center text-nowrap" style="width:72px;">
                    <button class="btn btn-sm btn-link p-0 me-2 text-primary" type="button" title="Edit" onclick="pv2EditRekening(${rk.RekId}, '${pv2Esc(rk.RekName).replace(/'/g, "\\'")}')">
                        <iconify-icon icon="solar:pen-outline"></iconify-icon>
                    </button>
                    <button class="btn btn-sm btn-link p-0 text-danger" type="button" title="Hapus" onclick="pv2DeleteRekening(${rk.RekId})">
                        <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                    </button>
                </td>
            </tr>`;
        });
        $('#pv2-rekening-list').html(rekListHtml);
        $('.pv2-rek-select').html(rekOpts);

        // Total Proyek & KPI
        let tp = res.total_proyek || {};
        let totalKeluar = (parseFloat(tp.material) || 0) + (parseFloat(tp.operasional) || 0) + (parseFloat(tp.pekerja) || 0);
        $('#pv2-kpi-modal').text(pv2Fmt(tp.modal));
        $('#pv2-kpi-keluar').text(pv2Fmt(totalKeluar));
        $('#pv2-kpi-sisa').text(pv2Fmt(tp.sisa))
            .toggleClass('text-danger', (tp.sisa || 0) < 0)
            .toggleClass('text-success', (tp.sisa || 0) >= 0);
        $('#pv2-kpi-progress').text((res.avg_progress || 0) + '%');

        $('#pv2-tot-modal').text(pv2Fmt(tp.modal));
        $('#pv2-tot-material').text(pv2Fmt(tp.material));
        $('#pv2-tot-operasional').text(pv2Fmt(tp.operasional));
        $('#pv2-tot-pekerja').text(pv2Fmt(tp.pekerja));
        $('#pv2-tot-sisa').text(pv2Fmt(tp.sisa))
            .toggleClass('text-danger', (tp.sisa || 0) < 0)
            .toggleClass('text-success', (tp.sisa || 0) >= 0);

        // Posisi Saldo Per Rekening
        let saldoBody = '';
        (res.posisi_rekening || []).forEach(function(rk) {
            let saldoCls = rk.saldo < 0 ? 'text-danger fw-bold' : 'fw-bold text-dark';
            saldoBody += `
            <tr>
                <td class="fw-semibold">${pv2Esc(rk.RekName)}</td>
                <td class="text-end">${pv2Fmt(rk.modal_masuk)}</td>
                <td class="text-end">${pv2Fmt(rk.transfer_masuk)}</td>
                <td class="text-end">${pv2Fmt(rk.transfer_keluar)}</td>
                <td class="text-end">${pv2Fmt(rk.material)}</td>
                <td class="text-end">${pv2Fmt(rk.operasional)}</td>
                <td class="text-end">${pv2Fmt(rk.pekerja)}</td>
                <td class="text-end ${saldoCls}">${pv2Fmt(rk.saldo)}</td>
            </tr>`;
        });
        $('#pv2-saldo-rekening-body').html(saldoBody);

        let totalSaldoCls = (tp.total_saldo_rekening || 0) < 0 ? 'text-danger' : 'text-success';
        $('#pv2-saldo-rekening-foot').html(`
            <tr class="table-primary fw-bold">
                <td>TOTAL</td>
                <td class="text-end">${pv2Fmt(tp.modal)}</td>
                <td class="text-end">${pv2Fmt(tp.transfer_masuk)}</td>
                <td class="text-end">${pv2Fmt(tp.transfer_keluar)}</td>
                <td class="text-end">${pv2Fmt(tp.material)}</td>
                <td class="text-end">${pv2Fmt(tp.operasional)}</td>
                <td class="text-end">${pv2Fmt(tp.pekerja)}</td>
                <td class="text-end ${totalSaldoCls}">${pv2Fmt(tp.total_saldo_rekening)}</td>
            </tr>
        `);

        $('#pv2-sync-status')
            .text(tp.is_synced ? 'OK - sinkron' : 'PERLU CEK - tidak sinkron')
            .attr('class', 'badge rounded-pill ' + (tp.is_synced ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'));

        // Tab Totals
        $('#pv2-tab-total-modal').text(pv2Fmt(tp.modal));
        $('#pv2-tab-total-material').text(pv2Fmt(tp.material));
        $('#pv2-tab-total-operasional').text(pv2Fmt(tp.operasional));
        $('#pv2-tab-total-pekerja').text(pv2Fmt(tp.pekerja));

        // Tab 2: Mutasi
        pv2MutasiCache = {};
        let mutHtml = '';
        (res.mutasis || []).forEach(function(m) {
            pv2MutasiCache[m.MutasiId] = m;
            let attBtn = m.AttachmentPath
                ? `<button class="btn btn-sm btn-outline-info py-0 px-1" type="button" onclick="pv2ViewAttachment('${pv2Esc(m.AttachmentPath)}', '${pv2Esc(m.MutasiDesc).replace(/'/g, "\\'")}')"><iconify-icon icon="solar:paperclip-outline"></iconify-icon> Lihat</button>`
                : '<span class="text-muted">-</span>';
            mutHtml += `
            <tr>
                <td>${pv2FmtDate(m.MutasiDate)}</td>
                <td>${pv2Esc(m.MutasiDesc)}</td>
                <td><span class="badge ${m.MutasiType === 'Modal' ? 'bg-success-subtle text-success' : 'bg-info-subtle text-info'}">${pv2Esc(m.MutasiType)}</span></td>
                <td>${m.MutasiType === 'Transfer' ? pv2Esc(m.FromRekName || '-') : '-'}</td>
                <td>${pv2Esc(m.ToRekName || '-')}</td>
                <td class="text-center">${attBtn}</td>
                <td class="text-end fw-semibold text-primary">${pv2Fmt(m.MutasiAmount)}</td>
                <td class="text-center text-nowrap">
                    <button class="btn btn-sm btn-outline-primary py-0 px-1 me-1" type="button" title="Edit" onclick="pv2OpenMutasiModal(${m.MutasiId})">
                        <iconify-icon icon="solar:pen-outline"></iconify-icon>
                    </button>
                    <button class="btn btn-sm btn-outline-danger py-0 px-1" type="button" title="Hapus" onclick="pv2DeleteMutasi(${m.MutasiId})">
                        <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                    </button>
                </td>
            </tr>`;
        });
        $('#pv2-mutasi-body').html(mutHtml || '<tr><td colspan="8" class="text-center text-muted py-3">Belum ada data modal / transfer.</td></tr>');

        // Tab 3, 4, 5: Expenses
        pv2ExpenseCache = {};
        pv2RenderExpenseTable('#pv2-material-body', res.material || []);
        pv2RenderExpenseTable('#pv2-operasional-body', res.operasional || []);
        pv2RenderExpenseTable('#pv2-pekerja-body', res.pekerja || []);

        // Progress Lapangan
        pv2ProgressCache = {};
        $('#pv2-avg-progress').text((res.avg_progress || 0) + '%');
        let progHtml = '';
        (res.progress || []).forEach(function(pr) {
            pv2ProgressCache[pr.ProgressId] = pr;
            progHtml += `
            <tr>
                <td>${pv2FmtDate(pr.ProgressDate)}</td>
                <td class="fw-semibold">${pv2Esc(pr.ProgressItem)}</td>
                <td class="text-center">
                    <div class="progress" style="height: 16px;">
                        <div class="progress-bar bg-success" style="width:${pr.ProgressPct}%">${pr.ProgressPct}%</div>
                    </div>
                </td>
                <td>${pv2Esc(pr.ProgressPic || '-')}</td>
                <td>${pv2Esc(pr.ProgressNote || '-')}</td>
                <td class="text-center text-nowrap">
                    <button class="btn btn-sm btn-outline-primary py-0 px-1 me-1" type="button" title="Edit" onclick="pv2EditProgress(${pr.ProgressId})">
                        <iconify-icon icon="solar:pen-outline"></iconify-icon>
                    </button>
                    <button class="btn btn-sm btn-outline-danger py-0 px-1" type="button" title="Hapus" onclick="pv2DeleteProgress(${pr.ProgressId})">
                        <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                    </button>
                </td>
            </tr>`;
        });
        $('#pv2-progress-body').html(progHtml || '<tr><td colspan="6" class="text-center text-muted py-3">Belum ada catatan progress lapangan.</td></tr>');
    }, 'json');
}

function pv2RenderExpenseTable(selector, rows) {
    let html = '';
    rows.forEach(function(r) {
        pv2ExpenseCache[r.ExpenseId] = r;
        let detCount = (r.details || []).length;
        let detBadge = detCount > 0
            ? `<button type="button" class="btn btn-sm badge bg-primary-subtle text-primary border-0 ms-1" onclick="pv2ViewExpenseDetail(${r.ExpenseId})">${detCount} item</button>`
            : '';
        let attBtn = r.AttachmentPath
            ? `<button class="btn btn-sm btn-outline-info py-0 px-1" type="button" onclick="pv2ViewExpenseDetail(${r.ExpenseId})"><iconify-icon icon="solar:paperclip-outline"></iconify-icon> Lihat</button>`
            : '<span class="text-muted">-</span>';
        html += `
        <tr>
            <td>${pv2FmtDate(r.ExpenseDate)}</td>
            <td>
                <span class="fw-medium">${pv2Esc(r.ExpenseDesc)}</span>
                ${detBadge}
            </td>
            <td>${pv2Esc(r.RekName || '-')}</td>
            <td class="text-center">${attBtn}</td>
            <td class="text-end fw-semibold text-primary">${pv2Fmt(r.ExpenseAmount)}</td>
            <td class="text-center text-nowrap">
                <button class="btn btn-sm btn-outline-primary py-0 px-1 me-1" type="button" title="Edit" onclick="pv2OpenExpenseModal('${pv2Esc(r.ExpenseCategory)}', ${r.ExpenseId})">
                    <iconify-icon icon="solar:pen-outline"></iconify-icon>
                </button>
                <button class="btn btn-sm btn-outline-danger py-0 px-1" type="button" title="Hapus" onclick="pv2DeleteExpense(${r.ExpenseId})">
                    <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                </button>
            </td>
        </tr>`;
    });
    $(selector).html(html || '<tr><td colspan="6" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>');
}

function pv2ToggleFromRek() {
    if ($('#mut-type').val() === 'Transfer') {
        $('#mut-from-wrap').show();
    } else {
        $('#mut-from-wrap').hide();
    }
}

function pv2AddRekeningPrompt() {
    Swal.fire({
        title: 'Tambah Rekening',
        input: 'text',
        inputPlaceholder: 'Nama rekening / pemegang dana',
        showCancelButton: true,
        confirmButtonText: 'Simpan'
    }).then(function(res) {
        if (res.isConfirmed && res.value.trim() !== '') {
            $.post('<?= base_url('project-v2/rekening/save/') ?>' + pv2CurrentProjectId, { RekName: res.value.trim() }, function() {
                pv2LoadDetail(pv2CurrentProjectId);
            }, 'json');
        }
    });
}

function pv2EditRekening(rekId, currentName) {
    Swal.fire({
        title: 'Ubah Nama Rekening',
        input: 'text',
        inputValue: currentName,
        showCancelButton: true,
        confirmButtonText: 'Simpan'
    }).then(function(res) {
        if (res.isConfirmed && res.value.trim() !== '') {
            $.post('<?= base_url('project-v2/rekening/save/') ?>' + pv2CurrentProjectId, { RekId: rekId, RekName: res.value.trim() }, function() {
                pv2LoadDetail(pv2CurrentProjectId);
            }, 'json');
        }
    });
}

function pv2DeleteRekening(rekId) {
    $.post('<?= base_url('project-v2/rekening/delete/') ?>' + pv2CurrentProjectId + '/' + rekId, {}, function(res) {
        if (!res.status) {
            Swal.fire({ icon: 'warning', text: res.message });
        } else {
            pv2LoadDetail(pv2CurrentProjectId);
        }
    }, 'json');
}

function pv2OpenMutasiModal(mutId) {
    let m = mutId ? pv2MutasiCache[mutId] : null;
    $('#mut-file').val('');
    $('#mut-remove-file').prop('checked', false);
    if (m) {
        $('#pv2MutasiModalTitle').text('Edit Modal / Transfer');
        $('#mut-id').val(m.MutasiId);
        $('#mut-date').val((m.MutasiDate || '').substring(0, 10) || '<?= date('Y-m-d') ?>');
        $('#mut-type').val(m.MutasiType || 'Modal');
        $('#mut-from').val(m.FromRekId || '');
        $('#mut-to').val(m.ToRekId || '');
        $('#mut-desc').val(m.MutasiDesc || '');
        $('#mut-amount').val(parseFloat(m.MutasiAmount) || 0);
        if (m.AttachmentPath) {
            $('#mut-existing-file-link').attr('href', pv2BaseUrl + m.AttachmentPath);
            $('#mut-existing-file-wrap').show();
        } else {
            $('#mut-existing-file-wrap').hide();
        }
    } else {
        $('#pv2MutasiModalTitle').text('Tambah Modal / Transfer');
        $('#mut-id').val(0);
        $('#mut-date').val('<?= date('Y-m-d') ?>');
        $('#mut-type').val('Modal');
        $('#mut-desc').val('');
        $('#mut-amount').val('');
        $('#mut-existing-file-wrap').hide();
    }
    pv2ToggleFromRek();
    bootstrap.Modal.getOrCreateInstance(document.getElementById('pv2MutasiModal')).show();
}

function pv2SaveMutasi() {
    let desc = $('#mut-desc').val().trim();
    let amt = parseFloat($('#mut-amount').val()) || 0;
    if (!desc || amt <= 0) {
        Swal.fire({ icon: 'error', text: 'Keterangan dan jumlah wajib diisi!' });
        return;
    }
    let fd = new FormData();
    fd.append('MutasiId', $('#mut-id').val());
    fd.append('MutasiDate', $('#mut-date').val());
    fd.append('MutasiDesc', desc);
    fd.append('MutasiType', $('#mut-type').val());
    fd.append('FromRekId', $('#mut-from').val() || '');
    fd.append('ToRekId', $('#mut-to').val() || '');
    fd.append('MutasiAmount', amt);
    fd.append('RemoveAttachment', $('#mut-remove-file').is(':checked') ? '1' : '0');
    let fileInput = $('#mut-file')[0];
    if (fileInput && fileInput.files && fileInput.files[0]) {
        fd.append('attachment', fileInput.files[0]);
    }
    $.ajax({
        url: '<?= base_url('project-v2/mutasi/save/') ?>' + pv2CurrentProjectId,
        type: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(res) {
            if (!res.status) {
                Swal.fire({ icon: 'error', text: res.message || 'Gagal menyimpan data' });
                return;
            }
            bootstrap.Modal.getOrCreateInstance(document.getElementById('pv2MutasiModal')).hide();
            pv2LoadDetail(pv2CurrentProjectId);
        }
    });
}

function pv2DeleteMutasi(id) {
    Swal.fire({
        title: 'Hapus Data?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then(function(r) {
        if (r.isConfirmed) {
            $.post('<?= base_url('project-v2/mutasi/delete/') ?>' + id, {}, function() {
                pv2LoadDetail(pv2CurrentProjectId);
            }, 'json');
        }
    });
}

function pv2OpenExpenseModal(cat, expId) {
    let labelMap = {
        material: 'Pembelian Material',
        operasional: 'Biaya Operasional Harian',
        pekerja: 'Pembayaran Tukang'
    };
    let e = expId ? pv2ExpenseCache[expId] : null;
    $('#exp-cat').val(cat);
    $('#exp-file').val('');
    $('#exp-remove-file').prop('checked', false);
    $('#exp-detail-body').empty();

    if (e) {
        $('#pv2ExpenseModalTitle').text('Edit ' + (labelMap[cat] || 'Pengeluaran'));
        $('#exp-id').val(e.ExpenseId);
        $('#exp-date').val((e.ExpenseDate || '').substring(0, 10) || '<?= date('Y-m-d') ?>');
        $('#exp-desc').val(e.ExpenseDesc || '');
        $('#exp-rek').val(e.RekId || '');
        $('#exp-amount').val(parseFloat(e.ExpenseAmount) || 0);
        if (e.AttachmentPath) {
            $('#exp-existing-file-link').attr('href', pv2BaseUrl + e.AttachmentPath);
            $('#exp-existing-file-wrap').show();
        } else {
            $('#exp-existing-file-wrap').hide();
        }
        (e.details || []).forEach(function(d) {
            pv2AddExpenseDetailRow(d);
        });
    } else {
        $('#pv2ExpenseModalTitle').text('Tambah ' + (labelMap[cat] || 'Pengeluaran'));
        $('#exp-id').val(0);
        $('#exp-date').val('<?= date('Y-m-d') ?>');
        $('#exp-desc').val('');
        $('#exp-amount').val('');
        $('#exp-existing-file-wrap').hide();
    }
    pv2RecalcExpenseDetails();
    bootstrap.Modal.getOrCreateInstance(document.getElementById('pv2ExpenseModal')).show();
}

function pv2AddExpenseDetailRow(item) {
    let d = item || {};
    let rowHtml = `
    <tr class="exp-det-row">
        <td><input type="text" class="form-control form-control-sm det-name" value="${pv2Esc(d.ItemName || '')}" placeholder="Contoh: Pasir / Semen / Besi" oninput="pv2RecalcExpenseDetails()"></td>
        <td><input type="number" min="0" step="0.01" class="form-control form-control-sm text-end det-qty" value="${d.ItemQty !== undefined ? d.ItemQty : 1}" oninput="pv2RecalcExpenseDetails()"></td>
        <td><input type="text" class="form-control form-control-sm det-unit" value="${pv2Esc(d.ItemUnit || '')}" placeholder="sak/m3"></td>
        <td><input type="number" min="0" step="1" class="form-control form-control-sm text-end det-price" value="${d.ItemPrice !== undefined ? parseFloat(d.ItemPrice) : ''}" placeholder="0" oninput="pv2RecalcExpenseDetails()"></td>
        <td class="text-end fw-semibold det-sub">0</td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="$(this).closest('tr').remove(); pv2RecalcExpenseDetails();">&times;</button>
        </td>
    </tr>`;
    $('#exp-detail-body').append(rowHtml);
    pv2RecalcExpenseDetails();
}

function pv2RecalcExpenseDetails() {
    let total = 0;
    let hasNamedItem = false;
    $('#exp-detail-body tr.exp-det-row').each(function() {
        let name = $(this).find('.det-name').val().trim();
        let qty = parseFloat($(this).find('.det-qty').val()) || 0;
        let price = parseFloat($(this).find('.det-price').val()) || 0;
        let sub = qty * price;
        $(this).find('.det-sub').text(pv2Fmt(sub));
        if (name !== '') {
            hasNamedItem = true;
            total += sub;
        }
    });
    if (hasNamedItem) {
        $('#exp-amount').val(Math.round(total)).prop('readonly', true).addClass('bg-light');
        $('#exp-auto-badge').show();
    } else {
        $('#exp-amount').prop('readonly', false).removeClass('bg-light');
        $('#exp-auto-badge').hide();
    }
}

function pv2SaveExpense() {
    let desc = $('#exp-desc').val().trim();
    let amt = parseFloat($('#exp-amount').val()) || 0;
    let details = [];
    $('#exp-detail-body tr.exp-det-row').each(function() {
        let name = $(this).find('.det-name').val().trim();
        if (name !== '') {
            details.push({
                ItemName: name,
                ItemQty: parseFloat($(this).find('.det-qty').val()) || 0,
                ItemUnit: $(this).find('.det-unit').val().trim(),
                ItemPrice: parseFloat($(this).find('.det-price').val()) || 0
            });
        }
    });

    if (!desc || (details.length === 0 && amt <= 0)) {
        Swal.fire({ icon: 'error', text: 'Keterangan dan jumlah wajib diisi!' });
        return;
    }

    let fd = new FormData();
    fd.append('ExpenseId', $('#exp-id').val());
    fd.append('ExpenseCategory', $('#exp-cat').val());
    fd.append('ExpenseDate', $('#exp-date').val());
    fd.append('ExpenseDesc', desc);
    fd.append('RekId', $('#exp-rek').val() || '');
    fd.append('ExpenseAmount', amt);
    fd.append('details', JSON.stringify(details));
    fd.append('RemoveAttachment', $('#exp-remove-file').is(':checked') ? '1' : '0');
    let fileInput = $('#exp-file')[0];
    if (fileInput && fileInput.files && fileInput.files[0]) {
        fd.append('attachment', fileInput.files[0]);
    }

    $.ajax({
        url: '<?= base_url('project-v2/expense/save/') ?>' + pv2CurrentProjectId,
        type: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(res) {
            if (!res.status) {
                Swal.fire({ icon: 'error', text: res.message || 'Gagal menyimpan pengeluaran' });
                return;
            }
            bootstrap.Modal.getOrCreateInstance(document.getElementById('pv2ExpenseModal')).hide();
            pv2LoadDetail(pv2CurrentProjectId);
        }
    });
}

function pv2DeleteExpense(id) {
    Swal.fire({
        title: 'Hapus Transaksi?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then(function(r) {
        if (r.isConfirmed) {
            $.post('<?= base_url('project-v2/expense/delete/') ?>' + id, {}, function() {
                pv2LoadDetail(pv2CurrentProjectId);
            }, 'json');
        }
    });
}

function pv2RenderAttachmentHtml(path) {
    if (!path) return '';
    let url = pv2BaseUrl + path;
    let isPdf = path.toLowerCase().endsWith('.pdf');
    if (isPdf) {
        return `
        <div class="mt-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-bold small">Lampiran PDF</span>
                <a href="${url}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2">Buka di Tab Baru</a>
            </div>
            <iframe src="${url}" style="width:100%; height:420px; border:1px solid #e2e8f0; border-radius:8px;"></iframe>
        </div>`;
    }
    return `
    <div class="mt-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="fw-bold small">Lampiran Foto</span>
            <a href="${url}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2">Buka Ukuran Penuh</a>
        </div>
        <div class="text-center border rounded p-2 bg-light">
            <img src="${url}" class="img-fluid rounded" style="max-height:420px;" alt="Lampiran">
        </div>
    </div>`;
}

function pv2ViewAttachment(path, title) {
    $('#pv2DetailViewTitle').text('Lampiran: ' + (title || '-'));
    $('#pv2DetailViewBody').html(pv2RenderAttachmentHtml(path));
    bootstrap.Modal.getOrCreateInstance(document.getElementById('pv2DetailViewModal')).show();
}

function pv2ViewExpenseDetail(expId) {
    let r = pv2ExpenseCache[expId];
    if (!r) return;
    $('#pv2DetailViewTitle').text('Detail Nota: ' + (r.ExpenseDesc || '-'));

    let html = `
    <div class="row g-2 small mb-3 bg-light p-2 rounded border">
        <div class="col-md-4"><span class="text-muted">Tanggal:</span> <strong>${pv2FmtDate(r.ExpenseDate)}</strong></div>
        <div class="col-md-4"><span class="text-muted">Rekening:</span> <strong>${pv2Esc(r.RekName || '-')}</strong></div>
        <div class="col-md-4 text-md-end"><span class="text-muted">Total:</span> <strong class="text-primary">${pv2Fmt(r.ExpenseAmount)}</strong></div>
    </div>`;

    if (r.details && r.details.length > 0) {
        let rows = '';
        r.details.forEach(function(d, i) {
            rows += `
            <tr>
                <td class="text-center">${i + 1}</td>
                <td>${pv2Esc(d.ItemName)}</td>
                <td class="text-end">${parseFloat(d.ItemQty) || 0}</td>
                <td>${pv2Esc(d.ItemUnit || '-')}</td>
                <td class="text-end">${pv2Fmt(d.ItemPrice)}</td>
                <td class="text-end fw-semibold">${pv2Fmt(d.ItemSubtotal)}</td>
            </tr>`;
        });
        html += `
        <div class="table-responsive border rounded-2">
            <table class="table table-sm table-bordered pv2-table mb-0">
                <thead class="pv2-thead-navy">
                    <tr>
                        <th class="text-center" style="width:45px;">No</th>
                        <th>Nama Item</th>
                        <th class="text-end" style="width:80px;">Qty</th>
                        <th style="width:85px;">Satuan</th>
                        <th class="text-end" style="width:120px;">Harga</th>
                        <th class="text-end" style="width:130px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
                <tfoot>
                    <tr class="table-primary fw-bold">
                        <td colspan="5" class="text-end">TOTAL NOTA</td>
                        <td class="text-end">${pv2Fmt(r.ExpenseAmount)}</td>
                    </tr>
                </tfoot>
            </table>
        </div>`;
    }

    if (r.AttachmentPath) {
        html += pv2RenderAttachmentHtml(r.AttachmentPath);
    }

    $('#pv2DetailViewBody').html(html);
    bootstrap.Modal.getOrCreateInstance(document.getElementById('pv2DetailViewModal')).show();
}

function pv2EditProgress(progId) {
    let pr = pv2ProgressCache[progId];
    if (!pr) return;
    $('#prog-id').val(pr.ProgressId);
    $('#prog-date').val((pr.ProgressDate || '').substring(0, 10));
    $('#prog-item').val(pr.ProgressItem || '');
    $('#prog-pct').val(parseFloat(pr.ProgressPct) || 0);
    $('#prog-pic').val(pr.ProgressPic || '');
    $('#prog-note').val(pr.ProgressNote || '');
    $('#prog-save-btn').text('Update');
    $('#prog-cancel-btn').show();
    $('#prog-item').focus();
}

function pv2ResetProgressForm() {
    $('#prog-id').val(0);
    $('#prog-date').val('<?= date('Y-m-d') ?>');
    $('#prog-item').val('');
    $('#prog-pct').val('0');
    $('#prog-pic').val('');
    $('#prog-note').val('');
    $('#prog-save-btn').text('+ Simpan');
    $('#prog-cancel-btn').hide();
}

function pv2SaveProgress() {
    let item = $('#prog-item').val().trim();
    if (!item) {
        Swal.fire({ icon: 'error', text: 'Nama item pekerjaan wajib diisi!' });
        return;
    }
    $.post('<?= base_url('project-v2/progress/save/') ?>' + pv2CurrentProjectId, {
        ProgressId: $('#prog-id').val(),
        ProgressDate: $('#prog-date').val(),
        ProgressItem: item,
        ProgressPct: $('#prog-pct').val() || 0,
        ProgressPic: $('#prog-pic').val().trim(),
        ProgressNote: $('#prog-note').val().trim()
    }, function() {
        pv2ResetProgressForm();
        pv2LoadDetail(pv2CurrentProjectId);
    }, 'json');
}

function pv2DeleteProgress(id) {
    $.post('<?= base_url('project-v2/progress/delete/') ?>' + id, {}, function() {
        pv2LoadDetail(pv2CurrentProjectId);
    }, 'json');
}

$(document).ready(function() {
    pv2LoadList(1);
    $('#pv2-btn-search').on('click', function() { pv2LoadList(1); });
    $('#pv2-search').on('keyup', function(e) { if (e.key === 'Enter') pv2LoadList(1); });
    $('#pv2-prev-page').on('click', function() { if (pv2CurrentPage > 1) pv2LoadList(pv2CurrentPage - 1); });
    $('#pv2-next-page').on('click', function() { if (pv2CurrentPage < pv2TotalPages) pv2LoadList(pv2CurrentPage + 1); });
});
</script>

<?php $this->endSection(); ?>
