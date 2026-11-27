<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectMaterialModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'project_material_purchase';
    protected $primaryKey = 'MatPurchaseId';

    public function data_project_material($project_id)
    {
        $projectModel = new ProjectModel();

        // 1. Pembelanjaan Material Project
        $purchases = $this->db->table('project_material_purchase')
            ->where('ProjectId', $project_id)
            ->orderBy('MatPurchaseDate', 'DESC')
            ->orderBy('MatPurchaseId', 'DESC')
            ->get()
            ->getResult();

        $totalBelanja = 0;
        $totalLunas = 0;
        $purchaseHtml = '';

        foreach ($purchases as $row) {
            $totalBelanja += (float) $row->MatPurchaseTotal;
            if ((int) $row->MatPaymentStatus === 1) {
                $totalLunas += (float) $row->MatPurchaseTotal;
            }

            $statusBadge = '<span class="badge bg-warning text-dark">Belum Lunas</span>';
            if ((int) $row->MatPaymentStatus === 1) {
                $statusBadge = '<span class="badge bg-success">Lunas</span>';
            } elseif ((int) $row->MatPaymentStatus === 2) {
                $statusBadge = '<span class="badge bg-info text-dark">Reimburse</span>';
            }

            $details = $this->db->table('project_material_purchase_detail')
                ->where('MatPurchaseId', $row->MatPurchaseId)
                ->orderBy('MatDetailId', 'ASC')
                ->get()
                ->getResult();

            $detailRows = '';
            $no = 1;
            foreach ($details as $d) {
                $detailRows .= '
                <tr>
                    <td class="text-center">' . $no++ . '</td>
                    <td>' . esc($d->MatName) . '</td>
                    <td class="text-center">' . esc($d->MatUnit ?: '-') . '</td>
                    <td class="text-end">' . number_format((float) $d->MatQty, 2) . '</td>
                    <td class="text-end">Rp. ' . number_format((float) $d->MatPrice, 0) . '</td>
                    <td class="text-end fw-bold">Rp. ' . number_format((float) $d->MatSubtotal, 0) . '</td>
                </tr>';
            }

            $purchaseHtml .= '
            <div class="card mb-2 border">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-2 px-3">
                    <div>
                        <span class="fw-bold text-head-3">' . esc($row->MatPurchaseCode ?: 'MAT-' . $row->MatPurchaseId) . '</span>
                        <span class="mx-2 text-muted">|</span>
                        <span class="text-detail-3"><i class="fa-regular fa-calendar me-1"></i>' . date('d M Y', strtotime($row->MatPurchaseDate)) . '</span>
                        <span class="mx-2 text-muted">|</span>
                        <span class="text-detail-3"><i class="fa-solid fa-store me-1"></i>' . esc($row->MatSupplier) . '</span>
                        ' . ($row->MatPaymentMethod ? '<span class="ms-1 badge bg-light text-dark border">' . esc($row->MatPaymentMethod) . '</span>' : '') . '
                        <span class="ms-1">' . $statusBadge . '</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-1 mt-md-0">
                        <span class="fw-bold text-danger me-2">Rp. ' . number_format((float) $row->MatPurchaseTotal, 0) . '</span>
                        <button class="btn btn-sm btn-outline-secondary py-0 px-2" type="button" data-bs-toggle="collapse" data-bs-target="#mat-buy-' . $row->MatPurchaseId . '">
                            <i class="fa-solid fa-list me-1"></i>Item
                        </button>
                        <button class="btn btn-sm btn-primary py-0 px-2" type="button" onclick="edit_project_material_purchase(' . $project_id . ',' . $row->MatPurchaseId . ',this)">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button class="btn btn-sm btn-danger py-0 px-2" type="button" onclick="delete_project_material_purchase(' . $project_id . ',' . $row->MatPurchaseId . ',this)">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="collapse" id="mat-buy-' . $row->MatPurchaseId . '">
                    <div class="card-body p-2">
                        ' . ($row->MatPurchaseNote ? '<div class="small text-muted mb-2"><i class="fa-solid fa-note-sticky me-1"></i>' . esc($row->MatPurchaseNote) . '</div>' : '') . '
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0" style="font-size:0.78rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width:35px;">No</th>
                                        <th>Nama Material / Bahan</th>
                                        <th class="text-center">Satuan</th>
                                        <th class="text-end">Qty</th>
                                        <th class="text-end">Harga Satuan</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>' . $detailRows . '</tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>';
        }

        if ($purchaseHtml === '') {
            $purchaseHtml = '<div class="text-center text-muted py-3 border rounded bg-light small">Belum ada data pembelanjaan material project.</div>';
        }

        // 2. Catatan Pemakaian Bahan Baku / Material
        $usages = $this->db->table('project_material_usage')
            ->where('ProjectId', $project_id)
            ->orderBy('MatUsageDate', 'DESC')
            ->orderBy('MatUsageId', 'DESC')
            ->get()
            ->getResult();

        $stockSummary = [];
        $usageRows = '';
        $no = 1;
        foreach ($usages as $u) {
            $key = strtolower(trim($u->MatName)) . '|' . strtolower(trim((string) $u->MatUnit));
            if (!isset($stockSummary[$key])) {
                $stockSummary[$key] = [
                    'name' => $u->MatName,
                    'unit' => $u->MatUnit ?: '-',
                    'in' => 0,
                    'used' => 0,
                ];
            }
            $stockSummary[$key]['in'] += (float) $u->MatQtyIn;
            $stockSummary[$key]['used'] += (float) $u->MatQtyUsed;

            $usageRows .= '
            <tr>
                <td class="text-center">' . $no++ . '</td>
                <td>' . date('d M Y', strtotime($u->MatUsageDate)) . '</td>
                <td class="fw-bold">' . esc($u->MatName) . '</td>
                <td class="text-center">' . esc($u->MatUnit ?: '-') . '</td>
                <td class="text-end text-success">' . number_format((float) $u->MatQtyIn, 2) . '</td>
                <td class="text-end text-danger fw-bold">' . number_format((float) $u->MatQtyUsed, 2) . '</td>
                <td>' . esc($u->MatArea ?: '-') . '</td>
                <td>' . esc($u->MatPic ?: '-') . '</td>
                <td>' . esc($u->MatUsageNote ?: '-') . '</td>
                <td class="text-center text-nowrap">
                    <button class="btn btn-sm btn-primary py-0 px-2" type="button" onclick="edit_project_material_usage(' . $project_id . ',' . $u->MatUsageId . ',this)">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button class="btn btn-sm btn-danger py-0 px-2" type="button" onclick="delete_project_material_usage(' . $project_id . ',' . $u->MatUsageId . ',this)">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>';
        }

        if ($usageRows === '') {
            $usageRows = '<tr><td colspan="10" class="text-center text-muted py-3">Belum ada catatan pemakaian bahan baku / material.</td></tr>';
        }

        $summaryBadges = '';
        foreach ($stockSummary as $s) {
            $sisa = $s['in'] - $s['used'];
            $badgeClass = $sisa < 0 ? 'bg-danger-subtle text-danger border-danger' : 'bg-light text-dark';
            $summaryBadges .= '<span class="badge border ' . $badgeClass . ' me-1 mb-1">' . esc($s['name']) . ': Masuk ' . number_format($s['in'], 2) . ' | Pakai ' . number_format($s['used'], 2) . ' | Sisa <strong>' . number_format($sisa, 2) . ' ' . esc($s['unit']) . '</strong></span>';
        }

        $html = '
        <div class="p-2">
            <!-- Section A: Pembelanjaan Material -->
            <div class="bg-white p-3 rounded border mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                    <div>
                        <h6 class="text-head-1 mb-0">PEMBELANJAAN MATERIAL PROJECT</h6>
                        <small class="text-muted">Total Belanja: <strong class="text-danger">Rp. ' . number_format($totalBelanja, 0) . '</strong> | Sudah Lunas: <strong class="text-success">Rp. ' . number_format($totalLunas, 0) . '</strong></small>
                    </div>
                    <button class="btn btn-sm btn-primary" onclick="add_project_material_purchase(\'' . $project_id . '\',this)">
                        <i class="fa-solid fa-cart-plus me-1"></i>Tambah Belanja Material
                    </button>
                </div>
                ' . $purchaseHtml . '
            </div>

            <!-- Section B: Pemakaian Bahan Baku / Material -->
            <div class="bg-white p-3 rounded border">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                    <div>
                        <h6 class="text-head-1 mb-0">CATATAN BAHAN BAKU / MATERIAL DIGUNAKAN</h6>
                        <small class="text-muted">Monitoring material masuk & pemakaian di lapangan</small>
                    </div>
                    <button class="btn btn-sm btn-success" onclick="add_project_material_usage(\'' . $project_id . '\',this)">
                        <i class="fa-solid fa-plus me-1"></i>Catat Pemakaian Material
                    </button>
                </div>
                ' . ($summaryBadges !== '' ? '<div class="mb-2">' . $summaryBadges . '</div>' : '') . '
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover mb-0 align-middle" style="font-size:0.78rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width:35px;">No</th>
                                <th>Tanggal</th>
                                <th>Nama Material</th>
                                <th class="text-center">Satuan</th>
                                <th class="text-end">Masuk</th>
                                <th class="text-end">Terpakai</th>
                                <th>Area / Pekerjaan</th>
                                <th>PIC / Tukang</th>
                                <th>Catatan</th>
                                <th class="text-center" style="width:85px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>' . $usageRows . '</tbody>
                    </table>
                </div>
            </div>
        </div>';

        return json_encode([
            'status' => true,
            'html' => $html,
            'project' => $projectModel->load_project_status($project_id),
        ]);
    }

    public function get_purchase($id)
    {
        $header = $this->db->table('project_material_purchase')->where('MatPurchaseId', $id)->get()->getRow();
        if (!$header) {
            return null;
        }
        $details = $this->db->table('project_material_purchase_detail')
            ->where('MatPurchaseId', $id)
            ->orderBy('MatDetailId', 'ASC')
            ->get()
            ->getResult();

        return (object) [
            'header' => $header,
            'details' => $details,
        ];
    }

    private function generate_purchase_code($project_id, $date)
    {
        $ym = date('Ym', strtotime($date));
        $count = $this->db->table('project_material_purchase')
            ->where('ProjectId', $project_id)
            ->countAllResults() + 1;
        return 'MAT/' . $project_id . '/' . $ym . '/' . str_pad((string) $count, 3, '0', STR_PAD_LEFT);
    }

    public function insert_purchase($project_id, $data)
    {
        helper('auth');
        $date = !empty($data['MatPurchaseDate']) ? $data['MatPurchaseDate'] : date('Y-m-d');
        $items = $data['items'] ?? [];
        $total = 0;

        foreach ($items as $item) {
            $total += ((float) ($item['qty'] ?? 0) * (float) ($item['price'] ?? 0));
        }

        $this->db->table('project_material_purchase')->insert([
            'ProjectId' => (int) $project_id,
            'MatPurchaseCode' => !empty($data['MatPurchaseCode']) ? $data['MatPurchaseCode'] : $this->generate_purchase_code($project_id, $date),
            'MatPurchaseDate' => $date,
            'MatSupplier' => $data['MatSupplier'] ?? '',
            'MatPaymentStatus' => (int) ($data['MatPaymentStatus'] ?? 1),
            'MatPaymentMethod' => $data['MatPaymentMethod'] ?? '',
            'MatPurchaseTotal' => $total,
            'MatPurchaseNote' => $data['MatPurchaseNote'] ?? '',
            'created_user' => function_exists('user_id') && user_id() ? (int) user_id() : 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $purchaseId = $this->db->insertID();
        $this->save_purchase_details($purchaseId, $items);

        return $purchaseId;
    }

    public function update_purchase($purchase_id, $data)
    {
        helper('auth');
        $items = $data['items'] ?? [];
        $total = 0;

        foreach ($items as $item) {
            $total += ((float) ($item['qty'] ?? 0) * (float) ($item['price'] ?? 0));
        }

        $this->db->table('project_material_purchase')
            ->where('MatPurchaseId', $purchase_id)
            ->update([
                'MatPurchaseDate' => !empty($data['MatPurchaseDate']) ? $data['MatPurchaseDate'] : date('Y-m-d'),
                'MatSupplier' => $data['MatSupplier'] ?? '',
                'MatPaymentStatus' => (int) ($data['MatPaymentStatus'] ?? 1),
                'MatPaymentMethod' => $data['MatPaymentMethod'] ?? '',
                'MatPurchaseTotal' => $total,
                'MatPurchaseNote' => $data['MatPurchaseNote'] ?? '',
                'updated_user' => function_exists('user_id') && user_id() ? (int) user_id() : 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        $this->db->table('project_material_purchase_detail')->where('MatPurchaseId', $purchase_id)->delete();
        $this->save_purchase_details($purchase_id, $items);
    }

    private function save_purchase_details($purchase_id, $items)
    {
        foreach ($items as $item) {
            $name = trim((string) ($item['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $qty = (float) ($item['qty'] ?? 0);
            $price = (float) ($item['price'] ?? 0);

            $this->db->table('project_material_purchase_detail')->insert([
                'MatPurchaseId' => (int) $purchase_id,
                'MatName' => $name,
                'MatUnit' => $item['unit'] ?? '',
                'MatQty' => $qty,
                'MatPrice' => $price,
                'MatSubtotal' => $qty * $price,
            ]);
        }
    }

    public function delete_purchase($purchase_id)
    {
        $this->db->table('project_material_purchase_detail')->where('MatPurchaseId', $purchase_id)->delete();
        $this->db->table('project_material_purchase')->where('MatPurchaseId', $purchase_id)->delete();
        return json_encode(['status' => true]);
    }

    public function get_usage($id)
    {
        return $this->db->table('project_material_usage')->where('MatUsageId', $id)->get()->getRow();
    }

    public function insert_usage($project_id, $data)
    {
        helper('auth');
        $this->db->table('project_material_usage')->insert([
            'ProjectId' => (int) $project_id,
            'MatUsageDate' => !empty($data['MatUsageDate']) ? $data['MatUsageDate'] : date('Y-m-d'),
            'MatName' => $data['MatName'] ?? '',
            'MatUnit' => $data['MatUnit'] ?? '',
            'MatQtyIn' => (float) ($data['MatQtyIn'] ?? 0),
            'MatQtyUsed' => (float) ($data['MatQtyUsed'] ?? 0),
            'MatArea' => $data['MatArea'] ?? '',
            'MatPic' => $data['MatPic'] ?? '',
            'MatUsageNote' => $data['MatUsageNote'] ?? '',
            'created_user' => function_exists('user_id') && user_id() ? (int) user_id() : 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        return $this->db->insertID();
    }

    public function update_usage($usage_id, $data)
    {
        helper('auth');
        $this->db->table('project_material_usage')
            ->where('MatUsageId', $usage_id)
            ->update([
                'MatUsageDate' => !empty($data['MatUsageDate']) ? $data['MatUsageDate'] : date('Y-m-d'),
                'MatName' => $data['MatName'] ?? '',
                'MatUnit' => $data['MatUnit'] ?? '',
                'MatQtyIn' => (float) ($data['MatQtyIn'] ?? 0),
                'MatQtyUsed' => (float) ($data['MatQtyUsed'] ?? 0),
                'MatArea' => $data['MatArea'] ?? '',
                'MatPic' => $data['MatPic'] ?? '',
                'MatUsageNote' => $data['MatUsageNote'] ?? '',
                'updated_user' => function_exists('user_id') && user_id() ? (int) user_id() : 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
    }

    public function delete_usage($usage_id)
    {
        $this->db->table('project_material_usage')->where('MatUsageId', $usage_id)->delete();
        return json_encode(['status' => true]);
    }
}
