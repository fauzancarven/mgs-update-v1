<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectPayrollModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'project_payroll';
    protected $primaryKey = 'PayrollId';

    public function data_project_payroll($project_id)
    {
        $projectModel = new ProjectModel();
        $rows = $this->db->table('project_payroll')
            ->where('ProjectId', $project_id)
            ->orderBy('PayrollStartDate', 'DESC')
            ->orderBy('PayrollId', 'DESC')
            ->get()
            ->getResult();

        $totalSemua = 0;
        $totalDibayar = 0;
        $listHtml = '';

        foreach ($rows as $row) {
            $totalSemua += (float) $row->PayrollTotal;
            if ((int) $row->PayrollStatus === 1) {
                $totalDibayar += (float) $row->PayrollTotal;
            }

            $statusBadge = (int) $row->PayrollStatus === 1
                ? '<span class="badge bg-success">Sudah Dibayar</span>'
                : '<span class="badge bg-warning text-dark">Belum Dibayar</span>';

            $details = $this->db->table('project_payroll_detail')
                ->where('PayrollId', $row->PayrollId)
                ->orderBy('PayrollDetailId', 'ASC')
                ->get()
                ->getResult();

            $detailRows = '';
            $no = 1;
            foreach ($details as $d) {
                $skema = $d->WageType === 'borongan' ? '<span class="badge bg-info text-dark">Borongan</span>' : '<span class="badge bg-light text-dark border">Harian</span>';
                $detailRows .= '
                <tr>
                    <td class="text-center">' . $no++ . '</td>
                    <td class="fw-bold">' . esc($d->WorkerName) . ($d->WorkerNote ? '<br><small class="text-muted fw-normal">' . esc($d->WorkerNote) . '</small>' : '') . '</td>
                    <td>' . esc($d->WorkerRole ?: '-') . '</td>
                    <td class="text-center">' . $skema . '</td>
                    <td class="text-end">' . number_format((float) $d->WorkDays, 1) . '</td>
                    <td class="text-end">Rp. ' . number_format((float) $d->DailyRate, 0) . '</td>
                    <td class="text-end">Rp. ' . number_format((float) $d->OvertimePay, 0) . '</td>
                    <td class="text-end">Rp. ' . number_format((float) $d->AllowancePay, 0) . '</td>
                    <td class="text-end text-danger">- Rp. ' . number_format((float) $d->DeductionPay, 0) . '</td>
                    <td class="text-end fw-bold text-primary">Rp. ' . number_format((float) $d->NetPay, 0) . '</td>
                </tr>';
            }

            if ($detailRows === '') {
                $detailRows = '<tr><td colspan="10" class="text-center text-muted">Belum ada rincian tukang.</td></tr>';
            }

            $listHtml .= '
            <div class="card mb-2 border shadow-sm">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-2 px-3">
                    <div>
                        <span class="fw-bold text-head-3">' . esc($row->PayrollCode ?: 'GAJI-' . $row->PayrollId) . '</span>
                        <span class="mx-2 text-muted">|</span>
                        <span class="text-detail-3"><i class="fa-regular fa-calendar me-1"></i>Periode: ' . date('d M Y', strtotime($row->PayrollStartDate)) . ' s/d ' . date('d M Y', strtotime($row->PayrollEndDate)) . '</span>
                        ' . ($row->PayrollPayDate ? '<span class="mx-2 text-muted">|</span><span class="text-detail-3">Tgl Bayar: ' . date('d M Y', strtotime($row->PayrollPayDate)) . '</span>' : '') . '
                        <span class="ms-2">' . $statusBadge . '</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-1 mt-md-0">
                        <span class="fw-bold text-danger me-2">Total: Rp. ' . number_format((float) $row->PayrollTotal, 0) . '</span>
                        <button class="btn btn-sm btn-outline-secondary py-0 px-2" type="button" data-bs-toggle="collapse" data-bs-target="#payroll-detail-' . $row->PayrollId . '">
                            <i class="fa-solid fa-users me-1"></i>Rincian
                        </button>
                        <button class="btn btn-sm btn-primary py-0 px-2" type="button" onclick="edit_project_payroll(' . $project_id . ',' . $row->PayrollId . ',this)">
                            <i class="fa-solid fa-pen me-1"></i>Edit
                        </button>
                        <button class="btn btn-sm btn-danger py-0 px-2" type="button" onclick="delete_project_payroll(' . $project_id . ',' . $row->PayrollId . ',this)">
                            <i class="fa-solid fa-trash me-1"></i>Hapus
                        </button>
                    </div>
                </div>
                <div class="collapse show" id="payroll-detail-' . $row->PayrollId . '">
                    <div class="card-body p-2">
                        ' . ($row->PayrollNote ? '<div class="alert alert-light border py-1 px-2 mb-2 small"><i class="fa-solid fa-note-sticky me-1"></i>' . esc($row->PayrollNote) . '</div>' : '') . '
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0 align-middle" style="font-size:0.78rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width:35px;">No</th>
                                        <th>Nama Tukang</th>
                                        <th>Posisi</th>
                                        <th class="text-center">Skema</th>
                                        <th class="text-end">Hari/Vol</th>
                                        <th class="text-end">Upah/Rate</th>
                                        <th class="text-end">Lembur</th>
                                        <th class="text-end">Tunjangan</th>
                                        <th class="text-end">Kasbon/Pot.</th>
                                        <th class="text-end">Diterima</th>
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
                <span class="text-muted mt-2">Belum ada data gaji tukang yang dibuat</span>
                <button class="btn btn-sm btn-primary px-3 mt-3" onclick="add_project_payroll(\'' . $project_id . '\',this)">
                    <i class="fa-solid fa-plus pe-2"></i>Buat Data Gaji Tukang
                </button>
            </div>';
        }

        $html = '
        <div class="p-2">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                <div>
                    <h6 class="text-head-1 mb-0">GAJI / UPAH TUKANG PROJECT</h6>
                    <small class="text-muted">Total Gaji: <strong class="text-danger">Rp. ' . number_format($totalSemua, 0) . '</strong> | Sudah Dibayar: <strong class="text-success">Rp. ' . number_format($totalDibayar, 0) . '</strong></small>
                </div>
                <button class="btn btn-sm btn-primary" onclick="add_project_payroll(\'' . $project_id . '\',this)">
                    <i class="fa-solid fa-plus me-1"></i>Tambah Gaji Tukang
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

    public function get_payroll($id)
    {
        $header = $this->db->table('project_payroll')->where('PayrollId', $id)->get()->getRow();
        if (!$header) {
            return null;
        }
        $details = $this->db->table('project_payroll_detail')
            ->where('PayrollId', $id)
            ->orderBy('PayrollDetailId', 'ASC')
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
        $count = $this->db->table('project_payroll')
            ->where('ProjectId', $project_id)
            ->countAllResults() + 1;
        return 'GAJI/' . $project_id . '/' . $ym . '/' . str_pad((string) $count, 3, '0', STR_PAD_LEFT);
    }

    public function insert_payroll($project_id, $data)
    {
        helper('auth');
        $start = !empty($data['PayrollStartDate']) ? $data['PayrollStartDate'] : date('Y-m-d');
        $end = !empty($data['PayrollEndDate']) ? $data['PayrollEndDate'] : date('Y-m-d');
        $items = $data['items'] ?? [];
        $total = 0;

        foreach ($items as $item) {
            $days = (float) ($item['work_days'] ?? 0);
            $rate = (float) ($item['daily_rate'] ?? 0);
            $overtime = (float) ($item['overtime'] ?? 0);
            $allowance = (float) ($item['allowance'] ?? 0);
            $deduction = (float) ($item['deduction'] ?? 0);
            $base = ($item['wage_type'] ?? 'harian') === 'borongan' ? $rate : ($days * $rate);
            $total += ($base + $overtime + $allowance - $deduction);
        }

        $this->db->table('project_payroll')->insert([
            'ProjectId' => (int) $project_id,
            'PayrollCode' => !empty($data['PayrollCode']) ? $data['PayrollCode'] : $this->generate_code($project_id, $start),
            'PayrollStartDate' => $start,
            'PayrollEndDate' => $end,
            'PayrollPayDate' => !empty($data['PayrollPayDate']) ? $data['PayrollPayDate'] : null,
            'PayrollStatus' => (int) ($data['PayrollStatus'] ?? 0),
            'PayrollTotal' => $total,
            'PayrollNote' => $data['PayrollNote'] ?? '',
            'created_user' => function_exists('user_id') && user_id() ? (int) user_id() : 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $payrollId = $this->db->insertID();
        $this->save_details($payrollId, $items);

        return $payrollId;
    }

    public function update_payroll($payroll_id, $data)
    {
        helper('auth');
        $items = $data['items'] ?? [];
        $total = 0;

        foreach ($items as $item) {
            $days = (float) ($item['work_days'] ?? 0);
            $rate = (float) ($item['daily_rate'] ?? 0);
            $overtime = (float) ($item['overtime'] ?? 0);
            $allowance = (float) ($item['allowance'] ?? 0);
            $deduction = (float) ($item['deduction'] ?? 0);
            $base = ($item['wage_type'] ?? 'harian') === 'borongan' ? $rate : ($days * $rate);
            $total += ($base + $overtime + $allowance - $deduction);
        }

        $this->db->table('project_payroll')
            ->where('PayrollId', $payroll_id)
            ->update([
                'PayrollStartDate' => !empty($data['PayrollStartDate']) ? $data['PayrollStartDate'] : date('Y-m-d'),
                'PayrollEndDate' => !empty($data['PayrollEndDate']) ? $data['PayrollEndDate'] : date('Y-m-d'),
                'PayrollPayDate' => !empty($data['PayrollPayDate']) ? $data['PayrollPayDate'] : null,
                'PayrollStatus' => (int) ($data['PayrollStatus'] ?? 0),
                'PayrollTotal' => $total,
                'PayrollNote' => $data['PayrollNote'] ?? '',
                'updated_user' => function_exists('user_id') && user_id() ? (int) user_id() : 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        $this->db->table('project_payroll_detail')->where('PayrollId', $payroll_id)->delete();
        $this->save_details($payroll_id, $items);
    }

    private function save_details($payroll_id, $items)
    {
        foreach ($items as $item) {
            $name = trim((string) ($item['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $wageType = ($item['wage_type'] ?? 'harian') === 'borongan' ? 'borongan' : 'harian';
            $days = (float) ($item['work_days'] ?? 0);
            $rate = (float) ($item['daily_rate'] ?? 0);
            $overtime = (float) ($item['overtime'] ?? 0);
            $allowance = (float) ($item['allowance'] ?? 0);
            $deduction = (float) ($item['deduction'] ?? 0);
            $base = $wageType === 'borongan' ? $rate : ($days * $rate);
            $net = $base + $overtime + $allowance - $deduction;

            $this->db->table('project_payroll_detail')->insert([
                'PayrollId' => (int) $payroll_id,
                'WorkerName' => $name,
                'WorkerRole' => $item['role'] ?? '',
                'WageType' => $wageType,
                'WorkDays' => $days,
                'DailyRate' => $rate,
                'OvertimePay' => $overtime,
                'AllowancePay' => $allowance,
                'DeductionPay' => $deduction,
                'NetPay' => $net,
                'WorkerNote' => $item['note'] ?? '',
            ]);
        }
    }

    public function delete_payroll($payroll_id)
    {
        $this->db->table('project_payroll_detail')->where('PayrollId', $payroll_id)->delete();
        $this->db->table('project_payroll')->where('PayrollId', $payroll_id)->delete();
        return json_encode(['status' => true]);
    }
}
