<?php

namespace App\Controllers;

use App\Models\BagianModel;

class Bagian extends BaseController
{
     protected $bagian; // TAMBAHKAN INI

    public function __construct()
    {
        $this->bagian = new BagianModel();
    }

    public function index()
    {
        $model = new BagianModel();

        $data['bagian'] = $model->findAll();

        return view('bagian/index', $data);
    }

    public function create()
    {
        return view('bagian/create');
    }

    public function store()
    {
        $model = new BagianModel();

        $model->save([
            'nama_bagian' => $this->request->getPost('nama_bagian')
        ]);

        return redirect()->to('/bagian');
    }
    public function edit($id)
    {
        $model = new BagianModel();

        $data['bagian'] = $model->find($id);

        if(!$data['bagian']){
            return redirect()->to('/bagian')->with('error','Data tidak ditemukan');
        }

        return view('bagian/edit', $data);
    }

    public function update($id)
    {
        $model = new BagianModel();

        $model->update($id, [
            'nama_bagian' => $this->request->getPost('nama_bagian')
        ]);

        return redirect()->to('/bagian');
    }

    public function delete($id)
    {
        $model = new BagianModel();

        $model->delete($id);

        return redirect()->to('/bagian');
    }
    public function show($id)
    {
        $data['bagian'] = $this->bagian->find($id);
        return view('bagian/show', $data);
        
    }
   
}