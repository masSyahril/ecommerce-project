<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('login_form');
    }

    public function loginAuth()
    {
        $userModel = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        log_message('debug', 'Login attempt for username: ' . $username);

        $user = $userModel->where('username', $username)->first();

        if ($user) {
            log_message('debug', 'User found in database: ' . print_r($user, true));
        } else {
            log_message('debug', 'User not found in database');
        }

        if ($user && password_verify($password, $user['password'])) {
            log_message('debug', 'Password verified successfully');
            session()->set('loggedIn', true);
            session()->set('user', $user['username']);
            session()->set('email', $user['email']);
            session()->setFlashdata('success', 'Login successful');
            return redirect()->to('/');
        } else {
            log_message('debug', 'Invalid credentials');
            return redirect()->back()->with('error', 'Invalid credentials');
        }
    }


    public function registerSave()
    {
        // $userModel = new UserModel();
        // $userModel->save([
        //     'username' => $this->request->getPost('username'),
        //     'email'    => $this->request->getPost('email'),
        //     'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        //     'created_at' => date('Y-m-d H:i:s'),
        // ]);
        // return redirect()->to('/login')->with('success', 'Registered successfully!');
$user = new UserModel();
$user->save([
            'username' => $this->request->getVar('username'),
            'email'    => $this->request->getVar('email'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
           return redirect()->to('/login')->with('success', 'Registered successfully!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
