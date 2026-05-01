<?php

namespace App\Controllers;

use App\Models\PromotionModel;
use App\Models\CategoryModel;
use App\Models\CartModel;

class Promotion extends BaseController
{
    public function index()
    {
        $promotionModel = new PromotionModel();
        $categoryModel = new CategoryModel();
        
        $cartCount = 0;
        if(session()->get('isLoggedIn')){
            $cartModel = new \App\Models\CartModel();
            $cartCount = $cartModel->where('user_id', session()->get('id'))->countAllResults();
        }

        $data = [
            'promotions' => $promotionModel->findAll(),
            'categories' => $categoryModel->findAll(),
            'cartCount'  => $cartCount
        ];

        return view('promotions/index', $data);
    }
}
