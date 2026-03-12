<?php

namespace App\Controllers;

class halo extends BaseController
{
    public function index(): string
    {
        $data ['title'] = 'Hello World!';
        $data ['msg'] = "Selamat Datang di CodeIgniter 4";
        return view('halo_view',$data);
    }
}
               
