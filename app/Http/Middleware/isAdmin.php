<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;


class isAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. เช็คว่า Login หรือยัง?
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. เช็คว่าเป็น Admin หรือไม่? (เรียกใช้ฟังก์ชันจาก Model ข้อ 2)
        if (!Auth::user()->isAdmin()) {
            // ถ้าไม่ใช่ Admin ให้เด้งออก หรือแสดง 403 Forbidden
            abort(403, 'คุณไม่มีสิทธิ์เข้าใช้งานส่วนนี้'); 
        }

        // 3. ถ้าผ่านหมด ให้ไปต่อ
        return $next($request);
    }
}
