<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Xử lý request đến
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Lấy thông tin user đang đăng nhập
        $user = $request->user();
        
        // Kiểm tra user có tồn tại và có quyền admin không
        if (!$user || !$user->is_admin) {
            // Trả về lỗi 403 Forbidden
            abort(403, 'Bạn không có quyền truy cập khu vực quản trị.');
            
            // Hoặc redirect về trang chủ (chọn 1 trong 2 cách)
            // return redirect('/')->with('error', 'Bạn không có quyền truy cập.');
        }
        
        // Cho phép request tiếp tục
        return $next($request);
    }
}