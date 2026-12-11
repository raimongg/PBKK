<?php

namespace App\Services;

use App\Models\StockMovementModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;

class StockService
{
    protected BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? Database::connect();
    }

    /**
     * Penyesuaian stok manual oleh Admin (in = restock, out = pengurangan, adjustment = opname).
     *
     * @return array{ok: bool, stock_before?: int, stock_after?: int, error?: string}
     */
    public function adjustStock(
        int $productId,
        string $movementType,
        int $quantity,
        ?string $note,
        int $actorId
    ): array {
        if (! in_array($movementType, ['in', 'out', 'adjustment'], true)) {
            return ['ok' => false, 'error' => 'Jenis mutasi stok tidak valid.'];
        }

        if ($movementType !== 'adjustment' && $quantity < 1) {
            return ['ok' => false, 'error' => 'Jumlah mutasi stok minimal 1 unit.'];
        }

        if ($movementType === 'adjustment' && $quantity < 0) {
            return ['ok' => false, 'error' => 'Target stok opname tidak boleh bernilai negatif.'];
        }

        $this->db->transBegin();

        try {
            $isMysql = stripos($this->db->DBDriver, 'MySQL') !== false;
            if ($isMysql) {
                $product = $this->db->query('SELECT * FROM products WHERE id = ? FOR UPDATE', [$productId])->getRowArray();
            } else {
                $product = $this->db->table('products')->where('id', $productId)->get()->getRowArray();
            }

            if ($product === null) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Produk tidak ditemukan.'];
            }

            $before = (int) $product['stock'];
            $after  = match ($movementType) {
                'in'         => $before + $quantity,
                'out'        => $before - $quantity,
                'adjustment' => $quantity,
            };

            if ($after < 0) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Pengurangan stok melebihi stok tersedia (' . $before . ' unit).'];
            }

            $delta = $after - $before;
            if ($delta === 0) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Stok akhir sama dengan stok saat ini (' . $before . ' unit).'];
            }

            $now = date('Y-m-d H:i:s');
            $this->db->table('products')->where('id', $productId)->update([
                'stock'      => $after,
                'updated_at' => $now,
            ]);

            $defaultNote = match ($movementType) {
                'in'         => 'Penambahan stok (restock) oleh administrator.',
                'out'        => 'Pengurangan stok manual oleh administrator.',
                'adjustment' => 'Penyesuaian stok opname oleh administrator.',
            };

            (new StockMovementModel())->insert([
                'product_id'      => $productId,
                'order_id'        => null,
                'movement_type'   => $movementType,
                'quantity_change' => $delta,
                'stock_before'    => $before,
                'stock_after'     => $after,
                'note'            => $note !== null && trim($note) !== '' ? trim($note) : $defaultNote,
                'created_by'      => $actorId,
                'created_at'      => $now,
            ]);

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Gagal menyimpan perubahan stok.'];
            }

            $this->db->transCommit();

            return [
                'ok'           => true,
                'stock_before' => $before,
                'stock_after'  => $after,
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Terjadi kesalahan saat memperbarui stok produk.'];
        }
    }

    /**
     * Catat mutasi stok dari proses transaksi pesanan (dipanggil di dalam DB transaction OrderService).
     */
    public function logOrderMovement(
        int $productId,
        int $orderId,
        string $movementType,
        int $stockBefore,
        int $stockAfter,
        ?int $actorId,
        string $note
    ): void {
        if (! $this->db->tableExists('stock_movements')) {
            return;
        }

        (new StockMovementModel())->insert([
            'product_id'      => $productId,
            'order_id'        => $orderId,
            'movement_type'   => $movementType,
            'quantity_change' => $stockAfter - $stockBefore,
            'stock_before'    => $stockBefore,
            'stock_after'     => $stockAfter,
            'note'            => $note,
            'created_by'      => $actorId,
            'created_at'      => date('Y-m-d H:i:s'),
        ]);
    }
}
