<?php

namespace App\Http\Controllers;

use App\Models\DanhGia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DanhGiaController extends Controller
{
    public function getData()
    {
        $reviews = DanhGia::leftJoin('tour_du_lichs', 'danh_gias.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->leftJoin('nguoi_dungs', 'danh_gias.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->leftJoin('dia_diems', 'danh_gias.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
            ->select(
                'danh_gias.ma_danh_gia',
                'danh_gias.ma_danh_gia as id',
                'danh_gias.ma_tour',
                'danh_gias.ma_dia_diem',
                'danh_gias.ma_nguoi_dung as ma_khach_hang',
                'danh_gias.so_sao',
                'danh_gias.noi_dung',
                'danh_gias.noi_dung as binh_luan',
                'danh_gias.trang_thai',
                'danh_gias.ly_do_an',
                'danh_gias.ngay_kiem_duyet',
                'danh_gias.created_at',
                'tour_du_lichs.ten_tour',
                'tour_du_lichs.diem_tap_trung',
                'tour_du_lichs.vi_tri_cu_the as vi_tri_tour',
                'ho_so_doi_tacs.ten_cong_ty as ten_doi_tac',
                'dia_diems.ten_dia_diem',
                'dia_diems.dia_chi as dia_chi_dia_diem',
                'dia_diems.osm_id',
                'dia_diems.vi_do',
                'dia_diems.kinh_do',
                'nguoi_dungs.ho_va_ten as ten_khach_hang',
                'nguoi_dungs.email as email_khach_hang',
                'nguoi_dungs.so_dien_thoai as sdt_khach_hang',
                'nguoi_dungs.anh_dai_dien as avatar_khach_hang'
            )
            ->orderBy('danh_gias.ma_danh_gia', 'desc')
            ->get();

        $totalReviews = $reviews->count();
        $avgScore = $totalReviews > 0 ? round($reviews->avg('so_sao'), 2) : 5.0;
        $fiveStarCount = $reviews->where('so_sao', 5)->count();
        $needReviewCount = $reviews->filter(function ($item) {
            return $item->trang_thai === 'bi_an' || $item->trang_thai === 0 || $item->trang_thai === '0';
        })->count();
        $approvedCount = $reviews->filter(function ($item) {
            return $item->trang_thai === 'hien_thi' || $item->trang_thai === 1 || $item->trang_thai === '1';
        })->count();

        return response()->json([
            'status' => true,
            'data'   => $reviews,
            'stats'  => [
                'total'           => $totalReviews,
                'tong_so'         => $totalReviews,
                'avg_score'       => $avgScore,
                'five_star_count' => $fiveStarCount,
                'need_review'     => $needReviewCount,
                'approved_count'  => $approvedCount,
                'hien_thi'        => $approvedCount,
                'bi_an'           => $needReviewCount,
            ]
        ]);
    }

    public function changeStatus(Request $request)
    {
        $id = $request->ma_danh_gia ?? $request->id;
        $review = DanhGia::where('ma_danh_gia', $id)->first();

        if (!$review) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy đánh giá!',
            ]);
        }

        if ($request->has('trang_thai')) {
            $st = strtolower($request->trang_thai);
            if (in_array($st, ['hien_thi', 'approved', 'da_duyet', '1'])) {
                $review->trang_thai = 'hien_thi';
                $review->ly_do_an = null;
            } elseif (in_array($st, ['bi_an', 'rejected', 'tu_choi', '0'])) {
                $review->trang_thai = 'bi_an';
                if ($request->filled('ly_do_an')) {
                    $review->ly_do_an = $request->ly_do_an;
                }
            } else {
                $review->trang_thai = $st;
            }
        } else {
            $isHien = ($review->trang_thai === 'hien_thi' || $review->trang_thai == 1);
            $review->trang_thai = $isHien ? 'bi_an' : 'hien_thi';
        }

        if ($request->filled('ly_do_an')) {
            $review->ly_do_an = $request->ly_do_an;
        }
        $review->ngay_kiem_duyet = now();
        $review->save();

        $actionText = ($review->trang_thai === 'hien_thi' || $review->trang_thai == 1) ? 'Phê duyệt hiển thị' : 'Tạm ẩn';

        return response()->json([
            'status'     => true,
            'message'    => "{$actionText} đánh giá #{$review->ma_danh_gia} thành công!",
            'data'       => $review,
            'trang_thai' => $review->trang_thai
        ]);
    }

    public function destroy(Request $request)
    {
        $id = $request->ma_danh_gia ?? $request->id;
        $review = DanhGia::where('ma_danh_gia', $id)->first();

        if (!$review) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy đánh giá để xóa!',
            ]);
        }

        $review->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Xóa đánh giá thành công!',
        ]);
    }

    public function delete(Request $request)
    {
        return $this->destroy($request);
    }
}
