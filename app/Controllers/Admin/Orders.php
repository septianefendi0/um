<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class Orders extends BaseController
{
    protected $orderModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
    }

    public function index()
    {
        $data['orders'] = $this->orderModel->getOrdersWithUser();
        return view('admin/orders/index', $data);
    }

    public function detail($id)
    {
        $data['order'] = $this->orderModel->select('orders.*, users.name as user_name, users.email, users.phone, users.address')
                                          ->join('users', 'users.id = orders.user_id')
                                          ->find($id);

        if (empty($data['order'])) {
            return redirect()->to('/admin/orders');
        }

        // Usually would fetch order items here as well
        // $data['items'] = $this->orderItemModel->where('order_id', $id)->findAll();
        // Since we didn't create OrderItemModel yet, let's just pass empty array for now
        $data['items'] = [];

        return view('admin/orders/detail', $data);
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        $tracking_no = $this->request->getPost('tracking_no');

        $updateData = ['status' => $status];
        if ($tracking_no) {
            $updateData['tracking_no'] = $tracking_no;
        }

        $this->orderModel->update($id, $updateData);

        return redirect()->to('/admin/orders/detail/'.$id)->with('success', 'Status pesanan berhasil diperbarui');
    }
}
