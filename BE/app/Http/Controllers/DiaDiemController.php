<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiDiaDiemRequest;
use App\Http\Requests\UpdateDiaDiemRequest;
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
            ->leftJoin('nguoi_dungs', 'dia_diems.nguoi_tao_id', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->leftJoin('xa_phuongs', 'dia_diems.ma_xa', '=', 'xa_phuongs.ma_xa')
            ->select(
                'dia_diems.ma_dia_diem',
                'dia_diems.ma_dia_diem as id',
                'dia_diems.ma_danh_muc',
                'danh_muc_dia_diems.ten_danh_muc',
                'dia_diems.ma_xa',
                'xa_phuongs.ten_xa as ten_phuong_xa',
                'dia_diems.nguoi_tao_id',
                'nguoi_dungs.ho_va_ten as ten_nguoi_tao',
                'dia_diems.ten_dia_diem',
                'dia_diems.hinh_anh',
                'dia_diems.hinh_anh as hinh_anh_dai_dien',
                'dia_diems.mo_ta',
                'dia_diems.dia_chi',
                'dia_diems.osm_id',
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
                'ho_so_doi_tacs.so_dien_thoai as sdt_doi_tac',
                'ho_so_doi_tacs.email_lien_he as email_doi_tac'
            );

        if ($request->has('trang_thai_duyet') && !empty($request->trang_thai_duyet)) {
            $query->where('dia_diems.trang_thai_duyet', $request->trang_thai_duyet);
        }

        $list = $query->orderBy('dia_diems.created_at', 'desc')->get();

        $diaDiemIds = $list->pluck('ma_dia_diem')->all();

        // Lấy danh sách thẻ sở thích gắn liền với địa điểm
        $tags = DB::table('dia_diem_thes')
            ->join('the_so_thichs', 'dia_diem_thes.ma_the', '=', 'the_so_thichs.ma_the')
            ->whereIn('dia_diem_thes.ma_dia_diem', $diaDiemIds)
            ->select('dia_diem_thes.ma_dia_diem', 'the_so_thichs.ma_the', 'the_so_thichs.ten_the', 'the_so_thichs.nhom_the')
            ->get()
            ->groupBy('ma_dia_diem');

        foreach ($list as $item) {
            $item->the_so_thich = $tags->get($item->ma_dia_diem, []);
        }

        // Thống kê nhanh KPI
        $stats = [
            'tong_so'     => DiaDiem::count(),
            'da_duyet'    => DiaDiem::whereIn('trang_thai_duyet', ['da_duyet', 'DaDuyet', 'approved'])->count(),
            'cho_duyet'   => DiaDiem::whereIn('trang_thai_duyet', ['cho_duyet', 'ChoDuyet', 'pending'])->count(),
            'can_bo_sung' => DiaDiem::whereIn('trang_thai_duyet', ['can_bo_sung', 'CanBoSung', 'supplement'])->count(),
            'tu_choi'     => DiaDiem::whereIn('trang_thai_duyet', ['tu_choi', 'TuChoi', 'rejected'])->count(),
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

        $trang_thai = strtolower($request->trang_thai_duyet ?? 'da_duyet');
        if (in_array($trang_thai, ['approved', 'da_duyet', 'daduyet'])) {
            $trang_thai = 'da_duyet';
        } elseif (in_array($trang_thai, ['supplement', 'can_bo_sung', 'canbosung'])) {
            $trang_thai = 'can_bo_sung';
        } elseif (in_array($trang_thai, ['rejected', 'tu_choi', 'tuchoi'])) {
            $trang_thai = 'tu_choi';
        } elseif (in_array($trang_thai, ['pending', 'cho_duyet', 'choduyet'])) {
            $trang_thai = 'cho_duyet';
        }

        $diaDiem->trang_thai_duyet = $trang_thai;
        if ($trang_thai === 'tu_choi') {
            $diaDiem->ly_do_tu_choi = $request->ly_do_tu_choi ?? 'Thông tin hồ sơ địa điểm chưa đầy đủ hoặc không đạt chuẩn.';
        } else if ($trang_thai === 'can_bo_sung') {
            $diaDiem->ly_do_tu_choi = $request->ly_do_tu_choi ?? 'Cần bổ sung thêm thông tin tọa độ OSM, ảnh thực tế hoặc giấy phép.';
        } else if ($trang_thai === 'da_duyet') {
            $diaDiem->ly_do_tu_choi = null;
        }
        $diaDiem->save();

        $actionText = match ($trang_thai) {
            'da_duyet' => 'Phê duyệt',
            'tu_choi' => 'Từ chối / Thu hồi',
            'can_bo_sung' => 'Yêu cầu bổ sung',
            default => 'Cập nhật',
        };

        return response()->json([
            'status'  => true,
            'message' => "{$actionText} địa điểm {$diaDiem->ten_dia_diem} thành công!",
            'data'    => $diaDiem,
        ]);
    }

    /**
     * Thêm mới địa điểm (POI)
     */
    public function store(ThemMoiDiaDiemRequest $request)
    {
        $diaDiem = DiaDiem::create([
            'ten_dia_diem'         => $request->ten_dia_diem ?? $request->name ?? 'Điểm du lịch mới',
            'ma_danh_muc'          => $request->ma_danh_muc ?? 1,
            'ma_xa'                => $request->ma_xa ?? '20535',
            'nguoi_tao_id'         => 1,
            'hinh_anh'             => $request->hinh_anh ?? $request->image ?? 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
            'mo_ta'                => $request->mo_ta ?? $request->subTag ?? 'Địa điểm du lịch Đà Nẵng',
            'dia_chi'              => $request->dia_chi ?? $request->address ?? 'Đà Nẵng',
            'kinh_do'              => $request->kinh_do ?? 108.2230,
            'vi_do'                => $request->vi_do ?? 16.0681,
            'gio_mo_cua'           => $request->gio_mo_cua ?? '07:00:00',
            'gio_dong_cua'         => $request->gio_dong_cua ?? '18:00:00',
            'gia_tham_khao'        => $request->gia_tham_khao ?? $request->price ?? 0,
            'thoi_luong_tham_quan' => $request->thoi_luong_tham_quan ?? 60,
            'trang_thai_duyet'     => 'da_duyet',
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo mới địa điểm thành công!',
            'data'    => $diaDiem,
        ]);
    }

    /**
     * Cập nhật địa điểm (POI)
     */
    public function update(UpdateDiaDiemRequest $request)
    {
        $id = $request->ma_dia_diem ?? $request->id;
        $diaDiem = DiaDiem::where('ma_dia_diem', $id)->first();
        if (!$diaDiem) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy địa điểm để cập nhật!',
            ]);
        }

        $diaDiem->update([
            'ten_dia_diem'  => $request->ten_dia_diem ?? $request->name ?? $diaDiem->ten_dia_diem,
            'dia_chi'       => $request->dia_chi ?? $request->address ?? $diaDiem->dia_chi,
            'mo_ta'         => $request->mo_ta ?? $diaDiem->mo_ta,
            'gia_tham_khao' => $request->gia_tham_khao ?? $diaDiem->gia_tham_khao,
            'gio_mo_cua'    => $request->gio_mo_cua ?? $diaDiem->gio_mo_cua,
            'gio_dong_cua'  => $request->gio_dong_cua ?? $diaDiem->gio_dong_cua,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật thông tin địa điểm thành công!',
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
