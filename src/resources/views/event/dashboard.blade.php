@extends('layouts.app')

@section('title', 'Admin Dashboard | OPEN HOUSE')

@section('content')
<div class="container">
    <!-- ส่วนหัวข้อ Dashboard -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <span class="badge badge-space mb-2 px-3 py-2 rounded-pill">
                <i class="bi bi-speedometer2 me-1"></i> MISSION CONTROL CENTER
            </span>
            <h3 class="fw-bold text-purple-glow mb-1">Dashboard สรุปยอดผู้เข้าร่วมงาน</h3>
            <p class="text-light opacity-75 small mb-0">ภาพรวมสถิติการลงทะเบียน การเช็กอินเข้างาน และความนิยมของแต่ละฐานกิจกรรม</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('event.checkin') }}" class="btn btn-space btn-sm rounded-pill px-3 fw-semibold">
                <i class="bi bi-qr-code-scan me-1"></i>ไปจุดสแกนสตาฟ
            </a>
            <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3" onclick="window.print()">
                <i class="bi bi-printer me-1"></i>พิมพ์รายงาน
            </button>
        </div>
    </div>

    <!-- แถวที่ 1: การ์ดตัวเลขสถิติหลัก 4 ใบ -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card space-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-light opacity-75 d-block mb-1">ลงทะเบียนล่วงหน้าทั้งหมด</small>
                        <h2 class="fw-bold text-white mb-0" style="font-family: 'Orbitron', sans-serif;">{{ number_format($totalRegistered) }}</h2>
                    </div>
                    <div class="p-2 rounded-3 bg-purple-light text-purple">
                        <i class="bi bi-people-fill fs-4 text-purple-glow"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card space-card p-3 h-100 border-success">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-light opacity-75 d-block mb-1">เช็กอินเข้างานแล้ว (หน้างาน)</small>
                        <h2 class="fw-bold text-success mb-0" style="font-family: 'Orbitron', sans-serif;">{{ number_format($totalCheckedIn) }}</h2>
                    </div>
                    <div class="p-2 rounded-3 bg-success bg-opacity-25 text-success">
                        <i class="bi bi-person-check-fill fs-4"></i>
                    </div>
                </div>
                <small class="text-light opacity-75 mt-2 d-block">คิดเป็น {{ $checkinPercent }} % ของยอดลงทะเบียน</small>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card space-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-light opacity-75 d-block mb-1">พิชิตภารกิจครบ 4 ฐาน</small>
                        <h2 class="fw-bold text-purple-glow mb-0" style="font-family: 'Orbitron', sans-serif;">{{ number_format($missionCompleted) }}</h2>
                    </div>
                    <div class="p-2 rounded-3" style="background: rgba(168, 85, 247, 0.2);">
                        <i class="bi bi-award-fill fs-4 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card space-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-light opacity-75 d-block mb-1">สัดส่วนผู้เข้าร่วมหลัก</small>
                        <h2 class="fw-bold text-white mb-0" style="font-family: 'Orbitron', sans-serif;">{{ $studentPercent }} %</h2>
                    </div>
                    <div class="p-2 rounded-3" style="background: rgba(168, 85, 247, 0.2);">
                        <i class="bi bi-mortarboard-fill fs-4 text-purple-glow"></i>
                    </div>
                </div>
                <small class="text-light opacity-75 mt-2 d-block">นักเรียน ม.ปลาย / ปวช. ({{ number_format($typeCounts['student']) }} คน)</small>
            </div>
        </div>
    </div>

    <!-- แถวที่ 2: ยอดผู้เข้าชมแยกตามฐานกิจกรรม และ สัดส่วนประเภทผู้เข้าร่วม -->
    <!-- แถวที่ 2: ยอดผู้เข้าชมแยกตามฐานกิจกรรม และ สัดส่วนประเภทผู้เข้าร่วม -->
    <div class="row g-4 mb-4">
        <!-- ฝั่งซ้าย: สถิติแต่ละฐานกิจกรรม (ดึงข้อมูลจริงจาก $stationsStats) -->
        <div class="col-lg-7">
            <div class="card space-card p-4 h-100">
                <h4 class="fw-bold text-purple-glow mb-3">
                    <i class="bi bi-bar-chart-fill me-2"></i>ยอดสแกนเข้าชมแยกตามฐานกิจกรรม
                </h4>

                @forelse($stationsStats as $st)
                    @php
                        // คำนวณเปอร์เซ็นต์เทียบกับยอดผู้เช็กอินเข้างานทั้งหมด
                        $percent = $totalCheckedIn > 0 ? round(($st->checkin_logs_count / $totalCheckedIn) * 100) : 0;
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold text-white">
                                {{ $st->station_code }}: {{ $st->name }}
                                @if($st->faculty)
                                    <span class="text-light opacity-75">({{ $st->faculty->fac_name_th }})</span>
                                @endif
                            </span>
                            <span class="text-purple-glow fw-bold">
                                {{ number_format($st->checkin_logs_count) }} คน ({{ $percent }}%)
                            </span>
                        </div>
                        <div class="progress bg-dark" style="height: 10px; border-radius: 1rem;">
                            <div class="progress-bar" style="width: {{ $percent }}%; background: {{ $st->is_highlight ? '#ffc107' : 'linear-gradient(90deg, #7b3fe4, #d8b4fe)' }};"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-light opacity-50 py-4">ยังไม่มีข้อมูลฐานกิจกรรมในระบบ</div>
                @endforelse
            </div>
        </div>

        <!-- ฝั่งขวา: สรุปประเภทผู้เข้าร่วมงาน (ดึงข้อมูลจริงจาก $typeCounts) -->
        <div class="col-lg-5">
            <div class="card space-card p-4 h-100">
                <h4 class="fw-bold text-purple-glow mb-3">
                    <i class="bi bi-pie-chart-fill me-2"></i>แยกตามสถานะผู้ลงทะเบียน
                </h4>

                <div class="d-flex flex-column gap-3 mt-2">
                    <div class="p-3 rounded-4 d-flex justify-content-between align-items-center" style="background: rgba(11, 6, 22, 0.55); border: 1px solid rgba(168, 85, 247, 0.25);">
                        <div>
                            <div class="fw-bold text-white">นักเรียน / นักศึกษา</div>
                            <small class="text-light opacity-75">ม.4 - ม.6 และ ปวช./ปวส.</small>
                        </div>
                        <span class="badge badge-space fs-6 px-3 py-2 rounded-pill">{{ number_format($typeCounts['student'] ?? 0) }} คน</span>
                    </div>

                    <div class="p-3 rounded-4 d-flex justify-content-between align-items-center" style="background: rgba(11, 6, 22, 0.55); border: 1px solid rgba(168, 85, 247, 0.25);">
                        <div>
                            <div class="fw-bold text-white">ผู้ปกครอง</div>
                            <small class="text-light opacity-75">ผู้ติดตามนักเรียน</small>
                        </div>
                        <span class="badge badge-space fs-6 px-3 py-2 rounded-pill">{{ number_format($typeCounts['parent'] ?? 0) }} คน</span>
                    </div>

                    <div class="p-3 rounded-4 d-flex justify-content-between align-items-center" style="background: rgba(11, 6, 22, 0.55); border: 1px solid rgba(168, 85, 247, 0.25);">
                        <div>
                            <div class="fw-bold text-white">ครู / อาจารย์แนะแนว</div>
                            <small class="text-light opacity-75">นำทีมนักเรียนเข้าชม</small>
                        </div>
                        <span class="badge badge-space fs-6 px-3 py-2 rounded-pill">{{ number_format($typeCounts['teacher'] ?? 0) }} คน</span>
                    </div>

                    <div class="p-3 rounded-4 d-flex justify-content-between align-items-center" style="background: rgba(11, 6, 22, 0.55); border: 1px solid rgba(168, 85, 247, 0.25);">
                        <div>
                            <div class="fw-bold text-white">บุคคลทั่วไป</div>
                            <small class="text-light opacity-75">ผู้สนใจทั่วไป</small>
                        </div>
                        <span class="badge badge-space fs-6 px-3 py-2 rounded-pill">{{ number_format($typeCounts['general'] ?? 0) }} คน</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- แถวที่ 3: ตารางรายชื่อผู้ลงทะเบียนล่าสุด (ดึงข้อมูลจริงจาก $latestParticipants) -->
    <div class="card space-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold text-purple-glow mb-0">
                <i class="bi bi-table me-2"></i>รายชื่อผู้ลงทะเบียนล่าสุด
            </h4>
            <span class="badge badge-space rounded-pill px-3 py-1">แสดง {{ $latestParticipants->count() }} รายการล่าสุด</span>
        </div>

        @php
            $typeLabels = [
                'student' => 'นักเรียน / นักศึกษา',
                'parent'  => 'ผู้ปกครอง',
                'teacher' => 'ครู / อาจารย์',
                'general' => 'บุคคลทั่วไป',
            ];
        @endphp

        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: transparent;">
                <thead class="border-bottom border-secondary">
                    <tr class="text-purple-glow">
                        <th>รหัสบัตร</th>
                        <th>ชื่อ - นามสกุล</th>
                        <th>สถานะ</th>
                        <th>โรงเรียน / สถาบัน</th>
                        <th>คณะที่สนใจ</th>
                        <th class="text-center">เช็กอินเข้างาน</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestParticipants as $p)
                        <tr>
                            <td class="fw-bold text-purple-glow" style="font-family: 'Orbitron', sans-serif;">
                                {{ $p->ticket_code }}
                            </td>
                            <td class="fw-semibold text-white">
                                {{ $p->first_name }} {{ $p->last_name }}
                            </td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-50">
                                    {{ $typeLabels[$p->participant_type] ?? 'ผู้เข้าร่วมงาน' }}
                                    @if($p->education)
                                        ({{ $p->education->edu_desc }})
                                    @endif
                                </span>
                            </td>
                            <td>{{ $p->school_name ?? '-' }}</td>
                            <td>{{ $p->interestedFaculty->fac_name_th ?? 'ไม่ระบุคณะ' }}</td>
                            <td class="text-center">
                                @if($p->checked_in_at)
                                    <span class="badge bg-success rounded-pill px-3" title="เช็กอินเมื่อ {{ $p->checked_in_at->format('H:i') }} น.">
                                        เช็กอินแล้ว
                                    </span>
                                @else
                                    <span class="badge bg-dark border border-secondary text-light rounded-pill px-3">
                                        ยังไม่เข้างาน
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-light opacity-50 py-4">
                                ยังไม่มีข้อมูลผู้ลงทะเบียนในระบบ
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection


