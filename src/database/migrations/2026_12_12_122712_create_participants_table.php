<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 30)->unique()->comment('รหัสบัตรเข้างาน เช่น REG-2026-0001');
            $table->string('participant_type', 20)->comment('student, parent, teacher, general');
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('phone', 20)->index();
            $table->string('email', 150)->index();
            $table->string('school_name', 200)->nullable();
            $table->string('edu_id', 2)->nullable()->comment('เชื่อมระดับการศึกษาจาก educations');
            $table->string('interested_fac_id', 2)->nullable()->comment('เชื่อมคณะที่สนใจจาก faculties');
            $table->timestamp('checked_in_at')->nullable()->comment('เวลาเช็กอินเข้างานหน้าประตูหลัก');
            $table->timestamps();

            // Foreign Keys เชื่อมไปยังตาราง Master เดิม
            $table->foreign('edu_id')->references('edu_id')->on('educations')->onDelete('set null');
            $table->foreign('interested_fac_id')->references('fac_id')->on('faculties')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
