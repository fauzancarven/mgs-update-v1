<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectOpnameModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'project_opname';
    protected $primaryKey = 'OpnameId';

    public function data_project_opname($project_id)
    {
        $projectModel = new ProjectModel();
        $rows = $this->db->table('project_opname')
            ->where('ProjectId', $project_id)
            ->orderBy('OpnameDate', 'DESC')
            ->orderBy('OpnameId', 'DESC')
            ->get()
            ->getResult();

        $totalNilai = 0;
        $listHtml = '';

        foreach ($rows as $row) {
            $totalNilai += (float) $row->OpnameTotal;
            $details = $this->db->table('project_opname_detail')
                ->where('OpnameId', $row->OpnameId)
                ->orderBy('OpnameDetailId', 'ASC')
                ->get()
                ->getResult();

            $statusBadge = '<span class="badge bg-secondary">Draft</span>';
            if ((int) $row->OpnameStatus === 1) {
                $statusBadge = '<span class="badge bg-info text-dark">Disetujui</span>';
            } elseif ((int) $row->OpnameStatus === 2) {
                $statusBadge = '<span class="badge bg-success">Selesai</span>';
            }

            $detailRows = '';
            $no = 1;
            foreach ($details as $d) {
                $volContract = (float) $d->OpnameVolContract;
                $volCum = (float) $d->OpnameVolPrev + (float) $d->OpnameVolCurr;
                $pct = $volContract > 0 ? min(100, round(($volCum / $volContract) * 100, 1)) : 0;

                $detailRows .= '
                <tr>
                    <td class="text-center">' . $no++ . '</td>
                    <td>' . esc($d->OpnameItemName) . ($d->OpnameDetailNote ? '<br><small class="text-muted">' . esc($d->OpnameDetailNote) . '</small>' : '') . '</td>
                    <td class="text-center">' . esc($d->OpnameUnit ?: '-') . '</td>
                    <td class="text-end">' . number_format($volContract, 2) . '</td>
                    <td class="text-end">' . number_format((float) $d->OpnameVolPrev, 2) . '</td>
                    <td class="text-end fw-bold text-primary">' . number_format((float) $d->OpnameVolCurr, 2) . '</td>
                    <td class="text-center"><span class="badge bg-light text-dark border">' . $pct . '%</span></td>
                    <td class="text-end">Rp. ' . number_format((float) $d->OpnamePrice, 0) . '</td>
                    <td class="text-end fw-bold">Rp. ' . number_format((float) $d->OpnameSubtotal, 0) . '</td>
                </tr>';
            }

            if ($detailRows === '') {
                $detailRows = '<tr><td colspan="9" class="text-center text-muted">Belum ada rincian item pekerjaan.</td></tr>';
            }

            $listHtml .= '
            <div class="card mb-2 border shadow-sm">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-2 px-3">
                    <div>
                        <span class="fw-bold text-head-3">' . esc($row->OpnameCode ?: 'OPN-' . $row->OpnameId) . '</span>
                        <span class="mx-2 text-muted">|</span>
                        <span class="text-detail-3"><i class="fa-regular fa-calendar me-1"></i>' . date('d M Y', strtotime($row->OpnameDate)) . '</span>
                        ' . ($row->OpnameMandor ? '<span class="mx-2 text-muted">|</span><span class="text-detail-3"><i class="fa-solid fa-user-helmet-safety me-1"></i>Mandor: ' . esc($row->OpnameMandor) . '</span>' : '') . '
                        <span class="ms-2">' . $statusBadge . '</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-1 mt-md-0">
                        <span class="fw-bold text-primary me-2">Total: Rp. ' . number_format((float) $row->OpnameTotal, 0) . '</span>
                        <button class="btn btn-sm btn-outline-secondary py-0 px-2" type="button" data-bs-toggle="collapse" data-bs-target="#opname-detail-' . $row->OpnameId . '">
                            <i class="fa-solid fa-list me-1"></i>Rincian
                        </button>
                        <button class="btn btn-sm btn-primary py-0 px-2" type="button" onclick="edit_project_opname(' . $project_id . ',' . $row->OpnameId . ',this)">
                            <i class="fa-solid fa-pen me-1"></i>Edit
                        </button>
                        <button class="btn btn-sm btn-danger py-0 px-2" type="button" onclick="delete_project_opname(' . $project_id . ',' . $row->OpnameId . ',this)">
                            <i class="fa-solid fa-trash me-1"></i>Hapus
                        </button>
                    </div>
                </div>
                <div class="collapse show" id="opname-detail-' . $row->OpnameId . '">
                    <div class="card-body p-2">
                        ' . ($row->OpnameNote ? '<div class="alert alert-light border py-1 px-2 mb-2 small"><i class="fa-solid fa-note-sticky me-1"></i>' . esc($row->OpnameNote) . '</div>' : '') . '
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0 align-middle" style="font-size:0.78rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width:35px;">No</th>
                                        <th>Item Pekerjaan</th>
                                        <th class="text-center">Satuan</th>
                                        <th class="text-end">Vol. Kontrak</th>
                                        <th class="text-end">Vol. Lalu</th>
                                        <th class="text-end">Vol. Sekarang</th>
                                        <th class="text-center">Progres</th>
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

        if ($listHtml === '') {
            $listHtml = '
            <div class="d-flex justify-content-center flex-column align-items-center py-4 bg-white rounded border">
                <img src="' . base_url() . '/assets/images/empty.png" alt="" style="width:120px;height:120px;">
                <span class="text-muted mt-2">Belum ada data opname pekerjaan yang dibuat</span>
                <button class="btn btn-sm btn-primary px-3 mt-3" onclick="add_project_opname(\'' . $project_id . '\',this)">
                    <i class="fa-solid fa-plus pe-2"></i>Buat Opname Pekerjaan
                </button>
            </div>';
        }

        $html = '
        <div class="p-2">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                <div>
                    <h6 class="text-head-1 mb-0">OPNAME PEKERJAAN PROJECT</h6>
                    <small class="text-muted">Total ' . count($rows) . ' dokumen opname | Akumulasi Nilai: <strong>Rp. ' . number_format($totalNilai, 0) . '</strong></small>
                </div>
                <button class="btn btn-sm btn-primary" onclick="add_project_opname(\'' . $project_id . '\',this)">
                    <i class="fa-solid fa-plus me-1"></i>Tambah Opname
                </button>
            </div>
            ' . $listHtml . '
        </div>';

        return json_encode([
            'status' => true,
            'html' => $html,
            'project' => $projectModel->load_project_status($project_id),
        ]);
    }

    public function get_opname($id)
    {
        $header = $this->db->table('project_opname')->where('OpnameId', $id)->get()->getRow();
        if (!$header) {
            return null;
        }
        $details = $this->db->table('project_opname_detail')
            ->where('OpnameId', $id)
            ->orderBy('OpnameDetailId', 'ASC')
            ->get()
            ->getResult();

        return (object) [
            'header' => $header,
            'details' => $details,
        ];
    }

    private function generate_code($project_id, $date)
    {
        $ym = date('Ym', strtotime($date));
        $count = $this->db->table('project_opname')
            ->where('ProjectId', $project_id)
            ->countAllResults() + 1;
        return 'OPN/' . $project_id . '/' . $ym . '/' . str_pad((string) $count, 3, '0', STR_PAD_LEFT);
    }

    public function insert_opname($project_id, $data)
    {
        helper('auth');
        $date = !empty($data['OpnameDate']) ? $data['OpnameDate'] : date('Y-m-d');
        $items = $data['items'] ?? [];
        $total = 0;

        foreach ($items as $item) {
            $volCurr = (float) ($item['vol_curr'] ?? 0);
            $price = (float) ($item['price'] ?? 0);
            $total += ($volCurr * $price);
        }

        $this->db->table('project_opname')->insert([
            'ProjectId' => (int) $project_id,
            'OpnameCode' => !empty($data['OpnameCode']) ? $data['OpnameCode'] : $this->generate_code($project_id, $date),
            'OpnameDate' => $date,
            'OpnameMandor' => $data['OpnameMandor'] ?? '',
            'OpnameStatus' => (int) ($data['OpnameStatus'] ?? 0),
            'OpnameTotal' => $total,
            'OpnameNote' => $data['OpnameNote'] ?? '',
            'created_user' => function_exists('user_id') && user_id() ? (int) user_id() : 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $opnameId = $this->db->insertID();
        $this->save_details($opnameId, $items);

        return $opnameId;
    }

    public function update_opname($opname_id, $data)
    {
        helper('auth');
        $items = $data['items'] ?? [];
        $total = 0;

        foreach ($items as $item) {
            $volCurr = (float) ($item['vol_curr'] ?? 0);
            $price = (float) ($item['price'] ?? 0);
            $total += ($volCurr * $price);
        }

        $this->db->table('project_opname')
            ->where('OpnameId', $opname_id)
            ->update([
                'OpnameDate' => !empty($data['OpnameDate']) ? $data['OpnameDate'] : date('Y-m-d'),
                'OpnameMandor' => $data['OpnameMandor'] ?? '',
                'OpnameStatus' => (int) ($data['OpnameStatus'] ?? 0),
                'OpnameTotal' => $total,
                'OpnameNote' => $data['OpnameNote'] ?? '',
                'updated_user' => function_exists('user_id') && user_id() ? (int) user_id() : 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        $this->db->table('project_opname_detail')->where('OpnameId', $opname_id)->delete();
        $this->save_details($opname_id, $items);
    }

    private function save_details($opname_id, $items)
    {
        foreach ($items as $item) {
            $name = trim((string) ($item['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $volContract = (float) ($item['vol_contract'] ?? 0);
            $volPrev = (float) ($item['vol_prev'] ?? 0);
            $volCurr = (float) ($item['vol_curr'] ?? 0);
            $price = (float) ($item['price'] ?? 0);
            $subtotal = $volCurr * $price;

            $this->db->table('project_opname_detail')->insert([
                'OpnameId' => (int) $opname_id,
                'OpnameItemName' => $name,
                'OpnameUnit' => $item['unit'] ?? '',
                'OpnameVolContract' => $volContract,
                'OpnameVolPrev' => $volPrev,
                'OpnameVolCurr' => $volCurr,
                'OpnamePrice' => $price,
                'OpnameSubtotal' => $subtotal,
                'OpnameDetailNote' => $item['note'] ?? '',
            ]);
        }
    }

    public function delete_opname($opname_id)
    {
        $this->db->table('project_opname_detail')->where('OpnameId', $opname_id)->delete();
        $this->db->table('project_opname')->where('OpnameId', $opname_id)->delete();
        return json_encode(['status' => true]);
    }
}
