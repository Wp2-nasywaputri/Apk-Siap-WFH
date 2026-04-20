<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->merge([
            'device_imei' => $request->input('device_imei') ?? $request->input('deviceId'),
        ]);

        $credentials = $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
            'device_imei' => ['nullable', 'string', 'max:255'],
        ]);

        $identity = $credentials['identity'];
        $password = $credentials['password'];
        $deviceImei = $credentials['device_imei'] ?? null;

        $user = null;

        if (Str::contains($identity, '@')) {
            $user = User::where('email', $identity)->first();
        } else {
            $employee = Employee::where('nip', $identity)
                ->orWhere('nik', $identity)
                ->first();

            if ($employee && $employee->email) {
                $user = User::where('email', $employee->email)->first();
            }
        }

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Username tidak ditemukan.',
            ], 404);
        }

        if (! Hash::check($password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password salah.',
            ], 422);
        }

        $employee = Employee::findForUser($user);

        if ($employee && $deviceImei) {
            if ($employee->device_imei === null) {
                $employee->device_imei = $deviceImei;
                $employee->device_imei_locked = true;
                $employee->device_imei_set_at = now();
                $employee->save();
            } elseif ($employee->device_imei_locked && $employee->device_imei !== $deviceImei) {
                return response()->json([
                    'success' => false,
                    'message' => 'Perangkat diganti. Hubungi admin untuk membuka lock IMEI.',
                ], 423);
            } elseif (! $employee->device_imei_locked && $employee->device_imei !== $deviceImei) {
                $employee->device_imei = $deviceImei;
                $employee->device_imei_locked = true;
                $employee->device_imei_set_at = now();
                $employee->save();
            }
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $employee?->name ?? $user->name,
                'email' => $user->email,
                'nip' => $employee?->nip,
                'nik' => $employee?->nik,
                'position' => $employee?->position,
                'workUnit' => $employee?->work_unit,
                'wfhWhitelist' => (bool) ($employee?->wfh_whitelist ?? false),
                'employeeType' => optional($employee?->type)->name,
                'golongan' => $employee?->golongan,
                'status' => $employee?->status,
                'tipeAsn' => $employee?->tipe_asn,
                'joinDate' => optional($employee?->join_date)->format('d-m-Y'),
                'contractStartDate' => optional($employee?->contract_start_date)->format('d-m-Y'),
                'contractEndDate' => optional($employee?->contract_end_date)->format('d-m-Y'),
                'placeOfBirth' => $employee?->place_of_birth,
                'dateOfBirth' => optional($employee?->date_of_birth)->format('d-m-Y'),
                'gender' => $employee?->gender,
                'religion' => $employee?->religion,
                'maritalStatus' => $employee?->marital_status,
                'bloodType' => $employee?->blood_type,
                'phone' => $employee?->phone,
                'lastEducation' => $employee?->last_education,
                'currentEducation' => $employee?->current_education,
                'photoUrl' => $employee && $employee->photo_path ? asset('storage/' . $employee->photo_path) : null,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        return response()->json([
            'message' => 'Logged out',
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        $employee = null;

        if ($user) {
            $employee = \App\Models\Employee::findForUser($user);
        }

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $employee?->name ?? $user->name,
                'email' => $user->email,
                'nip' => $employee?->nip,
                'nik' => $employee?->nik,
                'position' => $employee?->position,
                'workUnit' => $employee?->work_unit,
                'wfhWhitelist' => (bool) ($employee?->wfh_whitelist ?? false),
                'employeeType' => optional($employee?->type)->name,
                'golongan' => $employee?->golongan,
                'status' => $employee?->status,
                'tipeAsn' => $employee?->tipe_asn,
                'joinDate' => optional($employee?->join_date)->format('d-m-Y'),
                'contractStartDate' => optional($employee?->contract_start_date)->format('d-m-Y'),
                'contractEndDate' => optional($employee?->contract_end_date)->format('d-m-Y'),
                'placeOfBirth' => $employee?->place_of_birth,
                'dateOfBirth' => optional($employee?->date_of_birth)->format('d-m-Y'),
                'gender' => $employee?->gender,
                'religion' => $employee?->religion,
                'maritalStatus' => $employee?->marital_status,
                'bloodType' => $employee?->blood_type,
                'phone' => $employee?->phone,
                'lastEducation' => $employee?->last_education,
                'currentEducation' => $employee?->current_education,
                'photoUrl' => $employee && $employee->photo_path ? asset('storage/' . $employee->photo_path) : null,
            ],
        ]);
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'old_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6'],
        ]);

        $user = $request->user();

        if (! $user || ! Hash::check($data['old_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password lama tidak sesuai',
            ], 422);
        }

        $user->password = bcrypt($data['new_password']);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah',
        ]);
    }
}
