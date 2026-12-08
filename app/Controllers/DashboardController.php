<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Services\ReportService;

class DashboardController extends BaseController
{
    public function admin()
    {
        $organizerId = session()->get('role_slug') === 'event_organizer' ? (int) session()->get('user_id') : null;
        $stats = (new ReportService())->getDashboardStats($organizerId);

        return view('admin/dashboard', [
            'title' => 'Dashboard Pengelola — TIKETIN',
            'stats' => $stats,
        ]);
    }

    public function users()
    {
        return view('admin/users', [
            'title' => 'Kelola Pengguna — TIKETIN',
            'users' => (new UserModel())->select('users.*, roles.role_name')->join('roles', 'roles.id = users.role_id')->findAll(),
        ]);
    }

    public function toggleUserStatus(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);
        if ($user) {
            $nextStatus = $user['status'] === 'active' ? 'inactive' : 'active';
            $userModel->update($id, ['status' => $nextStatus]);
        }

        return redirect()->back()->with('success', 'Status pengguna diperbarui.');
    }
}
