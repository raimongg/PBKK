<?php

use App\Models\CartModel;

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount): string
    {
        return 'Rp ' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}

if (! function_exists('order_status_meta')) {
    function order_status_meta(string $status): array
    {
        return match ($status) {
            'menunggu'   => ['label' => 'Menunggu', 'class' => 'fo-badge fo-badge-warning', 'icon' => 'ti-clock'],
            'diproses'   => ['label' => 'Diproses', 'class' => 'fo-badge fo-badge-info', 'icon' => 'ti-flame'],
            'siap'       => ['label' => 'Siap Disajikan', 'class' => 'fo-badge fo-badge-accent', 'icon' => 'ti-bell-ringing'],
            'selesai'    => ['label' => 'Selesai', 'class' => 'fo-badge fo-badge-success', 'icon' => 'ti-circle-check'],
            'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'fo-badge fo-badge-danger', 'icon' => 'ti-circle-x'],
            default      => ['label' => ucfirst($status), 'class' => 'fo-badge fo-badge-neutral', 'icon' => 'ti-tag'],
        };
    }
}

if (! function_exists('order_status_badge')) {
    function order_status_badge(string $status): string
    {
        $meta = order_status_meta($status);
        return sprintf(
            '<span class="%s"><i class="ti %s"></i>%s</span>',
            $meta['class'],
            $meta['icon'],
            esc($meta['label'])
        );
    }
}

if (! function_exists('payment_status_badge')) {
    function payment_status_badge(string $status): string
    {
        if ($status === 'lunas') {
            return '<span class="fo-badge fo-badge-success"><i class="ti ti-check"></i>Lunas</span>';
        }
        return '<span class="fo-badge fo-badge-danger"><i class="ti ti-hourglass"></i>Belum Bayar</span>';
    }
}

if (! function_exists('order_type_label')) {
    function order_type_label(string $type): string
    {
        return match ($type) {
            'dine_in'   => 'Dine In',
            'take_away' => 'Online Order',
            'delivery'  => 'Delivery Order',
            default     => ucfirst($type),
        };
    }
}

if (! function_exists('payment_method_label')) {
    function payment_method_label(string $method): string
    {
        return match ($method) {
            'tunai'    => 'Tunai',
            'transfer' => 'Transfer Bank',
            'qris'     => 'QRIS',
            'ewallet'  => 'E-Wallet',
            default    => strtoupper($method),
        };
    }
}

if (! function_exists('midtrans_channel_label')) {
    function midtrans_channel_label(?string $paymentType): string
    {
        if (! $paymentType) {
            return '-';
        }

        return match (strtolower(trim($paymentType))) {
            'qris', 'other_qris' => 'QRIS',
            'gopay'              => 'GoPay',
            'shopeepay'          => 'ShopeePay',
            'dana'               => 'DANA',
            'ovo'                => 'OVO',
            'bank_transfer'      => 'Transfer Bank (Virtual Account)',
            'bca_va'             => 'BCA Virtual Account',
            'bni_va'             => 'BNI Virtual Account',
            'bri_va'             => 'BRI Virtual Account',
            'permata_va'         => 'Permata Virtual Account',
            'cimb_va'            => 'CIMB Niaga Virtual Account',
            'echannel'           => 'Mandiri Bill Payment',
            'credit_card'        => 'Kartu Kredit / Debit',
            'cstore'             => 'Gerai Retail (Alfamart / Indomaret)',
            default              => strtoupper(str_replace('_', ' ', $paymentType)),
        };
    }
}

if (! function_exists('role_badge')) {
    function role_badge(string $role): string
    {
        return match ($role) {
            'admin'    => '<span class="fo-badge fo-badge-danger">Admin</span>',
            'kasir'    => '<span class="fo-badge fo-badge-info">Kasir</span>',
            'customer' => '<span class="fo-badge fo-badge-accent">Customer</span>',
            default    => '<span class="fo-badge fo-badge-neutral">' . esc(ucfirst($role)) . '</span>',
        };
    }
}

if (! function_exists('category_icon_class')) {
    function category_icon_class(?string $icon): string
    {
        $map = [
            'bi-fire'       => 'ti-flame',
            'bi-cup-straw'  => 'ti-cup',
            'bi-basket2'    => 'ti-cookie',
            'bi-cake2'      => 'ti-cake',
            'bi-box2-heart' => 'ti-package',
            'bi-egg-fried'  => 'ti-tools-kitchen-2',
            'bi-cup-hot'    => 'ti-mug',
        ];
        if (! $icon) {
            return 'ti-tools-kitchen-2';
        }
        if (str_starts_with($icon, 'ti-')) {
            return $icon;
        }
        return $map[$icon] ?? 'ti-tools-kitchen-2';
    }
}

if (! function_exists('menu_image_url')) {
    function menu_image_url(?string $gambar): string
    {
        if ($gambar) {
            if (is_file(FCPATH . 'uploads/menus/' . $gambar)) {
                return base_url('uploads/menus/' . $gambar);
            }
            $jpgCandidate = preg_replace('/\.(svg|png)$/i', '.jpg', $gambar);
            if ($jpgCandidate && is_file(FCPATH . 'uploads/menus/' . $jpgCandidate)) {
                return base_url('uploads/menus/' . $jpgCandidate);
            }
        }
        return base_url('uploads/menus/hero-feast.jpg');
    }
}

if (! function_exists('cart_count')) {
    function cart_count(): int
    {
        if (! session()->get('isLoggedIn') || session()->get('user_role') !== 'customer') {
            return 0;
        }
        try {
            $cartModel = new CartModel();
            $row = $cartModel->selectSum('qty')
                ->where('user_id', (int) session()->get('user_id'))
                ->first();
            return (int) ($row['qty'] ?? 0);
        } catch (\Throwable $e) {
            return 0;
        }
    }
}

if (! function_exists('cart_summary')) {
    function cart_summary(): array
    {
        if (! session()->get('isLoggedIn') || session()->get('user_role') !== 'customer') {
            return ['count' => 0, 'total' => 0.0];
        }
        try {
            return (new CartModel())->getUserSummary((int) session()->get('user_id'));
        } catch (\Throwable $e) {
            return ['count' => 0, 'total' => 0.0];
        }
    }
}

if (! function_exists('store_open_status')) {
    function store_open_status(): array
    {
        $hour   = (int) date('G');
        $isOpen = $hour >= 9 && $hour < 22;
        return [
            'is_open' => $isOpen,
            'label'   => $isOpen ? 'Buka' : 'Tutup',
            'hours'   => '09:00 - 22:00 WIB',
        ];
    }
}

if (! function_exists('order_eta_text')) {
    function order_eta_text(array $order): string
    {
        $est = (int) ($order['estimasi_menit'] ?? 20);
        return match ($order['status_pesanan']) {
            'menunggu'   => 'Estimasi ' . $est . '-' . ($est + 10) . ' menit',
            'diproses'   => 'Estimasi ' . max(5, $est - 5) . '-' . $est . ' menit lagi',
            'siap'       => $order['tipe_pesanan'] === 'delivery' ? 'Kurir sedang menuju lokasi' : 'Siap disajikan / diambil',
            'selesai'    => 'Pesanan telah selesai',
            'dibatalkan' => 'Pesanan dibatalkan',
            default      => 'Sedang diperbarui',
        };
    }
}

if (! function_exists('booking_status_badge')) {
    function booking_status_badge(string $status): string
    {
        return match ($status) {
            'menunggu'     => '<span class="fo-badge fo-badge-warning"><i class="ti ti-clock"></i>Menunggu</span>',
            'dikonfirmasi' => '<span class="fo-badge fo-badge-accent"><i class="ti ti-circle-check"></i>Dikonfirmasi</span>',
            'selesai'      => '<span class="fo-badge fo-badge-success"><i class="ti ti-check"></i>Selesai</span>',
            'dibatalkan'   => '<span class="fo-badge fo-badge-danger"><i class="ti ti-circle-x"></i>Dibatalkan</span>',
            default        => '<span class="fo-badge fo-badge-neutral">' . esc(ucfirst($status)) . '</span>',
        };
    }
}

if (! function_exists('booking_area_label')) {
    function booking_area_label(string $area): string
    {
        return match ($area) {
            'indoor'   => 'Indoor AC',
            'outdoor'  => 'Outdoor Taman',
            'vip_room' => 'VIP Private Room',
            default    => ucfirst($area),
        };
    }
}

if (! function_exists('make_slug')) {
    function make_slug(string $text): string
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text) ?? '', '-'));
        return $slug !== '' ? $slug : 'item-' . time();
    }
}
