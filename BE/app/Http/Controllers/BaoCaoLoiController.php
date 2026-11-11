<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiBaoCaoLoiRequest;
use App\Http\Requests\UpdateBaoCaoLoiRequest;
use App\Models\BaoCaoViPham;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BaoCaoLoiController extends Controller
{
    public function getData()
    {
        $reports = BaoCaoViPham::leftJoin('nguoi_dungs', 'bao_cao_vi_phams.nguoi_bao_cao_id', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->leftJoin('dia_diems', 'bao_cao_vi_phams.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
            ->leftJoin('tour_du_lichs', 'bao_cao_vi_phams.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->leftJoin('admins', 'bao_cao_vi_phams.nguoi_xu_ly_id', '=', 'admins.ma_admin')
            ->select(
                'bao_cao_vi_phams.ma_bao_cao',
                'bao_cao_vi_phams.ma_bao_cao as id',
                'bao_cao_vi_phams.nguoi_bao_cao_id',
                'bao_cao_vi_phams.ma_dia_diem',
                'bao_cao_vi_phams.ma_tour',
                'bao_cao_vi_phams.ma_danh_gia',
                'bao_cao_vi_phams.loai_ly_do',
                'bao_cao_vi_phams.loai_ly_do as loai',
                'bao_cao_vi_phams.mo_ta',
                'bao_cao_vi_phams.trang_thai_xu_ly',
                'bao_cao_vi_phams.trang_thai_xu_ly as trang_thai',
                'bao_cao_vi_phams.nguoi_xu_ly_id',
                'bao_cao_vi_phams.ket_qua_xu_ly',
                'bao_cao_vi_phams.ket_qua_xu_ly as phan_hoi_admin',
                'bao_cao_vi_phams.ngay_xu_ly',
                'bao_cao_vi_phams.created_at',
                'nguoi_dungs.ho_va_ten as ten_nguoi_bao_cao',
                'nguoi_dungs.ho_va_ten as ten_khach_hang',
                'nguoi_dungs.email as email_khach_hang',
                'nguoi_dungs.so_dien_thoai',
                'dia_diems.ten_dia_diem',
                'tour_du_lichs.ten_tour',
                'ho_so_doi_tacs.ten_cong_ty as ten_doi_tac',
                'admins.ho_ten as ten_admin_xu_ly'
            )
            ->orderBy('bao_cao_vi_phams.ma_bao_cao', 'desc')
            ->get();

        $totalReports = $reports->count();
        $pendingCount = $reports->filter(function ($r) {
            return $r->trang_thai_xu_ly === 'cho_xu_ly' || $r->trang_thai_xu_ly === 'pending';
        })->count();
        $investigatingCount = $reports->filter(function ($r) {
            return $r->trang_thai_xu_ly === 'dang_xu_ly' || $r->trang_thai_xu_ly === 'processing';
        })->count();
        $resolvedCount = $reports->filter(function ($r) {
            return $r->trang_thai_xu_ly === 'da_xu_ly' || $r->trang_thai_xu_ly === 'resolved';
        })->count();

        return response()->json([
            'status' => true,
            'data'   => $reports,
            'stats'  => [
                'total'         => $totalReports,
                'pending'       => $pendingCount,
                'investigating' => $investigatingCount,
                'resolved'      => $resolvedCount,
            ]
        ]);
    }

    public function store(ThemMoiBaoCaoLoiRequest $request)
    {
        $admin = Auth::guard('sanctum')->user();
        $maAdmin = $admin ? $admin->ma_admin : null;

        $report = BaoCaoViPham::create([
            'nguoi_bao_cao_id' => $request->nguoi_bao_cao_id ?? ($admin ? $admin->ma_admin : 1),
            'ma_dia_diem'      => $request->ma_dia_diem,
            'ma_tour'          => $request->ma_tour,
            'ma_danh_gia'      => $request->ma_danh_gia,
            'loai_ly_do'       => $request->loai_ly_do ?? ($request->loai ?? 'sai_thong_tin'),
            'mo_ta'            => $request->mo_ta,
            'trang_thai_xu_ly' => $request->trang_thai_xu_ly ?? ($request->trang_thai ?? 'cho_xu_ly'),
            'nguoi_xu_ly_id'   => $maAdmin,
            'ket_qua_xu_ly'    => $request->ket_qua_xu_ly ?? $request->phan_hoi_admin,
            'ngay_xu_ly'       => null,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Tạo báo cáo vi phạm thành công!',
            'data'    => $report
        ]);
    }

    public function create(ThemMoiBaoCaoLoiRequest $request)
    {
        return $this->store($request);
    }

    public function update(UpdateBaoCaoLoiRequest $request)
    {
        $id = $request->ma_bao_cao ?? $request->id;
        $report = BaoCaoViPham::where('ma_bao_cao', $id)->first();

        if (!$report) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy báo cáo vi phạm!',
            ]);
        }

        $admin = Auth::guard('sanctum')->user();
        $maAdmin = $admin ? $admin->ma_admin : ($request->nguoi_xu_ly_id ?? $report->nguoi_xu_ly_id);

        $report->update([
            'trang_thai_xu_ly' => $request->trang_thai_xu_ly ?? ($request->trang_thai ?? $report->trang_thai_xu_ly),
            'ket_qua_xu_ly'    => $request->ket_qua_xu_ly ?? ($request->phan_hoi_admin ?? $report->ket_qua_xu_ly),
            'nguoi_xu_ly_id'   => $maAdmin,
            'ngay_xu_ly'       => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Cập nhật xử lý báo cáo vi phạm thành công!',
        ]);
    }

    public function changeStatus(Request $request)
    {
        $id = $request->ma_bao_cao ?? $request->id;
        $report = BaoCaoViPham::where('ma_bao_cao', $id)->first();

        if (!$report) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy báo cáo vi phạm!',
            ]);
        }

        $admin = Auth::guard('sanctum')->user();
        $newStatus = $request->trang_thai_xu_ly ?? $request->trang_thai;
        if (!$newStatus) {
            if ($report->trang_thai_xu_ly === 'cho_xu_ly' || $report->trang_thai_xu_ly === 'pending') {
                $newStatus = 'da_xu_ly';
            } else {
                $newStatus = 'cho_xu_ly';
            }
        }

        $report->trang_thai_xu_ly = $newStatus;
        $report->nguoi_xu_ly_id = $admin ? $admin->ma_admin : $report->nguoi_xu_ly_id;
        $report->ngay_xu_ly = now();
        $report->save();

        return response()->json([
            'status'     => true,
            'message'    => 'Cập nhật trạng thái báo cáo thành công!',
            'trang_thai' => $newStatus
        ]);
    }

    public function destroy(Request $request)
    {
        $id = $request->ma_bao_cao ?? $request->id;
        $report = BaoCaoViPham::where('ma_bao_cao', $id)->first();

        if (!$report) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy báo cáo để xóa!',
            ]);
        }

        $report->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Xóa báo cáo vi phạm thành công!',
        ]);
    }

    public function delete(Request $request)
    {
        return $this->destroy($request);
    }
}
