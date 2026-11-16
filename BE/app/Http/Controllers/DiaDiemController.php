<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiDiaDiemRequest;
use App\Http\Requests\UpdateDiaDiemRequest;
use App\Models\DiaDiem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        $user = Auth::guard('sanctum')->user();
        $adminId = $user ? ($user->ma_admin ?? ($user->ma_nguoi_dung ?? $user->id)) : ($request->nguoi_duyet_id ?? 1);

        $diaDiem->trang_thai_duyet = $trang_thai;
        $diaDiem->nguoi_duyet_id = $adminId;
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
        $user = Auth::guard('sanctum')->user();
        $nguoiTaoId = $user ? ($user->ma_admin ?? ($user->ma_nguoi_dung ?? $user->id)) : ($request->nguoi_tao_id ?? 1);

        // Xác định trạng thái duyệt ban đầu
        $trangThaiDuyet = 'cho_duyet';
        if ($user instanceof \App\Models\Admin || ($user && isset($user->ma_admin))) {
            $trangThaiDuyet = $request->trang_thai_duyet ?? 'da_duyet';
        } elseif ($request->filled('trang_thai_duyet')) {
            $trangThaiDuyet = $request->trang_thai_duyet;
        }

        $diaDiem = DiaDiem::create([
            'ten_dia_diem'         => $request->ten_dia_diem ?? $request->name,
            'ma_danh_muc'          => $request->ma_danh_muc,
            'ma_xa'                => $request->ma_xa,
            'ma_huyen_cu'          => $request->ma_huyen_cu ?? $request->ma_huyen ?? null,
            'nguoi_tao_id'         => $nguoiTaoId,
            'hinh_anh'             => $request->hinh_anh ?? $request->image,
            'mo_ta'                => $request->mo_ta ?? $request->subTag,
            'dia_chi'              => $request->dia_chi ?? $request->address,
            'kinh_do'              => $request->kinh_do,
            'vi_do'                => $request->vi_do,
            'osm_id'               => $request->osm_id ?? null,
            'gio_mo_cua'           => $request->gio_mo_cua ?? '07:00:00',
            'gio_dong_cua'         => $request->gio_dong_cua ?? '18:00:00',
            'gia_tham_khao'        => $request->gia_tham_khao ?? $request->price ?? 0,
            'thoi_luong_tham_quan' => $request->thoi_luong_tham_quan ?? 60,
            'trang_thai_duyet'     => $trangThaiDuyet,
            'nguoi_duyet_id'       => ($trangThaiDuyet === 'da_duyet') ? $nguoiTaoId : null,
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

        $updateData = [];

        if ($request->has('ten_dia_diem') || $request->has('name')) {
            $updateData['ten_dia_diem'] = $request->ten_dia_diem ?? $request->name;
        }
        if ($request->has('ma_danh_muc')) {
            $updateData['ma_danh_muc'] = $request->ma_danh_muc;
        }
        if ($request->has('ma_xa')) {
            $updateData['ma_xa'] = $request->ma_xa;
        }
        if ($request->has('ma_huyen_cu') || $request->has('ma_huyen')) {
            $updateData['ma_huyen_cu'] = $request->ma_huyen_cu ?? $request->ma_huyen;
        }
        if ($request->has('dia_chi') || $request->has('address')) {
            $updateData['dia_chi'] = $request->dia_chi ?? $request->address;
        }
        if ($request->has('mo_ta') || $request->has('subTag')) {
            $updateData['mo_ta'] = $request->mo_ta ?? $request->subTag;
        }
        if ($request->has('hinh_anh') || $request->has('image')) {
            $updateData['hinh_anh'] = $request->hinh_anh ?? $request->image;
        }
        if ($request->has('kinh_do')) {
            $updateData['kinh_do'] = $request->kinh_do;
        }
        if ($request->has('vi_do')) {
            $updateData['vi_do'] = $request->vi_do;
        }
        if ($request->has('osm_id')) {
            $updateData['osm_id'] = $request->osm_id;
        }
        if ($request->has('gio_mo_cua')) {
            $updateData['gio_mo_cua'] = $request->gio_mo_cua;
        }
        if ($request->has('gio_dong_cua')) {
            $updateData['gio_dong_cua'] = $request->gio_dong_cua;
        }
        if ($request->has('gia_tham_khao') || $request->has('price')) {
            $updateData['gia_tham_khao'] = $request->gia_tham_khao ?? $request->price;
        }
        if ($request->has('thoi_luong_tham_quan')) {
            $updateData['thoi_luong_tham_quan'] = $request->thoi_luong_tham_quan;
        }
        if ($request->has('trang_thai_duyet')) {
            $updateData['trang_thai_duyet'] = $request->trang_thai_duyet;
        }

        $diaDiem->update($updateData);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật thông tin địa điểm thành công!',
            'data'    => $diaDiem->fresh(),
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

        if ($request->has('trang_thai_duyet')) {
            $diaDiem->trang_thai_duyet = $request->trang_thai_duyet;
        } elseif ($request->has('trang_thai')) {
            $diaDiem->trang_thai_duyet = $request->trang_thai == 1 ? 'da_duyet' : 'cho_duyet';
        } else {
            // Đảo trạng thái: nếu đang là da_duyet thì chuyển sang cho_duyet (tạm ẩn), ngược lại duyệt
            $diaDiem->trang_thai_duyet = ($diaDiem->trang_thai_duyet === 'da_duyet') ? 'cho_duyet' : 'da_duyet';
        }

        $user = Auth::guard('sanctum')->user();
        if ($user) {
            $diaDiem->nguoi_duyet_id = $user->ma_admin ?? ($user->ma_nguoi_dung ?? $user->id);
        }
        $diaDiem->save();

        return response()->json([
            'status'  => true,
            'message' => "Cập nhật trạng thái địa điểm {$diaDiem->ten_dia_diem} thành công!",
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
