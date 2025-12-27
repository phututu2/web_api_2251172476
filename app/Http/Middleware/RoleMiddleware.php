<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
{
    // Lấy user từ Token (Sanctum)
    $user = $request->user();

    // Kiểm tra xem role của user có nằm trong danh sách cho phép không
    // Lưu ý: Logic này giả định bạn có cột 'role' trong bảng hoặc logic phân biệt user
    if (!$user || !in_array($request->header('X-User-Role'), $roles)) {
        return response()->json([
            'message' => 'Forbidden: Bạn không có quyền truy cập',
            'student_id' => '2251172476'
        ], 403);
    }

    return $next($request);
}
}
