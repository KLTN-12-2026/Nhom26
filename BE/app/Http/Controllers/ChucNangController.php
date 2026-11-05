<?php

namespace App\Http\Controllers;

use App\Models\ChucNang;
use App\Http\Requests\ThemMoiChucNangRequest;
use App\Http\Requests\UpdateChucNangRequest;
use Illuminate\Http\Request;

class ChucNangController extends Controller
{
    /**
     * Lấy danh sách chức năng hệ thống
     */
    public function getData()
    {
        $data = ChucNang::select(
                'ma_chuc_nang',
                'ma_chuc_nang as id',
                'ten_chuc_nang',
                'nhom_chuc_nang',
                'mo_ta',
                'duong_dan',
                'trang_thai',
                'created_at'
            )
            ->orderBy('ma_chuc_nang', 'asc')
            ->get();

        return response()->json([
            'status' => 1,
            'data'   => $data,
        ]);
    }

    /**
     * Thêm mới chức năng
     */
    public function store(ThemMoiChucNangRequest $request)
    {
        // Kiểm tra trùng tên chức năng
        $exists = ChucNang::where('ten_chuc_nang', trim($request->ten_chuc_nang))->first();
        if ($exists) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tên chức năng này đã tồn tại trong hệ thống!',
            ]);
        }

        $dataCreate = [
            'ten_chuc_nang'  => trim($request->ten_chuc_nang),
            'nhom_chuc_nang' => trim($request->nhom_chuc_nang ?? 'he_thong'),
            'duong_dan'      => $request->duong_dan ?? $request->path,
            'mo_ta'          => $request->mo_ta,
            'trang_thai'     => $request->has('trang_thai') ? (int) $request->trang_thai : 1,
        ];

        if ($request->filled('ma_chuc_nang')) {
            $dataCreate['ma_chuc_nang'] = (int) $request->ma_chuc_nang;
        }

        $chucNang = ChucNang::create($dataCreate);

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo chức năng thành công',
            'data'    => $chucNang,
        ]);
    }

    // Alias cho store
    public function create(ThemMoiChucNangRequest $request)
    {
        return $this->store($request);
    }

    /**
     * Cập nhật thông tin chức năng
     */
    public function update(UpdateChucNangRequest $request)
    {
        $id = $request->ma_chuc_nang ?? $request->id;
        $chucNang = ChucNang::where('ma_chuc_nang', $id)->first();
        if (!$chucNang) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy dữ liệu chức năng!',
            ]);
        }

        // Kiểm tra trùng tên chức năng khác
        $checkDup = ChucNang::where('ten_chuc_nang', trim($request->ten_chuc_nang))
            ->where('ma_chuc_nang', '<>', $id)
            ->first();
        if ($checkDup) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tên chức năng này đã được sử dụng bởi chức năng khác!',
            ]);
        }

        $dataUpdate = [
            'ten_chuc_nang'  => trim($request->ten_chuc_nang),
            'nhom_chuc_nang' => trim($request->nhom_chuc_nang ?? $chucNang->nhom_chuc_nang ?? 'he_thong'),
            'duong_dan'      => $request->duong_dan ?? $request->path,
            'mo_ta'          => $request->mo_ta,
        ];

        if ($request->has('trang_thai')) {
            $dataUpdate['trang_thai'] = (int) $request->trang_thai;
        }

        $chucNang->update($dataUpdate);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật chức năng thành công',
            'data'    => $chucNang,
        ]);
    }

    /**
     * Xóa chức năng
     */
    public function destroy(Request $request)
    {
        $id = $request->ma_chuc_nang ?? $request->id;
        $chucNang = ChucNang::where('ma_chuc_nang', $id)->first();

        if (!$chucNang) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy dữ liệu chức năng!',
            ]);
        }

        $chucNang->delete();

        return response()->json([
            'status'  => 1,
            'message' => 'Xóa chức năng thành công',
        ]);
    }

    // Alias cho destroy
    public function delete(Request $request)
    {
        return $this->destroy($request);
    }

    /**
     * Đổi trạng thái hoạt động của chức năng
     */
    public function changeStatus(Request $request)
    {
        $id = $request->ma_chuc_nang ?? $request->id;
        $chucNang = ChucNang::where('ma_chuc_nang', $id)->first();

        if (!$chucNang) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy dữ liệu chức năng!',
            ]);
        }

        $chucNang->trang_thai = $chucNang->trang_thai == 1 ? 0 : 1;
        $chucNang->save();

        return response()->json([
            'status'     => 1,
            'message'    => 'Đổi trạng thái thành công',
            'trang_thai' => $chucNang->trang_thai,
        ]);
    }

    // Alias cho changeStatus
    public function doiTrangThai(Request $request)
    {
        return $this->changeStatus($request);
    }
}
