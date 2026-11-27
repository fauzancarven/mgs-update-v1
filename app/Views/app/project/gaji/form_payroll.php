<?php
$isEdit = isset($payroll) && $payroll && $payroll->header;
$h = $isEdit ? $payroll->header : null;
$details = $isEdit ? $payroll->details : [];
$payrollId = $isEdit ? (int)$h->PayrollId : 0;
?>
<div class="modal fade" id="modal-project-payroll" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5 fw-bold"><?= $isEdit ? 'Edit Gaji Tukang' : 'Tambah Gaji Tukang' ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="row g-2 mb-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Periode Mulai</label>
                        <input type="date" class="form-control form-control-sm" id="payroll-start" value="<?= $isEdit ? esc($h->PayrollStartDate) : date('Y-m-d', strtotime('-6 days')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Periode Selesai</label>
                        <input type="date" class="form-control form-control-sm" id="payroll-end" value="<?= $isEdit ? esc($h->PayrollEndDate) : date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Status Bayar</label>
                        <select class="form-select form-select-sm" id="payroll-status">
                            <option value="0" <?= $isEdit && (int)$h->PayrollStatus === 0 ? 'selected' : '' ?>>Belum Dibayar</option>
                            <option value="1" <?= $isEdit && (int)$h->PayrollStatus === 1 ? 'selected' : '' ?>>Sudah Dibayar</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Tanggal Bayar</label>
                        <input type="date" class="form-control form-control-sm" id="payroll-pay-date" value="<?= $isEdit && $h->PayrollPayDate ? esc($h->PayrollPayDate) : date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Catatan</label>
                        <input type="text" class="form-control form-control-sm" id="payroll-note" placeholder="Catatan" value="<?= $isEdit ? esc($h->PayrollNote) : '' ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold small">Rincian Gaji Tukang (Input Langsung)</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-payroll-row">
                        <i class="fa-solid fa-user-plus me-1"></i>Tambah Tukang
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle" id="table-payroll-items" style="font-size:0.78rem;">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Tukang</th>
                                <th style="width:110px;">Posisi</th>
                                <th style="width:95px;">Skema</th>
                                <th style="width:70px;">Hari/Vol</th>
                                <th style="width:115px;">Upah / Rate</th>
                                <th style="width:95px;">Lembur</th>
                                <th style="width:95px;">Tunjangan</th>
                                <th style="width:95px;">Kasbon/Pot.</th>
                                <th style="width:120px;">Diterima</th>
                                <th style="width:35px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($details)): ?>
                                <?php foreach ($details as $d): ?>
                                    <tr class="payroll-row">
                                        <td><input type="text" class="form-control form-control-sm w-name" value="<?= esc($d->WorkerName) ?>" placeholder="Nama tukang"></td>
                                        <td><input type="text" class="form-control form-control-sm w-role" value="<?= esc($d->WorkerRole) ?>" placeholder="Tukang/Kenek"></td>
                                        <td>
                                            <select class="form-select form-select-sm w-type">
                                                <option value="harian" <?= $d->WageType === 'harian' ? 'selected' : '' ?>>Harian</option>
                                                <option value="borongan" <?= $d->WageType === 'borongan' ? 'selected' : '' ?>>Borongan</option>
                                            </select>
                                        </td>
                                        <td><input type="number" step="0.5" class="form-control form-control-sm text-end w-days" value="<?= (float)$d->WorkDays ?>"></td>
                                        <td><input type="number" step="1" class="form-control form-control-sm text-end w-rate" value="<?= (float)$d->DailyRate ?>"></td>
                                        <td><input type="number" step="1" class="form-control form-control-sm text-end w-overtime" value="<?= (float)$d->OvertimePay ?>"></td>
                                        <td><input type="number" step="1" class="form-control form-control-sm text-end w-allowance" value="<?= (float)$d->AllowancePay ?>"></td>
                                        <td><input type="number" step="1" class="form-control form-control-sm text-end w-deduction" value="<?= (float)$d->DeductionPay ?>"></td>
                                        <td class="text-end fw-bold w-net-text">Rp. <?= number_format((float)$d->NetPay, 0) ?></td>
                                        <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 btn-del-row"><i class="fa-solid fa-xmark"></i></button></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr class="payroll-row">
                                    <td><input type="text" class="form-control form-control-sm w-name" placeholder="Nama tukang"></td>
                                    <td><input type="text" class="form-control form-control-sm w-role" placeholder="Tukang/Kenek"></td>
                                    <td>
                                        <select class="form-select form-select-sm w-type">
                                            <option value="harian" selected>Harian</option>
                                            <option value="borongan">Borongan</option>
                                        </select>
                                    </td>
                                    <td><input type="number" step="0.5" class="form-control form-control-sm text-end w-days" value="6"></td>
                                    <td><input type="number" step="1" class="form-control form-control-sm text-end w-rate" value="0"></td>
                                    <td><input type="number" step="1" class="form-control form-control-sm text-end w-overtime" value="0"></td>
                                    <td><input type="number" step="1" class="form-control form-control-sm text-end w-allowance" value="0"></td>
                                    <td><input type="number" step="1" class="form-control form-control-sm text-end w-deduction" value="0"></td>
                                    <td class="text-end fw-bold w-net-text">Rp. 0</td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 btn-del-row"><i class="fa-solid fa-xmark"></i></button></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-end fw-bold fs-6 mt-2">
                    Total Gaji Tukang: <span id="payroll-grand-total" class="text-danger">Rp. 0</span>
                </div>
            </div>
            <div class="modal-footer p-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn-save-payroll">Simpan Gaji Tukang</button>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    function recalcPayroll() {
        let total = 0;
        $('#table-payroll-items tbody tr.payroll-row').each(function(){
            let type = $(this).find('.w-type').val();
            let days = parseFloat($(this).find('.w-days').val()) || 0;
            let rate = parseFloat($(this).find('.w-rate').val()) || 0;
            let ot   = parseFloat($(this).find('.w-overtime').val()) || 0;
            let alw  = parseFloat($(this).find('.w-allowance').val()) || 0;
            let ded  = parseFloat($(this).find('.w-deduction').val()) || 0;
            let base = (type === 'borongan') ? rate : (days * rate);
            let net  = base + ot + alw - ded;
            total += net;
            $(this).find('.w-net-text').text('Rp. ' + net.toLocaleString('en-US'));
        });
        $('#payroll-grand-total').text('Rp. ' + total.toLocaleString('en-US'));
    }
    recalcPayroll();

    $('#btn-add-payroll-row').on('click', function(){
        $('#table-payroll-items tbody').append(`
            <tr class="payroll-row">
                <td><input type="text" class="form-control form-control-sm w-name" placeholder="Nama tukang"></td>
                <td><input type="text" class="form-control form-control-sm w-role" placeholder="Tukang/Kenek"></td>
                <td>
                    <select class="form-select form-select-sm w-type">
                        <option value="harian" selected>Harian</option>
                        <option value="borongan">Borongan</option>
                    </select>
                </td>
                <td><input type="number" step="0.5" class="form-control form-control-sm text-end w-days" value="6"></td>
                <td><input type="number" step="1" class="form-control form-control-sm text-end w-rate" value="0"></td>
                <td><input type="number" step="1" class="form-control form-control-sm text-end w-overtime" value="0"></td>
                <td><input type="number" step="1" class="form-control form-control-sm text-end w-allowance" value="0"></td>
                <td><input type="number" step="1" class="form-control form-control-sm text-end w-deduction" value="0"></td>
                <td class="text-end fw-bold w-net-text">Rp. 0</td>
                <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 btn-del-row"><i class="fa-solid fa-xmark"></i></button></td>
            </tr>
        `);
    });

    $('#table-payroll-items').on('input change', '.w-type, .w-days, .w-rate, .w-overtime, .w-allowance, .w-deduction', recalcPayroll);
    $('#table-payroll-items').on('click', '.btn-del-row', function(){
        if ($('#table-payroll-items tbody tr.payroll-row').length > 1) {
            $(this).closest('tr').remove();
            recalcPayroll();
        }
    });

    $('#btn-save-payroll').on('click', function(){
        let items = [];
        $('#table-payroll-items tbody tr.payroll-row').each(function(){
            let name = $(this).find('.w-name').val().trim();
            if (name !== '') {
                items.push({
                    name: name,
                    role: $(this).find('.w-role').val().trim(),
                    wage_type: $(this).find('.w-type').val(),
                    work_days: $(this).find('.w-days').val() || 0,
                    daily_rate: $(this).find('.w-rate').val() || 0,
                    overtime: $(this).find('.w-overtime').val() || 0,
                    allowance: $(this).find('.w-allowance').val() || 0,
                    deduction: $(this).find('.w-deduction').val() || 0
                });
            }
        });

        if (items.length === 0) {
            Swal.fire({ icon: 'error', text: 'Minimal isi 1 nama tukang!' });
            return;
        }

        let url = <?= $isEdit ? '"' . base_url('action/edit-data-project-payroll/' . $payrollId) . '"' : '"' . base_url('action/add-data-project-payroll/' . $project_id) . '"' ?>;
        $.ajax({
            dataType: 'json',
            method: 'POST',
            url: url,
            data: {
                PayrollStartDate: $('#payroll-start').val(),
                PayrollEndDate: $('#payroll-end').val(),
                PayrollStatus: $('#payroll-status').val(),
                PayrollPayDate: $('#payroll-pay-date').val(),
                PayrollNote: $('#payroll-note').val().trim(),
                items: items
            },
            success: function(res) {
                if (res.status) {
                    $('#modal-project-payroll').modal('hide');
                    Swal.fire({ icon: 'success', text: 'Data gaji tukang berhasil disimpan', timer: 1500, showConfirmButton: false });
                    loader_data_project(<?= (int)$project_id ?>, 'gaji');
                }
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', text: (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan data' });
            }
        });
    });
})();
</script>
