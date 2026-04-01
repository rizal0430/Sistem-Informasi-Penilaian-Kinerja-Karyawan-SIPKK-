<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{

    public function index()
    {
        $model = new UserModel();

        $data['user'] = $model->findAll();

        return view('user/index',$data);
    }

    public function create()
    {
        return view('user/create');
    }

    public function store()
    {
        $model = new UserModel();

        $model->save([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => $this->request->getPost('role')
        ]);

        return redirect()->to('/user');
    }

    public function edit($id)
    {
        $model = new UserModel();

        $data['user'] = $model->find($id);

        return view('user/edit',$data);
    }

    public function update($id)
    {
        $model = new UserModel();

        $data = [
            'username' => $this->request->getPost('username'),
            'role' => $this->request->getPost('role')
        ];

        if($this->request->getPost('password')){
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $model->update($id,$data);

        return redirect()->to('/user');
    }

    public function delete($id)
    {
        $model = new UserModel();

        $model->delete($id);

        return redirect()->to('/user');
    }

}