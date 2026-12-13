@extends('layouts.app')

@section('title', 'My Space Pass & Missions | OPEN HOUSE')

@section('content')
<div class="container">
    <!-- แจ้งเตือนเมื่อลงทะเบียนหรือล็อกอินสำเร็จ -->
    @if(session('success'))
        <div class="alert space-card border-success text-light d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
            <div>
                <div class="fw-bold">{{ session('success') }}</div>
                <small class="opacity-75">แสดง QR Code ด้านซ้ายต่อเจ้าหน้าที่ เพื่อเช็กอินเข้างานและสะสมตราประทับตามฐานกิจกรรม</small>
            </div>
        </div>
    @endif

    @php
        $typeLabels = [
            'student' => 'นักเรียน / นักศึกษา',
            'parent'  => 'ผู้ปกครอง',
            'teacher' => 'ครู / อาจารย์แนะแนว',
            'general' => 'บุคคลทั่วไป',
        ];
        $doneCount  = count($completedStationIds);
        $goalCount  = 4;
        $barPercent = min(100, round(($doneCount / $goalCount) * 100));
    @endphp
    <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-12">
            <span class="badge badge-space mb-2 px-3 py-2 rounded-pill">
                <i class="bi bi-compass me-1"></i> GALAXY MISSION & STATIONS
            </span>
            <h3 class="fw-bold text-purple-glow mb-1">แผนที่ดวงดาวและฐานกิจกรรม</h3>
            <p class="text-light opacity-75 mb-0">สำรวจฐานกิจกรรมแต่ละคณะ สแกน QR Code ประจำฐานเพื่อสะสมตราประทับดวงดาวรับของที่ระลึก</p>
        </div>
    </div>
    <div class="row">
        <!-- ฝั่งซ้าย (4 ส่วน): บัตรเข้างาน Boarding Pass & QR Code -->
            <div class="col-lg-4">
            <div class="card space-card overflow-hidden sticky-lg-top" style="top: 90px; z-index: 10;">
                <!-- ส่วนหัวบัตร -->
                <div class="ticket-space-header p-4 text-center">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-dark bg-opacity-50 text-light border border-light border-opacity-25 rounded-pill px-3">BOARDING PASS</span>
                        @if($participant->checked_in_at)
                            <span class="badge bg-success rounded-pill"><i class="bi bi-check-circle me-1"></i>เข้างานแล้ว</span>
                        @else
                            <span class="badge bg-warning text-dark rounded-pill">รอเช็กอินเข้างาน</span>
                        @endif
                    </div>
                    <h4 class="fw-bold mb-1" style="font-family: 'Orbitron', sans-serif; letter-spacing: 1px;">OPEN HOUSE</h4>
                    <p class="small opacity-75 mb-0"><i class="bi bi-calendar3 me-1"></i>20 SEP 2026 | 08:30 - 16:30 น.</p>
                </div>

                <!-- ส่วนแสดง QR Code -->
                <div class="card-body p-4 text-center">
                    <p class="text-light opacity-75 small mb-3">สแกน QR Code นี้ที่ประตูงานหรือหน้าฐานกิจกรรม</p>
                    
                    <div class="d-inline-block qr-glow-box mb-3">
                        <div id="qrcode"></div>
                    </div>

                    <div class="fw-bold fs-4 text-purple-glow" style="font-family: 'Orbitron', sans-serif; letter-spacing: 2px;">
                        {{ $participant->ticket_code }}
                    </div>
                    <span class="badge badge-space mt-2 px-3 py-1 rounded-pill">
                        {{ $typeLabels[$participant->participant_type] ?? 'ผู้เข้าร่วมงาน' }}
                    </span>
                </div>

                <!-- เส้นประรอยฉีกบัตร -->
                <div class="ticket-divider-space"></div>

                <!-- ข้อมูลผู้ลงทะเบียน -->
                <div class="card-body p-4">
                    <div class="row g-2 small">
                        <div class="col-5 text-light opacity-75">ชื่อผู้เข้าร่วม:</div>
                        <div class="col-7 fw-semibold text-end text-white">
                            {{ $participant->first_name }} {{ $participant->last_name }}
                        </div>

                        <div class="col-5 text-light opacity-75">สถานศึกษา:</div>
                        <div class="col-7 fw-semibold text-end text-white">
                            {{ $participant->school_name ?? '-' }}
                            @if($participant->education)
                                <span class="d-block small text-light opacity-75">({{ $participant->education->edu_desc }})</span>
                            @endif
                        </div>

                        <div class="col-5 text-light opacity-75">สถานีที่สนใจ:</div>
                        <div class="col-7 fw-semibold text-end text-purple-glow">
                            {{ $participant->interestedFaculty->fac_name_th ?? 'ไม่ระบุคณะ' }}
                        </div>
                    </div>

                    <hr class="my-3 border-light opacity-25">

                    <div class="d-grid">
                        <button type="button" class="btn btn-space btn-sm fw-semibold" onclick="window.print()">
                            <i class="bi bi-printer me-2"></i>พิมพ์บัตร / บันทึกเป็น PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ฝั่งขวา (8 ส่วน): ภารกิจพิชิตดวงดาว และตารางฐานกิจกรรม -->
        <div class="col-lg-8">
            <!-- กล่องสรุปความคืบหน้าภารกิจ -->
            <div class="card space-card p-4 mb-4 {{ $doneCount >= $goalCount ? 'border-warning' : '' }}">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                    <div>
                        <span class="badge badge-space mb-1 px-3 py-1 rounded-pill">
                            <i class="bi bi-compass me-1"></i> GALAXY MISSION PROGRESS
                        </span>
                        <h4 class="fw-bold text-purple-glow mb-0">ภารกิจพิชิตดวงดาวสะสมแต้ม</h4>
                    </div>
                    <div class="text-end">
                        <span class="fw-bold fs-4 text-purple-glow" style="font-family: 'Orbitron', sans-serif;">
                            {{ $doneCount }} / {{ $goalCount }} STATIONS
                        </span>
                    </div>
                </div>

                <div class="progress bg-dark my-2" style="height: 12px; border-radius: 1rem;">
                    <div class="progress-bar" role="progressbar" 
                            style="width: {{ $barPercent }}%; background: {{ $doneCount >= $goalCount ? '#ffc107' : 'linear-gradient(90deg, #7b3fe4, #d8b4fe)' }};">
                    </div>
                </div>

                <small class="text-light opacity-75 d-block">
                    @if($doneCount >= $goalCount)
                        <span class="text-warning fw-bold"><i class="bi bi-stars me-1"></i>ภารกิจสำเร็จแล้ว!</span> แสดงหน้าจอนี้ที่จุดลงทะเบียนกลางเพื่อรับกระเป๋าผ้า Limited Edition ได้เลย
                    @else
                        * สะสมอีก <strong>{{ $goalCount - $doneCount }} ฐาน</strong> เพื่อแลกรับของที่ระลึก Limited Edition ที่จุดลงทะเบียนกลาง
                    @endif
                </small>
            </div>

            <!-- ปุ่มกรองหมวดหมู่คณะ / โซนกิจกรรม -->
            <div class="d-flex flex-wrap gap-2 mb-3" id="stationFilters">
                <button type="button" class="btn btn-space btn-sm rounded-pill px-3 fw-semibold filter-btn active" data-filter="all">
                    <i class="bi bi-grid-fill me-1"></i>ทั้งหมด ({{ $counts['all'] }})
                </button>
                <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3 filter-btn" data-filter="tech">
                    <i class="bi bi-cpu me-1"></i>เทคโนโลยี & วิศวะ
                </button>
                <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3 filter-btn" data-filter="science">
                    <i class="bi bi-stars me-1"></i>วิทยาศาสตร์
                </button>
                <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3 filter-btn" data-filter="business">
                    <i class="bi bi-briefcase me-1"></i>บริหาร & ศิลปศาสตร์
                </button>
                <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3 filter-btn" data-filter="stage">
                    <i class="bi bi-mic me-1"></i>เวทีกลาง
                </button>
            </div>
             <!-- รายการฐานกิจกรรม (ปรับเป็น 2 คอลัมน์ในฝั่งขวาเพื่อให้การ์ดกว้างอ่านง่าย) -->
            <div class="row g-3" id="stationsGrid">
                @foreach($stations as $station)
                    @php
                        $isCompleted = in_array($station->id, $completedStationIds);
                    @endphp

                    <div class="col-md-6 station-item" data-category="{{ $station->category }}">
                        <div class="card space-card h-100 p-3 {{ $isCompleted ? 'border-success' : ($station->is_highlight ? 'border-warning' : '') }}">
                            <div class="card-body d-flex flex-column p-2">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge badge-space rounded-pill px-3 py-1" style="font-family: 'Orbitron', sans-serif;">
                                        {{ $station->station_code }}
                                    </span>

                                    @if($isCompleted)
                                        <span class="badge bg-success rounded-pill">
                                            <i class="bi bi-check-circle-fill me-1"></i>เช็กอินแล้ว
                                        </span>
                                    @elseif($station->is_highlight)
                                        <span class="badge bg-warning text-dark rounded-pill fw-semibold">
                                            <i class="bi bi-star-fill me-1"></i>ไฮไลต์
                                        </span>
                                        @else
                                        <span class="badge bg-dark border border-secondary text-light rounded-pill">
                                            ยังไม่เช็กอิน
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

                                <div class="small text-light opacity-75 mb-3 pt-2 border-top border-light border-opacity-10">
                                    <i class="bi bi-geo-alt-fill text-purple-glow me-1"></i>{{ $station->location }}
                                </div>

                                @if($isCompleted)
                                    <button type="button" class="btn btn-outline-success btn-sm w-100 rounded-3 fw-semibold" disabled>
                                        <i class="bi bi-patch-check-fill me-1"></i>ได้รับตราประทับดวงดาวแล้ว
                                    </button>
                                @else
                                    <button type="button" class="btn btn-space btn-sm w-100 fw-semibold" data-bs-toggle="modal" data-bs-target="#stationDetailModal"
                                            data-station="{{ $station->station_code }}: {{ $station->name }}"
                                            data-schedule="{{ $station->schedule_info }}">
                                        <i class="bi bi-calendar-week me-1"></i>ดูตารางรอบกิจกรรม
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>   
</div>

<!-- Modal แสดงตารางรอบกิจกรรม -->
<div class="modal fade" id="stationDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content space-card text-light">
            <div class="modal-header border-bottom border-secondary border-opacity-50">
                <h5 class="modal-title fw-bold text-purple-glow" id="modalStationTitle">ตารางรอบกิจกรรม</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="small text-light opacity-75 mb-2">กำหนดการรอบกิจกรรมย่อยประจำฐานนี้:</p>
                <div id="modalStationSchedule" class="p-3 rounded-3 bg-dark bg-opacity-50 border border-secondary border-opacity-25"></div>
            </div>
            <div class="modal-footer border-top border-secondary border-opacity-50">
                <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. สร้าง QR Code ประจำตัวผู้เข้าร่วมงาน
        const qrContainer = document.getElementById("qrcode");
        if (qrContainer) {
            new QRCode(qrContainer, {
                text: "OPH2026-{{ $participant->ticket_code }}",
                width: 155,
                height: 155,
                colorDark : "#240b36",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.H
            });
        }

        // 2. ระบบกรองหมวดหมู่ฐานกิจกรรม
        const filterButtons = document.querySelectorAll('.filter-btn');
        const stationItems = document.querySelectorAll('.station-item');

        filterButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                filterButtons.forEach(b => {
                    b.classList.remove('btn-space', 'active');
                    b.classList.add('btn-outline-light');
                });
                this.classList.remove('btn-outline-light');
                this.classList.add('btn-space', 'active');

                const selectedCategory = this.getAttribute('data-filter');

                stationItems.forEach(item => {
                    if (selectedCategory === 'all' || item.getAttribute('data-category') === selectedCategory) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // 3. ส่งข้อมูลตารางเวลาเข้า Modal เมื่อกดดูตารางรอบกิจกรรม
        const stationModal = document.getElementById('stationDetailModal');
        if (stationModal) {
            stationModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const title = button.getAttribute('data-station');
                const scheduleRaw = button.getAttribute('data-schedule') || 'เปิดให้เข้าร่วมกิจกรรมตลอดทั้งวัน';

                document.getElementById('modalStationTitle').textContent = title;

                const scheduleList = scheduleRaw.split('|').map(item => 
                    `<div class="mb-2"><i class="bi bi-clock text-purple-glow me-2"></i>${item.trim()}</div>`
                ).join('');

                document.getElementById('modalStationSchedule').innerHTML = scheduleList;
            });
        }
    });
</script>
@endpush
