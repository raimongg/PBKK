<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(int|float|string $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('order_status_badge')) {
    function order_status_badge(string $status): string
    {
        return match ($status) {
            'pending'    => '<span class="badge badge-warning">Menunggu</span>',
            'processing' => '<span class="badge badge-info">Diproses</span>',
            'completed'  => '<span class="badge badge-success">Selesai</span>',
            'cancelled'  => '<span class="badge badge-danger">Dibatalkan</span>',
            default      => '<span class="badge badge-secondary">' . esc($status) . '</span>',
        };
    }
}

if (! function_exists('order_type_label')) {
    function order_type_label(string $type): string
    {
        return match ($type) {
            'dine_in'  => 'Dine-In (Makan di Tempat)',
            'takeaway' => 'Takeaway (Bawa Pulang)',
            'delivery' => 'Delivery (Antar)',
            default    => esc($type),
        };
    }
}

if (! function_exists('cart_total_items')) {
    function cart_total_items(): int
    {
        $cart  = session()->get('cart') ?? [];
        $count = 0;
        foreach ($cart as $item) {
            $count += (int) ($item['quantity'] ?? 0);
        }

        return $count;
    }
}

if (! function_exists('menu_image_url')) {
    function menu_image_url(?string $image): string
    {
        if (! empty($image) && is_file(FCPATH . 'uploads/menus/' . $image)) {
            return base_url('uploads/menus/' . $image);
        }

        return base_url('uploads/menus/menu-1.png');
    }
}
