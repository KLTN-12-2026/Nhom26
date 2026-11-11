<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiDoiTacRequest;
use App\Http\Requests\UpdateDoiTacRequest;
use App\Models\HoSoDoiTac;
use App\Models\NguoiDung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DoiTacController extends Controller
{
    public function getData(Request $request)
    {
        $query = HoSoDoiTac::leftJoin('tour_du_lichs', function ($join) {
                $join->on('ho_so_doi_tacs.ma_doi_tac', '=', 'tour_du_lichs.ma_doi_tac')
                     ->whereNull('tour_du_lichs.deleted_at');
            })
            ->leftJoin('nguoi_dungs', 'ho_so_doi_tacs.ma_nguoi_dai_dien', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->select(
                'ho_so_doi_tacs.ma_doi_tac',
                'ho_so_doi_tacs.ma_doi_tac as id',
                'ho_so_doi_tacs.ten_cong_ty',
                'ho_so_doi_tacs.ten_cong_ty as ten_doi_tac',
                'ho_so_doi_tacs.ten_cong_ty as companyName',
                'ho_so_doi_tacs.ma_so_thue',
                'ho_so_doi_tacs.ma_nguoi_dai_dien',
                'nguoi_dungs.ho_va_ten as ten_nguoi_dai_dien',
                'ho_so_doi_tacs.email_lien_he',
                'ho_so_doi_tacs.email_lien_he as email',
                'ho_so_doi_tacs.so_dien_thoai',
                'ho_so_doi_tacs.dia_chi',
                'ho_so_doi_tacs.dia_chi as address',
                'ho_so_doi_tacs.giay_phep_kinh_doanh_url',
                'ho_so_doi_tacs.trang_thai',
                'ho_so_doi_tacs.trang_thai_duyet',
                'ho_so_doi_tacs.ly_do_tu_choi',
                'ho_so_doi_tacs.created_at',
                DB::raw('COUNT(tour_du_lichs.ma_tour) as so_luong_tour')
            )
            ->groupBy(
                'ho_so_doi_tacs.ma_doi_tac',
                'ho_so_doi_tacs.ten_cong_ty',
                'ho_so_doi_tacs.ma_so_thue',
                'ho_so_doi_tacs.ma_nguoi_dai_dien',
                'nguoi_dungs.ho_va_ten',
                'ho_so_doi_tacs.email_lien_he',
                'ho_so_doi_tacs.so_dien_thoai',
                'ho_so_doi_tacs.dia_chi',
                'ho_so_doi_tacs.giay_phep_kinh_doanh_url',
                'ho_so_doi_tacs.trang_thai',
                'ho_so_doi_tacs.trang_thai_duyet',
                'ho_so_doi_tacs.ly_do_tu_choi',
                'ho_so_doi_tacs.created_at'
            )
            ->orderBy('ho_so_doi_tacs.created_at', 'desc');

        if ($request->has('trang_thai_duyet') && !empty($request->trang_thai_duyet)) {
            $query->where('ho_so_doi_tacs.trang_thai_duyet', $request->trang_thai_duyet);
        }

        $data = $query->get();

        $stats = [
            'tong_so'   => HoSoDoiTac::count(),
            'da_duyet'  => HoSoDoiTac::where('trang_thai_duyet', 'da_duyet')->orWhere('trang_thai_duyet', 'DaDuyet')->count(),
            'cho_duyet' => HoSoDoiTac::where('trang_thai_duyet', 'cho_duyet')->orWhere('trang_thai_duyet', 'ChoDuyet')->count(),
            'tu_choi'   => HoSoDoiTac::where('trang_thai_duyet', 'tu_choi')->orWhere('trang_thai_duyet', 'TuChoi')->count(),
        ];

        return response()->json([
            'status' => 1,
            'data'   => $data,
            'stats'  => $stats,
        ]);
    }

    public function store(ThemMoiDoiTacRequest $request)
    {
        $ten_cong_ty = $request->ten_cong_ty ?? $request->ten_doi_tac ?? $request->companyName;
        if (!$ten_cong_ty) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tên công ty / đối tác không được để trống!',
            ]);
        }

        $doiTac = HoSoDoiTac::create([
            'ten_cong_ty'              => $ten_cong_ty,
            'ma_so_thue'               => $request->ma_so_thue ?? '040' . rand(1000000, 9999999),
            'ma_nguoi_dai_dien'        => $request->ma_nguoi_dai_dien ?? 1,
            'email_lien_he'            => $request->email_lien_he ?? $request->email ?? 'partner' . time() . '@smarttrip.vn',
            'so_dien_thoai'            => $request->so_dien_thoai ?? '0905' . rand(100000, 999999),
            'dia_chi'                  => $request->dia_chi ?? $request->address ?? 'Đà Nẵng',
            'giay_phep_kinh_doanh_url' => $request->giay_phep_kinh_doanh_url ?? 'https://smarttrip.vn/license/sample.pdf',
            'trang_thai'               => $request->trang_thai ?? 1,
            'trang_thai_duyet'         => $request->trang_thai_duyet ?? 'cho_duyet',
            'ly_do_tu_choi'            => $request->ly_do_tu_choi,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo hồ sơ đối tác thành công!',
            'data'    => $doiTac,
        ]);
    }

    public function create(ThemMoiDoiTacRequest $request)
    {
        return $this->store($request);
    }

    public function update(UpdateDoiTacRequest $request)
    {
        $id = $request->ma_doi_tac ?? $request->id;
        $doiTac = HoSoDoiTac::where('ma_doi_tac', $id)->first();
        if (!$doiTac) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy hồ sơ đối tác!',
            ]);
        }

        $doiTac->update([
            'ten_cong_ty'   => $request->ten_cong_ty ?? $request->ten_doi_tac ?? $doiTac->ten_cong_ty,
            'ma_so_thue'    => $request->ma_so_thue ?? $doiTac->ma_so_thue,
            'email_lien_he' => $request->email_lien_he ?? $request->email ?? $doiTac->email_lien_he,
            'so_dien_thoai' => $request->so_dien_thoai ?? $doiTac->so_dien_thoai,
            'dia_chi'       => $request->dia_chi ?? $request->address ?? $doiTac->dia_chi,
            'trang_thai'    => $request->has('trang_thai') ? $request->trang_thai : $doiTac->trang_thai,
        ]);

        if ($request->has('trang_thai_duyet')) {
            $doiTac->trang_thai_duyet = $request->trang_thai_duyet;
        }

        if ($request->has('ly_do_tu_choi')) {
            $doiTac->ly_do_tu_choi = $request->ly_do_tu_choi;
        }

        $doiTac->save();

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật thông tin đối tác thành công!',
            'data'    => $doiTac,
        ]);
    }

    public function destroy(Request $request)
    {
        $id = $request->ma_doi_tac ?? $request->id;
        $doiTac = HoSoDoiTac::where('ma_doi_tac', $id)->first();

        if ($doiTac) {
            $doiTac->delete();

            return response()->json([
                'status'  => 1,
                'message' => 'Đã xóa hồ sơ đối tác thành công!',
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy đối tác để xóa!',
        ]);
    }

    public function delete(Request $request)
    {
        return $this->destroy($request);
    }

    public function changeStatus(Request $request)
    {
        $id = $request->ma_doi_tac ?? $request->id;
        $doiTac = HoSoDoiTac::where('ma_doi_tac', $id)->first();

        if ($doiTac) {
            $doiTac->trang_thai = $doiTac->trang_thai == 1 ? 0 : 1;
            $doiTac->save();

            return response()->json([
                'status'  => 1,
                'message' => 'Đổi trạng thái hoạt động của đối tác thành công!',
                'data'    => $doiTac,
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy đối tác!',
        ]);
    }

    public function doiTrangThai(Request $request)
    {
        return $this->changeStatus($request);
    }

    public function duyetDoiTac(Request $request)
    {
        $id = $request->ma_doi_tac ?? $request->id;
        $doiTac = HoSoDoiTac::where('ma_doi_tac', $id)->first();

        if ($doiTac) {
            $trang_thai = strtolower($request->trang_thai_duyet ?? 'da_duyet');
            $doiTac->trang_thai_duyet = $trang_thai;
            if ($trang_thai === 'tu_choi') {
                $doiTac->ly_do_tu_choi = $request->ly_do_tu_choi ?? 'Hồ sơ pháp nhân chưa đạt điều kiện.';
            } else if ($trang_thai === 'da_duyet') {
                $doiTac->ly_do_tu_choi = null;
                $doiTac->ngay_duyet = now();
            }
            $doiTac->save();

            $actionText = $trang_thai === 'da_duyet' ? 'Phê duyệt' : ($trang_thai === 'tu_choi' ? 'Từ chối' : 'Cập nhật');

            return response()->json([
                'status'  => 1,
                'message' => "{$actionText} hồ sơ đối tác {$doiTac->ten_cong_ty} thành công!",
                'data'    => $doiTac,
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy hồ sơ đối tác!',
        ]);
    }
}
