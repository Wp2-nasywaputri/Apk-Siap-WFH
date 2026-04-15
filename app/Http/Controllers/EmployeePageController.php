<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EmployeePageController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('type');

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', '%' . $search . '%')
                    ->orWhere('nip', 'ilike', '%' . $search . '%')
                    ->orWhere('nik', 'ilike', '%' . $search . '%');
            });
        }

        if ($request->filled('employee_type_id')) {
            $query->where('employee_type_id', $request->integer('employee_type_id'));
        }

        $employees = $query->orderBy('name')->paginate(15)->withQueryString();
        $types = EmployeeType::orderBy('name')->get();

        return view('employees.index', compact('employees', 'types'));
    }

    public function create()
    {
        $types = EmployeeType::orderBy('name')->get();

        return view('employees.create', compact('types'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:employees,nip'],
            'nik' => ['required', 'string', 'max:50', 'unique:employees,nik'],
            'employee_type_id' => ['required', 'integer', 'exists:employee_types,id'],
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

        Employee::create($data);

        return redirect()->route('employees.index');
    }

    public function edit(Employee $employee)
    {
        $types = EmployeeType::orderBy('name')->get();

        return view('employees.edit', compact('employee', 'types'));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:employees,nip,' . $employee->id],
            'nik' => ['required', 'string', 'max:50', 'unique:employees,nik,' . $employee->id],
            'employee_type_id' => ['required', 'integer', 'exists:employee_types,id'],
            'position' => ['nullable', 'string', 'max:255'],
            'work_unit' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', 'unique:employees,email,' . $employee->id],
            'address' => ['nullable', 'string'],
            'status' => ['nullable', 'in:active,inactive'],
            'join_date' => ['nullable', 'date'],
        ]);

        if (!isset($data['status'])) {
            $data['status'] = 'active';
        }

        $employee->update($data);

        return redirect()->route('employees.index');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index');
    }
}

