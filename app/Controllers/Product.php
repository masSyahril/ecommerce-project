<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Product extends BaseController
{
    public function index()
    {
       
    }   

    public function detail()
    {
        $data = [
            'title' => 'Product Detail',
            'description' => 'Detailed information about the product.'
        ];
        // Load the product detail view
        echo view('Product/detail_product', $data);
        // echo view('Layout/p_detail_style');
    }
}
