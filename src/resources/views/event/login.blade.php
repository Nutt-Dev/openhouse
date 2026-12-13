@extends('layouts.app')

@section('title', 'เข้าสู่ระบบผู้เข้าร่วมงาน | OPEN HOUSE')

@section('content')
<div class="container">
    <div class="row justify-content-center ">
        <div class="col-md-7 col-lg-5">
            <div class="card space-card p-3 p-md-4">
                <div class="text-center mb-4">
                    <span class="badge badge-space mb-2 px-3 py-2 rounded-pill">
                        <i class="bi bi-shield-lock me-1"></i> PASSENGER LOGIN
                    </span>
                    <h3 class="fw-bold text-purple-glow mb-1">เข้าสู่ระบบผู้เข้าร่วมงาน</h3>
                    <p class="text-light opacity-75 small mb-0">
                        ยืนยันตัวตนเพื่อเปิดดู Boarding Pass และเช็กแต้มสะสมฐานกิจกรรมของคุณ
                    </p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger rounded-4 small">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success rounded-4 small">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('event.login.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold text-light">
                            เบอร์โทรศัพท์ที่ใช้ลงทะเบียน <span class="text-danger">*</span>
                        </label>
                        <input type="tel" class="form-control form-control-space" id="phone" name="phone" 
                               value="{{ old('phone') }}" placeholder="เช่น 0970025262" required>
                    </div>

                    <div class="mb-4">
                        <label for="credential" class="form-label fw-semibold text-light">
                            รหัสบัตรเข้างาน หรือ อีเมล <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-space" id="credential" name="credential" 
                               value="{{ old('credential') }}" placeholder="เช่น REG-2026-0001 หรือ example@email.com" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-space btn-lg fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>เข้าสู่ระบบ
                        </button>
                        <a href="{{ route('event.register') }}" class="btn btn-outline-light btn-sm rounded-3 mt-2 opacity-75">
                            ยังไม่มีบัตรเข้างาน? ลงทะเบียนที่นี่
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
