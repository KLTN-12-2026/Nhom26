<?php

namespace App\Http\Controllers;

use App\Models\DiaDiem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiaDiemController extends Controller
{
    /**
     * Lấy danh sách địa điểm du lịch (POI) phục vụ kiểm duyệt & quản trị
     */
    public function getData(Request $request)
    {
        $query = DiaDiem::leftJoin('ho_so_doi_tacs', 'dia_diems.nguoi_tao_id', '=', 'ho_so_doi_tacs.ma_nguoi_dai_dien')
            ->leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->select(
                'dia_diems.ma_dia_diem',
                'dia_diems.ma_dia_diem as id',
                'dia_diems.ma_danh_muc',
                'danh_muc_dia_diems.ten_danh_muc',
                'dia_diems.ma_xa',
                'dia_diems.nguoi_tao_id',
                'dia_diems.ten_dia_diem',
                'dia_diems.hinh_anh',
                'dia_diems.hinh_anh as hinh_anh_dai_dien',
                'dia_diems.mo_ta',
                'dia_diems.dia_chi',
                'dia_diems.kinh_do',
                'dia_diems.vi_do',
                'dia_diems.gio_mo_cua',
                'dia_diems.gio_dong_cua',
                'dia_diems.gia_tham_khao',
                'dia_diems.thoi_luong_tham_quan',
                'dia_diems.trang_thai_duyet',
                'dia_diems.nguoi_duyet_id',
                'dia_diems.ly_do_tu_choi',
                'dia_diems.created_at',
                'dia_diems.updated_at',
                'ho_so_doi_tacs.ten_cong_ty as ten_doi_tac',
                'ho_so_doi_tacs.so_dien_thoai_cong_ty as sdt_doi_tac',
                'ho_so_doi_tacs.email_doanh_nghiep as email_doi_tac'
            );

        if ($request->has('trang_thai_duyet') && !empty($request->trang_thai_duyet)) {
            $query->where('dia_diems.trang_thai_duyet', $request->trang_thai_duyet);
        }

        $list = $query->orderBy('dia_diems.created_at', 'desc')->get();

        // Thống kê nhanh KPI
        $stats = [
            'tong_so'   => DiaDiem::count(),
            'da_duyet'  => DiaDiem::where('trang_thai_duyet', 'da_duyet')->orWhere('trang_thai_duyet', 'DaDuyet')->count(),
            'cho_duyet' => DiaDiem::where('trang_thai_duyet', 'cho_duyet')->orWhere('trang_thai_duyet', 'ChoDuyet')->count(),
            'tu_choi'   => DiaDiem::where('trang_thai_duyet', 'tu_choi')->orWhere('trang_thai_duyet', 'TuChoi')->count(),
        ];

        return response()->json([
            'status' => true,
            'data'   => $list,
            'stats'  => $stats,
        ]);
    }

    /**
     * Phê duyệt hoặc Từ chối địa điểm
     */
    public function duyetDiaDiem(Request $request)
    {
        $id = $request->ma_dia_diem ?? $request->id;
        $diaDiem = DiaDiem::where('ma_dia_diem', $id)->first();

        if (!$diaDiem) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy thông tin địa điểm cần kiểm duyệt!',
            ]);
        }

        $trang_thai = strtolower($request->trang_thai_duyet); // 'da_duyet' hoặc 'tu_choi'
        if (!in_array($trang_thai, ['da_duyet', 'tu_choi', 'cho_duyet'])) {
            return response()->json([
                'status'  => false,
                'message' => 'Trạng thái kiểm duyệt không hợp lệ!',
            ]);
        }

        $diaDiem->trang_thai_duyet = $trang_thai;
        if ($trang_thai === 'tu_choi') {
            $diaDiem->ly_do_tu_choi = $request->ly_do_tu_choi ?? 'Thông tin hồ sơ địa điểm chưa đầy đủ hoặc không đạt chuẩn.';
        } else if ($trang_thai === 'da_duyet') {
            $diaDiem->ly_do_tu_choi = null;
        }
        $diaDiem->save();

        $actionText = $trang_thai === 'da_duyet' ? 'Phê duyệt' : ($trang_thai === 'tu_choi' ? 'Từ chối' : 'Cập nhật');

        return response()->json([
            'status'  => true,
            'message' => "{$actionText} địa điểm {$diaDiem->ten_dia_diem} thành công!",
            'data'    => $diaDiem,
        ]);
    }

    /**
     * Bật / Tắt trạng thái hiển thị địa điểm (1 <-> 0)
     */
    public function changeStatus(Request $request)
    {
        $id = $request->ma_dia_diem ?? $request->id;
        $diaDiem = DiaDiem::where('ma_dia_diem', $id)->first();

        if (!$diaDiem) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy địa điểm!',
            ]);
        }

        return response()->json([
            'status'  => true,
            'message' => "Cập nhật địa điểm {$diaDiem->ten_dia_diem} thành công!",
            'data'    => $diaDiem,
        ]);
    }

    /**
     * Xóa địa điểm (Soft Delete)
     */
    public function destroy(Request $request)
    {
        $id = $request->ma_dia_diem ?? $request->id;
        $diaDiem = DiaDiem::where('ma_dia_diem', $id)->first();

        if (!$diaDiem) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy địa điểm để xóa!',
            ]);
        }

        $diaDiem->delete();

        return response()->json([
            'status'  => true,
            'message' => "Đã xóa địa điểm {$diaDiem->ten_dia_diem} thành công!",
        ]);
    }

    public function delete(Request $request)
    {
        return $this->destroy($request);
    }
}
