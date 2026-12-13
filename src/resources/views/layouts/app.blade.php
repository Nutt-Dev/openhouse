<!DOCTYPE html>
<html lang="th" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'University Open House')</title>

    <!-- Favicon ธีมอวกาศสีม่วงเข้ม (รูปจรวด SVG) -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' stop-color='%233b185f'/%3E%3Cstop offset='100%25' stop-color='%238b5cf6'/%3E%3C/linearGradient%3E%3C/defs%3E%3Ccircle cx='32' cy='32' r='30' fill='url(%23g)' stroke='%23d8b4fe' stroke-width='2'/%3E%3Ctext x='32' y='43' font-size='32' text-anchor='middle'%3E%F0%9F%9A%80%3C/text%3E%3C/svg%3E">
    
    <!-- Google Fonts: Prompt -->
    <link href="https://googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    
    <!-- 3. โหลดไฟล์ CSS ส่วนตัวที่เราแยกไว้ -->
    <link href="{{ asset('assets/css/openhouse.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>

    <!-- Navbar ธีมอวกาศ -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-space sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('event.welcome') }}">
                <i class="bi bi-rocket-takeoff-fill text-purple-glow fs-4 me-2"></i>
                <span style="font-family: 'Orbitron', sans-serif; letter-spacing: 1px;">OPEN HOUSE</span>
            </a>
            <div class="ms-auto d-flex align-items-center gap-2">
                @if(session()->has('participant_id'))
                    <a href="{{ route('event.ticket') }}" 
                    class="btn btn-space btn-sm rounded-pill px-3 fw-semibold {{ request()->routeIs('event.ticket') ? 'btn-nav-active' : 'opacity-75' }}">
                        <i class="bi bi-qr-code-scan me-1"></i>My Space Pass ({{ session('participant_name') }})
                    </a>
                    <form action="{{ route('event.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i>ออก
                        </button>
                    </form>
                @elseif(session()->has('staff_id'))
                    <a href="{{ route('event.checkin') }}" 
                    class="btn btn-space btn-sm rounded-pill px-3 fw-semibold {{ request()->routeIs('event.checkin') ? 'btn-nav-active' : 'opacity-75' }}">
                        <i class="bi bi-camera me-1"></i>จุดสแกน
                    </a>
                    <a href="{{ route('event.dashboard') }}" 
                    class="btn btn-space btn-sm rounded-pill px-3 fw-semibold {{ request()->routeIs('event.dashboard') ? 'btn-nav-active' : 'opacity-75' }}">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                    <form action="{{ route('staff.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i>ออก ({{ session('staff_name') }})
                        </button>
                    </form>
                @else
                    <a href="{{ route('event.register') }}" 
                    class="btn btn-space btn-sm rounded-pill px-3 fw-semibold {{ request()->routeIs('event.register') ? 'btn-nav-active' : 'opacity-75' }}">
                        <i class="bi bi-person-plus me-1"></i>ลงทะเบียน
                    </a>
                    <a href="{{ route('event.login') }}" 
                    class="btn btn-space btn-sm rounded-pill px-3 fw-semibold {{ request()->routeIs('event.login') ? 'btn-nav-active' : 'opacity-75' }}">
                        <i class="bi bi-box-arrow-in-right me-1"></i>เข้าสู่ระบบ
                    </a>
                @endif
                

            </div>
        </div>
    </nav>

    <!-- พื้นที่เนื้อหาหลัก -->
    <main class="py-5">
        @yield('content')
    </main>

    <!-- Footer ธีมอวกาศ -->
    <footer class="footer-space mt-auto py-4">
        <div class="container">
            <div class="row gy-3 align-items-center">
                <!-- ฝั่งซ้าย: ชื่อกิจกรรมและคำอธิบายสั้นๆ -->
                <div class="col-md-9 text-center text-md-start">
                    <div class="fw-bold text-purple-glow d-flex align-items-center justify-content-center justify-content-md-start mb-1">
                        <i class="bi bi-rocket-takeoff-fill me-2"></i>
                        <span style="font-family: 'Orbitron', sans-serif; letter-spacing: 1px;">OPEN HOUSE 2026</span>
                    </div>
                    <small class="text-light opacity-75 d-block">
                        ระบบลงทะเบียนและสะสมแต้มฐานกิจกรรมเปิดบ้านวิชาการ
                    </small>
                </div>
                <!-- ฝั่งขวา: ข้อมูลลิขสิทธิ์และ Tech Stack (โชว์งานพอร์ตโฟลิโอ) -->
                <div class="col-md-3 text-center text-md-end">
                    <small class="text-light opacity-75 d-block">
                        &copy; 2026 University Open House
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Custom JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/js/openhouse.js') }}"></script>
    @stack('scripts')
</body>
</html>
