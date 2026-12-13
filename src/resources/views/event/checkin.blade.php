@extends('layouts.app')

@section('title', 'Staff Check-in | OPEN HOUSE')

@section('content')
<div class="container">
    <div class="row g-4 justify-content-center">
        
        <!-- ฝั่งซ้าย: กล้องสแกน QR และช่องกรอกรหัส -->
        <div class="col-lg-6">
            <div class="card space-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="badge badge-space mb-1 px-3 py-1 rounded-pill">
                            <i class="bi bi-shield-check me-1"></i> STAFF TERMINAL
                        </span>
                        <h3 class="fw-bold text-purple-glow mb-0">จุดสแกนเช็กอินเข้างาน</h3>
                    </div>
                    <div class="text-end" style="min-width: 170px;">
                        <label for="scan_point" class="small text-light opacity-75 d-block mb-1">จุดปฏิบัติงานสตาฟ</label>
                        <select id="scan_point" class="form-select form-select-sm form-select-space fw-bold">
                            <option value="GATE01" selected>GATE 01 (ประตูทางเข้างาน)</option>
                            @foreach($stations as $st)
                                <option value="{{ $st->id }}">{{ $st->station_code }} ({{ $st->name }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- พื้นที่กล้องสแกน QR Code -->
                <div class="scanner-frame mb-3 d-flex align-items-center justify-content-center">
                    <div id="reader" class="w-100"></div>
                </div>

                <!-- ฟอร์มกรอกรหัสด้วยมือ (กรณีกล้องมีปัญหาหรือสแกนไม่ติด) -->
                <form id="manualCheckinForm" action="{{ route('event.checkin.scan') }}" class="mt-2">
                    <label for="ticket_code" class="form-label fw-semibold text-light">
                        <i class="bi bi-keyboard me-1"></i>กรอกรหัส Boarding Pass ด้วยตนเอง
                    </label>
                    <div class="input-group">
                        <input type="text" class="form-control form-control-space" id="ticket_code" 
                               placeholder="เช่น REG-2026-0894" required>
                        <button class="btn btn-space fw-semibold px-4" type="submit">
                            <i class="bi bi-check2-circle me-1"></i>เช็กอิน
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ฝั่งขวา: ผลการสแกนล่าสุด และประวัติการเช็กอิน -->
        <div class="col-lg-6">
            <div class="card space-card p-3 p-md-4 h-100">
                <h4 class="fw-bold text-purple-glow mb-3">
                    <i class="bi bi-activity me-2"></i>สถานะการเช็กอินล่าสุด
                </h4>

                <!-- กล่องแสดงผลการเช็กอิน (อัปเดตอัตโนมัติเมื่อสแกน/กรอกรหัส) -->
                <div id="scanResultBox" class="alert bg-dark bg-opacity-50 border border-secondary text-light rounded-4 p-3 mb-4">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-qr-code-scan fs-2 text-purple-glow me-3"></i>
                        <div>
                            <div class="fw-bold">พร้อมรับการสแกน</div>
                            <small class="opacity-75">นำ QR Code ของผู้เข้าร่วมงานมาส่องที่กล้อง หรือพิมพ์รหัสด้านซ้าย</small>
                        </div>
                    </div>
                </div>

                <!-- สถิติสรุปย่อประจำจุดตรวจ -->
                <div class="row g-2 mb-4 text-center">
                    <div class="col-6">
                        <div class="p-3 rounded-4" style="background: rgba(123, 63, 228, 0.18); border: 1px solid rgba(168, 85, 247, 0.3);">
                            <div class="small text-light opacity-75">เช็กอินผ่านจุดนี้แล้ว</div>
                            <div class="fw-bold fs-3 text-purple-glow" id="checkinCount" style="font-family: 'Orbitron', sans-serif;">{{ $totalCheckedIn }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4" style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3);">
                            <div class="small text-light opacity-75">สถานะระบบ</div>
                            <div class="fw-bold fs-4 text-success mt-1"><i class="bi bi-wifi me-1"></i>ONLINE</div>
                        </div>
                    </div>
                </div>

                <!-- ประวัติการเช็กอินล่าสุด (Mockup) -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-semibold text-light"><i class="bi bi-clock-history me-1"></i>รายการล่าสุด</span>
                    <span class="badge badge-space rounded-pill">อัปเดตอัตโนมัติ</span>
                </div>

                <div id="recentCheckinList" class="d-flex flex-column gap-2">
                    @forelse($recentCheckins as $person)
                        <div class="checkin-log-item p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold text-white">{{ $person->first_name }} {{ $person->last_name }}</div>
                                <small class="text-purple-glow" style="font-family: 'Orbitron', sans-serif;">{{ $person->ticket_code }}</small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success rounded-pill mb-1">เช็กอินแล้ว</span>
                                <small class="d-block text-light opacity-75">{{ $person->checked_in_at->format('H:i') }} น.</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-light opacity-50 py-3 small" id="emptyLogText">
                            ยังไม่มีประวัติการเช็กอินในวันนี้
                        </div>
                    @endforelse

                </div>

            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<!-- 1. โหลดไลบรารีเปิดกล้องสแกน QR Code ผ่าน CDN -->
<script src="https://unpkg.com/html5-qrcode"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const resultBox = document.getElementById('scanResultBox');
        const recentList = document.getElementById('recentCheckinList');
        const countDisplay = document.getElementById('checkinCount');
        
        // ตัวแปรป้องกันการยิงซ้ำขณะรอ Server ตอบกลับ
        let isProcessing = false;

        // ประกาศตัวสแกนไว้ด้านนอกเพื่อให้สั่ง pause() / resume() ได้
        const html5QrcodeScanner = new Html5QrcodeScanner(
            "reader",
            { fps: 10, qrbox: { width: 220, height: 220 } },
            false
        );

        // ฟังก์ชันส่งรหัสบัตรเข้า Database จริง
        function handleCheckin(rawCode, fromCamera = false) {
            if (isProcessing) return; // ถ้ากำลังประมวลผลอยู่ ให้ข้ามไปเลย
            isProcessing = true;

            // ถ้าสแกนจากกล้อง ให้หยุดภาพกล้องชั่วคราวทันที (ไม่ให้ยิงซ้ำ)
            if (fromCamera) {
                try { html5QrcodeScanner.pause(true); } catch (e) {}
            }

            const scanPoint = document.getElementById('scan_point').value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch("{{ route('event.checkin.scan') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    ticket_code: rawCode,
                    scan_point: scanPoint
                })
            })
            .then(response => response.json().then(data => ({ status: response.status, body: data })))
            .then(({ status, body }) => {
                if (status === 200 && body.status === 'success') {
                    const alertColor = body.is_duplicate ? 'warning' : 'success';
                    const iconClass  = body.is_duplicate ? 'bi-exclamation-circle-fill text-warning' : 'bi-check-circle-fill text-success';

                    // อัปเดตแถบด้านขวา
                    resultBox.className = `alert bg-${alertColor} bg-opacity-25 border border-${alertColor} text-light rounded-4 p-3 mb-4`;
                    resultBox.innerHTML = `
                        <div class="d-flex align-items-center">
                            <i class="bi ${iconClass} fs-2 me-3"></i>
                            <div>
                                <div class="fw-bold text-white">${body.message}</div>
                                <small class="opacity-75">รหัสบัตร: ${body.ticket_code} | เวลา ${body.time}</small>
                            </div>
                        </div>
                    `;

                    countDisplay.textContent = body.total_checked_in;

                    const emptyText = document.getElementById('emptyLogText');
                    if (emptyText) emptyText.remove();

                    // เพิ่มรายการล่าสุดเฉพาะตอนที่ยังไม่ซ้ำ (หรือจะให้ขึ้นทั้งหมดก็ได้)
                    if (!body.is_duplicate) {
                        const newItem = document.createElement('div');
                        newItem.className = 'checkin-log-item p-3 d-flex justify-content-between align-items-center border-success';
                        newItem.innerHTML = `
                            <div>
                                <div class="fw-bold text-white">${body.participant_name}</div>
                                <small class="text-purple-glow" style="font-family: 'Orbitron', sans-serif;">${body.ticket_code}</small>
                                <span class="badge badge-space ms-1">${body.participant_type}</span>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success rounded-pill mb-1">สำเร็จ</span>
                                <small class="d-block text-light opacity-75">${body.time}</small>
                            </div>
                        `;
                        recentList.prepend(newItem);
                    }

                    // เด้ง Pop-up แจ้งเตือนสตาฟทีละคน
                    Swal.fire({
                        icon: body.is_duplicate ? 'warning' : 'success',
                        title: body.is_duplicate ? 'สแกนซ้ำ!' : 'เช็กอินสำเร็จ!',
                        html: `
                            <div class="fs-5 fw-bold mb-1">${body.participant_name}</div>
                            <div class="text-info mb-2" style="font-family: 'Orbitron', sans-serif;">${body.ticket_code}</div>
                            <div class="small opacity-75">${body.message}</div>
                        `,
                        confirmButtonText: '<i class="bi bi-qr-code-scan me-1"></i> สแกนคนถัดไป',
                        confirmButtonColor: '#7b3fe4',
                        background: '#1b0c36',
                        color: '#ffffff',
                        allowOutsideClick: false
                    }).then(() => {
                        // เมื่อสตาฟกดปุ่ม "สแกนคนถัดไป" ค่อยเปิดกล้องและปลดล็อกให้สแกนต่อ
                        isProcessing = false;
                        if (fromCamera) {
                            try { html5QrcodeScanner.resume(); } catch (e) {}
                        }
                    });

                } else {
                    // กรณีไม่พบรหัสบัตร
                    Swal.fire({
                        icon: 'error',
                        title: 'ไม่พบข้อมูลบัตร!',
                        text: body.message || 'รหัสบัตรไม่ถูกต้อง',
                        confirmButtonText: 'ลองสแกนใหม่',
                        confirmButtonColor: '#dc3545',
                        background: '#1b0c36',
                        color: '#ffffff',
                        allowOutsideClick: false
                    }).then(() => {
                        isProcessing = false;
                        if (fromCamera) {
                            try { html5QrcodeScanner.resume(); } catch (e) {}
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                isProcessing = false;
                if (fromCamera) {
                    try { html5QrcodeScanner.resume(); } catch (e) {}
                }
            });
        }

        // เริ่มต้นเปิดกล้องสแกน (ส่ง true เพื่อบอกว่ามาจากกล้อง)
        html5QrcodeScanner.render(function (decodedText) {
            handleCheckin(decodedText, true);
        });

        // จัดการฟอร์มกรอกรหัสด้วยมือ (ส่ง false เพราะไม่ได้ใช้กล้อง)
        const manualForm = document.getElementById('manualCheckinForm');
        manualForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const input = document.getElementById('ticket_code');
            if (input.value.trim() !== '') {
                handleCheckin(input.value, false);
                input.value = '';
            }
        });
    });
</script>
@endpush
