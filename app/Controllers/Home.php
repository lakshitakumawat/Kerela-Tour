<?php

namespace App\Controllers;

use App\Models\PackageModel;

class Home extends BaseController
{
    protected $packageModel;

    public function __construct()
    {
        $this->packageModel = new PackageModel();
    }

    public function index(): string
    {
        $data['packages'] = $this->packageModel->findAll();
        return view('home', $data);
    }
}
