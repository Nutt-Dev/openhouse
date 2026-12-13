<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    // ระบุ Primary Key ที่ไม่ใช่ 'id' และเป็น String ('01', '02')
    protected $primaryKey = 'fac_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'fac_id',
        'fac_name_th',
        'fac_name_en',
        'fac_flag',
        'fac_sort',
    ];

    // Scope เสริมสำหรับดึงเฉพาะคณะที่เปิดใช้งาน (โชว์สกิล Clean Code ตอนสัมภาษณ์)
    public function scopeActive($query)
    {
        return $query->where('fac_flag', 'T')->orderBy('fac_sort')->orderBy('fac_id');
    }
}
