@extends('layouts.app')

@section('title', 'Staff Portal Login | OPEN HOUSE')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card space-card p-3 p-md-4 border-info">
                <div class="text-center mb-4">
                    <span class="badge badge-space mb-2 px-3 py-2 rounded-pill">
                        <i class="bi bi-shield-lock me-1"></i> STAFF & ADMIN TERMINAL
                    </span>
                    <h3 class="fw-bold text-white mb-1">เข้าสู่ระบบเจ้าหน้าที่</h3>
                    <p class="text-light opacity-75 small mb-0">
                        สำหรับสตาฟจุดสแกน QR Code และผู้ดูแลระบบ Open House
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

                <form action="{{ route('staff.login.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold text-light">
                            ชื่อผู้ใช้งาน (Username) <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-space" id="username" name="username" 
                               value="{{ old('username') }}" placeholder="ระบุ Username (เช่น staff01 หรือ admin)" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold text-light">
                            รหัสผ่าน (Password) <span class="text-danger">*</span>
                        </label>
                        <input type="password" class="form-control form-control-space" id="password" name="password" 
                               placeholder="ระบุรหัสผ่าน" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-space btn-lg fw-semibold">
                            <i class="bi bi-unlock-fill me-2"></i>เข้าสู่ระบบปฏิบัติงาน
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
