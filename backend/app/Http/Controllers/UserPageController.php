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

        return view('users.index', [
            'users' => $users,
            'employeesByEmail' => $employees,
        ]);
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
