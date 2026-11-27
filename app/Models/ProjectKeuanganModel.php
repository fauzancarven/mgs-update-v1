<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectKeuanganModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'project_keuangan';
    protected $primaryKey = 'ProjectId';

    public function get_project_list($search = '', $page = 1, $perPage = 10)
    {
        $page = max(1, (int) $page);
        $offset = ($page - 1) * $perPage;

        $builder = $this->db->table('project_keuangan p')
            ->select('p.*');

        if ($search !== '') {
            $builder->groupStart()
                ->like('p.ProjectName', $search)
                ->orLike('p.ProjectCode', $search)
                ->orLike('p.CustomerName', $search)
                ->orLike('p.ProjectLocation', $search)
                ->orLike('p.ProjectStatus', $search)
                ->groupEnd();
        }

        $total = $builder->countAllResults(false);
        $rows = $builder->orderBy('p.ProjectId', 'DESC')
            ->limit($perPage, $offset)
            ->get()
            ->getResult();

        return [
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'total_pages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    public function save_project($data)
    {
        helper('auth');
        $id = (int) ($data['ProjectId'] ?? 0);
        $name = trim((string) ($data['ProjectName'] ?? ''));

        if ($name === '') {
            return ['status' => false, 'message' => 'Nama project wajib diisi'];
        }

        $code = trim((string) ($data['ProjectCode'] ?? ''));
        $status = trim((string) ($data['ProjectStatus'] ?? 'Berjalan'));
        if (!in_array($status, ['Berjalan', 'Selesai', 'Pending'], true)) {
            $status = 'Berjalan';
        }

        $payload = [
            'ProjectCode' => $code !== '' ? $code : null,
            'ProjectName' => $name,
            'CustomerName' => trim((string) ($data['CustomerName'] ?? '')) ?: null,
            'ProjectLocation' => trim((string) ($data['ProjectLocation'] ?? '')) ?: null,
            'ProjectDate' => !empty($data['ProjectDate']) ? $data['ProjectDate'] : date('Y-m-d'),
            'ProjectStatus' => $status,
            'ProjectNote' => trim((string) ($data['ProjectNote'] ?? '')) ?: null,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($id > 0) {
            $this->db->table('project_keuangan')->where('ProjectId', $id)->update($payload);
        } else {
            $payload['created_user'] = function_exists('user_id') && user_id() ? (int) user_id() : 0;
            $payload['created_at'] = date('Y-m-d H:i:s');
            $this->db->table('project_keuangan')->insert($payload);
            $id = (int) $this->db->insertID();
            if ($code === '' && $id > 0) {
                $autoCode = 'PRJ-' . str_pad((string) $id, 3, '0', STR_PAD_LEFT);
                $this->db->table('project_keuangan')->where('ProjectId', $id)->update(['ProjectCode' => $autoCode]);
            }
            $this->ensure_default_rekening($id);
        }

        return ['status' => true, 'ProjectId' => $id];
    }

    public function delete_project($project_id)
    {
        $project_id = (int) $project_id;
        $expIds = $this->db->table('project_expense')
            ->select('ExpenseId')
            ->where('ProjectId', $project_id)
            ->get()
            ->getResultArray();
        if (!empty($expIds)) {
            $ids = array_column($expIds, 'ExpenseId');
            $this->db->table('project_expense_detail')->whereIn('ExpenseId', $ids)->delete();
        }
        $this->db->table('project_progress')->where('ProjectId', $project_id)->delete();
        $this->db->table('project_expense')->where('ProjectId', $project_id)->delete();
        $this->db->table('project_modal_transfer')->where('ProjectId', $project_id)->delete();
        $this->db->table('project_rekening')->where('ProjectId', $project_id)->delete();
        $this->db->table('project_keuangan')->where('ProjectId', $project_id)->delete();
        return ['status' => true];
    }

    public function ensure_default_rekening($project_id)
    {
        $count = $this->db->table('project_rekening')
            ->where('ProjectId', (int) $project_id)
            ->countAllResults();

        if ($count === 0) {
            $defaults = ['CV 1', 'CV 2', 'Fauzan'];
            foreach ($defaults as $idx => $name) {
                $this->db->table('project_rekening')->insert([
                    'ProjectId' => (int) $project_id,
                    'RekName' => $name,
                    'RekOrder' => $idx + 1,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    public function get_project_detail_data($project_id)
    {
        $project_id = (int) $project_id;
        $project = $this->db->table('project_keuangan')
            ->where('ProjectId', $project_id)
            ->get()
            ->getRow();

        if (!$project) {
            return ['status' => false, 'message' => 'Project tidak ditemukan'];
        }

        $this->ensure_default_rekening($project_id);

        $rekenings = $this->db->table('project_rekening')
            ->where('ProjectId', $project_id)
            ->orderBy('RekOrder', 'ASC')
            ->orderBy('RekId', 'ASC')
            ->get()
            ->getResult();

        $mutasis = $this->db->table('project_modal_transfer m')
            ->select('m.*, rf.RekName as FromRekName, rt.RekName as ToRekName')
            ->join('project_rekening rf', 'rf.RekId = m.FromRekId', 'left')
            ->join('project_rekening rt', 'rt.RekId = m.ToRekId', 'left')
            ->where('m.ProjectId', $project_id)
            ->orderBy('m.MutasiDate', 'ASC')
            ->orderBy('m.MutasiId', 'ASC')
            ->get()
            ->getResult();

        $expenses = $this->db->table('project_expense e')
            ->select('e.*, r.RekName')
            ->join('project_rekening r', 'r.RekId = e.RekId', 'left')
            ->where('e.ProjectId', $project_id)
            ->orderBy('e.ExpenseDate', 'ASC')
            ->orderBy('e.ExpenseId', 'ASC')
            ->get()
            ->getResult();

        $detailMap = [];
        if (!empty($expenses)) {
            $expIds = array_map(static fn($e) => (int) $e->ExpenseId, $expenses);
            $details = $this->db->table('project_expense_detail')
                ->whereIn('ExpenseId', $expIds)
                ->orderBy('DetailId', 'ASC')
                ->get()
                ->getResult();
            foreach ($details as $d) {
                $detailMap[(int) $d->ExpenseId][] = $d;
            }
        }
        foreach ($expenses as $e) {
            $e->details = $detailMap[(int) $e->ExpenseId] ?? [];
        }

        $progressList = $this->db->table('project_progress')
            ->where('ProjectId', $project_id)
            ->orderBy('ProgressDate', 'DESC')
            ->orderBy('ProgressId', 'DESC')
            ->get()
            ->getResult();

        // Inisialisasi posisi saldo per rekening
        $rekMap = [];
        foreach ($rekenings as $r) {
            $rekMap[(int) $r->RekId] = [
                'RekId' => (int) $r->RekId,
                'RekName' => $r->RekName,
                'modal_masuk' => 0.0,
                'transfer_masuk' => 0.0,
                'transfer_keluar' => 0.0,
                'material' => 0.0,
                'operasional' => 0.0,
                'pekerja' => 0.0,
                'saldo' => 0.0,
            ];
        }

        $totalModal = 0.0;
        $totalTransferMasuk = 0.0;
        $totalTransferKeluar = 0.0;

        foreach ($mutasis as $m) {
            $amt = (float) $m->MutasiAmount;
            $toId = (int) $m->ToRekId;
            $fromId = (int) ($m->FromRekId ?? 0);

            if ($m->MutasiType === 'Modal') {
                $totalModal += $amt;
                if (isset($rekMap[$toId])) {
                    $rekMap[$toId]['modal_masuk'] += $amt;
                }
            } else {
                if (isset($rekMap[$toId])) {
                    $rekMap[$toId]['transfer_masuk'] += $amt;
                    $totalTransferMasuk += $amt;
                }
                if ($fromId > 0 && isset($rekMap[$fromId])) {
                    $rekMap[$fromId]['transfer_keluar'] += $amt;
                    $totalTransferKeluar += $amt;
                }
            }
        }

        $materialList = [];
        $operasionalList = [];
        $pekerjaList = [];
        $totalMaterial = 0.0;
        $totalOperasional = 0.0;
        $totalPekerja = 0.0;

        foreach ($expenses as $e) {
            $amt = (float) $e->ExpenseAmount;
            $rekId = (int) $e->RekId;

            if ($e->ExpenseCategory === 'material') {
                $materialList[] = $e;
                $totalMaterial += $amt;
                if (isset($rekMap[$rekId])) {
                    $rekMap[$rekId]['material'] += $amt;
                }
            } elseif ($e->ExpenseCategory === 'operasional') {
                $operasionalList[] = $e;
                $totalOperasional += $amt;
                if (isset($rekMap[$rekId])) {
                    $rekMap[$rekId]['operasional'] += $amt;
                }
            } elseif ($e->ExpenseCategory === 'pekerja') {
                $pekerjaList[] = $e;
                $totalPekerja += $amt;
                if (isset($rekMap[$rekId])) {
                    $rekMap[$rekId]['pekerja'] += $amt;
                }
            }
        }

        $totalSaldoRekening = 0.0;
        foreach ($rekMap as &$rk) {
            $rk['saldo'] = $rk['modal_masuk'] + $rk['transfer_masuk'] - $rk['transfer_keluar'] - $rk['material'] - $rk['operasional'] - $rk['pekerja'];
            $totalSaldoRekening += $rk['saldo'];
        }
        unset($rk);

        $sisaProyek = $totalModal - ($totalMaterial + $totalOperasional + $totalPekerja);
        $isSynced = abs($sisaProyek - $totalSaldoRekening) < 0.01;

        $avgProgress = 0.0;
        if (count($progressList) > 0) {
            $sumPct = 0.0;
            foreach ($progressList as $pr) {
                $sumPct += (float) $pr->ProgressPct;
            }
            $avgProgress = round($sumPct / count($progressList), 1);
        }

        return [
            'project' => $project,
            'rekenings' => $rekenings,
            'posisi_rekening' => array_values($rekMap),
            'total_proyek' => [
                'modal' => $totalModal,
                'transfer_masuk' => $totalTransferMasuk,
                'transfer_keluar' => $totalTransferKeluar,
                'material' => $totalMaterial,
                'operasional' => $totalOperasional,
                'pekerja' => $totalPekerja,
                'sisa' => $sisaProyek,
                'total_saldo_rekening' => $totalSaldoRekening,
                'is_synced' => $isSynced,
            ],
            'mutasis' => $mutasis,
            'material' => $materialList,
            'operasional' => $operasionalList,
            'pekerja' => $pekerjaList,
            'progress' => $progressList,
            'avg_progress' => $avgProgress,
        ];
    }

    public function save_rekening($project_id, $data)
    {
        $project_id = (int) $project_id;
        $rekId = (int) ($data['RekId'] ?? 0);
        $rekName = trim((string) ($data['RekName'] ?? ''));

        if ($rekName === '') {
            return ['status' => false, 'message' => 'Nama rekening wajib diisi'];
        }

        if ($rekId > 0) {
            $this->db->table('project_rekening')
                ->where('RekId', $rekId)
                ->where('ProjectId', $project_id)
                ->update(['RekName' => $rekName]);
        } else {
            $maxOrder = (int) $this->db->table('project_rekening')
                ->where('ProjectId', $project_id)
                ->countAllResults();
            $this->db->table('project_rekening')->insert([
                'ProjectId' => $project_id,
                'RekName' => $rekName,
                'RekOrder' => $maxOrder + 1,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return ['status' => true];
    }

    public function delete_rekening($project_id, $rek_id)
    {
        $usedMutasi = $this->db->table('project_modal_transfer')
            ->where('ProjectId', (int) $project_id)
            ->groupStart()
                ->where('FromRekId', (int) $rek_id)
                ->orWhere('ToRekId', (int) $rek_id)
            ->groupEnd()
            ->countAllResults();

        $usedExpense = $this->db->table('project_expense')
            ->where('ProjectId', (int) $project_id)
            ->where('RekId', (int) $rek_id)
            ->countAllResults();

        if ($usedMutasi > 0 || $usedExpense > 0) {
            return ['status' => false, 'message' => 'Rekening tidak bisa dihapus karena sudah memiliki transaksi.'];
        }

        $this->db->table('project_rekening')
            ->where('RekId', (int) $rek_id)
            ->where('ProjectId', (int) $project_id)
            ->delete();

        return ['status' => true];
    }

    public function save_mutasi($project_id, $data)
    {
        helper('auth');
        $id = (int) ($data['MutasiId'] ?? 0);
        $type = ($data['MutasiType'] ?? 'Modal') === 'Transfer' ? 'Transfer' : 'Modal';
        $fromRek = $type === 'Transfer' ? (int) ($data['FromRekId'] ?? 0) : null;
        $toRek = (int) ($data['ToRekId'] ?? 0);

        $payload = [
            'ProjectId' => (int) $project_id,
            'MutasiDate' => !empty($data['MutasiDate']) ? $data['MutasiDate'] : date('Y-m-d'),
            'MutasiDesc' => trim((string) ($data['MutasiDesc'] ?? '')),
            'MutasiType' => $type,
            'FromRekId' => $fromRek ?: null,
            'ToRekId' => $toRek,
            'MutasiAmount' => (float) ($data['MutasiAmount'] ?? 0),
        ];

        if (!empty($data['AttachmentPath'])) {
            $payload['AttachmentPath'] = $data['AttachmentPath'];
        } elseif (!empty($data['RemoveAttachment']) && $data['RemoveAttachment'] === '1') {
            $payload['AttachmentPath'] = null;
        }

        if ($id > 0) {
            $this->db->table('project_modal_transfer')->where('MutasiId', $id)->update($payload);
        } else {
            $payload['created_user'] = function_exists('user_id') && user_id() ? (int) user_id() : 0;
            $payload['created_at'] = date('Y-m-d H:i:s');
            $this->db->table('project_modal_transfer')->insert($payload);
        }

        return ['status' => true];
    }

    public function delete_mutasi($id)
    {
        $this->db->table('project_modal_transfer')->where('MutasiId', (int) $id)->delete();
        return ['status' => true];
    }

    public function save_expense($project_id, $data)
    {
        helper('auth');
        $id = (int) ($data['ExpenseId'] ?? 0);
        $cat = in_array($data['ExpenseCategory'] ?? '', ['material', 'operasional', 'pekerja'], true)
            ? $data['ExpenseCategory']
            : 'material';

        $rawDetails = $data['details'] ?? [];
        if (is_string($rawDetails)) {
            $decoded = json_decode($rawDetails, true);
            $rawDetails = is_array($decoded) ? $decoded : [];
        }

        $cleanDetails = [];
        $sumDetails = 0.0;
        if (is_array($rawDetails)) {
            foreach ($rawDetails as $row) {
                $itemName = trim((string) ($row['ItemName'] ?? ''));
                if ($itemName === '') {
                    continue;
                }
                $qty = max(0, (float) ($row['ItemQty'] ?? 1));
                $price = max(0, (float) ($row['ItemPrice'] ?? 0));
                $subtotal = round($qty * $price, 2);
                $sumDetails += $subtotal;
                $cleanDetails[] = [
                    'ItemName' => $itemName,
                    'ItemQty' => $qty,
                    'ItemUnit' => trim((string) ($row['ItemUnit'] ?? '')) ?: null,
                    'ItemPrice' => $price,
                    'ItemSubtotal' => $subtotal,
                ];
            }
        }

        $amount = count($cleanDetails) > 0
            ? $sumDetails
            : (float) ($data['ExpenseAmount'] ?? 0);

        $payload = [
            'ProjectId' => (int) $project_id,
            'ExpenseCategory' => $cat,
            'ExpenseDate' => !empty($data['ExpenseDate']) ? $data['ExpenseDate'] : date('Y-m-d'),
            'ExpenseDesc' => trim((string) ($data['ExpenseDesc'] ?? '')),
            'RekId' => (int) ($data['RekId'] ?? 0),
            'ExpenseAmount' => $amount,
        ];

        if (!empty($data['AttachmentPath'])) {
            $payload['AttachmentPath'] = $data['AttachmentPath'];
        } elseif (!empty($data['RemoveAttachment']) && $data['RemoveAttachment'] === '1') {
            $payload['AttachmentPath'] = null;
        }

        if ($id > 0) {
            $this->db->table('project_expense')->where('ExpenseId', $id)->update($payload);
        } else {
            $payload['created_user'] = function_exists('user_id') && user_id() ? (int) user_id() : 0;
            $payload['created_at'] = date('Y-m-d H:i:s');
            $this->db->table('project_expense')->insert($payload);
            $id = (int) $this->db->insertID();
        }

        $this->db->table('project_expense_detail')->where('ExpenseId', $id)->delete();
        foreach ($cleanDetails as $det) {
            $det['ExpenseId'] = $id;
            $this->db->table('project_expense_detail')->insert($det);
        }

        return ['status' => true, 'ExpenseId' => $id];
    }

    public function delete_expense($id)
    {
        $id = (int) $id;
        $this->db->table('project_expense_detail')->where('ExpenseId', $id)->delete();
        $this->db->table('project_expense')->where('ExpenseId', $id)->delete();
        return ['status' => true];
    }

    public function save_progress($project_id, $data)
    {
        helper('auth');
        $id = (int) ($data['ProgressId'] ?? 0);
        $payload = [
            'ProjectId' => (int) $project_id,
            'ProgressDate' => !empty($data['ProgressDate']) ? $data['ProgressDate'] : date('Y-m-d'),
            'ProgressItem' => trim((string) ($data['ProgressItem'] ?? '')),
            'ProgressPct' => min(100, max(0, (float) ($data['ProgressPct'] ?? 0))),
            'ProgressPic' => trim((string) ($data['ProgressPic'] ?? '')),
            'ProgressNote' => trim((string) ($data['ProgressNote'] ?? '')),
        ];

        if ($id > 0) {
            $this->db->table('project_progress')->where('ProgressId', $id)->update($payload);
        } else {
            $payload['created_user'] = function_exists('user_id') && user_id() ? (int) user_id() : 0;
            $payload['created_at'] = date('Y-m-d H:i:s');
            $this->db->table('project_progress')->insert($payload);
        }

        return ['status' => true];
    }

    public function delete_progress($id)
    {
        $this->db->table('project_progress')->where('ProgressId', (int) $id)->delete();
        return ['status' => true];
    }
}
