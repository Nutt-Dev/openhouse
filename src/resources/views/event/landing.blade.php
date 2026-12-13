@extends('layouts.app')

@section('title', 'OPEN HOUSE 2026 | เปิดบ้านวิชาการสู่จักรวาลแห่งอนาคต')

@section('content')
<div class="container">
    <!-- ========================================================= -->
    <!-- ส่วนที่ 1: Hero Banner เปิดตัวงาน -->
    <!-- ========================================================= -->
    <div class="card space-card p-4 p-md-5 mb-5 text-center position-relative overflow-hidden">
        <div class="py-2">
            <span class="badge badge-space px-3 py-2 rounded-pill mb-3">
                <i class="bi bi-stars me-1"></i> OPEN HOUSE 2026 : SPACE ODYSSEY
            </span>
            <h1 class="display-5 fw-bold text-white mb-3">
                เปิดประตูสู่จักรวาลแห่งการเรียนรู้<br>
                <span class="text-purple-glow">ค้นพบคณะที่ใช่ ในสไตล์ที่เป็นคุณ</span>
            </h1>
            <p class="lead text-light opacity-75 mx-auto mb-4" style="max-width: 720px;">
                สัมผัสประสบการณ์เวิร์กชอปจริงจากทุกคณะ เจาะลึกเทคนิคการเตรียมพอร์ตโฟลิโอ TCAS 69 
                พร้อมร่วมภารกิจตะลุยฐานกิจกรรมสะสมตราประทับดวงดาว ลุ้นรับของที่ระลึกสุดเอ็กซ์คลูซีฟตลอดทั้งวัน!
            </p>

            <!-- ป้ายบอกวัน เวลา สถานที่ และยอดลงทะเบียน -->
            <div class="d-flex flex-wrap justify-content-center gap-3 mb-4 small">
                <div class="px-3 py-2 rounded-pill bg-dark bg-opacity-50 border border-secondary border-opacity-50">
                    <i class="bi bi-calendar-event text-purple-glow me-2"></i>วันเสาร์ที่ 20 กันยายน 2569
                </div>
                <div class="px-3 py-2 rounded-pill bg-dark bg-opacity-50 border border-secondary border-opacity-50">
                    <i class="bi bi-clock text-purple-glow me-2"></i>เวลา 08:30 - 16:30 น.
                </div>
            </div>

            <!-- ปุ่ม Call to Action -->
            <div class="d-flex flex-wrap justify-content-center gap-3">
                @if(session()->has('participant_id'))
                    <a href="{{ route('event.ticket') }}" class="btn btn-space btn-lg px-4 fw-semibold">
                        <i class="bi bi-qr-code-scan me-2"></i>เปิด Boarding Pass ของฉัน
                    </a>
                @else
                    <a href="{{ route('event.register') }}" class="btn btn-space btn-lg px-4 fw-semibold">
                        <i class="bi bi-rocket-takeoff me-2"></i>ลงทะเบียนเข้าร่วมงานฟรี
                    </a>
                    <a href="{{ route('event.login') }}" class="btn btn-outline-light btn-lg px-4 rounded-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>เข้าสู่ระบบดูบัตรเดิม
                    </a>
                @endif
            </div>
        </div>
    </div>
    <!-- ========================================================= -->
    <!-- ส่วนที่ 2: 3 ขั้นตอนร่วมภารกิจพิชิตดวงดาว -->
    <!-- ========================================================= -->
    <div class="text-center mb-4">
        <span class="badge badge-space px-3 py-1 rounded-pill mb-2">MISSION GUIDE</span>
        <h3 class="fw-bold text-purple-glow">3 ขั้นตอนง่ายๆ ร่วมสนุกและรับของรางวัล</h3>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card space-card h-100 p-4 text-center">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" 
                     style="width: 68px; height: 68px; background: rgba(123, 63, 228, 0.25); border: 1px solid #a855f7;">
                    <i class="bi bi-person-vcard fs-2 text-purple-glow"></i>
                </div>
                <div class="fw-bold text-purple-glow small mb-1" style="font-family: 'Orbitron', sans-serif;">STEP 01</div>
                <h5 class="fw-bold text-white mb-2">ลงทะเบียนรับ E-Ticket</h5>
                <p class="text-light opacity-75 small mb-0">
                    กรอกข้อมูลผ่านหน้าเว็บไซต์เพื่อรับบัตรเข้างาน <strong>Boarding Pass</strong> และ QR Code ประจำตัวสำหรับใช้สแกนตลอดงาน
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card space-card h-100 p-4 text-center">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" 
                     style="width: 68px; height: 68px; background: rgba(123, 63, 228, 0.25); border: 1px solid #a855f7;">
                    <i class="bi bi-qr-code-scan fs-2 text-purple-glow"></i>
                </div>
                <div class="fw-bold text-purple-glow small mb-1" style="font-family: 'Orbitron', sans-serif;">STEP 02</div>
                <h5 class="fw-bold text-white mb-2">ตะลุยฐาน & สแกนเก็บแต้ม</h5>
                <p class="text-light opacity-75 small mb-0">
                    เข้าร่วมกิจกรรมเวิร์กชอปตามคณะที่สนใจ แล้วให้พี่สตาฟประจำฐานสแกน QR Code เพื่อรับ<strong>ตราประทับดวงดาว</strong>
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card space-card h-100 p-4 text-center">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" 
                     style="width: 68px; height: 68px; background: rgba(255, 193, 7, 0.18); border: 1px solid #ffc107;">
                    <i class="bi bi-gift-fill fs-2 text-warning"></i>
                </div>
                <div class="fw-bold text-warning small mb-1" style="font-family: 'Orbitron', sans-serif;">STEP 03</div>
                <h5 class="fw-bold text-white mb-2">แลกรับของที่ระลึก</h5>
                <p class="text-light opacity-75 small mb-0">
                    สะสมตราประทับครบตามเงื่อนไข นำหน้าจอภารกิจมาแสดงที่จุดอำนวยการกลางเพื่อรับของที่ระลึกทันที
                </p>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- ส่วนที่ 3: รายชื่อฐานกิจกรรมทั้งหมด (ดึงจาก Database จริง) -->
    <!-- ========================================================= -->
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
        <div>
            <span class="badge badge-space px-3 py-1 rounded-pill mb-2">GALAXY STATIONS</span>
            <h3 class="fw-bold text-purple-glow mb-0">ฐานกิจกรรมเปิดบ้านวิชาการ ({{ $stations->count() }} สถานี)</h3>
        </div>
        <a href="{{ route('event.register') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
            ลงทะเบียนเพื่อเริ่มสะสมแต้ม <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-4 mb-5">
        @foreach($stations as $station)
            <div class="col-md-6 col-lg-4">
                <div class="card space-card h-100 p-3 {{ $station->is_highlight ? 'border-warning' : '' }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge badge-space rounded-pill px-3 py-1" style="font-family: 'Orbitron', sans-serif;">
                                {{ $station->station_code }}
                            </span>
                            @if($station->is_highlight)
                                <span class="badge bg-warning text-dark rounded-pill fw-semibold">
                                    <i class="bi bi-star-fill me-1"></i>ไฮไลต์พิเศษ
                                </span>
                            @endif
                        </div>

                        <h5 class="fw-bold text-white mb-1">{{ $station->name }}</h5>
                        <p class="text-purple-glow fw-semibold small mb-2">
                            <i class="bi bi-building me-1"></i>{{ $station->faculty->fac_name_th ?? 'ส่วนกลางมหาวิทยาลัย' }}
                        </p>
                        <p class="text-light opacity-75 small flex-grow-1 mb-3">
                            {{ $station->description }}
                        </p>

                        <div class="pt-3 border-top border-light border-opacity-10 small text-light opacity-75">
                            <div class="mb-1"><i class="bi bi-geo-alt-fill text-purple-glow me-2"></i>{{ $station->location }}</div>
                            @if($station->schedule_info)
                                <div class="text-truncate" title="{{ $station->schedule_info }}">
                                    <i class="bi bi-clock-fill text-purple-glow me-2"></i>{{ $station->schedule_info }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- ========================================================= -->
    <!-- ส่วนที่ 4: กติกาและเงื่อนไขการแลกของรางวัล -->
    <!-- ========================================================= -->
    <div class="card space-card p-4 p-md-5 border-warning">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-2">
                    <i class="bi bi-award-fill me-1"></i> REWARD REDEMPTION
                </span>
                <h3 class="fw-bold text-white mb-2">กติกาการแลกของรางวัล</h3>
                <p class="text-light opacity-75 small mb-3">
                    ผู้เข้าร่วมงานสามารถนำแถบความคืบหน้าในหน้า <strong>My Space Pass</strong> มายื่นต่อเจ้าหน้าที่เพื่อรับของที่ระลึกได้ตามระดับคะแนนที่สะสม
                </p>
                <div class="p-3 rounded-4 bg-dark bg-opacity-50 border border-secondary border-opacity-25 small">
                    <div class="mb-2">
                        <i class="bi bi-geo-alt-fill text-warning me-2"></i>
                        <strong>จุดแลกของรางวัล:</strong> เต็นท์อำนวยการกลาง หน้าหอประชุมใหญ่
                    </div>
                    <div class="mb-0">
                        <i class="bi bi-clock-fill text-warning me-2"></i>
                        <strong>เวลาเปิดแลก:</strong> 11:00 - 16:30 น. (สงวนสิทธิ์ 1 คน / 1 สิทธิ์)
                    </div>
                </div>
            </div>
            <!-- ฝั่งขวา: ระดับของรางวัล 3 ระดับ -->
            <div class="col-lg-7">
                <div class="d-flex flex-column gap-3">
                    <!-- ระดับที่ 1: ครบ 2 ฐาน -->
                    <div class="p-3 rounded-4 d-flex align-items-center justify-content-between gap-3" style="background: rgba(11, 6, 22, 0.65); border: 1px solid rgba(168, 85, 247, 0.35);">
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge badge-space px-3 py-2 rounded-pill" style="font-family: 'Orbitron', sans-serif; min-width: 115px;">
                                2 STATIONS
                            </span>
                            <div>
                                <div class="fw-bold text-white">สติกเกอร์อวกาศ &amp; สายคล้องบัตร Open House</div>
                                <small class="text-light opacity-75">เช็กอินเข้าชมกิจกรรมครบ 2 ฐานใดก็ได้</small>
                            </div>
                        </div>
                        <i class="bi bi-stars fs-4 text-purple-glow d-none d-sm-block"></i>
                    </div>
                     <!-- ระดับที่ 2: ครบ 4 ฐาน -->
                    <div class="p-3 rounded-4 d-flex align-items-center justify-content-between gap-3" style="background: rgba(11, 6, 22, 0.65); border: 1px solid rgba(255, 193, 7, 0.45);">
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill" style="font-family: 'Orbitron', sans-serif; min-width: 115px;">
                                4 STATIONS
                            </span>
                            <div>
                                <div class="fw-bold text-white">กระเป๋าผ้า Space Odyssey Limited Edition</div>
                                <small class="text-light opacity-75">พิชิตภารกิจครบ 4 ฐาน พร้อมเกียรติบัตรออนไลน์</small>
                            </div>
                        </div>
                        <i class="bi bi-bag-heart-fill fs-4 text-warning d-none d-sm-block"></i>
                    </div>
                    <!-- ระดับที่ 3: ครบทุกฐาน -->
                    <div class="p-3 rounded-4 d-flex align-items-center justify-content-between gap-3" style="background: rgba(11, 6, 22, 0.65); border: 1px solid rgba(16, 185, 129, 0.45);">
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-success px-3 py-2 rounded-pill" style="font-family: 'Orbitron', sans-serif; min-width: 115px;">
                                ALL 6
                            </span>
                            <div>
                                <div class="fw-bold text-white">สิทธิ์จับสลากลุ้นรับของรางวัลใหญ่ประจำวัน</div>
                                <small class="text-light opacity-75">เก็บตราประทับครบทุกฐาน (จับรางวัล 15:30 น. ที่เวทีกลาง)</small>
                            </div>
                        </div>
                        <i class="bi bi-trophy-fill fs-4 text-success d-none d-sm-block"></i>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection