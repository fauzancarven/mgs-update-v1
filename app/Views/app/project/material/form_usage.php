<?php
$isEdit = isset($usage) && $usage;
$usageId = $isEdit ? (int)$usage->MatUsageId : 0;
?>
<div class="modal fade" id="modal-project-material-usage" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5 fw-bold"><?= $isEdit ? 'Edit Catatan Material' : 'Catat Bahan Baku / Material' ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="row g-2">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Tanggal</label>
                        <input type="date" class="form-control form-control-sm" id="mat-use-date" value="<?= $isEdit ? esc($usage->MatUsageDate) : date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-bold">Nama Bahan Baku / Material</label>
                        <input type="text" class="form-control form-control-sm" id="mat-use-name" placeholder="Contoh: Semen Tiga Roda" value="<?= $isEdit ? esc($usage->MatName) : '' ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Satuan</label>
                        <input type="text" class="form-control form-control-sm" id="mat-use-unit" placeholder="sak/btg/m2" value="<?= $isEdit ? esc($usage->MatUnit) : '' ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Qty Masuk</label>
                        <input type="number" step="0.01" class="form-control form-control-sm" id="mat-use-in" value="<?= $isEdit ? (float)$usage->MatQtyIn : '0' ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Qty Digunakan</label>
                        <input type="number" step="0.01" class="form-control form-control-sm" id="mat-use-used" value="<?= $isEdit ? (float)$usage->MatQtyUsed : '0' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Area / Item Pekerjaan</label>
                        <input type="text" class="form-control form-control-sm" id="mat-use-area" placeholder="Contoh: Dinding Lt. 1" value="<?= $isEdit ? esc($usage->MatArea) : '' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">PIC / Tukang</label>
                        <input type="text" class="form-control form-control-sm" id="mat-use-pic" placeholder="Nama pengambil/tukang" value="<?= $isEdit ? esc($usage->MatPic) : '' ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Catatan</label>
                        <input type="text" class="form-control form-control-sm" id="mat-use-note" placeholder="Keterangan tambahan" value="<?= $isEdit ? esc($usage->MatUsageNote) : '' ?>">
                    </div>
                </div>
            </div>
            <div class="modal-footer p-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="btn-save-mat-use">Simpan</button>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    $('#btn-save-mat-use').on('click', function(){
        if ($('#mat-use-name').val().trim() === '') {
            Swal.fire({ icon: 'error', text: 'Nama bahan baku / material wajib diisi!' });
            return;
        }
        let url = <?= $isEdit ? '"' . base_url('action/edit-data-project-material-usage/' . $usageId) . '"' : '"' . base_url('action/add-data-project-material-usage/' . $project_id) . '"' ?>;
        $.ajax({
            dataType: 'json',
            method: 'POST',
            url: url,
            data: {
                MatUsageDate: $('#mat-use-date').val(),
                MatName: $('#mat-use-name').val().trim(),
                MatUnit: $('#mat-use-unit').val().trim(),
                MatQtyIn: $('#mat-use-in').val() || 0,
                MatQtyUsed: $('#mat-use-used').val() || 0,
                MatArea: $('#mat-use-area').val().trim(),
                MatPic: $('#mat-use-pic').val().trim(),
                MatUsageNote: $('#mat-use-note').val().trim()
            },
            success: function(res) {
                if (res.status) {
                    $('#modal-project-material-usage').modal('hide');
                    Swal.fire({ icon: 'success', text: 'Catatan material berhasil disimpan', timer: 1500, showConfirmButton: false });
                    loader_data_project(<?= (int)$project_id ?>, 'material');
                }
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', text: (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan data' });
            }
        });
    });
})();
</script>
