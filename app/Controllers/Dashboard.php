<?php

namespace App\Controllers;

use App\Models\KaryawanModel;
use App\Models\BagianModel;
use App\Models\JabatanModel;

class Dashboard extends BaseController
{
    public function index()
{
    if (!session()->get('logged_in')) {
        return redirect()->to('/');
    }

    $role = session()->get('role');

    $karyawanModel = new \App\Models\KaryawanModel();
    $bagianModel = new \App\Models\BagianModel();
    $jabatanModel = new \App\Models\JabatanModel();
    $nilai = new \App\Models\NilaiModel();
    $data = [
        'karyawan' => $karyawanModel->countAll(),
        'bagian' => $bagianModel->countAll(),
        'jabatan' => $jabatanModel->countAll(),
        'role' => $role,
        'nilai' => $nilai->countAll()
    ];

    return view('dashboard/index', $data);
}
}