@extends('layouts.app')

@section('title', 'ค้นหาบัตรเข้างาน | OPEN HOUSE')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <!-- การ์ดฟอร์มค้นหา -->
            <div class="card space-card p-3 p-md-4 mb-4">
                <div class="text-center mb-4">
                    <span class="badge badge-space mb-2 px-3 py-2 rounded-pill">
                        <i class="bi bi-search me-1"></i> RETRIEVE BOARDING PASS
                    </span>
                    <h3 class="fw-bold text-purple-glow mb-1">ค้นหาบัตรเข้างานของคุณ</h3>
                    <p class="text-light opacity-75 small mb-0">
                        กรอกเบอร์โทรศัพท์หรืออีเมลที่ใช้ลงทะเบียน เพื่อเรียกดู E-Ticket และ QR Code อีกครั้ง
                    </p>
                </div>

                <!-- ฟอร์มค้นหา (ตั้ง action ชั่วคราวไปหน้านี้ก่อน) -->
                <form action="{{ route('event.search') }}" method="GET">
                    <div class="mb-3">
                        <label for="search_keyword" class="form-label fw-semibold text-light">
                            เบอร์โทรศัพท์ หรือ อีเมล <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-purple-glow">
                                <i class="bi bi-person-badge"></i>
                            </span>
                            <input type="text" class="form-control form-control-space" value="{{ $keyword ?? '' }}" 
                            id="search_keyword" name="keyword" placeholder="เช่น 081-234-5678 หรือ example@email.com" required>
                        </div>
                    </div>

                    <div class="d-grid pt-2">
                        <button type="submit" class="btn btn-space btn-lg fw-semibold">
                            <i class="bi bi-search me-2"></i>ค้นหาข้อมูลลงทะเบียน
                        </button>
                    </div>
                </form>
            </div>

            <!-- กล่องแสดงผลลัพธ์การค้นหา (Mockup ตัวอย่างตอนเจอข้อมูล) -->
            @php
                $typeLabels = [
                    'student' => 'นักเรียน / นักศึกษา',
                    'parent'  => 'ผู้ปกครอง',
                    'teacher' => 'ครู / อาจารย์แนะแนว',
                    'general' => 'บุคคลทั่วไป',
                ];
            @endphp

            @if(!empty($keyword))
                @if($results->count() > 0)
                    <div class="mb-2">
                        <span class="badge bg-success rounded-pill px-3 py-2">
                            <i class="bi bi-check-circle-fill me-1"></i>พบข้อมูลในระบบ {{ $results->count() }} รายการ
                        </span>
                    </div>

                    @foreach($results as $item)
                        <div class="card space-card p-3 p-md-4 border-success mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge badge-space rounded-pill px-3 py-1">
                                    {{ $typeLabels[$item->participant_type] ?? 'ผู้เข้าร่วมงาน' }}
                                </span>
                                <span class="fw-bold text-purple-glow" style="font-family: 'Orbitron', sans-serif;">
                                    {{ $item->ticket_code }}
                                </span>
                            </div>

                            <div class="p-3 rounded-4 mb-3" style="background: rgba(11, 6, 22, 0.6); border: 1px solid rgba(168, 85, 247, 0.25);">
                                <div class="row g-2 small">
                                    <div class="col-5 text-light opacity-75">ชื่อ-นามสกุล:</div>
                                    <div class="col-7 fw-bold text-white text-end">{{ $item->first_name }} {{ $item->last_name }}</div>

                                    <div class="col-5 text-light opacity-75">เบอร์โทรศัพท์:</div>
                                    <div class="col-7 text-light text-end">{{ $item->phone }}</div>

                                    <div class="col-5 text-light opacity-75">สถานศึกษา:</div>
                                    <div class="col-7 text-light text-end">
                                        {{ $item->school_name ?? '-' }}
                                        @if($item->education) ({{ $item->education->edu_desc }}) @endif
                                    </div>

                                    <div class="col-5 text-light opacity-75">คณะที่สนใจ:</div>
                                    <div class="col-7 text-purple-glow fw-semibold text-end">
                                        {{ $item->interestedFaculty->fac_name_th ?? 'ไม่ระบุคณะ' }}
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid">
                                <a href="{{ route('event.ticket', ['ticket_code' => $item->ticket_code]) }}" class="btn btn-space fw-semibold">
                                    <i class="bi bi-qr-code-scan me-2"></i>เปิดดูบัตรเข้างาน (QR Code)
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <!-- กรณีค้นหาไม่พบ -->
                    <div class="card space-card p-4 text-center border-danger">
                        <i class="bi bi-exclamation-triangle-fill text-danger fs-1 mb-2"></i>
                        <h5 class="fw-bold text-white">ไม่พบข้อมูลการลงทะเบียน</h5>
                        <p class="text-light opacity-75 small mb-3">
                            ไม่พบข้อมูลที่ตรงกับ "{{ $keyword }}" กรุณาตรวจสอบเบอร์โทรศัพท์หรืออีเมลอีกครั้ง
                        </p>
                        <div>
                            <a href="{{ route('event.register') }}" class="btn btn-space btn-sm rounded-pill px-4">
                                ไปหน้าลงทะเบียนใหม่
                            </a>
                        </div>
                    </div>
                @endif
            @endif

        </div>
    </div>
</div>
@endsection
