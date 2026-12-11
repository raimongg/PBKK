<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\StockMovementModel;
use App\Services\StockService;
use App\Services\StoreSettingService;
use Config\Database;

class StockController extends BaseController
{
    public function index()
    {
        $threshold  = (new StoreSettingService())->getLowStockThreshold();
        $search     = trim((string) $this->request->getGet('q'));
        $categoryId = (string) $this->request->getGet('category_id');
        $level      = (string) $this->request->getGet('level');

        $productModel = new ProductModel();
        $productModel->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id');

        if ($search !== '') {
            $productModel->like('products.name', $search);
        }
        if ($categoryId !== '' && ctype_digit($categoryId)) {
            $productModel->where('products.category_id', (int) $categoryId);
        }
        if ($level === 'out') {
            $productModel->where('products.stock <=', 0);
        } elseif ($level === 'low') {
            $productModel->where('products.stock >', 0)->where('products.stock <=', $threshold);
        } elseif ($level === 'safe') {
            $productModel->where('products.stock >', $threshold);
        }

        $products = $productModel->orderBy('products.stock', 'ASC')->orderBy('products.name', 'ASC')->paginate(10, 'stock_products');

        $db           = Database::connect();
        $totalUnits   = (int) (($db->table('products')->selectSum('stock', 'total_stock')->get()->getRowArray())['total_stock'] ?? 0);
        $lowStockCnt  = (new ProductModel())->where('stock >', 0)->where('stock <=', $threshold)->countAllResults();
        $outOfStock   = (new ProductModel())->where('stock <=', 0)->countAllResults();
        $totalProduct = (new ProductModel())->countAllResults();

        $movementModel = new StockMovementModel();
        $movements     = $movementModel->scopeWithDetails()
            ->orderBy('stock_movements.id', 'DESC')
            ->paginate(10, 'stock_logs');

        return view('admin/stock/index', [
            'title'      => 'Manajemen Stok',
            'products'   => $products,
            'pager'      => $productModel->pager,
            'movements'  => $movements,
            'logPager'   => $movementModel->pager,
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
            'threshold'  => $threshold,
            'stats'      => [
                'total_products' => $totalProduct,
                'total_units'    => $totalUnits,
                'low_stock'      => $lowStockCnt,
                'out_of_stock'   => $outOfStock,
            ],
            'filters' => [
                'q'           => $search,
                'category_id' => $categoryId,
                'level'       => $level,
            ],
        ]);
    }

    public function adjust(int $productId)
    {
        $rules = [
            'movement_type' => 'required|in_list[in,out,adjustment]',
            'quantity'      => 'required|is_natural',
            'note'          => 'permit_empty|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/admin/stock')->with('errors', $this->validator->getErrors());
        }

        $type    = (string) $this->request->getPost('movement_type');
        $qty     = (int) $this->request->getPost('quantity');
        $note    = (string) $this->request->getPost('note');
        $actorId = (int) session()->get('user_id');

        $result = (new StockService())->adjustStock($productId, $type, $qty, $note, $actorId);
        if (! $result['ok']) {
            return redirect()->to('/admin/stock')->with('error', $result['error']);
        }

        return redirect()->to('/admin/stock')->with(
            'success',
            'Stok berhasil diperbarui dari ' . $result['stock_before'] . ' menjadi ' . $result['stock_after'] . ' unit dan dicatat pada riwayat mutasi.'
        );
    }
}
