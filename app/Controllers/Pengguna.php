<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class Pengguna extends BaseController
{

    public function index()
    {
        $model = new PenggunaModel();

        $data['pengguna'] = $model->findAll();

        return view('pengguna/index', $data);
    }

    public function new()
    {
        return view('pengguna/create');
    }

    public function create()
    {
        $model = new PenggunaModel();

        $model->save([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => $this->request->getPost('role')
        ]);

        return redirect()->to('/pengguna');
    }

    public function edit($id)
    {
        $model = new PenggunaModel();

        $data['pengguna'] = $model->find($id);

        return view('pengguna/edit', $data);
    }

    public function update($id)
    {
        $model = new PenggunaModel();

        $model->save([
            'id' => $id,
            'username' => $this->request->getPost('username'),
            'role' => $this->request->getPost('role')
        ]);

        return redirect()->to('/pengguna');
    }

    public function delete($id)
    {
        $model = new PenggunaModel();

        $model->delete($id);

        return redirect()->to('/pengguna');
    }

}