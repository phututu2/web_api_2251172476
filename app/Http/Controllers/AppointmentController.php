<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    // 5.1 Đặt lịch hẹn
    public function store(Request $request) {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'reason' => 'required|string'
        ]);

        // Logic kiểm tra trùng lịch (Mục 5.1 - Ràng buộc)
        $exists = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Khung giờ này bác sĩ đã có lịch hẹn!'], 422);
        }

        $appointment = Appointment::create([
            'patient_id' => $request->user()->id, // Lấy ID từ token
            'doctor_id' => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'reason' => $request->reason,
            'status' => 'scheduled'
        ]);

        return response()->json(['success' => true, 'data' => $appointment, 'student_id' => '2251172476'], 201);
    }

    // 5.2 Chi tiết lịch hẹn
    public function show($id) {
        $appointment = Appointment::with(['doctor', 'patient'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $appointment, 'student_id' => '2251172476']);
    }

    // 5.3 Lịch hẹn của bệnh nhân (Sắp xếp mới nhất lên đầu)
    public function patientAppointments($id) {
        $appointments = Appointment::where('patient_id', $id)
            ->orderBy('appointment_date', 'desc')
            ->get();
        return response()->json(['success' => true, 'data' => $appointments, 'student_id' => '2251172476']);
    }

    // 5.4 Lịch hẹn của bác sĩ
    public function doctorAppointments($id) {
        $appointments = Appointment::where('doctor_id', $id)
            ->orderBy('appointment_date', 'desc')
            ->get();
        return response()->json(['success' => true, 'data' => $appointments, 'student_id' => '2251172476']);
    }

    // 5.6 Xác nhận lịch hẹn (Confirmed)
    public function confirm($id) {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'confirmed']);
        return response()->json(['message' => 'Lịch hẹn đã được xác nhận', 'student_id' => '2251172476']);
    }

    // 5.7 Hoàn thành khám bệnh
    public function complete(Request $request, $id) {
        $request->validate([
            'diagnosis' => 'required',
            'prescription' => 'required'
        ]);

        $appointment = Appointment::findOrFail($id);
        $appointment->update([
            'status' => 'completed',
            'diagnosis' => $request->diagnosis,
            'prescription' => $request->prescription,
            'notes' => $request->notes
        ]);

        return response()->json(['success' => true, 'message' => 'Đã hoàn thành ca khám', 'student_id' => '2251172476']);
    }

    // 5.8 Hủy lịch hẹn
    public function destroy($id) {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'cancelled']);
        return response()->json(['message' => 'Lịch hẹn đã được hủy', 'student_id' => '2251172476']);
    }
}