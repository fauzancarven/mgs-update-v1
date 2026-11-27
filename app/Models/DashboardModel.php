<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;

/**
 * Data dashboard dari data penjualan nyata: invoice, pembayaran, penawaran, pengiriman.
 *  - Penjualan = jumlah Grand Total invoice (tidak termasuk yang dibatalkan, InvStatus 3).
 *  - Pembayaran masuk = pembayaran invoice yang benar-benar diterima (PaymentDoc 1; proforma = 2 tidak dihitung).
 * Nilai uang berupa rupiah (integer).
 */
class DashboardModel
{
    public const PERIODE = ['yearly', 'monthly', 'weekly', 'today'];

    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
    }

    private const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    /**
     * Grafik dan ringkasan satu periode.
     * @return array{periode:string,label:string,kategori:array,penjualan:array,pembayaran:array,
     *               total_penjualan:int,total_pembayaran:int,total_order:int}
     */
    public function periode(string $periode, ?\DateTimeInterface $now = null): array
    {
        $now = $now ?? new \DateTimeImmutable('now');
        if (!in_array($periode, self::PERIODE, true)) {
            $periode = 'yearly';
        }
        $y = (int) $now->format('Y');
        $m = (int) $now->format('n');

        switch ($periode) {
            case 'monthly':
                $dari = $now->format('Y-m-01');
                $sampai = $now->format('Y-m-t');
                $hari = (int) $now->format('t');
                $kunci = $kategori = [];
                for ($d = 1; $d <= $hari; $d++) {
                    $kunci[] = sprintf('%04d-%02d-%02d', $y, $m, $d);
                    $kategori[] = (string) $d;
                }
                $label = self::BULAN[$m - 1] . ' ' . $y;
                $grup = 'DATE_FORMAT(%s, "%%Y-%%m-%%d")';
                break;
            case 'weekly':
                $kunci = $kategori = [];
                for ($i = 6; $i >= 0; $i--) {
                    $t = (new \DateTimeImmutable($now->format('Y-m-d')))->modify("-$i day");
                    $kunci[] = $t->format('Y-m-d');
                    $kategori[] = $t->format('d/m');
                }
                $dari = $kunci[0];
                $sampai = $kunci[6];
                $label = '7 hari terakhir';
                $grup = 'DATE_FORMAT(%s, "%%Y-%%m-%%d")';
                break;
            case 'today':
                $dari = $sampai = $now->format('Y-m-d');
                $kunci = $kategori = [];
                for ($h = 0; $h < 24; $h++) {
                    $kunci[] = sprintf('%02d', $h);
                    $kategori[] = sprintf('%02d:00', $h);
                }
                $label = 'Hari ini';
                $grup = null; // per jam, pakai created_at
                break;
            default:
                $dari = $y . '-01-01';
                $sampai = $y . '-12-31';
                $kunci = $kategori = [];
                for ($b = 1; $b <= 12; $b++) {
                    $kunci[] = sprintf('%04d-%02d', $y, $b);
                    $kategori[] = self::BULAN[$b - 1];
                }
                $label = 'Tahun ' . $y;
                $grup = 'DATE_FORMAT(%s, "%%Y-%%m")';
        }

        if ($periode === 'today') {
            $rowsJ = $this->db->query(
                'SELECT DATE_FORMAT(created_at, "%H") AS k, COALESCE(SUM(InvGrandTotal),0) AS v, COUNT(*) AS n
                 FROM invoice WHERE InvStatus <> 3 AND InvDate = ? GROUP BY k', [$dari]
            )->getResultArray();
            $rowsB = $this->db->query(
                'SELECT DATE_FORMAT(created_at, "%H") AS k, COALESCE(SUM(PaymentTotal),0) AS v
                 FROM payment WHERE PaymentRefType = "Invoice" AND PaymentDoc = 1 AND PaymentDate = ? GROUP BY k', [$dari]
            )->getResultArray();
        } else {
            $rowsJ = $this->db->query(
                'SELECT ' . sprintf($grup, 'InvDate') . ' AS k, COALESCE(SUM(InvGrandTotal),0) AS v, COUNT(*) AS n
                 FROM invoice WHERE InvStatus <> 3 AND InvDate BETWEEN ? AND ? GROUP BY k', [$dari, $sampai]
            )->getResultArray();
            $rowsB = $this->db->query(
                'SELECT ' . sprintf($grup, 'PaymentDate') . ' AS k, COALESCE(SUM(PaymentTotal),0) AS v
                 FROM payment WHERE PaymentRefType = "Invoice" AND PaymentDoc = 1 AND PaymentDate BETWEEN ? AND ? GROUP BY k', [$dari, $sampai]
            )->getResultArray();
        }

        $pj = array_fill_keys($kunci, 0);
        $pb = array_fill_keys($kunci, 0);
        $order = 0;
        foreach ($rowsJ as $r) {
            if (isset($pj[$r['k']])) {
                $pj[$r['k']] = (int) $r['v'];
            }
            $order += (int) $r['n'];
        }
        foreach ($rowsB as $r) {
            if (isset($pb[$r['k']])) {
                $pb[$r['k']] = (int) $r['v'];
            }
        }

        return [
            'periode'          => $periode,
            'label'            => $label,
            'kategori'         => $kategori,
            'penjualan'        => array_values($pj),
            'pembayaran'       => array_values($pb),
            'total_penjualan'  => array_sum($pj),
            'total_pembayaran' => array_sum($pb),
            'total_order'      => $order,
        ];
    }

    /** Jumlah produk dan customer (tidak bergantung periode). */
    public function master(): array
    {
        return [
            'produk'   => (int) $this->db->table('produk')->countAllResults(),
            'customer' => (int) $this->db->table('customer')->countAllResults(),
        ];
    }

    /** Bersihkan teks dari HTML (<br>, <sup>, dst), rapikan spasi, dan batasi panjangnya. */
    private function bersih(string $t, int $maks = 45): string
    {
        $t = preg_replace('~<\s*(br|/p|/div|/li)\s*/?>~i', ' ', $t);
        $t = html_entity_decode(strip_tags((string) $t), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $t = trim(preg_replace('/\s+/u', ' ', $t));
        return mb_strlen($t) > $maks ? rtrim(mb_substr($t, 0, $maks - 1)) . '…' : $t;
    }

    /** Ringkas item sebuah dokumen: "Produk A +2 lainnya" dan total qty. */
    private function itemRingkas(string $tabel, string $refKol, string $textKol, string $qtyKol, array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $rows = $this->db->table($tabel)->select("$refKol AS ref, $textKol AS teks, $qtyKol AS qty")
            ->whereIn($refKol, $ids)->orderBy($refKol)->get()->getResultArray();
        $out = [];
        foreach ($rows as $r) {
            $k = (int) $r['ref'];
            $out[$k] ??= ['pertama' => $this->bersih((string) $r['teks']), 'jumlah' => 0, 'qty' => 0.0];
            $out[$k]['jumlah']++;
            $out[$k]['qty'] += (float) $r['qty'];
        }
        foreach ($out as &$o) {
            $o['teks'] = $o['pertama'] . ($o['jumlah'] > 1 ? ' +' . ($o['jumlah'] - 1) . ' lainnya' : '');
        }
        return $out;
    }

    /**
     * Kelompokkan dokumen per customer (CustomerId bila ada, selain itu nama tanpa beda huruf besar/kecil).
     * Dokumen sudah terurut terbaru dulu, jadi kelompok juga terurut menurut dokumen terbarunya.
     * @return array<int,array{nama:string,jumlah:int,total:int,terbaru:string,docs:array}>
     */
    private function kelompokkan(array $rows, string $kolNama, string $kolId, string $kolTotal, string $kolTgl, int $maksGrup): array
    {
        $grup = [];
        foreach ($rows as $r) {
            $nama = trim((string) $r[$kolNama]);
            $key = ((int) $r[$kolId] > 0) ? 'c' . (int) $r[$kolId] : 'n' . mb_strtolower($nama);
            if (!isset($grup[$key])) {
                if (count($grup) >= $maksGrup) {
                    continue; // hanya kelompok teratas yang ditampilkan
                }
                $grup[$key] = ['nama' => $nama, 'jumlah' => 0, 'total' => 0, 'terbaru' => (string) $r[$kolTgl], 'docs' => []];
            }
            $grup[$key]['jumlah']++;
            $grup[$key]['total'] += (int) $r[$kolTotal];
            $grup[$key]['docs'][] = $r;
        }
        return array_values($grup);
    }

    /** Penawaran yang masih berjalan (New / Proses), dikelompokkan per customer. */
    public function penawaranAktif(int $maksGrup = 5): array
    {
        $rows = $this->db->table('penawaran')
            ->select('SphId, SphCode, SphDate, CustomerId, SphCustName, SphGrandTotal, SphStatus')
            ->whereIn('SphStatus', [0, 1])->orderBy('SphDate', 'DESC')->orderBy('SphId', 'DESC')
            ->limit(300)->get()->getResultArray();
        $grup = $this->kelompokkan($rows, 'SphCustName', 'CustomerId', 'SphGrandTotal', 'SphDate', $maksGrup);
        $ids = [];
        foreach ($grup as $g) {
            $ids = array_merge($ids, array_column($g['docs'], 'SphId'));
        }
        $item = $this->itemRingkas('penawaran_detail', 'SphDetailRef', 'SphDetailText', 'SphDetailQty', $ids);
        foreach ($grup as &$g) {
            $g['new'] = $g['proses'] = 0;
            foreach ($g['docs'] as &$r) {
                $i = $item[(int) $r['SphId']] ?? null;
                $r['items'] = $i['teks'] ?? '-';
                $r['qty'] = $i['qty'] ?? 0;
                ((int) $r['SphStatus'] === 1) ? $g['proses']++ : $g['new']++;
            }
            unset($r);
        }
        return $grup;
    }

    /** Invoice yang masih berjalan (New / Proses), dikelompokkan per customer, beserta status pembayarannya. */
    public function penjualanAktif(int $maksGrup = 5): array
    {
        $rows = $this->db->query(
            'SELECT i.InvId, i.InvCode, i.InvDate, i.CustomerId, i.InvCustName, i.InvGrandTotal, i.InvStatus,
                    COALESCE((SELECT SUM(p.PaymentTotal) FROM payment p
                              WHERE p.PaymentRefType = "Invoice" AND p.PaymentRef = i.InvId AND p.PaymentDoc = 1), 0) AS dibayar
             FROM invoice i WHERE i.InvStatus IN (0, 1)
             ORDER BY i.InvDate DESC, i.InvId DESC LIMIT 300'
        )->getResultArray();
        $grup = $this->kelompokkan($rows, 'InvCustName', 'CustomerId', 'InvGrandTotal', 'InvDate', $maksGrup);
        $ids = [];
        foreach ($grup as $g) {
            $ids = array_merge($ids, array_column($g['docs'], 'InvId'));
        }
        $item = $this->itemRingkas('invoice_detail', 'InvDetailRef', 'InvDetailText', 'InvDetailQty', $ids);
        foreach ($grup as &$g) {
            $g['dibayar'] = 0;
            foreach ($g['docs'] as &$r) {
                $i = $item[(int) $r['InvId']] ?? null;
                $r['items'] = $i['teks'] ?? '-';
                $r['qty'] = $i['qty'] ?? 0;
                $grand = (int) $r['InvGrandTotal'];
                $bayar = (int) $r['dibayar'];
                $r['bayar_status'] = $grand > 0 && $bayar >= $grand ? 'lunas' : ($bayar > 0 ? 'sebagian' : 'belum');
                $g['dibayar'] += $bayar;
            }
            unset($r);
            $g['bayar_status'] = ($g['total'] > 0 && $g['dibayar'] >= $g['total']) ? 'lunas' : ($g['dibayar'] > 0 ? 'sebagian' : 'belum');
        }
        return $grup;
    }

    /** Pengiriman yang belum selesai: yang akan datang lebih dulu, lalu yang terlambat. */
    public function jadwalPengiriman(int $limit = 5): array
    {
        return $this->db->query(
            'SELECT d.DeliveryId, d.DeliveryCode, d.DeliveryDate, d.DeliveryToName, d.DeliveryArmada, d.DeliveryStatus,
                    (d.DeliveryDate < CURDATE()) AS terlambat
             FROM delivery d WHERE d.DeliveryStatus IN (0, 1) AND d.DeliveryDate <> "0000-00-00"
             ORDER BY terlambat ASC, CASE WHEN d.DeliveryDate >= CURDATE() THEN d.DeliveryDate END ASC, d.DeliveryDate DESC
             LIMIT ' . (int) $limit
        )->getResultArray();
    }

    /** Invoice dengan sisa tagihan terbesar. */
    public function sisaPembayaran(int $limit = 5): array
    {
        $rows = $this->db->query(
            'SELECT x.* FROM (
                SELECT i.InvId, i.InvCode, i.InvCustName, i.InvDate, i.InvGrandTotal,
                       COALESCE((SELECT SUM(p.PaymentTotal) FROM payment p
                                 WHERE p.PaymentRefType = "Invoice" AND p.PaymentRef = i.InvId AND p.PaymentDoc = 1), 0) AS dibayar
                FROM invoice i WHERE i.InvStatus <> 3 AND i.InvGrandTotal > 0) x
             WHERE x.InvGrandTotal > x.dibayar
             ORDER BY (x.InvGrandTotal - x.dibayar) DESC LIMIT ' . (int) $limit
        )->getResultArray();
        foreach ($rows as &$r) {
            $r['sisa'] = (int) $r['InvGrandTotal'] - (int) $r['dibayar'];
            $r['persen'] = (int) round(((int) $r['dibayar'] / max(1, (int) $r['InvGrandTotal'])) * 100);
        }
        return $rows;
    }

    /** Total sisa tagihan semua invoice aktif. */
    public function totalPiutang(): int
    {
        return (int) $this->db->query(
            'SELECT COALESCE(SUM(GREATEST(i.InvGrandTotal - COALESCE((SELECT SUM(p.PaymentTotal) FROM payment p
                    WHERE p.PaymentRefType = "Invoice" AND p.PaymentRef = i.InvId AND p.PaymentDoc = 1), 0), 0)), 0) AS t
             FROM invoice i WHERE i.InvStatus <> 3'
        )->getRow('t');
    }
}