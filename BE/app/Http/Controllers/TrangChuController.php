<?php

namespace App\Http\Controllers;

use App\Http\Requests\TimKiemTrangChuRequest;
use App\Models\DiaDiem;
use App\Models\TourDuLich;
use App\Models\DanhMucDiaDiem;
use App\Models\DanhGia;
use App\Models\NguoiDung;
use Illuminate\Http\Request;

class TrangChuController extends Controller
{
    /**
     * Lấy toàn bộ dữ liệu hiển thị trang chủ Da Nang Smart Trip Planner
     */
    public function getData(Request $request)
    {
        // 1. Danh sách địa điểm nổi bật Đà Nẵng
        $diaDiemNoiBat = DiaDiem::leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->select(
                'dia_diems.ma_dia_diem',
                'dia_diems.ma_dia_diem as id',
                'dia_diems.ten_dia_diem',
                'dia_diems.hinh_anh',
                'dia_diems.mo_ta',
                'dia_diems.dia_chi',
                'dia_diems.gia_tham_khao',
                'dia_diems.gio_mo_cua',
                'dia_diems.gio_dong_cua',
                'dia_diems.thoi_luong_tham_quan',
                'dia_diems.ma_danh_muc',
                'danh_muc_dia_diems.ten_danh_muc'
            )
            ->orderBy('dia_diems.ma_dia_diem', 'asc')
            ->take(8)
            ->get();

        // 2. Danh sách Tour du lịch trải nghiệm nổi bật
        $tourNoiBat = TourDuLich::leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->select(
                'tour_du_lichs.ma_tour',
                'tour_du_lichs.ma_tour as id',
                'tour_du_lichs.ten_tour',
                'tour_du_lichs.hinh_anh',
                'tour_du_lichs.mo_ta',
                'tour_du_lichs.so_ngay',
                'tour_du_lichs.gia_nguoi_lon',
                'tour_du_lichs.gia_tre_em',
                'tour_du_lichs.diem_tap_trung',
                'tour_du_lichs.vi_tri_cu_the',
                'tour_du_lichs.noi_dung_bao_gom',
                'ho_so_doi_tacs.ten_cong_ty as ten_doi_tac'
            )
            ->orderBy('tour_du_lichs.ma_tour', 'asc')
            ->take(6)
            ->get();

        // 3. Danh mục địa điểm
        $danhMuc = DanhMucDiaDiem::select(
            'danh_muc_dia_diems.ma_danh_muc',
            'danh_muc_dia_diems.ma_danh_muc as id',
            'danh_muc_dia_diems.ten_danh_muc',
            'danh_muc_dia_diems.bieu_tuong'
        )->get();

        // 4. Danh sách đánh giá trải nghiệm thực tế từ du khách
        $danhGia = DanhGia::leftJoin('nguoi_dungs', 'danh_gias.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->leftJoin('dia_diems', 'danh_gias.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
            ->leftJoin('tour_du_lichs', 'danh_gias.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->select(
                'danh_gias.ma_danh_gia',
                'danh_gias.ma_danh_gia as id',
                'danh_gias.so_sao',
                'danh_gias.noi_dung',
                'danh_gias.created_at',
                'nguoi_dungs.ho_va_ten',
                'nguoi_dungs.anh_dai_dien',
                'dia_diems.ten_dia_diem',
                'tour_du_lichs.ten_tour'
            )
            ->orderBy('danh_gias.ma_danh_gia', 'desc')
            ->take(6)
            ->get();

        // 5. Hình ảnh địa điểm thực tế từ cơ sở dữ liệu cho thanh Auto Slider chạm viền 100%
        $sliderDiaDiem = DiaDiem::select(
            'dia_diems.ma_dia_diem',
            'dia_diems.ma_dia_diem as id',
            'dia_diems.ten_dia_diem',
            'dia_diems.hinh_anh',
            'dia_diems.dia_chi',
            'dia_diems.gia_tham_khao'
        )
        ->orderBy('dia_diems.ma_dia_diem', 'asc')
        ->get();

        // 6. Thống kê KPI hoạt động
        $stats = [
            'so_nguoi_dung'   => NguoiDung::count(),
            'so_du_khach'     => NguoiDung::count() . '+',
            'so_dia_diem'     => DiaDiem::count(),
            'so_tour'         => TourDuLich::count(),
            'so_danh_gia'     => DanhGia::count(),
            'ty_le_hai_long'  => '98.6%',
        ];

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy dữ liệu trang chủ thành công!',
            'data'    => [
                'dia_diem_noi_bat' => $diaDiemNoiBat,
                'tour_noi_bat'     => $tourNoiBat,
                'danh_muc'         => $danhMuc,
                'danh_gia'         => $danhGia,
                'slider_dia_diem'  => $sliderDiaDiem,
                'thong_ke'         => $stats,
            ]
        ], 200);
    }

    /**
     * Tìm kiếm và gợi ý nhanh trên trang chủ
     */
    public function timKiem(TimKiemTrangChuRequest $request)
    {
        $tuKhoa    = $request->tu_khoa;
        $maDanhMuc = $request->ma_danh_muc;

        $queryDiaDiem = DiaDiem::leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->select(
                'dia_diems.ma_dia_diem',
                'dia_diems.ma_dia_diem as id',
                'dia_diems.ten_dia_diem',
                'dia_diems.hinh_anh',
                'dia_diems.dia_chi',
                'dia_diems.gia_tham_khao',
                'dia_diems.ma_danh_muc',
                'danh_muc_dia_diems.ten_danh_muc'
            );

        if (!empty($tuKhoa)) {
            $queryDiaDiem->where(function ($q) use ($tuKhoa) {
                $q->where('dia_diems.ten_dia_diem', 'like', "%{$tuKhoa}%")
                  ->orWhere('dia_diems.dia_chi', 'like', "%{$tuKhoa}%");
            });
        }

        if (!empty($maDanhMuc)) {
            $queryDiaDiem->where('dia_diems.ma_danh_muc', $maDanhMuc);
        }

        $diaDiems = $queryDiaDiem->take(10)->get();

        $queryTour = TourDuLich::select(
            'tour_du_lichs.ma_tour',
            'tour_du_lichs.ma_tour as id',
            'tour_du_lichs.ten_tour',
            'tour_du_lichs.hinh_anh',
            'tour_du_lichs.so_ngay',
            'tour_du_lichs.gia_nguoi_lon',
            'tour_du_lichs.diem_tap_trung'
        );

        if (!empty($tuKhoa)) {
            $queryTour->where('tour_du_lichs.ten_tour', 'like', "%{$tuKhoa}%");
        }

        $tours = $queryTour->take(10)->get();

        return response()->json([
            'status'  => 1,
            'message' => 'Tìm kiếm thành công!',
            'data'    => [
                'dia_diems' => $diaDiems,
                'tours'     => $tours,
            ]
        ], 200);
    }
}
