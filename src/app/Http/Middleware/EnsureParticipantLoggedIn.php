<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureParticipantLoggedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        // เช็กว่าใน Session มีรหัส participant_id หรือยัง ถ้าไม่มีให้เด้งไปหน้า Login
        if (!session()->has('participant_id')) {
            return redirect()->route('event.login')
                ->with('error', 'กรุณาเข้าสู่ระบบด้วยข้อมูลลงทะเบียนก่อนเข้าใช้งานหน้านี้');
        }

        return $next($request);
    }
}
