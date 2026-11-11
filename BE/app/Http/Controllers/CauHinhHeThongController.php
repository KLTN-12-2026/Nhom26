<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCauHinhHeThongRequest;
use App\Models\CauHinhHeThong;
use Illuminate\Http\Request;

class CauHinhHeThongController extends Controller
{
    public function getData()
    {
        $configs = CauHinhHeThong::all();

        return response()->json([
            'status' => true,
            'data'   => $configs,
            'params' => [
                'preference_weight' => (float) ($configs->where('khoa_cau_hinh', 'TRONG_SO_SO_THICH')->first()->gia_tri ?? 0.40) * 100,
                'min_reputation'    => (float) ($configs->where('khoa_cau_hinh', 'DIEM_UY_TIN_TOI_THIEU')->first()->gia_tri ?? 4.0),
                'cluster_radius_m'  => (int) ($configs->where('khoa_cau_hinh', 'KHOANG_CACH_CLUSTER_MET')->first()->gia_tri ?? 3000),
                'search_radius_m'   => (int) ($configs->where('khoa_cau_hinh', 'BAN_KINH_TIM_KIEM_MET')->first()->gia_tri ?? 15000),
            ]
        ]);
    }

    public function update(UpdateCauHinhHeThongRequest $request)
    {
        if ($request->has('configs') && is_array($request->configs)) {
            foreach ($request->configs as $item) {
                if (isset($item['khoa_cau_hinh']) && isset($item['gia_tri'])) {
                    CauHinhHeThong::where('khoa_cau_hinh', $item['khoa_cau_hinh'])->update([
                        'gia_tri' => $item['gia_tri']
                    ]);
                }
            }
        }

        if ($request->has('preference_weight')) {
            CauHinhHeThong::where('khoa_cau_hinh', 'TRONG_SO_SO_THICH')->update([
                'gia_tri' => (string) ($request->preference_weight / 100)
            ]);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Lưu và cập nhật tham số thuật toán AI thành công!',
        ]);
    }
}

