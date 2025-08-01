<?php

namespace App\Controllers;

use App\Models\UserModel;

class Pages extends BaseController
{
    public function index()
    {
        echo "Welcome to the Pages Controller!";
    }
     public function regis()
    {
       return view('registration');
    }

    public function view_data()
    {
        $userModel = new UserModel();
        $data['users'] = $userModel->findAll();
        return view('data', $data);
    }

    public function about()
    {
        $userModel = new \App\Models\UserModel();
        $users = $userModel->findAll();

        $data = [
            'title' => 'About Us',
            'description' => 'Learn more about our company and what we do.',
            'users' => $users,
        ];

        return view('Pages/about', $data);
    }

    public function contact()
    {
        $data = [
            'title' => 'Contact Us',
            'description' => 'Get in touch with us for any inquiries or support.'
        ];
        echo View('Layout/header', $data);
        echo View('Pages/contact');
        echo View('Layout/footer');
    }
}
