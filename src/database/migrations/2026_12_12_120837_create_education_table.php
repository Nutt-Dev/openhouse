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
        Schema::create('educations', function (Blueprint $table) {
            $table->string('edu_id', 2)->primary()->comment('รหัสระดับการศึกษา');
            $table->string('edu_desc', 100)->comment('ชื่อระดับการศึกษา');
            $table->char('edu_flag', 1)->default('T')->comment('สถานะการใช้งาน T/F');
            $table->unsignedTinyInteger('edu_sort')->default(1)->comment('ลำดับการแสดงผล');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};
