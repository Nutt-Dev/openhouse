<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffLoggedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('staff_id')) {
            return redirect()->route('staff.login')
                ->with('error', 'กรุณาเข้าสู่ระบบสำหรับเจ้าหน้าที่ (Staff / Admin) ก่อนใช้งาน');
        }

        return $next($request);
    }
}
