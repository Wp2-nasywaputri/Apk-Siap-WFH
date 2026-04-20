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

        $employee = Employee::where('email', $user->email)->first();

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

        if ($user && $user->email) {
            $employee = \App\Models\Employee::where('email', $user->email)->first();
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
