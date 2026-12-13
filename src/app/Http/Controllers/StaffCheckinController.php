<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Participant;
use App\Models\Station;
use App\Models\CheckinLog;
use App\Models\Staff;


class StaffCheckinController extends Controller
{
    // 1. แสดงหน้าสแกนเช็กอินสำหรับสตาฟ
    public function index()
    {
        $stations = Station::orderBy('id')->get();
        $totalCheckedIn = Participant::whereNotNull('checked_in_at')->count();
        
        // ดึงรายชื่อคนที่เพิ่งเช็กอินเข้างานล่าสุด 5 คน
        $recentCheckins = Participant::whereNotNull('checked_in_at')
            ->orderByDesc('checked_in_at')
            ->take(5)
            ->get();

        return view('event.checkin', compact('stations', 'totalCheckedIn', 'recentCheckins'));
    }

    // 2. รับรหัส QR Code / รหัสบัตร ผ่าน AJAX เพื่อบันทึกลง Database จริง
    public function scan(Request $request)
    {
        $request->validate([
            'ticket_code' => 'required|string',
            'scan_point'  => 'required|string', // 'GATE01' หรือ station_id
        ]);

        // ตัดคำนำหน้า 'OPH2026-' ออก (ถ้ามี)
        $cleanCode = strtoupper(trim(str_replace('OPH2026-', '', $request->ticket_code)));

        // ค้นหาผู้เข้าร่วมงานจากรหัสบัตร
        $participant = Participant::where('ticket_code', $cleanCode)->first();

        if (!$participant) {
            return response()->json([
                'status'  => 'error',
                'message' => "ไม่พบรหัสบัตร {$cleanCode} ในระบบ กรุณาตรวจสอบอีกครั้ง"
            ], 404);
        }

        $typeLabels = [
            'student' => 'นักเรียน / นักศึกษา',
            'parent'  => 'ผู้ปกครอง',
            'teacher' => 'ครู / อาจารย์แนะแนว',
            'general' => 'บุคคลทั่วไป',
        ];
        $typeName = $typeLabels[$participant->participant_type] ?? 'ผู้เข้าร่วมงาน';

        // กรณีที่ 1: สแกนเข้างานประตูหลัก (GATE 01)
        if ($request->scan_point === 'GATE01') {
            $alreadyCheckedIn = !is_null($participant->checked_in_at);

            if (!$alreadyCheckedIn) {
                $participant->update(['checked_in_at' => now()]);
            }

            $totalCheckedIn = Participant::whereNotNull('checked_in_at')->count();

            return response()->json([
                'status'           => 'success',
                'message'          => $alreadyCheckedIn
                    ? "เช็กอินซ้ำ: {$participant->first_name} {$participant->last_name} ลงทะเบียนเข้างานไปแล้ว"
                    : "เช็กอินเข้างานสำเร็จ! ยินดีต้อนรับ {$participant->first_name} {$participant->last_name}",
                'participant_name' => "{$participant->first_name} {$participant->last_name}",
                'ticket_code'      => $participant->ticket_code,
                'participant_type' => $typeName,
                'time'             => now()->format('H:i') . ' น.',
                'total_checked_in' => $totalCheckedIn,
                'is_duplicate'     => $alreadyCheckedIn,
            ]);
        }

        // กรณีที่ 2: สแกนเก็บแต้มตามฐานกิจกรรมแต่ละคณะ
        $station = Station::find($request->scan_point);
        if (!$station) {
            return response()->json(['status' => 'error', 'message' => 'ไม่พบข้อมูลฐานกิจกรรม'], 404);
        }

        // ถ้ายังไม่เคยเช็กอินหน้าประตูหลัก ให้เช็กอินเข้างานให้อัตโนมัติด้วย
        if (is_null($participant->checked_in_at)) {
            $participant->update(['checked_in_at' => now()]);
        }

        // บันทึกประวัติเข้าฐาน (firstOrCreate ป้องกันการสแกนฐานเดิมซ้ำ)
        $log = CheckinLog::firstOrCreate(
            ['participant_id' => $participant->id, 'station_id' => $station->id],
            ['scanned_by' => $station->station_code]
        );

        $isDuplicate = !$log->wasRecentlyCreated;
        $totalCheckedIn = Participant::whereNotNull('checked_in_at')->count();

        return response()->json([
            'status'           => 'success',
            'message'          => $isDuplicate
                ? "สะสมแต้มซ้ำ: {$participant->first_name} เคยสแกนฐาน {$station->station_code} ไปแล้ว"
                : "รับตราประทับ {$station->station_code} สำเร็จ! ({$participant->first_name} {$participant->last_name})",
            'participant_name' => "{$participant->first_name} {$participant->last_name}",
            'ticket_code'      => $participant->ticket_code,
            'participant_type' => $station->station_code,
            'time'             => now()->format('H:i') . ' น.',
            'total_checked_in' => $totalCheckedIn,
            'is_duplicate'     => $isDuplicate,
        ]);
    }

    // 3. หน้า Admin Dashboard สรุปยอดสถิติจริงทั้งหมดจาก Database
    public function dashboard()
    {
        // ยอดลงทะเบียนทั้งหมด และยอดเช็กอินเข้างานแล้ว
        $totalRegistered = Participant::count();
        $totalCheckedIn  = Participant::whereNotNull('checked_in_at')->count();
        $checkinPercent  = $totalRegistered > 0 ? round(($totalCheckedIn / $totalRegistered) * 100, 1) : 0;

        // นับจำนวนคนที่เก็บแต้มครบ 4 ฐานขึ้นไป
        $missionCompleted = Participant::has('checkinLogs', '>=', 4)->count();

        // นับแยกตามประเภทผู้เข้าร่วมงาน
        $typeCounts = [
            'student' => Participant::where('participant_type', 'student')->count(),
            'parent'  => Participant::where('participant_type', 'parent')->count(),
            'teacher' => Participant::where('participant_type', 'teacher')->count(),
            'general' => Participant::where('participant_type', 'general')->count(),
        ];
        $studentPercent = $totalRegistered > 0 ? round(($typeCounts['student'] / $totalRegistered) * 100) : 0;

        // ดึงสถิติยอดคนสแกนเข้าชมแต่ละฐาน (ใช้ withCount นับจำนวนแถวใน checkin_logs อัตโนมัติ)
        $stationsStats = Station::with('faculty')
            ->withCount('checkinLogs')
            ->orderByDesc('checkin_logs_count')
            ->get();

        // รายชื่อผู้ลงทะเบียนล่าสุด 10 คน
        $latestParticipants = Participant::with(['education', 'interestedFaculty'])
            ->latest()
            ->take(10)
            ->get();

        return view('event.dashboard', compact(
            'totalRegistered',
            'totalCheckedIn',
            'checkinPercent',
            'missionCompleted',
            'typeCounts',
            'studentPercent',
            'stationsStats',
            'latestParticipants'
        ));
    }

    // แสดงหน้า Login ฝั่ง Staff
    public function showLoginForm()
    {
        if (session()->has('staff_id')) {
            return redirect()->route('event.checkin');
        }
        return view('event.staff_login');
    }

    // ตรวจสอบการเข้าสู่ระบบ Staff
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $staff = Staff::where('username', trim($request->username))->first();

        if (!$staff || !Hash::check($request->password, $staff->password)) {
            return back()->withInput()->with('error', 'ชื่อผู้ใช้งานหรือรหัสผ่านไม่ถูกต้อง');
        }

        session([
            'staff_id'       => $staff->id,
            'staff_name'     => $staff->name,
            'staff_role'     => $staff->role,
            'assigned_point' => $staff->assigned_point,
        ]);

        return redirect()->route('event.checkin')
            ->with('success', "เข้าสู่ระบบสำเร็จ ยินดีต้อนรับ {$staff->name}");
    }

    // ออกจากระบบ Staff
    public function logout()
    {
        session()->forget(['staff_id', 'staff_name', 'staff_role', 'assigned_point']);
        return redirect()->route('staff.login')->with('success', 'ออกจากระบบเจ้าหน้าที่เรียบร้อยแล้ว');
    }
}
