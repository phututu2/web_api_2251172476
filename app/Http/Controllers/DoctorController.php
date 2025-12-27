<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorSchedule; // Đảm bảo bạn đã có model này
use Illuminate\Http\Request;

class DoctorController extends Controller {
    
    // 4.1 Lấy danh sách Doctor (Public) - Có tìm kiếm và lọc
    public function index(Request $request) {
        $query = Doctor::query();
        
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('full_name', 'like', "%{$request->search}%")
                  ->orWhere('specialization', 'like', "%{$request->search}%");
            });
        }
        
        if ($request->specialization) {
            $query->where('specialization', $request->specialization);
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(), 
            'student_id' => '2251172476'
        ]);
    }

    // 4.2 Lấy chi tiết Doctor và lịch làm việc
    public function show($id) {
        $doctor = Doctor::with('schedules')->findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $doctor, 
            'student_id' => '2251172476'
        ]);
    }

    // 4.3 Cập nhật thông tin Doctor
    public function update(Request $request, $id) {
        $doctor = Doctor::findOrFail($id);
        
        // Chỉ cho phép bác sĩ cập nhật thông tin của chính mình
        if ($request->user()->id != $doctor->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $doctor->update($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thành công',
            'data' => $doctor,
            'student_id' => '2251172476'
        ]);
    }

    // 4.4 Lấy danh sách lịch làm việc của 1 bác sĩ
    public function indexSchedule($id) {
        $schedules = DoctorSchedule::where('doctor_id', $id)->get();
        return response()->json([
            'success' => true,
            'data' => $schedules,
            'student_id' => '2251172476'
        ]);
    }

    // 4.4 Thêm lịch làm việc mới
    public function storeSchedule(Request $request, $id) {
        $request->validate([
            'day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time' => 'required',
            'end_time' => 'required'
        ]);

        $schedule = DoctorSchedule::create([
            'doctor_id' => $id,
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_available' => true
        ]);

        return response()->json([
            'success' => true,
            'data' => $schedule,
            'student_id' => '2251172476'
        ], 201);
    }

    // 4.4 Cập nhật lịch làm việc
    public function updateSchedule(Request $request, $id, $schedule_id) {
        $schedule = DoctorSchedule::where('doctor_id', $id)->findOrFail($schedule_id);
        $schedule->update($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Lịch đã được cập nhật',
            'student_id' => '2251172476'
        ]);
    }

    // 4.4 Xóa lịch làm việc
    public function deleteSchedule($id, $schedule_id) {
        $schedule = DoctorSchedule::where('doctor_id', $id)->findOrFail($schedule_id);
        $schedule->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Đã xóa lịch làm việc',
            'student_id' => '2251172476'
        ]);
    }
}