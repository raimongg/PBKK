<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount): string
    {
        $value = (float) ($amount ?? 0);

        return 'Rp ' . number_format($value, 0, ',', '.');
    }
}

if (! function_exists('order_status_meta')) {
    /**
     * @return array{label: string, badge: string}
     */
    function order_status_meta(string $status): array
    {
        return match ($status) {
            'pending_payment'      => ['label' => 'Menunggu Pembayaran', 'badge' => 'warning'],
            'waiting_verification' => ['label' => 'Menunggu Verifikasi', 'badge' => 'info'],
            'processing'           => ['label' => 'Diproses', 'badge' => 'primary'],
            'shipped'              => ['label' => 'Dikirim', 'badge' => 'info'],
            'completed'            => ['label' => 'Selesai', 'badge' => 'success'],
            'cancelled'            => ['label' => 'Dibatalkan', 'badge' => 'danger'],
            default                => ['label' => ucfirst(str_replace('_', ' ', $status)), 'badge' => 'neutral'],
        };
    }
}

if (! function_exists('order_status_badge')) {
    function order_status_badge(string $status): string
    {
        $meta = order_status_meta($status);

        return '<span class="se-badge se-badge-' . esc($meta['badge'], 'attr') . '">' . esc($meta['label']) . '</span>';
    }
}

if (! function_exists('payment_status_meta')) {
    /**
     * @return array{label: string, badge: string}
     */
    function payment_status_meta(string $status): array
    {
        return match ($status) {
            'unpaid'    => ['label' => 'Belum Bayar', 'badge' => 'neutral'],
            'submitted' => ['label' => 'Bukti Diunggah', 'badge' => 'info'],
            'verified'  => ['label' => 'Terverifikasi', 'badge' => 'success'],
            'rejected'  => ['label' => 'Ditolak', 'badge' => 'danger'],
            default     => ['label' => ucfirst($status), 'badge' => 'neutral'],
        };
    }
}

if (! function_exists('payment_status_badge')) {
    function payment_status_badge(string $status): string
    {
        $meta = payment_status_meta($status);

        return '<span class="se-badge se-badge-' . esc($meta['badge'], 'attr') . '">' . esc($meta['label']) . '</span>';
    }
}

if (! function_exists('shipment_status_meta')) {
    /**
     * @return array{label: string, badge: string}
     */
    function shipment_status_meta(string $status): array
    {
        return match ($status) {
            'pending'   => ['label' => 'Belum Dikirim', 'badge' => 'neutral'],
            'packed'    => ['label' => 'Sedang Dikemas', 'badge' => 'warning'],
            'shipped'   => ['label' => 'Dalam Pengiriman', 'badge' => 'info'],
            'delivered' => ['label' => 'Terkirim', 'badge' => 'success'],
            default     => ['label' => ucfirst($status), 'badge' => 'neutral'],
        };
    }
}

if (! function_exists('shipment_status_badge')) {
    function shipment_status_badge(string $status): string
    {
        $meta = shipment_status_meta($status);

        return '<span class="se-badge se-badge-' . esc($meta['badge'], 'attr') . '">' . esc($meta['label']) . '</span>';
    }
}

if (! function_exists('product_image_url')) {
    function product_image_url(?string $image): string
    {
        if (! empty($image)) {
            $safeName = basename($image);
            if (is_file(FCPATH . 'uploads/products/' . $safeName)) {
                return base_url('uploads/products/' . rawurlencode($safeName));
            }
        }

        return base_url('assets/img/product-placeholder.svg');
    }
}

if (! function_exists('current_user')) {
    /**
     * @return array<string, mixed>|null
     */
    function current_user(): ?array
    {
        $session = session();
        if (! $session->get('is_logged_in')) {
            return null;
        }

        return [
            'id'    => (int) $session->get('user_id'),
            'name'  => (string) $session->get('user_name'),
            'email' => (string) $session->get('user_email'),
            'role'  => (string) $session->get('user_role'),
        ];
    }
}

if (! function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return (bool) session()->get('is_logged_in');
    }
}

if (! function_exists('has_role')) {
    function has_role(string ...$roles): bool
    {
        $userRole = (string) session()->get('user_role');

        return $userRole !== '' && in_array($userRole, $roles, true);
    }
}

if (! function_exists('cart_item_count')) {
    function cart_item_count(): int
    {
        $user = current_user();
        if ($user === null || $user['role'] !== 'customer') {
            return 0;
        }

        $db   = \Config\Database::connect();
        $cart = $db->table('carts')->where('user_id', $user['id'])->get()->getRowArray();
        if (! $cart) {
            return 0;
        }

        $row = $db->table('cart_items')
            ->selectSum('quantity', 'total_qty')
            ->where('cart_id', $cart['id'])
            ->get()
            ->getRowArray();

        return (int) ($row['total_qty'] ?? 0);
    }
}

if (! function_exists('store_setting')) {
    function store_setting(string $key, ?string $default = null): string
    {
        return (new \App\Services\StoreSettingService())->get($key, $default);
    }
}

if (! function_exists('stock_movement_badge')) {
    function stock_movement_badge(string $type): string
    {
        $meta = match ($type) {
            'in'         => ['label' => 'Stok Masuk', 'badge' => 'success'],
            'out'        => ['label' => 'Stok Keluar', 'badge' => 'danger'],
            'return'     => ['label' => 'Pengembalian', 'badge' => 'info'],
            'adjustment' => ['label' => 'Stok Opname', 'badge' => 'warning'],
            default      => ['label' => ucfirst($type), 'badge' => 'neutral'],
        };

        return '<span class="se-badge se-badge-' . esc($meta['badge'], 'attr') . '">' . esc($meta['label']) . '</span>';
    }
}

