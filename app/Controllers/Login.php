<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        return view('login_form');
    }

    public function auth()
    {
        $session = session();
        $model = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        log_message('debug', 'Login attempt for username: ' . $username);

        $user = $model->where('username', $username)->first();

        if ($user) {
            log_message('debug', 'User found in database: ' . print_r($user, true));
            echo '<pre>User found in database: ' . print_r($user, true) . '</pre>';
        } else {
            log_message('debug', 'User not found in database');
            echo '<pre>User not found in database</pre>';
        }

        $validationErrors = [];

        if (!$user) {
            $validationErrors['username'] = 'Username not found';
        } elseif (!password_verify($password, $user['password'])) {
            $validationErrors['password'] = 'Incorrect password';
        }

        if (empty($validationErrors)) {
            $session->set([
                'user_id' => $user['id'],
                'username' => $user['username'],
                'isLoggedIn' => true
            ]);
            return redirect()->to('/');
        } else {
            return view('login_form', [
                'validationErrors' => $validationErrors,
                'oldInput' => [
                    'username' => $username,
                    'password' => ''
                ]
            ]);
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
