<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{

    public function login()
    {
        return view('auth/login');
    }

    public function process()
    {
        $model = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->where('username',$username)->first();

        if($user){

            if(password_verify($password,$user['password'])){

                session()->set([
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'foto' => $user['foto'], // TAMBAHKAN INI
                    'logged_in' => true
                ]);

                return redirect()->to('/dashboard');

            }else{
                return redirect()->back()->with('error','Password salah');
            }

        }else{
            return redirect()->back()->with('error','Username tidak ditemukan');
        }
    }
    public function register()
    {
        return view('auth/register');
    }

    public function registerProcess()
    {
        $model = new UserModel();

            $model->save([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'user'
        ]);
        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
    

}