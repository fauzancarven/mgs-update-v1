<?php
$isEdit = isset($opname) && $opname && $opname->header;
$h = $isEdit ? $opname->header : null;
$details = $isEdit ? $opname->details : [];
$opnameId = $isEdit ? (int)$h->OpnameId : 0;
?>
<div class="modal fade" id="modal-project-opname" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5 fw-bold"><?= $isEdit ? 'Edit Opname Pekerjaan' : 'Tambah Opname Pekerjaan' ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="row g-2 mb-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Tanggal Opname</label>
                        <input type="date" class="form-control form-control-sm" id="opname-date" value="<?= $isEdit ? esc($h->OpnameDate) : date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Mandor / Pelaksana</label>
                        <input type="text" class="form-control form-control-sm" id="opname-mandor" placeholder="Nama mandor/pelaksana" value="<?= $isEdit ? esc($h->OpnameMandor) : '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Status Opname</label>
                        <select class="form-select form-select-sm" id="opname-status">
                            <option value="0" <?= $isEdit && (int)$h->OpnameStatus === 0 ? 'selected' : '' ?>>Draft</option>
                            <option value="1" <?= $isEdit && (int)$h->OpnameStatus === 1 ? 'selected' : '' ?>>Disetujui</option>
                            <option value="2" <?= $isEdit && (int)$h->OpnameStatus === 2 ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Catatan</label>
                        <input type="text" class="form-control form-control-sm" id="opname-note" placeholder="Catatan opname" value="<?= $isEdit ? esc($h->OpnameNote) : '' ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold small">Rincian Item Pekerjaan</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-opname-row">
                        <i class="fa-solid fa-plus me-1"></i>Tambah Baris
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle" id="table-opname-items" style="font-size:0.8rem;">
                        <thead class="table-light">
                            <tr>
                                <th>Item Pekerjaan</th>
                                <th style="width:80px;">Satuan</th>
                                <th style="width:95px;">Vol. Kontrak</th>
                                <th style="width:95px;">Vol. Lalu</th>
                                <th style="width:95px;">Vol. Skrg</th>
                                <th style="width:125px;">Harga Satuan</th>
                                <th style="width:130px;">Subtotal</th>
                                <th style="width:130px;">Keterangan</th>
                                <th style="width:40px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($details)): ?>
                                <?php foreach ($details as $d): ?>
                                    <tr class="opname-row">
                                        <td><input type="text" class="form-control form-control-sm item-name" value="<?= esc($d->OpnameItemName) ?>" placeholder="Nama pekerjaan"></td>
                                        <td><input type="text" class="form-control form-control-sm item-unit" value="<?= esc($d->OpnameUnit) ?>" placeholder="m2/ls"></td>
                                        <td><input type="number" step="0.01" class="form-control form-control-sm text-end item-vol-contract" value="<?= (float)$d->OpnameVolContract ?>"></td>
                                        <td><input type="number" step="0.01" class="form-control form-control-sm text-end item-vol-prev" value="<?= (float)$d->OpnameVolPrev ?>"></td>
                                        <td><input type="number" step="0.01" class="form-control form-control-sm text-end item-vol-curr" value="<?= (float)$d->OpnameVolCurr ?>"></td>
                                        <td><input type="number" step="1" class="form-control form-control-sm text-end item-price" value="<?= (float)$d->OpnamePrice ?>"></td>
                                        <td class="text-end fw-bold item-subtotal-text">Rp. <?= number_format((float)$d->OpnameSubtotal, 0) ?></td>
                                        <td><input type="text" class="form-control form-control-sm item-note" value="<?= esc($d->OpnameDetailNote) ?>"></td>
                                        <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 btn-del-row"><i class="fa-solid fa-xmark"></i></button></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr class="opname-row">
                                    <td><input type="text" class="form-control form-control-sm item-name" placeholder="Nama pekerjaan"></td>
                                    <td><input type="text" class="form-control form-control-sm item-unit" placeholder="m2/ls"></td>
                                    <td><input type="number" step="0.01" class="form-control form-control-sm text-end item-vol-contract" value="0"></td>
                                    <td><input type="number" step="0.01" class="form-control form-control-sm text-end item-vol-prev" value="0"></td>
                                    <td><input type="number" step="0.01" class="form-control form-control-sm text-end item-vol-curr" value="0"></td>
                                    <td><input type="number" step="1" class="form-control form-control-sm text-end item-price" value="0"></td>
                                    <td class="text-end fw-bold item-subtotal-text">Rp. 0</td>
                                    <td><input type="text" class="form-control form-control-sm item-note"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 btn-del-row"><i class="fa-solid fa-xmark"></i></button></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-end fw-bold fs-6 mt-2">
                    Total Nilai Opname: <span id="opname-grand-total" class="text-primary">Rp. 0</span>
                </div>
            </div>
            <div class="modal-footer p-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn-save-opname">Simpan Opname</button>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    function recalcOpname() {
        let total = 0;
        $('#table-opname-items tbody tr.opname-row').each(function(){
            let vc = parseFloat($(this).find('.item-vol-curr').val()) || 0;
            let pr = parseFloat($(this).find('.item-price').val()) || 0;
            let sub = vc * pr;
            total += sub;
            $(this).find('.item-subtotal-text').text('Rp. ' + sub.toLocaleString('en-US'));
        });
        $('#opname-grand-total').text('Rp. ' + total.toLocaleString('en-US'));
    }
    recalcOpname();

    $('#btn-add-opname-row').on('click', function(){
        $('#table-opname-items tbody').append(`
            <tr class="opname-row">
                <td><input type="text" class="form-control form-control-sm item-name" placeholder="Nama pekerjaan"></td>
                <td><input type="text" class="form-control form-control-sm item-unit" placeholder="m2/ls"></td>
                <td><input type="number" step="0.01" class="form-control form-control-sm text-end item-vol-contract" value="0"></td>
                <td><input type="number" step="0.01" class="form-control form-control-sm text-end item-vol-prev" value="0"></td>
                <td><input type="number" step="0.01" class="form-control form-control-sm text-end item-vol-curr" value="0"></td>
                <td><input type="number" step="1" class="form-control form-control-sm text-end item-price" value="0"></td>
                <td class="text-end fw-bold item-subtotal-text">Rp. 0</td>
                <td><input type="text" class="form-control form-control-sm item-note"></td>
                <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 btn-del-row"><i class="fa-solid fa-xmark"></i></button></td>
            </tr>
        `);
    });

    $('#table-opname-items').on('input', '.item-vol-curr, .item-price', recalcOpname);
    $('#table-opname-items').on('click', '.btn-del-row', function(){
        if ($('#table-opname-items tbody tr.opname-row').length > 1) {
            $(this).closest('tr').remove();
            recalcOpname();
        }
    });

    $('#btn-save-opname').on('click', function(){
        let items = [];
        $('#table-opname-items tbody tr.opname-row').each(function(){
            let name = $(this).find('.item-name').val().trim();
            if (name !== '') {
                items.push({
                    name: name,
                    unit: $(this).find('.item-unit').val().trim(),
                    vol_contract: $(this).find('.item-vol-contract').val() || 0,
                    vol_prev: $(this).find('.item-vol-prev').val() || 0,
                    vol_curr: $(this).find('.item-vol-curr').val() || 0,
                    price: $(this).find('.item-price').val() || 0,
                    note: $(this).find('.item-note').val().trim()
                });
            }
        });

        if (items.length === 0) {
            Swal.fire({ icon: 'error', text: 'Minimal isi 1 item pekerjaan!' });
            return;
        }

        let url = <?= $isEdit ? '"' . base_url('action/edit-data-project-opname/' . $opnameId) . '"' : '"' . base_url('action/add-data-project-opname/' . $project_id) . '"' ?>;
        $.ajax({
            dataType: 'json',
            method: 'POST',
            url: url,
            data: {
                OpnameDate: $('#opname-date').val(),
                OpnameMandor: $('#opname-mandor').val(),
                OpnameStatus: $('#opname-status').val(),
                OpnameNote: $('#opname-note').val(),
                items: items
            },
            success: function(res) {
                if (res.status) {
                    $('#modal-project-opname').modal('hide');
                    Swal.fire({ icon: 'success', text: 'Data opname berhasil disimpan', timer: 1500, showConfirmButton: false });
                    loader_data_project(<?= (int)$project_id ?>, 'opname');
                }
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', text: (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan data' });
            }
        });
    });
})();
</script>
