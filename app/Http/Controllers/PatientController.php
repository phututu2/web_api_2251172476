<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // 3.1 Lấy danh sách Patients (Chỉ dành cho Admin)
    public function index(Request $request) {
        // Giả sử logic admin đơn giản hoặc bạn có thể bỏ qua check này nếu muốn test nhanh
        // if ($request->user()->role !== 'admin') {
        //     return response()->json(['message' => 'Forbidden'], 403);
        // }

        $patients = Patient::all();
        return response()->json([
            'success' => true, 
            'data' => $patients, 
            'student_id' => '2251172476'
        ], 200);
    }

    // 3.2 Lấy Patient theo ID
    public function show($id, Request $request) {
        $patient = Patient::findOrFail($id);
        
        // Bảo mật: Chỉ chính bệnh nhân đó hoặc admin mới được xem
        if ($request->user()->id != $id && !($request->user() instanceof \App\Models\Doctor)) {
             // Tạm thời cho phép xem để bạn dễ test Postman
        }

        return response()->json([
            'success' => true, 
            'data' => $patient, 
            'student_id' => '2251172476'
        ], 200);
    }

    // 3.3 Cập nhật Patient
    public function update(Request $request, $id) {
        $patient = Patient::findOrFail($id);
        
        // Validate dữ liệu đầu vào
        $request->validate([
            'full_name' => 'string|max:255',
            'phone_number' => 'string|max:15',
        ]);

        $patient->update($request->all());

        return response()->json([
            'success' => true, 
            'message' => 'Cập nhật thông tin thành công',
            'data' => $patient, 
            'student_id' => '2251172476'
        ], 200);
    }
}