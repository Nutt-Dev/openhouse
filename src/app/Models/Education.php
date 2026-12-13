<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
     use HasFactory;

    protected $table = 'educations';
    protected $primaryKey = 'edu_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'edu_id',
        'edu_desc',
        'edu_flag',
        'edu_sort',
    ];

    // ดึงเฉพาะระดับการศึกษาที่เปิดใช้งาน เรียงตาม edu_sort
    public function scopeActive($query)
    {
        return $query->where('edu_flag', 'T')->orderBy('edu_sort')->orderBy('edu_id');
    }
}
