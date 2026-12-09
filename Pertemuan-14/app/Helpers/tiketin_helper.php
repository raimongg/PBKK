<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(int|float|string $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('format_tanggal_id')) {
    function format_tanggal_id(?string $dateStr, bool $withTime = false): string
    {
        if (empty($dateStr)) {
            return '-';
        }
        $bulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $hari = [
            'Sun' => 'Minggu', 'Mon' => 'Senin', 'Tue' => 'Selasa',
            'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu',
        ];
        $ts = strtotime($dateStr);
        if (! $ts) {
            return $dateStr;
        }
        $h = $hari[date('D', $ts)] ?? '';
        $d = date('d', $ts);
        $m = $bulan[(int) date('n', $ts)] ?? date('M', $ts);
        $y = date('Y', $ts);

        if ($withTime) {
            return "{$d} {$m} {$y}, " . date('H:i', $ts) . ' WIB';
        }
        return "{$h}, {$d} {$m} {$y}";
    }
}

if (! function_exists('order_status_meta')) {
    function order_status_meta(string $status): array
    {
        return match ($status) {
            'paid'                 => ['label' => 'Lunas / E-Ticket Aktif', 'class' => 'badge-success'],
            'waiting_verification' => ['label' => 'Menunggu Verifikasi', 'class' => 'badge-info'],
            'pending'              => ['label' => 'Menunggu Pembayaran', 'class' => 'badge-warning'],
            'cancelled'            => ['label' => 'Dibatalkan', 'class' => 'badge-danger'],
            'refunded'             => ['label' => 'Refunded (Dana Dikembalikan)', 'class' => 'badge-neutral'],
            default                => ['label' => ucfirst($status), 'class' => 'badge-neutral'],
        };
    }
}

if (! function_exists('payment_status_meta')) {
    function payment_status_meta(string $status): array
    {
        return match ($status) {
            'verified'             => ['label' => 'Pembayaran Terverifikasi', 'class' => 'badge-success'],
            'waiting_verification' => ['label' => 'Menunggu Verifikasi', 'class' => 'badge-info'],
            'unpaid'               => ['label' => 'Belum Dibayar', 'class' => 'badge-warning'],
            'rejected'             => ['label' => 'Ditolak', 'class' => 'badge-danger'],
            'refunded'             => ['label' => 'Refunded', 'class' => 'badge-neutral'],
            default                => ['label' => ucfirst($status), 'class' => 'badge-neutral'],
        };
    }
}

if (! function_exists('payment_method_label')) {
    function payment_method_label(string $method): string
    {
        return match ($method) {
            'va_bca'        => 'Virtual Account (BCA)',
            'va_mandiri'    => 'Virtual Account (Mandiri)',
            'va_bni'        => 'Virtual Account (BNI)',
            'qris'          => 'QRIS (Semua E-Wallet & M-Banking)',
            'ewallet_gopay' => 'E-Wallet (GoPay)',
            'ewallet_ovo'   => 'E-Wallet (OVO)',
            'bank_transfer' => 'Transfer Bank (Manual / Konfirmasi)',
            default         => strtoupper($method),
        };
    }
}

if (! function_exists('payment_account_for_method')) {
    function payment_account_for_method(string $method, string $phone = ''): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?: '81200000000';
        return match ($method) {
            'va_bca'        => '8801' . substr($digits, -10),
            'va_mandiri'    => '8902' . substr($digits, -10),
            'va_bni'        => '8808' . substr($digits, -10),
            'qris'          => 'QRIS-TIKETIN-' . strtoupper(substr(md5($digits . time()), 0, 6)),
            'ewallet_gopay' => 'GOPAY-081100001001',
            'ewallet_ovo'   => 'OVO-081100001001',
            'bank_transfer' => 'BCA 123-456-7890 a.n. PT TIKETIN Indonesia',
            default         => 'TIKETIN-' . strtoupper(substr(md5((string) time()), 0, 8)),
        };
    }
}

if (! function_exists('role_meta')) {
    function role_meta(string $role): array
    {
        return match ($role) {
            'admin'     => ['label' => 'Admin', 'class' => 'badge-primary'],
            'organizer' => ['label' => 'Organizer', 'class' => 'badge-info'],
            'officer'   => ['label' => 'Ticket Officer', 'class' => 'badge-success'],
            default     => ['label' => 'Customer', 'class' => 'badge-neutral'],
        };
    }
}

if (! function_exists('organizer_status_meta')) {
    function organizer_status_meta(string $status): array
    {
        return match ($status) {
            'verified' => ['label' => 'Terverifikasi', 'class' => 'badge-success'],
            'pending'  => ['label' => 'Menunggu Verifikasi Admin', 'class' => 'badge-warning'],
            'rejected' => ['label' => 'Ditolak', 'class' => 'badge-danger'],
            default    => ['label' => '-', 'class' => 'badge-neutral'],
        };
    }
}

if (! function_exists('generate_slug')) {
    function generate_slug(string $text): string
    {
        $slug = strtolower(trim($text));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        return trim((string) $slug, '-');
    }
}

if (! function_exists('generate_ticket_code')) {
    function generate_ticket_code(int $eventId): string
    {
        $rand = strtoupper(bin2hex(random_bytes(3)));
        return sprintf('ETK-%02d%s-%s', $eventId, date('ym'), $rand);
    }
}

if (! function_exists('generate_order_code')) {
    function generate_order_code(): string
    {
        $rand = strtoupper(bin2hex(random_bytes(2)));
        return 'TKT-' . date('Ymd') . '-' . $rand;
    }
}

if (! function_exists('generate_payment_code')) {
    function generate_payment_code(): string
    {
        $rand = strtoupper(bin2hex(random_bytes(2)));
        return 'PAY-' . date('Ymd') . '-' . $rand;
    }
}

if (! function_exists('concert_sub_types')) {
    function concert_sub_types(): array
    {
        return [
            'Konser Musik',
            'Festival Musik',
            'Orkestra & Klasik',
            'Teater & Musikal',
            'Stand-Up & Pertunjukan',
        ];
    }
}

if (! function_exists('tiketin_setting')) {
    function tiketin_setting(string $key, string $default = ''): string
    {
        try {
            $model = new \App\Models\SystemSettingModel();
            $row   = $model->where('setting_key', $key)->first();
            return $row ? (string) $row['setting_value'] : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }
}
