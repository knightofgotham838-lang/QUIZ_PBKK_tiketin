<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login', ['title' => 'Login — TIKETIN']);
    }

    public function processLogin()
    {
        $email = $this->request->getPost('email');
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->select('users.*, roles.role_slug, roles.role_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.email', $email)
            ->first();

        if (! $user || ! password_verify($password, $user['password']) || $user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Email atau password tidak valid.');
        }

        session()->set([
            'is_logged_in' => true,
            'user_id'      => $user['id'],
            'user_name'    => $user['name'],
            'role_slug'    => $user['role_slug'],
        ]);

        return match ($user['role_slug']) {
            'super_admin', 'event_organizer' => redirect()->to('/admin/dashboard'),
            'ticket_officer'                 => redirect()->to('/officer/scanner'),
            default                          => redirect()->to('/customer/dashboard'),
        };
    }

    public function register()
    {
        return view('auth/register', ['title' => 'Registrasi — TIKETIN']);
    }

    public function processRegister()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[120]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $customerRole = (new RoleModel())->where('role_slug', 'customer')->first();

        (new UserModel())->insert([
            'role_id'  => $customerRole['id'],
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'phone'    => $this->request->getPost('phone'),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'   => 'active',
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
