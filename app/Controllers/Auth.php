<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        // If user already logged in, redirect based on role
        if (session()->get('isLoggedIn')) {
            if (in_array(session()->get('role'), ['admin', 'seller'])) {
                return redirect()->to('/admin/dashboard');
            }
            return redirect()->to('/');
        }

        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        $data = $model->where('email', $email)->first();

        if ($data) {
            $pass = $data['password'];
            $verify_pass = password_verify($password, $pass);
            if ($verify_pass) {
                $ses_data = [
                    'id'       => $data['id'],
                    'name'     => $data['name'],
                    'email'    => $data['email'],
                    'role'     => $data['role'],
                    'brand_id' => $data['brand_id'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);
                
                if (in_array($data['role'], ['admin', 'seller'])) {
                    return redirect()->to('/admin/dashboard');
                } else {
                    return redirect()->to('/');
                }
            } else {
                $session->setFlashdata('msg', 'Wrong Password');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('msg', 'Email not Found');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login');
    }
}
