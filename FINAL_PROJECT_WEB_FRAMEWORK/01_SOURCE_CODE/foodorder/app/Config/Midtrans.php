<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Midtrans extends BaseConfig
{
    /**
     * Midtrans Server Key (Sandbox: SB-Mid-server-..., Production: Mid-server-...)
     * Dapat diisi melalui .env: midtrans.serverKey = '...'
     */
    public string $serverKey = '';

    /**
     * Midtrans Client Key (Sandbox: SB-Mid-client-..., Production: Mid-client-...)
     * Dapat diisi melalui .env: midtrans.clientKey = '...'
     */
    public string $clientKey = '';

    /**
     * false = Sandbox Mode, true = Production Mode
     * Dapat diisi melalui .env: midtrans.isProduction = false
     */
    public bool $isProduction = false;

    /**
     * Mode Demo/Simulasi: jika true dan Server/Client Key kosong,
     * aplikasi otomatis membuka Payment Gateway Demo bawaan (QRIS, VA, E-Wallet).
     */
    public bool $demoMode = true;

    public bool $isSanitized = true;

    public bool $is3ds = true;

    public function isConfigured(): bool
    {
        $server = trim($this->serverKey);
        $client = trim($this->clientKey);

        if ($server === '' || $client === '') {
            return false;
        }

        // Abaikan nilai placeholder contoh
        if (str_contains($server, 'YOUR_SERVER_KEY') || str_contains($client, 'YOUR_CLIENT_KEY')) {
            return false;
        }

        return true;
    }

    public function isDemoMode(): bool
    {
        return $this->demoMode && ! $this->isConfigured();
    }

    public function getSnapApiUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function getSnapJsUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function getCoreApiBaseUrl(): string
    {
        return $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }
}
