<?php
$isEdit = isset($purchase) && $purchase && $purchase->header;
$h = $isEdit ? $purchase->header : null;
$details = $isEdit ? $purchase->details : [];
$purchaseId = $isEdit ? (int)$h->MatPurchaseId : 0;
?>
<div class="modal fade" id="modal-project-material-purchase" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5 fw-bold"><?= $isEdit ? 'Edit Pembelanjaan Material' : 'Tambah Pembelanjaan Material' ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="row g-2 mb-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Tanggal Belanja</label>
                        <input type="date" class="form-control form-control-sm" id="mat-buy-date" value="<?= $isEdit ? esc($h->MatPurchaseDate) : date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Nama Toko / Supplier</label>
                        <input type="text" class="form-control form-control-sm" id="mat-buy-supplier" placeholder="Contoh: TB. Maju Jaya" value="<?= $isEdit ? esc($h->MatSupplier) : '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Status Bayar</label>
                        <select class="form-select form-select-sm" id="mat-buy-status">
                            <option value="1" <?= !$isEdit || (int)$h->MatPaymentStatus === 1 ? 'selected' : '' ?>>Lunas</option>
                            <option value="0" <?= $isEdit && (int)$h->MatPaymentStatus === 0 ? 'selected' : '' ?>>Belum Lunas</option>
                            <option value="2" <?= $isEdit && (int)$h->MatPaymentStatus === 2 ? 'selected' : '' ?>>Reimburse</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Metode</label>
                        <select class="form-select form-select-sm" id="mat-buy-method">
                            <option value="Cash" <?= $isEdit && $h->MatPaymentMethod === 'Cash' ? 'selected' : '' ?>>Cash</option>
                            <option value="Transfer" <?= $isEdit && $h->MatPaymentMethod === 'Transfer' ? 'selected' : '' ?>>Transfer</option>
                            <option value="QRIS" <?= $isEdit && $h->MatPaymentMethod === 'QRIS' ? 'selected' : '' ?>>QRIS</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Catatan</label>
                        <input type="text" class="form-control form-control-sm" id="mat-buy-note" placeholder="Catatan pembelanjaan (opsional)" value="<?= $isEdit ? esc($h->MatPurchaseNote) : '' ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold small">Daftar Material yang Dibeli</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-mat-buy-row">
                        <i class="fa-solid fa-plus me-1"></i>Tambah Item
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle" id="table-mat-buy-items" style="font-size:0.8rem;">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Material / Bahan</th>
                                <th style="width:90px;">Satuan</th>
                                <th style="width:90px;">Qty</th>
                                <th style="width:130px;">Harga Satuan</th>
                                <th style="width:130px;">Subtotal</th>
                                <th style="width:40px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($details)): ?>
                                <?php foreach ($details as $d): ?>
                                    <tr class="mat-buy-row">
                                        <td><input type="text" class="form-control form-control-sm mat-name" value="<?= esc($d->MatName) ?>" placeholder="Nama material"></td>
                                        <td><input type="text" class="form-control form-control-sm mat-unit" value="<?= esc($d->MatUnit) ?>" placeholder="sak/btg/m"></td>
                                        <td><input type="number" step="0.01" class="form-control form-control-sm text-end mat-qty" value="<?= (float)$d->MatQty ?>"></td>
                                        <td><input type="number" step="1" class="form-control form-control-sm text-end mat-price" value="<?= (float)$d->MatPrice ?>"></td>
                                        <td class="text-end fw-bold mat-subtotal-text">Rp. <?= number_format((float)$d->MatSubtotal, 0) ?></td>
                                        <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 btn-del-row"><i class="fa-solid fa-xmark"></i></button></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr class="mat-buy-row">
                                    <td><input type="text" class="form-control form-control-sm mat-name" placeholder="Nama material"></td>
                                    <td><input type="text" class="form-control form-control-sm mat-unit" placeholder="sak/btg/m"></td>
                                    <td><input type="number" step="0.01" class="form-control form-control-sm text-end mat-qty" value="1"></td>
                                    <td><input type="number" step="1" class="form-control form-control-sm text-end mat-price" value="0"></td>
                                    <td class="text-end fw-bold mat-subtotal-text">Rp. 0</td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 btn-del-row"><i class="fa-solid fa-xmark"></i></button></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-end fw-bold fs-6 mt-2">
                    Total Belanja Material: <span id="mat-buy-grand-total" class="text-danger">Rp. 0</span>
                </div>
            </div>
            <div class="modal-footer p-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn-save-mat-buy">Simpan Pembelanjaan</button>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    function recalcMatBuy() {
        let total = 0;
        $('#table-mat-buy-items tbody tr.mat-buy-row').each(function(){
            let q = parseFloat($(this).find('.mat-qty').val()) || 0;
            let p = parseFloat($(this).find('.mat-price').val()) || 0;
            let sub = q * p;
            total += sub;
            $(this).find('.mat-subtotal-text').text('Rp. ' + sub.toLocaleString('en-US'));
        });
        $('#mat-buy-grand-total').text('Rp. ' + total.toLocaleString('en-US'));
    }
    recalcMatBuy();

    $('#btn-add-mat-buy-row').on('click', function(){
        $('#table-mat-buy-items tbody').append(`
            <tr class="mat-buy-row">
                <td><input type="text" class="form-control form-control-sm mat-name" placeholder="Nama material"></td>
                <td><input type="text" class="form-control form-control-sm mat-unit" placeholder="sak/btg/m"></td>
                <td><input type="number" step="0.01" class="form-control form-control-sm text-end mat-qty" value="1"></td>
                <td><input type="number" step="1" class="form-control form-control-sm text-end mat-price" value="0"></td>
                <td class="text-end fw-bold mat-subtotal-text">Rp. 0</td>
                <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 btn-del-row"><i class="fa-solid fa-xmark"></i></button></td>
            </tr>
        `);
    });

    $('#table-mat-buy-items').on('input', '.mat-qty, .mat-price', recalcMatBuy);
    $('#table-mat-buy-items').on('click', '.btn-del-row', function(){
        if ($('#table-mat-buy-items tbody tr.mat-buy-row').length > 1) {
            $(this).closest('tr').remove();
            recalcMatBuy();
        }
    });

    $('#btn-save-mat-buy').on('click', function(){
        if ($('#mat-buy-supplier').val().trim() === '') {
            Swal.fire({ icon: 'error', text: 'Nama toko / supplier wajib diisi!' });
            return;
        }
        let items = [];
        $('#table-mat-buy-items tbody tr.mat-buy-row').each(function(){
            let name = $(this).find('.mat-name').val().trim();
            if (name !== '') {
                items.push({
                    name: name,
                    unit: $(this).find('.mat-unit').val().trim(),
                    qty: $(this).find('.mat-qty').val() || 0,
                    price: $(this).find('.mat-price').val() || 0
                });
            }
        });
        if (items.length === 0) {
            Swal.fire({ icon: 'error', text: 'Minimal isi 1 item material!' });
            return;
        }

        let url = <?= $isEdit ? '"' . base_url('action/edit-data-project-material-purchase/' . $purchaseId) . '"' : '"' . base_url('action/add-data-project-material-purchase/' . $project_id) . '"' ?>;
        $.ajax({
            dataType: 'json',
            method: 'POST',
            url: url,
            data: {
                MatPurchaseDate: $('#mat-buy-date').val(),
                MatSupplier: $('#mat-buy-supplier').val().trim(),
                MatPaymentStatus: $('#mat-buy-status').val(),
                MatPaymentMethod: $('#mat-buy-method').val(),
                MatPurchaseNote: $('#mat-buy-note').val().trim(),
                items: items
            },
            success: function(res) {
                if (res.status) {
                    $('#modal-project-material-purchase').modal('hide');
                    Swal.fire({ icon: 'success', text: 'Pembelanjaan material berhasil disimpan', timer: 1500, showConfirmButton: false });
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
