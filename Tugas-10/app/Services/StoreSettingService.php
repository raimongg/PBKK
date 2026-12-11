<?php

namespace App\Services;

use App\Models\StoreSettingModel;
use Config\Database;
use Config\ShopEase;

class StoreSettingService
{
    /** @var array<string, string>|null */
    private static ?array $cache = null;

    public static function clearCache(): void
    {
        self::$cache = null;
    }

    /**
     * Nilai bawaan pengaturan toko (fallback aman jika tabel kosong).
     *
     * @return array<string, string>
     */
    public function defaults(): array
    {
        $cfg   = config(ShopEase::class);
        $bank1 = $cfg->bankAccounts[0] ?? ['bank' => 'Bank BCA', 'account_number' => '1234-567-890', 'account_name' => 'PT ShopEase Nusantara'];
        $bank2 = $cfg->bankAccounts[1] ?? ['bank' => 'Bank Mandiri', 'account_number' => '1400-0987-65432', 'account_name' => 'PT ShopEase Nusantara'];

        return [
            'store_name'            => $cfg->storeName,
            'store_tagline'         => $cfg->storeTagline,
            'store_email'           => $cfg->storeEmail,
            'store_phone'           => $cfg->storePhone,
            'store_address'         => 'Jl. Teknik Kimia No. 10, Sukolilo, Surabaya 60111',
            'low_stock_threshold'   => '10',
            'shipping_hemat'        => (string) (int) ($cfg->shippingOptions['hemat']['cost'] ?? 10000),
            'shipping_reguler'      => (string) (int) ($cfg->shippingOptions['reguler']['cost'] ?? 15000),
            'shipping_ekspres'      => (string) (int) ($cfg->shippingOptions['ekspres']['cost'] ?? 30000),
            'bank_primary_name'     => (string) $bank1['bank'],
            'bank_primary_number'   => (string) $bank1['account_number'],
            'bank_primary_holder'   => (string) $bank1['account_name'],
            'bank_secondary_name'   => (string) $bank2['bank'],
            'bank_secondary_number' => (string) $bank2['account_number'],
            'bank_secondary_holder' => (string) $bank2['account_name'],
        ];
    }

    /**
     * Ambil seluruh pengaturan toko (merge default + nilai dari tabel store_settings).
     *
     * @return array<string, string>
     */
    public function all(bool $fresh = false): array
    {
        if (! $fresh && self::$cache !== null) {
            return self::$cache;
        }

        $settings = $this->defaults();

        try {
            $db = Database::connect();
            if ($db->tableExists('store_settings')) {
                $rows = $db->table('store_settings')->get()->getResultArray();
                foreach ($rows as $row) {
                    $key = (string) $row['setting_key'];
                    if (array_key_exists($key, $settings) && $row['setting_value'] !== null) {
                        $settings[$key] = (string) $row['setting_value'];
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke nilai default bila tabel belum dimigrasi
        }

        self::$cache = $settings;

        return $settings;
    }

    public function get(string $key, ?string $default = null): string
    {
        $all = $this->all();

        return $all[$key] ?? (string) ($default ?? '');
    }

    public function getLowStockThreshold(): int
    {
        return max(1, (int) $this->get('low_stock_threshold', '10'));
    }

    /**
     * Opsi pengiriman dengan tarif dinamis dari store_settings.
     *
     * @return array<string, array{code: string, label: string, eta: string, cost: float}>
     */
    public function getShippingOptions(): array
    {
        $base = config(ShopEase::class)->shippingOptions;
        $all  = $this->all();

        $base['hemat']['cost']   = round(max(0.0, (float) $all['shipping_hemat']), 2);
        $base['reguler']['cost'] = round(max(0.0, (float) $all['shipping_reguler']), 2);
        $base['ekspres']['cost'] = round(max(0.0, (float) $all['shipping_ekspres']), 2);

        return $base;
    }

    /**
     * Daftar rekening transfer manual aktif dari store_settings.
     *
     * @return list<array{bank: string, account_number: string, account_name: string}>
     */
    public function getBankAccounts(): array
    {
        $all      = $this->all();
        $accounts = [];

        if (trim($all['bank_primary_name']) !== '' && trim($all['bank_primary_number']) !== '') {
            $accounts[] = [
                'bank'           => trim($all['bank_primary_name']),
                'account_number' => trim($all['bank_primary_number']),
                'account_name'   => trim($all['bank_primary_holder']),
            ];
        }

        if (trim($all['bank_secondary_name']) !== '' && trim($all['bank_secondary_number']) !== '') {
            $accounts[] = [
                'bank'           => trim($all['bank_secondary_name']),
                'account_number' => trim($all['bank_secondary_number']),
                'account_name'   => trim($all['bank_secondary_holder']),
            ];
        }

        return $accounts;
    }

    /**
     * Simpan perubahan pengaturan toko secara atomik.
     *
     * @param array<string, mixed> $input
     */
    public function saveSettings(array $input, int $adminId): void
    {
        $allowedKeys = array_keys($this->defaults());
        $model       = new StoreSettingModel();
        $now         = date('Y-m-d H:i:s');

        foreach ($allowedKeys as $key) {
            if (! array_key_exists($key, $input)) {
                continue;
            }
            $value    = trim((string) $input[$key]);
            $existing = $model->where('setting_key', $key)->first();

            if ($existing !== null) {
                $model->update($existing['id'], [
                    'setting_value' => $value,
                    'updated_by'    => $adminId,
                    'updated_at'    => $now,
                ]);
            } else {
                $model->insert([
                    'setting_key'   => $key,
                    'setting_value' => $value,
                    'updated_by'    => $adminId,
                    'updated_at'    => $now,
                ]);
            }
        }

        self::clearCache();
    }
}
