<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\OrderModel;

class AddressController extends BaseController
{
    public function index()
    {
        $userId    = (int) session()->get('user_id');
        $addresses = (new AddressModel())->getByUser($userId);

        return view('frontend/addresses', [
            'title'     => 'Alamat Pengiriman',
            'addresses' => $addresses,
        ]);
    }

    public function store()
    {
        $rules = [
            'recipient_name' => 'required|min_length[2]|max_length[120]',
            'phone'          => 'required|min_length[8]|max_length[30]',
            'address'        => 'required|min_length[8]|max_length[500]',
            'city'           => 'required|max_length[100]',
            'province'       => 'required|max_length[100]',
            'postal_code'    => 'required|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId       = (int) session()->get('user_id');
        $addressModel = new AddressModel();
        $existing     = $addressModel->where('user_id', $userId)->countAllResults();
        $isDefault    = $existing === 0 || (bool) $this->request->getPost('is_default');

        if ($isDefault) {
            $addressModel->where('user_id', $userId)->set('is_default', 0)->update();
        }

        $addressModel->insert([
            'user_id'        => $userId,
            'recipient_name' => trim((string) $this->request->getPost('recipient_name')),
            'phone'          => trim((string) $this->request->getPost('phone')),
            'address'        => trim((string) $this->request->getPost('address')),
            'city'           => trim((string) $this->request->getPost('city')),
            'province'       => trim((string) $this->request->getPost('province')),
            'postal_code'    => trim((string) $this->request->getPost('postal_code')),
            'is_default'     => $isDefault ? 1 : 0,
        ]);

        $redirectTo = $this->request->getPost('redirect_to') === 'checkout' ? '/checkout' : '/addresses';

        return redirect()->to($redirectTo)->with('success', 'Alamat pengiriman berhasil disimpan.');
    }

    public function setDefault(int $id)
    {
        $userId       = (int) session()->get('user_id');
        $addressModel = new AddressModel();
        $address      = $addressModel->where('id', $id)->where('user_id', $userId)->first();

        if ($address === null) {
            return redirect()->to('/addresses')->with('error', 'Alamat tidak ditemukan.');
        }

        $addressModel->setDefaultForUser($userId, $id);

        return redirect()->to('/addresses')->with('success', 'Alamat utama berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $userId       = (int) session()->get('user_id');
        $addressModel = new AddressModel();
        $address      = $addressModel->where('id', $id)->where('user_id', $userId)->first();

        if ($address === null) {
            return redirect()->to('/addresses')->with('error', 'Alamat tidak ditemukan.');
        }

        $usedInOrder = (new OrderModel())->where('address_id', $id)->countAllResults();
        if ($usedInOrder > 0) {
            return redirect()->to('/addresses')->with('error', 'Alamat ini sudah digunakan pada riwayat pesanan sehingga tidak dapat dihapus.');
        }

        $addressModel->delete($id);

        return redirect()->to('/addresses')->with('success', 'Alamat pengiriman berhasil dihapus.');
    }
}
