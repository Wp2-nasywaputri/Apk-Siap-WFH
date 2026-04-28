<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Schema;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('type');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('employee_type_id')) {
            $query->where('employee_type_id', $request->integer('employee_type_id'));
        }

        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:employees,nip'],
            'nik' => ['required', 'string', 'max:50', 'unique:employees,nik'],
            'employee_type_id' => ['required', 'integer', 'exists:employee_types,id'],
            'is_ios_user' => ['nullable', 'boolean'],
            'position' => ['nullable', 'string', 'max:255'],
            'work_unit' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', 'unique:employees,email'],
            'address' => ['nullable', 'string'],
            'status' => ['nullable', 'in:active,inactive'],
            'join_date' => ['nullable', 'date'],
        ]);

        if (!isset($data['status'])) {
            $data['status'] = 'active';
        }
        if (Schema::hasColumn('employees', 'is_ios_user')) {
            $data['is_ios_user'] = $request->boolean('is_ios_user');
        } else {
            unset($data['is_ios_user']);
        }

        $employee = Employee::create($data);

        return response()->json($employee->load('type'), 201);
    }

    public function show(Employee $employee)
    {
        $employee->load('type');

        return response()->json($employee);
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:employees,nip,' . $employee->id],
            'nik' => ['sometimes', 'required', 'string', 'max:50', 'unique:employees,nik,' . $employee->id],
            'employee_type_id' => ['sometimes', 'required', 'integer', 'exists:employee_types,id'],
            'is_ios_user' => ['nullable', 'boolean'],
            'position' => ['nullable', 'string', 'max:255'],
            'work_unit' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', 'unique:employees,email,' . $employee->id],
            'address' => ['nullable', 'string'],
            'status' => ['nullable', 'in:active,inactive'],
            'join_date' => ['nullable', 'date'],
        ]);

        if (array_key_exists('is_ios_user', $data)) {
            if (Schema::hasColumn('employees', 'is_ios_user')) {
                $data['is_ios_user'] = $request->boolean('is_ios_user');
            } else {
                unset($data['is_ios_user']);
            }
        }

        $employee->update($data);

        return response()->json($employee->load('type'));
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return response()->json([], 204);
    }
}
