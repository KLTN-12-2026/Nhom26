<?php

namespace App\Http\Controllers;

use App\Models\PhanQuyen;
use App\Models\ChucVu;
use App\Models\ChucNang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PhanQuyenController extends Controller
{
    /**
     * Lấy toàn bộ danh sách phân quyền kèm thông tin chức vụ và chức năng
     */
    public function getData()
    {
        $data = PhanQuyen::leftJoin('chuc_nangs', 'phan_quyens.ma_chuc_nang', '=', 'chuc_nangs.ma_chuc_nang')
            ->leftJoin('chuc_vus', 'phan_quyens.ma_chuc_vu', '=', 'chuc_vus.ma_chuc_vu')
            ->select(
                'phan_quyens.ma_phan_quyen as id',
                'phan_quyens.ma_phan_quyen',
                'phan_quyens.ma_nguoi_dung',
                'phan_quyens.ma_chuc_vu as id_chuc_vu',
                'phan_quyens.ma_chuc_vu as id_quyen',
                'phan_quyens.ma_chuc_vu',
                'phan_quyens.ma_chuc_nang as id_chuc_nang',
                'phan_quyens.ma_chuc_nang',
                'chuc_nangs.ten_chuc_nang',
                'chuc_nangs.mo_ta as mo_ta_chuc_nang',
                'chuc_vus.ten_chuc_vu as ten_quyen',
                'chuc_vus.ten_chuc_vu'
            )
            ->orderBy('phan_quyens.ma_phan_quyen', 'desc')
            ->get();

        return response()->json([
            'status' => 1,
            'data'   => $data,
        ]);
    }

    /**
     * Lấy danh sách các quyền đã cấp cho một chức vụ
     */
    public function getQuyenDaCap(Request $request)
    {
        $idChucVu = $request->ma_chuc_vu ?? $request->id_chuc_vu ?? $request->id_quyen;

        if (!$idChucVu) {
            return response()->json([
                'status'  => 0,
                'message' => 'Chưa chọn chức vụ!',
                'data'    => [],
            ]);
        }

        $data = PhanQuyen::leftJoin('chuc_nangs', 'phan_quyens.ma_chuc_nang', '=', 'chuc_nangs.ma_chuc_nang')
            ->leftJoin('chuc_vus', 'phan_quyens.ma_chuc_vu', '=', 'chuc_vus.ma_chuc_vu')
            ->where('phan_quyens.ma_chuc_vu', $idChucVu)
            ->select(
                'phan_quyens.ma_phan_quyen as id',
                'phan_quyens.ma_phan_quyen',
                'phan_quyens.ma_chuc_vu as id_chuc_vu',
                'phan_quyens.ma_chuc_vu as id_quyen',
                'phan_quyens.ma_chuc_vu',
                'phan_quyens.ma_chuc_nang as id_chuc_nang',
                'phan_quyens.ma_chuc_nang',
                'chuc_nangs.ten_chuc_nang',
                'chuc_nangs.mo_ta as mo_ta_chuc_nang',
                'chuc_vus.ten_chuc_vu as ten_quyen',
                'chuc_vus.ten_chuc_vu'
            )
            ->orderBy('phan_quyens.ma_phan_quyen', 'desc')
            ->get();

        return response()->json([
            'status' => 1,
            'data'   => $data,
        ]);
    }

    /**
     * Cấp quyền cho chức vụ
     */
    public function capQuyen(Request $request)
    {
        $idChucVu = $request->ma_chuc_vu ?? $request->id_chuc_vu ?? $request->id_quyen;
        $idChucNang = $request->ma_chuc_nang ?? $request->id_chuc_nang;
        $idNguoiDung = $request->ma_nguoi_dung ?? $request->id_nguoi_dung ?? 1;

        if (!$idChucVu || !$idChucNang) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng chọn đầy đủ chức vụ và chức năng!',
            ]);
        }

        // Kiểm tra quyền này đã được cấp trước đó chưa
        $quyen = PhanQuyen::where('ma_chuc_vu', $idChucVu)
            ->where('ma_chuc_nang', $idChucNang)
            ->first();

        if ($quyen) {
            return response()->json([
                'status'  => 0,
                'message' => 'Quyền này đã được cấp trước đó!',
            ]);
        }

        // Tạo bản ghi trong bảng phan_quyens
        PhanQuyen::create([
            'ma_nguoi_dung' => $idNguoiDung,
            'ma_chuc_vu'    => $idChucVu,
            'ma_chuc_nang'  => $idChucNang,
        ]);

        // Đồng bộ dữ liệu sang bảng chuc_vu_chuc_nangs nếu tồn tại
        if (Schema::hasTable('chuc_vu_chuc_nangs')) {
            DB::table('chuc_vu_chuc_nangs')->updateOrInsert([
                'ma_chuc_vu'   => $idChucVu,
                'ma_chuc_nang' => $idChucNang,
            ]);
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Phân quyền thành công!',
        ]);
    }

    // Alias cho store theo chuẩn REST/CODING_STYLE.md
    public function store(Request $request)
    {
        return $this->capQuyen($request);
    }

    /**
     * Thu hồi quyền của chức vụ
     */
    public function xoaQuyen(Request $request)
    {
        $id = $request->ma_phan_quyen ?? $request->id;

        // Xóa theo ID phân quyền
        if (!empty($id)) {
            $quyen = PhanQuyen::where('ma_phan_quyen', $id)->first();
            if ($quyen) {
                $maChucVu = $quyen->ma_chuc_vu;
                $maChucNang = $quyen->ma_chuc_nang;

                $quyen->delete();

                if (Schema::hasTable('chuc_vu_chuc_nangs')) {
                    DB::table('chuc_vu_chuc_nangs')
                        ->where('ma_chuc_vu', $maChucVu)
                        ->where('ma_chuc_nang', $maChucNang)
                        ->delete();
                }

                return response()->json([
                    'status'  => 1,
                    'message' => 'Thu hồi quyền thành công!',
                ]);
            }
        }

        // Xóa theo cặp (chức vụ, chức năng)
        $idChucVu = $request->ma_chuc_vu ?? $request->id_chuc_vu ?? $request->id_quyen;
        $idChucNang = $request->ma_chuc_nang ?? $request->id_chuc_nang;

        if ($idChucVu && $idChucNang) {
            $deleted = PhanQuyen::where('ma_chuc_vu', $idChucVu)
                ->where('ma_chuc_nang', $idChucNang)
                ->delete();

            if (Schema::hasTable('chuc_vu_chuc_nangs')) {
                DB::table('chuc_vu_chuc_nangs')
                    ->where('ma_chuc_vu', $idChucVu)
                    ->where('ma_chuc_nang', $idChucNang)
                    ->delete();
            }

            if ($deleted) {
                return response()->json([
                    'status'  => 1,
                    'message' => 'Thu hồi quyền thành công!',
                ]);
            }
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy dữ liệu quyền cần thu hồi!',
        ]);
    }

    // Alias cho destroy / delete theo chuẩn REST/CODING_STYLE.md
    public function destroy(Request $request)
    {
        return $this->xoaQuyen($request);
    }

    public function delete(Request $request)
    {
        return $this->xoaQuyen($request);
    }
}

