<?php

namespace App\Controllers;



class Registration extends BaseController
{
    public function index()
    {
        // log_message('debug', 'Registration controller index method called');
        return view('registration');
    }
}
