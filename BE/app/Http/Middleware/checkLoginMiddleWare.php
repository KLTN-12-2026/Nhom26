<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Laravel\Sanctum\PersonalAccessToken;
use App\Models\Admin;
use App\Models\NguoiDung;
use App\Models\ChucVu;
use App\Models\ChucVuChucNang;
use App\Models\PhanQuyen;

class checkLoginMiddleWare
{
    /**
     * Middleware kiểm tra đăng nhập và phân quyền RBAC dựa trên các Model chuẩn của hệ thống:
     * - Admin: bảng admins (ma_admin, ma_nguoi_dung, ma_chuc_vu, tinh_trang)
     * - NguoiDung: bảng nguoi_dungs (ma_nguoi_dung, trang_thai)
     * - ChucVu: bảng chuc_vus (ma_chuc_vu: int 1..10, ten_chuc_vu)
     * - ChucVuChucNang: bảng chuc_vu_chuc_nangs (ma_chuc_vu, ma_chuc_nang)
     * - PhanQuyen: bảng phan_quyens (ma_nguoi_dung, ma_chuc_vu, ma_chuc_nang)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed  ...$id_chuc_nang  ID chức năng phân quyền cần kiểm tra (1, 2, '6,1,11', ...)
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$id_chuc_nang): Response
    {
        // 1. Xác thực người dùng qua Sanctum Guard
        $user = Auth::guard('sanctum')->user();

        // Dự phòng: Tự động resolve qua Bearer Token nếu Sanctum chưa gắn vào context
        if (!$user) {
            $bearerToken = $request->bearerToken();
            if ($bearerToken) {
                $accessToken = PersonalAccessToken::findToken($bearerToken);
                if ($accessToken && $accessToken->tokenable) {
                    $user = $accessToken->tokenable;
                }
            }
        }

        // 2. Chưa đăng nhập -> Trả về lỗi status = 0 theo quy chuẩn CODING_STYLE.md (HTTP 200)
        if (!$user) {
            return response()->json([
                'status'   => 0,
                'message'  => 'Bạn chưa đăng nhập',
                'messages' => 'Bạn chưa đăng nhập',
            ], 200);
        }

        // 3. Kiểm tra trạng thái hoạt động của tài khoản
        if ($user instanceof Admin && $user->tinh_trang === Admin::TRANG_THAI_TAM_TAT) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản quản trị viên của bạn đã bị tạm khóa. Vui lòng liên hệ ban quản trị!',
            ], 200);
        }

        if ($user instanceof NguoiDung && $user->trang_thai === NguoiDung::TRANG_THAI_TAM_TAT) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản của bạn đã bị tạm khóa. Vui lòng liên hệ ban quản trị!',
            ], 200);
        }

        // 4. Xác định mã chức vụ (ma_chuc_vu) theo cơ sở dữ liệu thực tế
        $maChucVu = null;
        if ($user instanceof Admin) {
            $maChucVu = (int) $user->ma_chuc_vu;
        } elseif ($user instanceof NguoiDung) {
            // Tìm tài khoản Admin liên kết với người dùng này nếu có
            $adminLinked = Admin::where('ma_nguoi_dung', $user->ma_nguoi_dung)->first();
            if ($adminLinked) {
                if ($adminLinked->tinh_trang === Admin::TRANG_THAI_TAM_TAT) {
                    return response()->json([
                        'status'  => 0,
                        'message' => 'Tài khoản quản trị viên liên kết của bạn đã bị tạm khóa!',
                    ], 200);
                }
                $maChucVu = (int) $adminLinked->ma_chuc_vu;
            } elseif (isset($user->id_chuc_vu)) {
                $maChucVu = (int) $user->id_chuc_vu;
            }
        } elseif (isset($user->ma_chuc_vu)) {
            $maChucVu = (int) $user->ma_chuc_vu;
        }

        // 5. Quản Trị Viên Tối Cao (ma_chuc_vu = 1: quan_tri_vien hoặc ma_admin = 1 hoặc email admin) -> Toàn quyền truy cập
        if ($maChucVu === 1 || (isset($user->ma_admin) && $user->ma_admin === 1) || (isset($user->email) && str_contains(strtolower($user->email), 'admin'))) {
            return $next($request);
        }

        // 6. Chuẩn hóa danh sách mã chức năng yêu cầu (int)
        $requiredIds = [];
        foreach ($id_chuc_nang as $item) {
            if (is_string($item) && str_contains($item, ',')) {
                $requiredIds = array_merge($requiredIds, explode(',', $item));
            } elseif (is_array($item)) {
                $requiredIds = array_merge($requiredIds, $item);
            } elseif (!empty($item)) {
                $requiredIds[] = $item;
            }
        }
        $requiredIds = array_values(array_filter(array_map('intval', $requiredIds)));

        // Nếu route không yêu cầu mã chức năng cụ thể nào -> Chỉ cần đăng nhập hợp lệ là qua
        if (empty($requiredIds)) {
            return $next($request);
        }

        // 7. Kiểm tra quyền hạn RBAC dựa trên các Model
        $hasPermission = false;

        // 7.1. Kiểm tra quyền theo chức vụ qua Model ChucVuChucNang
        if ($maChucVu) {
            $hasPermission = ChucVuChucNang::where('ma_chuc_vu', $maChucVu)
                ->whereIn('ma_chuc_nang', $requiredIds)
                ->exists();
        }

        // 7.2. Kiểm tra quyền được cấp riêng cho người dùng/chức vụ qua Model PhanQuyen
        if (!$hasPermission) {
            $maNguoiDung = $user->ma_nguoi_dung ?? (isset($user->ma_admin) ? $user->ma_admin : null);
            $query = PhanQuyen::whereIn('ma_chuc_nang', $requiredIds);

            if ($maChucVu && $maNguoiDung) {
                $query->where(function ($q) use ($maChucVu, $maNguoiDung) {
                    $q->where('ma_chuc_vu', $maChucVu)
                      ->orWhere('ma_nguoi_dung', $maNguoiDung);
                });
            } elseif ($maChucVu) {
                $query->where('ma_chuc_vu', $maChucVu);
            } elseif ($maNguoiDung) {
                $query->where('ma_nguoi_dung', $maNguoiDung);
            }

            $hasPermission = $query->exists();
        }

        // 8. Nếu không có quyền -> Trả về thông báo từ chối truy cập
        if (!$hasPermission) {
            return response()->json([
                'status'  => 0,
                'message' => 'Bạn không có quyền thực hiện chức năng này',
            ], 200);
        }

        return $next($request);
    }
}
