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
                'chuc_nangs.nhom_chuc_nang',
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
                'chuc_nangs.nhom_chuc_nang',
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
     * Cấp quyền cho chức vụ (hỗ trợ đơn lẻ hoặc mảng nhiều chức năng)
     */
    public function capQuyen(Request $request)
    {
        $idChucVu = $request->ma_chuc_vu ?? $request->id_chuc_vu ?? $request->id_quyen;
        $idChucNang = $request->list_chuc_nang ?? $request->ma_chuc_nang ?? $request->id_chuc_nang;
        $idNguoiDung = $request->ma_nguoi_dung ?? $request->id_nguoi_dung ?? 1;

        if (!$idChucVu || !$idChucNang) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng chọn đầy đủ chức vụ và chức năng!',
            ]);
        }

        $listChucNang = is_array($idChucNang) ? $idChucNang : [$idChucNang];
        $count = 0;

        foreach ($listChucNang as $cnId) {
            $cnId = (int) $cnId;
            if (!$cnId) continue;

            $exists = PhanQuyen::where('ma_chuc_vu', $idChucVu)
                ->where('ma_chuc_nang', $cnId)
                ->exists();

            if (!$exists) {
                PhanQuyen::create([
                    'ma_nguoi_dung' => $idNguoiDung,
                    'ma_chuc_vu'    => $idChucVu,
                    'ma_chuc_nang'  => $cnId,
                ]);

                if (Schema::hasTable('chuc_vu_chuc_nangs')) {
                    DB::table('chuc_vu_chuc_nangs')->updateOrInsert([
                        'ma_chuc_vu'   => $idChucVu,
                        'ma_chuc_nang' => $cnId,
                    ]);
                }
                $count++;
            }
        }

        return response()->json([
            'status'  => 1,
            'message' => $count > 0 ? "Phân quyền thành công cho {$count} chức năng!" : "Các quyền này đã được cấp trước đó!",
        ]);
    }

    // Alias cho store theo chuẩn REST/CODING_STYLE.md
    public function store(Request $request)
    {
        return $this->capQuyen($request);
    }

    /**
     * Thu hồi quyền của chức vụ (hỗ trợ đơn lẻ hoặc mảng nhiều chức năng)
     */
    public function xoaQuyen(Request $request)
    {
        $id = $request->ma_phan_quyen ?? $request->id;

        // Xóa theo ID phân quyền (đơn lẻ hoặc mảng)
        if (!empty($id)) {
            $ids = is_array($id) ? $id : [$id];
            $items = PhanQuyen::whereIn('ma_phan_quyen', $ids)->get();
            foreach ($items as $item) {
                if (Schema::hasTable('chuc_vu_chuc_nangs')) {
                    DB::table('chuc_vu_chuc_nangs')
                        ->where('ma_chuc_vu', $item->ma_chuc_vu)
                        ->where('ma_chuc_nang', $item->ma_chuc_nang)
                        ->delete();
                }
                $item->delete();
            }
            return response()->json([
                'status'  => 1,
                'message' => 'Thu hồi quyền thành công!',
            ]);
        }

        // Xóa theo cặp (chức vụ, chức năng)
        $idChucVu = $request->ma_chuc_vu ?? $request->id_chuc_vu ?? $request->id_quyen;
        $idChucNang = $request->list_chuc_nang ?? $request->ma_chuc_nang ?? $request->id_chuc_nang;

        if ($idChucVu && $idChucNang) {
            $listChucNang = is_array($idChucNang) ? $idChucNang : [$idChucNang];

            PhanQuyen::where('ma_chuc_vu', $idChucVu)
                ->whereIn('ma_chuc_nang', $listChucNang)
                ->delete();

            if (Schema::hasTable('chuc_vu_chuc_nangs')) {
                DB::table('chuc_vu_chuc_nangs')
                    ->where('ma_chuc_vu', $idChucVu)
                    ->whereIn('ma_chuc_nang', $listChucNang)
                    ->delete();
            }

            return response()->json([
                'status'  => 1,
                'message' => 'Thu hồi quyền thành công!',
            ]);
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

    /**
     * Sao chép toàn bộ quyền từ một chức vụ nguồn sang chức vụ đích
     */
    public function saoChepQuyen(Request $request)
    {
        $idChucVuNguon = $request->id_chuc_vu_nguon ?? $request->ma_chuc_vu_nguon;
        $idChucVuDich = $request->id_chuc_vu_dich ?? $request->ma_chuc_vu_dich;
        $idNguoiDung = $request->ma_nguoi_dung ?? 1;

        if (!$idChucVuNguon || !$idChucVuDich) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng chọn chức vụ nguồn và chức vụ đích!',
            ]);
        }

        $listQuyenNguon = PhanQuyen::where('ma_chuc_vu', $idChucVuNguon)->pluck('ma_chuc_nang')->toArray();
        $count = 0;

        foreach ($listQuyenNguon as $cnId) {
            $exists = PhanQuyen::where('ma_chuc_vu', $idChucVuDich)->where('ma_chuc_nang', $cnId)->exists();
            if (!$exists) {
                PhanQuyen::create([
                    'ma_nguoi_dung' => $idNguoiDung,
                    'ma_chuc_vu'    => $idChucVuDich,
                    'ma_chuc_nang'  => $cnId,
                ]);
                if (Schema::hasTable('chuc_vu_chuc_nangs')) {
                    DB::table('chuc_vu_chuc_nangs')->updateOrInsert([
                        'ma_chuc_vu'   => $idChucVuDich,
                        'ma_chuc_nang' => $cnId,
                    ]);
                }
                $count++;
            }
        }

        return response()->json([
            'status'  => 1,
            'message' => "Sao chép thành công {$count} quyền hạn!",
        ]);
    }
}
