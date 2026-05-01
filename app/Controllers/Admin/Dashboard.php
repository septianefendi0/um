<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $orderModel   = new OrderModel();
        $userModel    = new UserModel();

        $isSeller = session()->get('role') == 'seller';
        $brandId = session()->get('brand_id');

        // Real stats from database
        $productQuery = $productModel->where('status', 'published');
        if ($isSeller) {
            $productQuery->where('brand_id', $brandId);
        }
        $totalProducts = $productQuery->countAllResults();

        // Orders filtering is tricky without order_items linking to brands.
        // If orders table itself doesn't have brand_id, we show 0 for sellers for now 
        // to avoid showing other sellers' data, or we show all if the system is single-tenant focused for now.
        // Assuming we want to show 0 if not linked yet.
        $totalOrders = 0;
        $revenue = 0;
        $latestOrders = [];

        if (!$isSeller) {
            $totalOrders = $orderModel->countAllResults();
            $totalUsers = $userModel->where('role', 'customer')->countAllResults();
            $revenue = $orderModel
                ->selectSum('grand_total')
                ->where('payment_status', 'paid')
                ->get()
                ->getRow()
                ->grand_total ?? 0;
            
            $latestOrders = $orderModel
                ->select('orders.*, users.name as user_name')
                ->join('users', 'users.id = orders.user_id')
                ->orderBy('orders.created_at', 'DESC')
                ->limit(5)
                ->findAll();
        } else {
            $totalUsers = 0; // Sellers don't see global users
            // NOTE: Order filtering for Sellers should be implemented once order_items are available.
        }

        return view('admin/dashboard', [
            'totalProducts' => $totalProducts,
            'totalOrders'   => $totalOrders,
            'totalUsers'    => $totalUsers,
            'revenue'       => $revenue,
            'latestOrders'  => $latestOrders,
        ]);
    }
}
