<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function index()
    {
        return view('basic_start_page');
    }

    public function view(string $page = 'home')
    {
        // ...
    }
}