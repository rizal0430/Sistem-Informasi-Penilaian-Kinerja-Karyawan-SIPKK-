<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profil extends BaseController
{

    public function index()
    {
        $model = new UserModel();

        $data['user'] = $model->find(session()->get('id'));

        return view('profil/index', $data);
    }

    public function update()
    {
        $model = new \App\Models\UserModel();

        $model->update(session()->get('id'), [
            'username' => $this->request->getPost('username')
        ]);

        session()->set('username', $this->request->getPost('username'));

        return redirect()->to('/profil')->with('success','Profil berhasil diperbarui');
    }

    public function password()
    {
        $model = new UserModel();

        $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);

        $model->update(session()->get('id'),[
            'password' => $password
        ]);

        return redirect()->to('/profil')->with('success','Password berhasil diubah');
    }

    public function gantiPassword()
    {
        $password = $this->request->getPost('password');

        if(!$password){
            return redirect()->back()->with('error','Password tidak boleh kosong');
        }

        $model = new \App\Models\UserModel();

        $model->update(session()->get('id'), [
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ]);

        return redirect()->to('/profil')->with('success','Password berhasil diubah');
    }
    
    public function uploadFoto()
    {
        $file = $this->request->getFile('foto');

        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error','File tidak valid');
        }

        // nama random
        $namaFile = $file->getRandomName();

        // pindahkan ke public/uploads
        $file->move(ROOTPATH . 'public/uploads', $namaFile);

        $model = new \App\Models\UserModel();

        // update database
        $model->update(session()->get('id'), [
            'foto' => $namaFile
        ]);

        // update session supaya langsung berubah di sidebar
        session()->set('foto', $namaFile);

        return redirect()->to('/profil')->with('success','Foto berhasil diupload');
    }

    public function updatePassword()
    {
        $model = new \App\Models\UserModel();

        $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);

        $model->update(session()->get('id'), [
            'password' => $password
        ]);

        return redirect()->to('/profil')->with('success','Password berhasil diganti');
    }

}