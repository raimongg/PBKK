<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class ShopEase extends BaseConfig
{
    public string $storeName = 'ShopEase';
    public string $storeTagline = 'Belanja Online Mudah, Aman, dan Terstruktur';
    public string $storeEmail = 'support@shopease.test';
    public string $storePhone = '0812-3456-7890';

    /**
     * Pilihan layanan pengiriman dengan tarif tetap (Rupiah).
     *
     * @var array<string, array{code: string, label: string, eta: string, cost: float}>
     */
    public array $shippingOptions = [
        'hemat' => [
            'code'  => 'hemat',
            'label' => 'Hemat (Ekonomi)',
            'eta'   => '4–6 hari kerja',
            'cost'  => 10000.00,
        ],
        'reguler' => [
            'code'  => 'reguler',
            'label' => 'Reguler',
            'eta'   => '2–4 hari kerja',
            'cost'  => 15000.00,
        ],
        'ekspres' => [
            'code'  => 'ekspres',
            'label' => 'Ekspres (Prioritas)',
            'eta'   => '1–2 hari kerja',
            'cost'  => 30000.00,
        ],
    ];

    /**
     * Daftar rekening tujuan transfer manual untuk instruksi pembayaran.
     *
     * @var list<array{bank: string, account_number: string, account_name: string}>
     */
    public array $bankAccounts = [
        [
            'bank'           => 'Bank BCA',
            'account_number' => '1234-567-890',
            'account_name'   => 'PT ShopEase Nusantara (Demo)',
        ],
        [
            'bank'           => 'Bank Mandiri',
            'account_number' => '1400-0987-65432',
            'account_name'   => 'PT ShopEase Nusantara (Demo)',
        ],
    ];

    /**
     * Transisi status pesanan yang sah (divalidasi di backend sesuai PRD Bagian 9).
     *
     * @var array<string, list<string>>
     */
    public array $orderTransitions = [
        'pending_payment'      => ['waiting_verification', 'cancelled'],
        'waiting_verification' => ['processing', 'pending_payment', 'cancelled'],
        'processing'           => ['shipped', 'cancelled'],
        'shipped'              => ['completed'],
        'completed'            => [],
        'cancelled'            => [],
    ];

    /**
     * Daftar kurir umum untuk input pengiriman oleh Admin/Operator.
     *
     * @var list<string>
     */
    public array $couriers = [
        'JNE',
        'J&T Express',
        'SiCepat',
        'AnterAja',
        'Pos Indonesia',
        'Kurir Toko',
    ];
}
