@extends('layouts.app')

@section('title', 'ลงทะเบียนเข้าร่วมงาน | OPEN HOUSE')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="card space-card p-2 p-md-3">
                <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0 px-4">
                    <span class="badge badge-space mb-2 px-3 py-2 rounded-pill">
                        <i class="bi bi-stars me-1"></i> EXPLORE THE FUTURE UNIVERSE 2026
                    </span>
                    <h3 class="fw-bold text-purple-glow mb-1">ลงทะเบียนเข้าร่วมภารกิจ Open House</h3>
                    <p class="text-light opacity-75 small">กรอกข้อมูลลูกเรือให้ครบถ้วนเพื่อออก Boarding Pass และ QR Code สำหรับเช็กอินเข้างาน</p>
                </div>
                
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('event.register.store') }}" method="POST">
                        @csrf
                        <!-- หมวดหมู่ผู้เข้าร่วม -->
                        <div class="mb-3">
                            <label for="participant_type" class="form-label fw-semibold text-light">สถานะผู้เข้าร่วมงาน <span class="text-danger">*</span></label>
                            <select class="form-select form-select-space" id="participant_type" name="participant_type" required>
                                <option value="" selected disabled>-- เลือกสถานะของคุณ --</option>
                                <option value="student">นักเรียน / นักศึกษา</option>
                                <option value="parent">ผู้ปกครอง</option>
                                <option value="teacher">ครู / อาจารย์แนะแนว</option>
                                <option value="general">บุคคลทั่วไป</option>
                            </select>
                        </div>

                        <!-- ชื่อ - นามสกุล -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label fw-semibold text-light">ชื่อ <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-space" id="first_name" name="first_name" placeholder="ระบุชื่อจริง" required>
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label fw-semibold text-light">นามสกุล <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-space" id="last_name" name="last_name" placeholder="ระบุนามสกุล" required>
                            </div>
                        </div>

                        <!-- ข้อมูลติดต่อ -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold text-light">เบอร์โทรศัพท์ <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control form-control-space" id="phone" name="phone" placeholder="08X-XXX-XXXX" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold text-light">อีเมล <span class="text-danger">*</span></label>
                                <input type="email" class="form-control form-control-space" id="email" name="email" placeholder="example@email.com" required>
                            </div>
                        </div>

                        <!-- สถานศึกษา / ระดับชั้น -->
                        <div class="row g-3 mb-3" id="school_section">
                            <div class="col-md-8">
                                <label for="school_name" class="form-label fw-semibold text-light">โรงเรียน / สถาบันศึกษา</label>
                                <input type="text" class="form-control form-control-space" id="school_name" name="school_name" placeholder="ระบุชื่อโรงเรียน (ถ้ามี)">
                            </div>
                            <div class="col-md-4">
                                <label for="grade_level" class="form-label fw-semibold text-light">ระดับชั้น</label>
                                <select class="form-select form-select-space" id="edu_id" name="edu_id">
                                    <option value="" selected>-- เลือกระดับชั้น --</option>
                                    @foreach($educations as $edu)
                                        <option value="{{ $edu->edu_id }}" {{ old('edu_id') == $edu->edu_id ? 'selected' : '' }}>
                                            {{ $edu->edu_desc }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- คณะที่สนใจ -->
                        <div class="mb-4">
                            <label for="interested_faculty" class="form-label fw-semibold text-light">สถานีคณะที่สนใจเป็นพิเศษ</label>
                            <select class="form-select form-select-space" id="interested_fac_id" name="interested_fac_id">
                                <option value="" selected>-- เลือกคณะที่สนใจ --</option>
                                @foreach($faculties as $fac)
                                    <option value="{{ $fac->fac_id }}" {{ old('interested_fac_id') == $fac->fac_id ? 'selected' : '' }}>
                                        {{ $fac->fac_name_th }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- ปุ่มยืนยัน -->
                        <div class="d-grid pt-2">
                            <button type="submit" class="btn btn-space btn-lg fw-semibold">
                                <i class="bi bi-rocket-takeoff me-2"></i>ยืนยันการลงทะเบียนและออกตั๋วเข้างาน
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
