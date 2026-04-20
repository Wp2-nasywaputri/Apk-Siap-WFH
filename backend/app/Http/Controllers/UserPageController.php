<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UserPageController extends Controller
{
    public function index(Request $request)
    {
        $current = auth()->user();
        if (! $current || ! $current->isSuperAdmin()) {
            abort(403);
        }

        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', '%'.$search.'%')
                    ->orWhere('email', 'ilike', '%'.$search.'%');
            });
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();

        $employees = Employee::whereIn('email', $users->pluck('email')->all())->get()->keyBy('email');
        $employeesForSelect = Employee::orderBy('name')->get(['id', 'name', 'nip', 'nik', 'email']);

        return view('users.index', [
            'users' => $users,
            'employeesByEmail' => $employees,
            'employeesForSelect' => $employeesForSelect,
        ]);
    }

    public function store(Request $request)
    {
        $current = auth()->user();
        if (! $current || ! $current->isSuperAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'user_type' => ['required', 'in:employee,admin,superadmin'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'user_type' => $data['user_type'],
            'password' => '123',
        ]);

        return redirect()
            ->route('users.index')
            ->with('status', 'User baru berhasil dibuat. Password awal: 123');
    }

    public function resetPassword(User $user)
    {
        $current = auth()->user();
        if (! $current || ! $current->isSuperAdmin()) {
            abort(403);
        }

        $user->password = '123';
        $user->save();

        return redirect()
            ->route('users.index')
            ->with('status', 'Password pengguna berhasil direset menjadi 123.');
    }

    public function update(Request $request, User $user)
    {
        $current = auth()->user();
        if (! $current || ! $current->isSuperAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'user_type' => ['required', 'in:employee,admin,superadmin'],
        ]);

        $user->user_type = $data['user_type'];
        $user->save();

        return redirect()
            ->route('users.index')
            ->with('status', 'Tipe user berhasil diperbarui.');
    }
}
