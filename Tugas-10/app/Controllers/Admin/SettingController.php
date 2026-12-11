<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\StoreSettingService;

class SettingController extends BaseController
{
    public function index()
    {
        $service = new StoreSettingService();

        return view('admin/settings/index', [
            'title'    => 'Pengaturan Toko',
            'settings' => $service->all(true),
        ]);
    }

    public function update()
    {
        $rules = [
            'store_name'            => 'required|min_length[2]|max_length[100]',
            'store_tagline'         => 'permit_empty|max_length[200]',
            'store_email'           => 'required|valid_email|max_length[150]',
            'store_phone'           => 'required|max_length[40]',
            'store_address'         => 'required|max_length[500]',
            'low_stock_threshold'   => 'required|is_natural_no_zero|less_than_equal_to[1000]',
            'shipping_hemat'        => 'required|numeric|greater_than_equal_to[0]',
            'shipping_reguler'      => 'required|numeric|greater_than_equal_to[0]',
            'shipping_ekspres'      => 'required|numeric|greater_than_equal_to[0]',
            'bank_primary_name'     => 'required|max_length[80]',
            'bank_primary_number'   => 'required|max_length[60]',
            'bank_primary_holder'   => 'required|max_length[120]',
            'bank_secondary_name'   => 'permit_empty|max_length[80]',
            'bank_secondary_number' => 'permit_empty|max_length[60]',
            'bank_secondary_holder' => 'permit_empty|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/admin/settings')->withInput()->with('errors', $this->validator->getErrors());
        }

        $adminId = (int) session()->get('user_id');
        (new StoreSettingService())->saveSettings((array) $this->request->getPost(), $adminId);

        return redirect()->to('/admin/settings')->with('success', 'Pengaturan toko berhasil disimpan dan langsung diterapkan ke seluruh halaman.');
    }
}
