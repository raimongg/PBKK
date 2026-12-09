<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EmailLogModel;
use App\Models\SystemSettingModel;

class SettingController extends BaseController
{
    public function index()
    {
        $settingModel  = new SystemSettingModel();
        $emailLogModel = new EmailLogModel();

        return view('admin/settings/index', [
            'title'      => 'Pengaturan Sistem & Integrasi | Admin TIKETIN',
            'activeMenu' => 'settings',
            'settings'   => $settingModel->getAllMap(),
            'emailLogs'  => $emailLogModel->orderBy('created_at', 'DESC')->findAll(15),
        ]);
    }

    public function save()
    {
        $settingModel = new SystemSettingModel();
        $allowedKeys  = [
            'app_name',
            'service_fee_per_ticket',
            'service_fee_max',
            'payment_gateway_mode',
            'webhook_secret',
            'email_sender',
        ];

        foreach ($allowedKeys as $key) {
            $val = trim((string) $this->request->getPost($key));
            if ($val !== '') {
                $settingModel->setValue($key, $val);
            }
        }

        return redirect()->to('/admin/pengaturan')->with('success', 'Pengaturan sistem TIKETIN berhasil disimpan.');
    }
}
