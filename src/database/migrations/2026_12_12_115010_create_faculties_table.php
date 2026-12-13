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
        Schema::create('faculties', function (Blueprint $table) {
            // คงรหัสคณะ 2 หลัก ('01', '02') เป็น Primary Key ตามระบบเดิม
            $table->string('fac_id', 2)->primary()->comment('รหัสคณะ');
            $table->string('fac_name_th', 100)->comment('ชื่อคณะภาษาไทย');
            $table->string('fac_name_en', 100)->nullable()->comment('ชื่อคณะภาษาอังกฤษ');
            $table->char('fac_flag', 1)->default('T')->comment('สถานะการใช้งาน T/F');
            $table->unsignedTinyInteger('fac_sort')->default(1)->comment('ลำดับกลุ่มคณะ');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faculties');
    }
};
