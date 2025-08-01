<?php namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        

        return view('homepage');
        // return view('home_page');
    }

   
}
