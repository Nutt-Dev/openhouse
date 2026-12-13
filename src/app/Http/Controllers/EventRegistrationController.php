<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faculty;
use App\Models\Education;
use App\Models\Participant;
use App\Models\Station; 
use App\Models\CheckinLog; 
use Illuminate\Support\Facades\DB;

class EventRegistrationController extends Controller
{

    // หน้าแรก (Landing Page) แสดงรายละเอียดงาน ฐานกิจกรรม และวิธีแลกของรางวัล
    public function landing()
    {
        $stations = Station::with('faculty')->orderBy('id')->get();
        return view('event.landing', compact('stations'));
    }
    
    // 1. แสดงหน้าฟอร์มลงทะเบียน (ดึงข้อมูล Master จาก DB จริง)
    public function create()
    {
        // เรียกใช้ scopeActive() ที่เราสร้างไว้ใน Model
        $faculties = Faculty::active()->get();
        $educations = Education::active()->get();

        return view('event.register', compact('faculties', 'educations'));
    }

    // 2. รับข้อมูลจากฟอร์ม ตรวจสอบความถูกต้อง และบันทึกลง Database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'participant_type'  => 'required|in:student,parent,teacher,general',
            'first_name'        => 'required|string|max:100',
            'last_name'         => 'required|string|max:100',
            'phone'             => 'required|string|max:20',
            'email'             => 'required|email|max:150',
            'school_name'       => 'nullable|string|max:200',
            'edu_id'            => 'nullable|exists:educations,edu_id',
            'interested_fac_id' => 'nullable|exists:faculties,fac_id',
        ]);

        $participant = DB::transaction(function () use ($validated) {
            $lastId = Participant::lockForUpdate()->max('id') ?? 0;
            $nextNumber = str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);
            $validated['ticket_code'] = 'REG-2026-' . $nextNumber;

            if (in_array($validated['participant_type'], ['parent', 'general'])) {
                $validated['school_name'] = null;
                $validated['edu_id'] = null;
            }

            return Participant::create($validated);
        });

        // เก็บข้อมูลลง Session เพื่อ Login อัตโนมัติหลังสมัครเสร็จ
        session([
            'participant_id'   => $participant->id,
            'participant_name' => $participant->first_name,
            'ticket_code'      => $participant->ticket_code,
        ]);

        return redirect()->route('event.ticket')
            ->with('success', 'ลงทะเบียนสำเร็จ! ออกบัตรเข้างานเรียบร้อยแล้ว');
    }

    // [ใหม่] แสดงหน้า Login สำหรับผู้เข้าร่วมงาน
    public function showLoginForm()
    {
        if (session()->has('participant_id')) {
            return redirect()->route('event.ticket');
        }
        return view('event.login');
    }

    // [ใหม่] ตรวจสอบการ Login (ใช้ เบอร์โทรศัพท์ + รหัสบัตร หรือ อีเมล)
    public function login(Request $request)
    {
        $request->validate([
            'phone'      => 'required|string',
            'credential' => 'required|string', // รับได้ทั้ง รหัสบัตร (REG-2026-XXXX) หรือ อีเมล
        ], [
            'phone.required'      => 'กรุณากรอกเบอร์โทรศัพท์ที่ใช้ลงทะเบียน',
            'credential.required' => 'กรุณากรอกรหัสบัตรเข้างาน หรือ อีเมล',
        ]);

        $phone = trim($request->phone);
        $cred  = trim($request->credential);

        $participant = Participant::where('phone', $phone)
            ->where(function ($query) use ($cred) {
                $query->where('ticket_code', strtoupper($cred))
                      ->orWhere('email', $cred);
            })
            ->first();

        if (!$participant) {
            return back()->withInput()->with('error', 'ข้อมูลไม่ถูกต้อง! ไม่พบเบอร์โทรศัพท์คู่กับรหัสบัตรหรืออีเมลนี้');
        }

        // บันทึก Session การเข้าสู่ระบบ
        session([
            'participant_id'   => $participant->id,
            'participant_name' => $participant->first_name,
            'ticket_code'      => $participant->ticket_code,
        ]);

        return redirect()->route('event.ticket')
            ->with('success', "ยินดีต้อนรับกลับเข้าสู่ระบบ คุณ{$participant->first_name}");
    }

     // [ใหม่] ออกจากระบบ (Logout)
    public function logout()
    {
        session()->forget(['participant_id', 'participant_name', 'ticket_code']);
        return redirect()->route('event.login')->with('success', 'ออกจากระบบเรียบร้อยแล้ว');
    }

    // 3. แสดงหน้าบัตรเข้างาน (ดึงข้อมูลจริงจาก ticket_code)
    public function ticket()
    {
        $participantId = session('participant_id');

        // 1. ดึงข้อมูลส่วนตัวของผู้เข้าร่วมงาน
        $participant = Participant::with(['education', 'interestedFaculty'])
            ->findOrFail($participantId);

        // 2. ดึงข้อมูลฐานกิจกรรมทั้งหมด
        $stations = Station::with('faculty')->orderBy('id')->get();

        // 3. ดึงรายการ station_id ที่คนนี้สแกนผ่านแล้ว
        $completedStationIds = CheckinLog::where('participant_id', $participantId)
            ->pluck('station_id')
            ->toArray();

        // 4. นับจำนวนฐานแยกตามหมวดหมู่สำหรับปุ่มกรอง
        $counts = [
            'all'      => $stations->count(),
            'tech'     => $stations->where('category', 'tech')->count(),
            'science'  => $stations->where('category', 'science')->count(),
            'business' => $stations->where('category', 'business')->count(),
            'stage'    => $stations->where('category', 'stage')->count(),
        ];

        return view('event.ticket', compact('participant', 'stations', 'completedStationIds', 'counts'));
    }

    // 4. ค้นหาบัตรเข้างานจากเบอร์โทรศัพท์ หรือ อีเมล
    public function search(Request $request)
    {
        $keyword = trim($request->input('keyword'));
        $results = collect(); // สร้าง Collection ว่างไว้ก่อน

        if (!empty($keyword)) {
            $results = Participant::with(['education', 'interestedFaculty'])
                ->where('phone', $keyword)
                ->orWhere('email', $keyword)
                ->orWhere('ticket_code', strtoupper($keyword))
                ->latest()
                ->get();
        }

        return view('event.search', compact('results', 'keyword'));
    }

}
