<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('patient_id');
    $table->unsignedBigInteger('doctor_id');
    $table->date('appointment_date'); // Đề ghi Timestamp nhưng logic là Date cho ngày
    $table->string('appointment_time'); // String "09:00"
    $table->string('reason');
    $table->enum('status', ['scheduled', 'confirmed', 'completed', 'cancelled', 'no_show'])->default('scheduled');
    $table->text('diagnosis')->nullable();
    $table->text('prescription')->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();

    // Foreign Keys [cite: 74-77]
    $table->foreign('patient_id')->references('id')->on('patients')->onDelete('restrict');
    $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('restrict');
    
    // Unique constraint: Không đặt trùng doctor, ngày, giờ nếu chưa huỷ [cite: 79]
    // Lưu ý: Unique phức tạp có điều kiện (status != cancelled) khó làm ở DB level MySQL đơn thuần, ta sẽ xử lý ở Logic Code.
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
