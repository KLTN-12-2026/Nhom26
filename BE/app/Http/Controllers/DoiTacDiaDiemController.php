<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiDeXuatDiaDiemRequest;
use App\Models\DanhMucDiaDiem;
use App\Models\DiaDiem;
use App\Models\HoSoDoiTac;
use App\Models\QuanHuyen;
use App\Models\TheSoThich;
use App\Models\XaPhuong;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DoiTacDiaDiemController extends Controller
{
    public function getDeXuatDiaDiemData(): JsonResponse
    {
        $doiTac = $this->getDoiTacDangNhap();
        if (!$doiTac) {
            return $this->phanHoiKhongDuQuyen();
        }

        $diaDiems = DiaDiem::leftJoin(
            'danh_muc_dia_diems',
            'dia_diems.ma_danh_muc',
            '=',
            'danh_muc_dia_diems.ma_danh_muc'
        )
            ->where('dia_diems.nguoi_tao_id', $doiTac->ma_nguoi_dai_dien)
            ->select(
                'dia_diems.ma_dia_diem',
                'dia_diems.ten_dia_diem',
                'dia_diems.ma_danh_muc',
                'danh_muc_dia_diems.ten_danh_muc',
                'dia_diems.ma_huyen_cu',
                'dia_diems.ma_xa',
                'dia_diems.dia_chi',
                'dia_diems.vi_do',
                'dia_diems.kinh_do',
                'dia_diems.hinh_anh',
                'dia_diems.mo_ta',
                'dia_diems.gio_mo_cua',
                'dia_diems.gio_dong_cua',
                'dia_diems.gia_tham_khao',
                'dia_diems.thoi_luong_tham_quan',
                'dia_diems.trang_thai_duyet',
                'dia_diems.ly_do_tu_choi',
                'dia_diems.created_at'
            )
            ->orderByDesc('dia_diems.created_at')
            ->get();

        $theTheoDiaDiem = DB::table('dia_diem_thes')
            ->join('the_so_thichs', 'dia_diem_thes.ma_the', '=', 'the_so_thichs.ma_the')
            ->whereIn('dia_diem_thes.ma_dia_diem', $diaDiems->pluck('ma_dia_diem'))
            ->select(
                'dia_diem_thes.ma_dia_diem',
                'the_so_thichs.ma_the as id',
                'the_so_thichs.ten_the as name'
            )
            ->get()
            ->groupBy('ma_dia_diem');

        foreach ($diaDiems as $diaDiem) {
            $diaDiem->tags = $theTheoDiaDiem->get($diaDiem->ma_dia_diem, collect())->values();
        }

        return response()->json([
            'status'      => 1,
            'data'        => $diaDiems,
            'danh_mucs'   => DanhMucDiaDiem::select('ma_danh_muc', 'ten_danh_muc')->orderBy('ten_danh_muc')->get(),
            'quan_huyens' => QuanHuyen::whereIn('ma_tinh', ['48', '49'])
                ->select('ma_huyen', 'ten_huyen')
                ->orderBy('ten_huyen')
                ->get(),
            'xa_phuongs'  => XaPhuong::whereIn('ma_tinh', ['48', '49'])
                ->select('ma_xa', 'ten_xa')
                ->orderBy('ten_xa')
                ->get(),
            'tags'        => TheSoThich::select('ma_the as id', 'ten_the as name')
                ->orderBy('ten_the')
                ->get(),
        ]);
    }

    public function storeDeXuatDiaDiem(ThemMoiDeXuatDiaDiemRequest $request): JsonResponse
    {
        $doiTac = $this->getDoiTacDangNhap();
        if (!$doiTac) {
            return $this->phanHoiKhongDuQuyen();
        }

        $duLieu = $request->validated();
        $tags = array_values(array_unique(array_map('intval', $duLieu['tags'] ?? [])));
        unset($duLieu['tags']);

        $diaDiem = DB::transaction(function () use ($duLieu, $tags, $doiTac) {
            $duLieu['nguoi_tao_id'] = $doiTac->ma_nguoi_dai_dien;
            $duLieu['trang_thai_duyet'] = 'cho_duyet';
            $diaDiem = DiaDiem::create($duLieu);

            if ($tags) {
                $thoiGian = now();
                $banGhiTags = array_map(fn ($maThe) => [
                    'ma_dia_diem' => $diaDiem->ma_dia_diem,
                    'ma_the'      => $maThe,
                    'created_at'  => $thoiGian,
                    'updated_at'  => $thoiGian,
                ], $tags);

                DB::table('dia_diem_thes')->insert($banGhiTags);
            }

            return $diaDiem;
        });

        return response()->json([
            'status'  => 1,
            'message' => 'Đã gửi đề xuất địa điểm. Hồ sơ đang chờ Ban Quản Trị thẩm định.',
            'data'    => $diaDiem,
        ]);
    }

    public function destroyDeXuatDiaDiem(Request $request): JsonResponse
    {
        $doiTac = $this->getDoiTacDangNhap();
        if (!$doiTac) {
            return $this->phanHoiKhongDuQuyen();
        }

        $maDiaDiem = $request->input('ma_dia_diem');
        if (!is_numeric($maDiaDiem)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mã địa điểm không hợp lệ.',
            ]);
        }

        $diaDiem = DiaDiem::where('ma_dia_diem', $maDiaDiem)
            ->where('nguoi_tao_id', $doiTac->ma_nguoi_dai_dien)
            ->first();

        if (!$diaDiem) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy đề xuất địa điểm của bạn.',
            ]);
        }

        if ($diaDiem->trang_thai_duyet === 'da_duyet') {
            return response()->json([
                'status'  => 0,
                'message' => 'Địa điểm đã được duyệt nên không thể rút đề xuất.',
            ]);
        }

        DB::transaction(function () use ($diaDiem) {
            DB::table('dia_diem_thes')->where('ma_dia_diem', $diaDiem->ma_dia_diem)->delete();
            $diaDiem->delete();
        });

        return response()->json([
            'status'  => 1,
            'message' => 'Đã rút đề xuất địa điểm.',
        ]);
    }

    private function getDoiTacDangNhap(): ?HoSoDoiTac
    {
        $nguoiDung = Auth::guard('sanctum')->user();
        if (!$nguoiDung || empty($nguoiDung->ma_nguoi_dung)) {
            return null;
        }

        return HoSoDoiTac::where('ma_nguoi_dai_dien', $nguoiDung->ma_nguoi_dung)
            ->where('trang_thai_duyet', 'da_duyet')
            ->where('trang_thai', 1)
            ->first();
    }

    private function phanHoiKhongDuQuyen(): JsonResponse
    {
        return response()->json([
            'status'  => 0,
            'message' => 'Tài khoản chưa có hồ sơ đối tác đang hoạt động.',
        ]);
    }
}
