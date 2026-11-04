<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\ChucVu;
use App\Http\Requests\ThemMoiAdminRequest;
use App\Http\Requests\UpdateAdminRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TaiKhoanAdminController extends Controller
{
    /**
     * Lấy toàn bộ danh sách Admin, lấy hết các cột bảng admins,
     * join với bảng chuc_vus để lấy tên chức vụ,
     * và join với bảng phien_dang_nhaps để lấy thông tin phiên đăng nhập mới nhất.
     */
    public function getData()
    {
        // 1. Subquery lấy phiên đăng nhập mới nhất của từng người dùng
        $latestSessionSub = DB::table('phien_dang_nhaps')
            ->select(
                'ma_nguoi_dung',
                'ma_phien',
                'thiet_bi',
                'ip_address',
                'het_han_luc',
                'ngay_thu_hoi',
                'ngay_tao as thoi_gian_dang_nhap'
            )
            ->whereIn('ma_phien', function ($query) {
                $query->select(DB::raw('MAX(ma_phien)'))
                    ->from('phien_dang_nhaps')
                    ->groupBy('ma_nguoi_dung');
            });

        // 2. Query chính từ bảng admins
        $data = Admin::leftJoin('chuc_vus', 'admins.ma_chuc_vu', '=', 'chuc_vus.ma_chuc_vu')
            ->leftJoinSub($latestSessionSub, 'phien_moi_nhat', function ($join) {
                $join->on('admins.ma_nguoi_dung', '=', 'phien_moi_nhat.ma_nguoi_dung');
            })
            ->leftJoin('nguoi_dungs', 'admins.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->select(
                // Toàn bộ các cột trong bảng admins
                'admins.ma_admin',
                'admins.ma_admin as id',
                'admins.ma_nguoi_dung',
                'admins.ho_ten',
                'admins.email',
                'admins.so_dien_thoai',
                'admins.ma_chuc_vu',
                'admins.tinh_trang',
                'admins.created_at',
                'admins.updated_at',

                // Cột từ bảng chuc_vus
                'chuc_vus.ten_chuc_vu',
                'chuc_vus.mo_ta as mo_ta_chuc_vu',

                // Cột từ bảng nguoi_dungs (ảnh đại diện nếu có)
                'nguoi_dungs.anh_dai_dien',

                // Cột từ bảng phien_dang_nhaps (phiên đăng nhập mới nhất)
                'phien_moi_nhat.ma_phien',
                'phien_moi_nhat.thiet_bi',
                'phien_moi_nhat.ip_address',
                'phien_moi_nhat.het_han_luc',
                'phien_moi_nhat.ngay_thu_hoi',
                'phien_moi_nhat.thoi_gian_dang_nhap',
                DB::raw('CASE WHEN phien_moi_nhat.ma_phien IS NOT NULL AND phien_moi_nhat.ngay_thu_hoi IS NULL AND phien_moi_nhat.het_han_luc > NOW() THEN 1 ELSE 0 END as dang_truc_tuyen')
            )
            ->orderBy('admins.ma_admin', 'asc')
            ->get();

        return response()->json([
            'status' => 1,
            'data'   => $data,
        ]);
    }

    /**
     * Thêm mới tài khoản Admin
     */
    public function store(ThemMoiAdminRequest $request)
    {
        $admin = Admin::create([
            'ma_nguoi_dung' => $request->ma_nguoi_dung,
            'ho_ten'        => $request->ho_ten,
            'email'         => $request->email,
            'mat_khau'      => Hash::make($request->mat_khau ?? '123456@Admin'),
            'so_dien_thoai' => $request->so_dien_thoai,
            'ma_chuc_vu'    => $request->ma_chuc_vu,
            'tinh_trang'    => $request->tinh_trang ?? 1,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo mới tài khoản Admin thành công!',
            'data'    => $admin,
        ]);
    }

    // Alias cho store
    public function create(ThemMoiAdminRequest $request)
    {
        return $this->store($request);
    }

    /**
     * Cập nhật thông tin tài khoản Admin
     */
    public function update(UpdateAdminRequest $request)
    {
        $id = $request->ma_admin ?? $request->id;
        $admin = Admin::find($id);

        if (!$admin) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy dữ liệu quản trị viên!',
            ]);
        }

        // Không cho phép chỉnh sửa Admin ID = 1 (Tài khoản gốc)
        if ($admin->ma_admin == 1) {
            // Vẫn cho phép cập nhật thông tin nếu cần, nhưng cảnh báo bảo mật
        }

        $dataUpdate = [
            'ho_ten'        => $request->ho_ten,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'ma_chuc_vu'    => $request->ma_chuc_vu,
            'ma_nguoi_dung' => $request->ma_nguoi_dung,
        ];

        if ($request->has('tinh_trang')) {
            $dataUpdate['tinh_trang'] = $request->tinh_trang;
        }

        if ($request->filled('mat_khau')) {
            $dataUpdate['mat_khau'] = Hash::make($request->mat_khau);
        }

        $admin->update($dataUpdate);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật tài khoản Admin thành công!',
            'data'    => $admin,
        ]);
    }

    /**
     * Xóa tài khoản Admin (Xóa mềm)
     */
    public function destroy(Request $request)
    {
        $id = $request->ma_admin ?? $request->id;
        $admin = Admin::find($id);

        if (!$admin) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy dữ liệu quản trị viên!',
            ]);
        }

        // Bảo vệ tài khoản Quản trị tối cao (ma_admin = 1)
        if ($admin->ma_admin == 1) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không thể xóa tài khoản Quản trị viên tối cao (Super Admin)!',
            ]);
        }

        $admin->delete();

        return response()->json([
            'status'  => 1,
            'message' => 'Xóa tài khoản Admin thành công!',
        ]);
    }

    // Alias cho destroy
    public function delete(Request $request)
    {
        return $this->destroy($request);
    }

    /**
     * Đổi trạng thái Hoạt động / Tạm khóa
     */
    public function changeStatus(Request $request)
    {
        $id = $request->ma_admin ?? $request->id;
        $admin = Admin::find($id);

        if (!$admin) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy dữ liệu quản trị viên!',
            ]);
        }

        // Bảo vệ tài khoản Quản trị tối cao (ma_admin = 1)
        if ($admin->ma_admin == 1) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không thể khóa tài khoản Quản trị viên tối cao (Super Admin)!',
            ]);
        }

        // Toggle trạng thái: 1 -> 0, 0 -> 1
        $admin->tinh_trang = $admin->tinh_trang == 1 ? 0 : 1;
        $admin->save();

        return response()->json([
            'status'  => 1,
            'message' => 'Đổi trạng thái tài khoản Admin thành công!',
            'data'    => [
                'ma_admin'   => $admin->ma_admin,
                'tinh_trang' => $admin->tinh_trang,
            ],
        ]);
    }

    // Alias cho changeStatus
    public function doiTrangThai(Request $request)
    {
        return $this->changeStatus($request);
    }
}

