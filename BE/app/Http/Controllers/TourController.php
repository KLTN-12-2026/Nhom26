<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiTourRequest;
use App\Http\Requests\UpdateTourRequest;
use App\Models\TourDuLich;
use App\Models\HoSoDoiTac;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TourController extends Controller
{
    /**
     * Lấy toàn bộ danh sách Tour du lịch
     */
    public function getData(Request $request)
    {
        $query = TourDuLich::leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->select(
                'tour_du_lichs.ma_tour',
                'tour_du_lichs.ma_tour as id',
                'tour_du_lichs.ma_doi_tac',
                'tour_du_lichs.ten_tour',
                'tour_du_lichs.hinh_anh',
                'tour_du_lichs.hinh_anh as hinh_anh_dai_dien',
                'tour_du_lichs.mo_ta',
                'tour_du_lichs.so_ngay',
                'tour_du_lichs.gia_nguoi_lon',
                'tour_du_lichs.gia_nguoi_lon as gia_tour',
                'tour_du_lichs.gia_nguoi_lon as gia_khoi_diem',
                'tour_du_lichs.gia_nguoi_lon as gia_khoi_hanh',
                'tour_du_lichs.gia_tre_em',
                'tour_du_lichs.gia_em_be',
                'tour_du_lichs.diem_tap_trung',
                'tour_du_lichs.vi_tri_cu_the',
                'tour_du_lichs.noi_dung_bao_gom',
                'tour_du_lichs.noi_dung_khong_bao_gom',
                'tour_du_lichs.trang_thai_duyet',
                'tour_du_lichs.trang_thai',
                'tour_du_lichs.trang_thai as trang_thai_hien_thi',
                'tour_du_lichs.ly_do_tu_choi',
                'tour_du_lichs.created_at',
                'ho_so_doi_tacs.ten_cong_ty as ten_doi_tac',
                'ho_so_doi_tacs.email_lien_he as email_doi_tac',
                'ho_so_doi_tacs.so_dien_thoai as so_dien_thoai_doi_tac'
            )
            ->orderBy('tour_du_lichs.created_at', 'desc');

        if ($request->has('trang_thai_duyet') && !empty($request->trang_thai_duyet)) {
            $query->where('tour_du_lichs.trang_thai_duyet', $request->trang_thai_duyet);
        }

        $data = $query->get();

        $doiTacList = HoSoDoiTac::select('ma_doi_tac', 'ten_cong_ty as ten_doi_tac')
            ->orderBy('ten_cong_ty', 'asc')
            ->get();

        $stats = [
            'tong_so'   => TourDuLich::count(),
            'da_duyet'  => TourDuLich::where('trang_thai_duyet', 'da_duyet')->orWhere('trang_thai_duyet', 'DaDuyet')->count(),
            'cho_duyet' => TourDuLich::where('trang_thai_duyet', 'cho_duyet')->orWhere('trang_thai_duyet', 'ChoDuyet')->count(),
            'tu_choi'   => TourDuLich::where('trang_thai_duyet', 'tu_choi')->orWhere('trang_thai_duyet', 'TuChoi')->count(),
        ];

        return response()->json([
            'status'   => 1,
            'data'     => $data,
            'doi_tac'  => $doiTacList,
            'stats'    => $stats,
        ]);
    }

    /**
     * Thêm mới tour du lịch
     */
    public function store(ThemMoiTourRequest $request)
    {
        $ten_tour = $request->ten_tour ?? $request->name;
        if (!$ten_tour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tên tour không được để trống!',
            ]);
        }

        $gia = $request->gia_nguoi_lon ?? $request->gia_tour ?? $request->gia_khoi_hanh ?? 0;

        $tour = TourDuLich::create([
            'ma_doi_tac'          => $request->ma_doi_tac ?? 1,
            'ten_tour'            => $ten_tour,
            'mo_ta'               => $request->mo_ta ?? 'Tour khám phá Đà Nẵng chất lượng cao',
            'hinh_anh'            => $request->hinh_anh ?? $request->hinh_anh_dai_dien ?? 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b',
            'so_ngay'             => $request->so_ngay ?? 1,
            'gia_nguoi_lon'       => $gia,
            'gia_tre_em'          => $request->gia_tre_em ?? ($gia * 0.7),
            'gia_em_be'           => $request->gia_em_be ?? 0,
            'diem_tap_trung'      => $request->diem_tap_trung ?? 'Trung tâm TP Đà Nẵng',
            'vi_tri_cu_the'       => $request->vi_tri_cu_the ?? 'Đà Nẵng',
            'noi_dung_bao_gom'    => $request->noi_dung_bao_gom ?? 'Xe du lịch đời mới, HDV chuyên nghiệp, vé tham quan, bảo hiểm',
            'noi_dung_khong_bao_gom' => $request->noi_dung_khong_bao_gom ?? 'Chi phí cá nhân, tiền tip cho HDV',
            'trang_thai_duyet'    => $request->trang_thai_duyet ?? 'da_duyet',
            'trang_thai'          => $request->trang_thai ?? $request->trang_thai_hien_thi ?? 1,
            'ly_do_tu_choi'       => $request->ly_do_tu_choi,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Thêm mới tour du lịch thành công!',
            'data'    => $tour,
        ]);
    }

    public function create(ThemMoiTourRequest $request)
    {
        return $this->store($request);
    }

    /**
     * Cập nhật thông tin tour du lịch
     */
    public function update(UpdateTourRequest $request)
    {
        $id = $request->ma_tour ?? $request->id;
        $tour = TourDuLich::where('ma_tour', $id)->first();
        if (!$tour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy tour du lịch!',
            ]);
        }

        $dataUpdate = [
            'ten_tour'      => $request->ten_tour ?? $tour->ten_tour,
            'mo_ta'         => $request->mo_ta ?? $tour->mo_ta,
            'so_ngay'       => $request->so_ngay ?? $tour->so_ngay,
            'gia_nguoi_lon' => $request->gia_nguoi_lon ?? $request->gia_tour ?? $tour->gia_nguoi_lon,
            'gia_tre_em'    => $request->gia_tre_em ?? $tour->gia_tre_em,
            'gia_em_be'     => $request->gia_em_be ?? $tour->gia_em_be,
            'diem_tap_trung'=> $request->diem_tap_trung ?? $tour->diem_tap_trung,
            'vi_tri_cu_the' => $request->vi_tri_cu_the ?? $tour->vi_tri_cu_the,
        ];

        if ($request->filled('hinh_anh') || $request->filled('hinh_anh_dai_dien')) {
            $dataUpdate['hinh_anh'] = $request->hinh_anh ?? $request->hinh_anh_dai_dien;
        }

        if ($request->has('ma_doi_tac')) {
            $dataUpdate['ma_doi_tac'] = $request->ma_doi_tac;
        }

        if ($request->has('trang_thai') || $request->has('trang_thai_hien_thi')) {
            $dataUpdate['trang_thai'] = $request->trang_thai ?? $request->trang_thai_hien_thi;
        }

        if ($request->has('trang_thai_duyet')) {
            $dataUpdate['trang_thai_duyet'] = $request->trang_thai_duyet;
        }

        if ($request->has('ly_do_tu_choi')) {
            $dataUpdate['ly_do_tu_choi'] = $request->ly_do_tu_choi;
        }

        $tour->update($dataUpdate);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật tour du lịch thành công!',
            'data'    => $tour,
        ]);
    }

    /**
     * Xóa mềm tour du lịch
     */
    public function destroy(Request $request)
    {
        $id = $request->ma_tour ?? $request->id;
        $tour = TourDuLich::where('ma_tour', $id)->first();

        if ($tour) {
            $tour->delete();

            return response()->json([
                'status'  => 1,
                'message' => 'Đã xóa tour du lịch thành công!',
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy tour cần xóa!',
        ]);
    }

    public function delete(Request $request)
    {
        return $this->destroy($request);
    }

    /**
     * Bật/tắt trạng thái hiển thị mở bán của tour
     */
    public function changeStatus(Request $request)
    {
        $id = $request->ma_tour ?? $request->id;
        $tour = TourDuLich::where('ma_tour', $id)->first();

        if ($tour) {
            $tour->trang_thai = $tour->trang_thai == 1 ? 0 : 1;
            $tour->save();

            return response()->json([
                'status'  => 1,
                'message' => 'Đổi trạng thái hiển thị tour thành công!',
                'data'    => $tour,
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy tour!',
        ]);
    }

    public function doiTrangThai(Request $request)
    {
        return $this->changeStatus($request);
    }

    /**
     * Xét duyệt tour du lịch (da_duyet, cho_duyet, tu_choi)
     */
    public function duyetTour(Request $request)
    {
        $id = $request->ma_tour ?? $request->id;
        $tour = TourDuLich::where('ma_tour', $id)->first();

        if ($tour) {
            $trang_thai = strtolower($request->trang_thai_duyet ?? 'da_duyet');
            $tour->trang_thai_duyet = $trang_thai;
            if ($trang_thai === 'tu_choi') {
                $tour->ly_do_tu_choi = $request->ly_do_tu_choi ?? 'Lịch trình hoặc thông tin giá tour chưa đạt yêu cầu.';
            } else if ($trang_thai === 'da_duyet') {
                $tour->ly_do_tu_choi = null;
            }
            $tour->save();

            $actionText = $trang_thai === 'da_duyet' ? 'Phê duyệt' : ($trang_thai === 'tu_choi' ? 'Từ chối' : 'Cập nhật');

            return response()->json([
                'status'  => 1,
                'message' => "{$actionText} tour {$tour->ten_tour} thành công!",
                'data'    => $tour,
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy tour cần kiểm duyệt!',
        ]);
    }
}
