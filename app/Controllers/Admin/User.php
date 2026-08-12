<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class User extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen User',
            'users' => $this->userModel->orderBy('name', 'ASC')->findAll(),
        ];

        return view('admin/user/index', $data);
    }

    public function create()
    {
        return view('admin/user/create', ['title' => 'Tambah User']);
    }

    public function store()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'username'         => 'required|alpha_numeric|min_length[3]|max_length[100]|is_unique[users.username]',
            'email'            => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
            'role'             => 'required|in_list[admin,webdev]',
        ];

        $messages = [
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 8 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password tidak sama.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->skipValidation(true)->insert([
            'name'     => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => $this->request->getPost('role'),
        ]);

        return redirect()->to('/admin/user')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            throw new PageNotFoundException('User tidak ditemukan.');
        }

        return view('admin/user/edit', ['title' => 'Edit User', 'userData' => $user]);
    }

    public function update(int $id)
    {
        $user = $this->userModel->find($id);

        if (! $user) {
            throw new PageNotFoundException('User tidak ditemukan.');
        }

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'username' => "required|alpha_numeric|min_length[3]|max_length[100]|is_unique[users.username,id,{$id}]",
            'email'    => "required|valid_email|max_length[100]|is_unique[users.email,id,{$id}]",
            'role'     => 'required|in_list[admin,webdev]',
            'password'         => 'permit_empty|min_length[8]',
            'password_confirm' => 'permit_empty|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ((int) $id === (int) session()->get('user_id') && $this->request->getPost('role') !== 'webdev' && $user['role'] === 'webdev') {
            return redirect()->back()->withInput()->with('error', 'Anda tidak bisa menurunkan role akun sendiri.');
        }

        $data = [
            'name'     => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'role'     => $this->request->getPost('role'),
            'password' => $this->request->getPost('password'),
        ];

        $this->userModel->skipValidation(true)->update($id, $data);

        if ((int) $id === (int) session()->get('user_id')) {
            session()->set([
                'name'     => $data['name'],
                'username' => $data['username'],
                'role'     => $data['role'],
            ]);
        }

        return redirect()->to('/admin/user')->with('success', 'User berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $user = $this->userModel->find($id);

        if (! $user) {
            throw new PageNotFoundException('User tidak ditemukan.');
        }

        if ((int) $id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/user')->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $this->userModel->delete($id);

        return redirect()->to('/admin/user')->with('success', 'User berhasil dihapus.');
    }
}
