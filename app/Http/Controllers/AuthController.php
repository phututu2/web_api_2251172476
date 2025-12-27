<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 2.1 Đăng ký Patient [cite: 90]
    public function registerPatient(Request $request) {
        $data = $request->validate([
            'email' => 'required|email|unique:patients',
            'password' => 'required|min:6',
            'full_name' => 'required|string',
        ]);
        $data['password'] = Hash::make($request->password);
        $patient = Patient::create($data);
        return response()->json(['success' => true, 'student_id' => '2251172476'], 201);
    }

    // 2.2 Đăng ký Doctor [cite: 104]
    public function registerDoctor(Request $request) {
        $data = $request->validate([
            'email' => 'required|email|unique:doctors',
            'password' => 'required|min:6',
            'full_name' => 'required|string',
            'specialization' => 'required|string',
            'consultation_fee' => 'required|numeric',
        ]);
        $data['password'] = Hash::make($request->password);
        $doctor = Doctor::create($data);
        return response()->json(['success' => true, 'student_id' => '2251172476'], 201);
    }

    // 2.3 Đăng nhập [cite: 118, 122-127]
    public function login(Request $request) {
        $request->validate(['email' => 'required|email', 'password' => 'required', 'role' => 'required']);
        
        $user = ($request->role == 'patient') 
            ? Patient::where('email', $request->email)->first() 
            : Doctor::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'token' => $user->createToken('auth_token')->plainTextToken,
                'user' => $user,
                'role' => $request->role
            ],
            'student_id' => '2251172476' // Yêu cầu bắt buộc 
        ]);
    }

    // 3.4 Lấy thông tin cá nhân [cite: 138]
    public function me(Request $request) {
        return response()->json([
            'success' => true, 
            'data' => $request->user(), 
            'student_id' => '2251172476'
        ]);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'Đã đăng xuất thành công',
            'student_id' => '2251172476'
        ]);
    }
}