<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->string('station_code', 20)->unique()->comment('รหัสฐาน เช่น STATION 01');
            $table->string('fac_id', 2)->nullable()->comment('เชื่อมรหัสคณะจาก faculties');
            $table->string('name', 150)->comment('ชื่อฐานกิจกรรม');
            $table->string('category', 30)->comment('หมวดหมู่: tech, science, business, stage');
            $table->text('description')->nullable()->comment('รายละเอียดกิจกรรม');
            $table->string('location', 200)->comment('สถานที่ตั้งอาคาร/ชั้น');
            $table->text('schedule_info')->nullable()->comment('รอบเวลาจัดกิจกรรม');
            $table->boolean('is_highlight')->default(false)->comment('ฐานไฮไลต์');
            $table->timestamps();

            // Foreign Key เชื่อมไปยัง faculties.fac_id
            $table->foreign('fac_id')->references('fac_id')->on('faculties')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stations');
    }
};
