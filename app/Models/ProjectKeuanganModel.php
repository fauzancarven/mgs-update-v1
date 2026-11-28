<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectKeuanganModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'project_keuangan';
    protected $primaryKey = 'ProjectId';

    public function get_project_list($search = '', $page = 1, $perPage = 10, $status = '')
    {
        $page = max(1, (int) $page);
        $offset = ($page - 1) * $perPage;

        // Ringkasan per baris daftar: modal, pengeluaran, dan rata-rata progres lapangan.
        $builder = $this->db->table('project_keuangan p')
            ->select('p.*'
                . ", (SELECT COALESCE(SUM(m.MutasiAmount), 0) FROM project_modal_transfer m WHERE m.ProjectId = p.ProjectId AND m.MutasiType = 'Modal') AS TotalModal"
                . ', (SELECT COALESCE(SUM(e.ExpenseAmount), 0) FROM project_expense e WHERE e.ProjectId = p.ProjectId) AS TotalExpense'
                . ', COALESCE((SELECT CASE WHEN o.ContractQty > 0 THEN LEAST(100, o.TotalProgress / o.ContractQty * 100) ELSE NULL END FROM project_keu_opname o WHERE o.ProjectId = p.ProjectId ORDER BY o.OpnameNo DESC, o.OpnameId DESC LIMIT 1), (SELECT COALESCE(AVG(g.ProgressPct), 0) FROM project_progress g WHERE g.ProjectId = p.ProjectId)) AS AvgProgress',
                false);

        if ($status !== '') {
            $builder->where('p.ProjectStatus', $status);
        }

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
        foreach ($this->db->table('project_keu_opname')->select('OpnameId')->where('ProjectId', $project_id)->get()->getResultArray() as $o) {
            $this->delete_opname($o['OpnameId']);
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
            'avg_progress' => $this->opname_effective_progress($project_id, $avgProgress),
            'opnames' => $this->get_opname_list($project_id),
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

    // ======================= OPNAME PEKERJAAN =======================

    private function opname_effective_progress($project_id, $fallback)
    {
        $o = $this->db->table('project_keu_opname')
            ->where('ProjectId', (int) $project_id)
            ->orderBy('OpnameNo', 'DESC')->orderBy('OpnameId', 'DESC')
            ->get(1)->getRowArray();
        if ($o && (float) $o['ContractQty'] > 0) {
            return round(min(100, (float) $o['TotalProgress'] / (float) $o['ContractQty'] * 100), 1);
        }
        return $fallback;
    }

    /** Daftar opname project beserta bidang & foto (urut Opname 1,2,...). */
    public function get_opname_list($project_id)
    {
        $rows = $this->db->table('project_keu_opname')
            ->where('ProjectId', (int) $project_id)
            ->orderBy('OpnameNo', 'ASC')->orderBy('OpnameId', 'ASC')
            ->get()->getResultArray();
        if (empty($rows)) {
            return [];
        }
        $ids = array_column($rows, 'OpnameId');
        $items = $this->db->table('project_keu_opname_item')->whereIn('OpnameId', $ids)
            ->orderBy('ItemOrder', 'ASC')->orderBy('ItemId', 'ASC')->get()->getResultArray();
        $photos = $this->db->table('project_keu_opname_photo')->whereIn('OpnameId', $ids)
            ->orderBy('PhotoId', 'ASC')->get()->getResultArray();
        $itemsBy = [];
        foreach ($items as $it) {
            $itemsBy[$it['OpnameId']][] = $it;
        }
        $photosBy = [];
        foreach ($photos as $ph) {
            $photosBy[$ph['OpnameId']][] = $ph;
        }
        $prevProgress = 0.0;
        foreach ($rows as &$r) {
            $r['items'] = $itemsBy[$r['OpnameId']] ?? [];
            $r['photos'] = $photosBy[$r['OpnameId']] ?? [];
            $cq = (float) $r['ContractQty'];
            $r['ProgressPct'] = $cq > 0 ? round(min(100, (float) $r['TotalProgress'] / $cq * 100), 2) : 0;
            $r['PrevProgress'] = $prevProgress;
            $r['ThisPeriod'] = max(0, (float) $r['TotalProgress'] - $prevProgress);
            $r['ThisValue'] = round($r['ThisPeriod'] * (float) $r['UnitPrice'], 2);
            $r['CumValue'] = round((float) $r['TotalProgress'] * (float) $r['UnitPrice'], 2);
            $prevProgress = (float) $r['TotalProgress'];
        }
        unset($r);
        return $rows;
    }

    public function get_opname($opname_id)
    {
        $o = $this->db->table('project_keu_opname')->where('OpnameId', (int) $opname_id)->get()->getRowArray();
        if (!$o) {
            return null;
        }
        foreach ($this->get_opname_list($o['ProjectId']) as $r) {
            if ((int) $r['OpnameId'] === (int) $o['OpnameId']) {
                return $r;
            }
        }
        return null;
    }

    /**
     * Simpan opname + seluruh bidang dalam satu kali kirim.
     * $data['items'] = JSON array of [ItemId?, GroupName, ItemName, Length, Height, Stage1Done, Stage2Done, Remark]
     */
    public function save_opname($project_id, $data)
    {
        helper('auth');
        $project_id = (int) $project_id;
        $id = (int) ($data['OpnameId'] ?? 0);
        $w1 = min(100, max(0, (float) ($data['Stage1Weight'] ?? 80)));
        $w2 = min(100, max(0, (float) ($data['Stage2Weight'] ?? (100 - $w1))));
        if (abs($w1 + $w2 - 100) > 0.01) {
            return ['status' => false, 'message' => 'Total bobot tahap harus 100%.'];
        }
        $title = trim((string) ($data['OpnameTitle'] ?? ''));
        if ($title === '') {
            return ['status' => false, 'message' => 'Judul pekerjaan opname wajib diisi.'];
        }
        $payload = [
            'ProjectId' => $project_id,
            'OpnameDate' => !empty($data['OpnameDate']) ? $data['OpnameDate'] : date('Y-m-d'),
            'OpnameTitle' => $title,
            'PeriodeLabel' => trim((string) ($data['PeriodeLabel'] ?? '')),
            'UnitName' => trim((string) ($data['UnitName'] ?? 'm2')) ?: 'm2',
            'ContractQty' => max(0, (float) ($data['ContractQty'] ?? 0)),
            'UnitPrice' => max(0, (float) ($data['UnitPrice'] ?? 0)),
            'Stage1Name' => trim((string) ($data['Stage1Name'] ?? 'Pasang Bata')) ?: 'Tahap 1',
            'Stage1Weight' => $w1,
            'Stage2Name' => trim((string) ($data['Stage2Name'] ?? 'Finishing')) ?: 'Tahap 2',
            'Stage2Weight' => $w2,
            'PelaksanaName' => trim((string) ($data['PelaksanaName'] ?? '')),
            'PengawasName' => trim((string) ($data['PengawasName'] ?? '')),
            'PemberiTugasName' => trim((string) ($data['PemberiTugasName'] ?? '')),
            'OpnameNote' => trim((string) ($data['OpnameNote'] ?? '')),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $items = $data['items'] ?? [];
        if (is_string($items)) {
            $items = json_decode($items, true) ?: [];
        }

        $this->db->transStart();
        if ($id > 0) {
            $this->db->table('project_keu_opname')->where('OpnameId', $id)->update($payload);
        } else {
            $max = $this->db->table('project_keu_opname')->selectMax('OpnameNo', 'm')
                ->where('ProjectId', $project_id)->get()->getRowArray();
            $payload['OpnameNo'] = (int) ($max['m'] ?? 0) + 1;
            $payload['created_user'] = function_exists('user_id') && user_id() ? (int) user_id() : 0;
            $payload['created_at'] = date('Y-m-d H:i:s');
            $this->db->table('project_keu_opname')->insert($payload);
            $id = (int) $this->db->insertID();
        }

        $keep = [];
        $order = 0;
        $totalVol = 0.0;
        $totalProg = 0.0;
        foreach ($items as $it) {
            $name = trim((string) ($it['ItemName'] ?? ''));
            if ($name === '') {
                continue;
            }
            $len = max(0, (float) ($it['Length'] ?? 0));
            $hei = max(0, (float) ($it['Height'] ?? 0));
            $vol = round($len * $hei, 3);
            $s1 = !empty($it['Stage1Done']) ? 1 : 0;
            $s2 = !empty($it['Stage2Done']) ? 1 : 0;
            $prog = round($vol * (($s1 ? $w1 : 0) + ($s2 ? $w2 : 0)) / 100, 3);
            $row = [
                'OpnameId' => $id,
                'ItemOrder' => ++$order,
                'GroupName' => trim((string) ($it['GroupName'] ?? '')),
                'ItemName' => $name,
                'Length' => $len,
                'Height' => $hei,
                'Volume' => $vol,
                'Stage1Done' => $s1,
                'Stage2Done' => $s2,
                'ProgressQty' => $prog,
                'Remark' => trim((string) ($it['Remark'] ?? '')),
            ];
            $iid = (int) ($it['ItemId'] ?? 0);
            $exists = $iid > 0 && $this->db->table('project_keu_opname_item')
                ->where('ItemId', $iid)->where('OpnameId', $id)->countAllResults() > 0;
            if ($exists) {
                $this->db->table('project_keu_opname_item')->where('ItemId', $iid)->update($row);
            } else {
                $this->db->table('project_keu_opname_item')->insert($row);
                $iid = (int) $this->db->insertID();
            }
            $keep[] = $iid;
            $totalVol += $vol;
            $totalProg += $prog;
        }

        // bidang yang dihapus dari form: hapus beserta fotonya
        $old = $this->db->table('project_keu_opname_item')->select('ItemId')->where('OpnameId', $id)->get()->getResultArray();
        foreach ($old as $o) {
            if (!in_array((int) $o['ItemId'], $keep, true)) {
                $this->delete_opname_photos(['ItemId' => (int) $o['ItemId']]);
                $this->db->table('project_keu_opname_item')->where('ItemId', (int) $o['ItemId'])->delete();
            }
        }

        $this->db->table('project_keu_opname')->where('OpnameId', $id)->update([
            'TotalVolume' => round($totalVol, 3),
            'TotalProgress' => round($totalProg, 3),
        ]);
        $this->db->transComplete();

        return ['status' => $this->db->transStatus() !== false, 'OpnameId' => $id];
    }

    private function delete_opname_photos(array $where)
    {
        $rows = $this->db->table('project_keu_opname_photo')->where($where)->get()->getResultArray();
        foreach ($rows as $r) {
            $f = FCPATH . $r['FilePath'];
            if (is_file($f)) {
                @unlink($f);
            }
        }
        $this->db->table('project_keu_opname_photo')->where($where)->delete();
    }

    public function delete_opname($id)
    {
        $id = (int) $id;
        $this->delete_opname_photos(['OpnameId' => $id]);
        $this->db->table('project_keu_opname_item')->where('OpnameId', $id)->delete();
        $this->db->table('project_keu_opname')->where('OpnameId', $id)->delete();
        return ['status' => true];
    }

    /** Bidang dari opname sebelumnya (tanpa foto) untuk disalin ke form opname baru. */
    public function previous_opname_items($project_id, $before_no)
    {
        $prev = $this->db->table('project_keu_opname')
            ->where('ProjectId', (int) $project_id)->where('OpnameNo <', (int) $before_no)
            ->orderBy('OpnameNo', 'DESC')->get(1)->getRowArray();
        if (!$prev) {
            return ['status' => false, 'message' => 'Belum ada opname sebelumnya.'];
        }
        return ['status' => true, 'items' => $this->db->table('project_keu_opname_item')
            ->where('OpnameId', $prev['OpnameId'])->orderBy('ItemOrder')->get()->getResultArray()];
    }

    public function add_opname_photo($opname_id, $item_id, $caption, $path)
    {
        helper('auth');
        $this->db->table('project_keu_opname_photo')->insert([
            'OpnameId' => (int) $opname_id,
            'ItemId' => $item_id ? (int) $item_id : null,
            'Caption' => trim((string) $caption),
            'FilePath' => $path,
            'created_user' => function_exists('user_id') && user_id() ? (int) user_id() : 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        return ['status' => true, 'PhotoId' => (int) $this->db->insertID()];
    }

    public function delete_opname_photo($id)
    {
        $this->delete_opname_photos(['PhotoId' => (int) $id]);
        return ['status' => true];
    }
}