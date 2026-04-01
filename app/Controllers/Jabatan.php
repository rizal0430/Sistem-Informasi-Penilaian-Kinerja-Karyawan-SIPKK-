<?php

namespace App\Controllers;

use App\Models\JabatanModel;

class Jabatan extends BaseController
{
    protected $jabatan;

    public function __construct()
    {
        $this->jabatan = new JabatanModel();
    }

    public function index()
    {
        $data['jabatan'] = $this->jabatan->findAll();
        return view('jabatan/index', $data);
    }

    public function create()
    {
        return view('jabatan/create');
    }

    public function store()
    {
        $this->jabatan->save([
            'nama_jabatan' => $this->request->getPost('nama_jabatan')
        ]);

        return redirect()->to('/jabatan');
    }

    public function edit($id)
    {
        $data['jabatan'] = $this->jabatan->find($id);

        if(!$data['jabatan']){
            return redirect()->to('/jabatan');
        }

        return view('jabatan/edit', $data);
    }

    public function update($id)
    {
        $this->jabatan->update($id, [
            'nama_jabatan' => $this->request->getPost('nama_jabatan')
        ]);

        return redirect()->to('/jabatan');
    }

    public function delete($id)
    {
        $this->jabatan->delete($id);
        return redirect()->to('/jabatan');
    }

    public function show($id)
    {
        $data['jabatan'] = $this->jabatan->find($id);

        if(!$data['jabatan']){
            return redirect()->to('/jabatan');
        }

        return view('jabatan/show', $data);
    }
}