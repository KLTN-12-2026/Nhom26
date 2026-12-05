<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThemMoiDeXuatDiaDiemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ten_dia_diem'         => 'required|string|max:255',
            'ma_danh_muc'          => 'required|integer|exists:danh_muc_dia_diems,ma_danh_muc',
            'ma_huyen_cu'          => 'nullable|string|max:10|exists:quan_huyens,ma_huyen',
            'ma_xa'                => 'required|string|max:10|exists:xa_phuongs,ma_xa',
            'dia_chi'              => 'required|string|max:255',
            'vi_do'                => 'required|numeric|between:-90,90',
            'kinh_do'              => 'required|numeric|between:-180,180',
            'hinh_anh'             => 'nullable|url|max:2000',
            'mo_ta'                => 'nullable|string|max:10000',
            'gio_mo_cua'           => 'nullable|date_format:H:i',
            'gio_dong_cua'         => 'nullable|date_format:H:i',
            'gia_tham_khao'        => 'nullable|numeric|min:0',
            'thoi_luong_tham_quan' => 'nullable|integer|between:1,1440',
            'tags'                 => 'nullable|array|max:6',
            'tags.*'               => 'integer|exists:the_so_thichs,ma_the',
        ];
    }

    public function messages(): array
    {
        return [
            'required'    => ':attribute không được để trống.',
            'string'      => ':attribute phải là chuỗi ký tự.',
            'integer'     => ':attribute phải là số nguyên.',
            'numeric'     => ':attribute phải là định dạng số.',
            'exists'      => ':attribute không tồn tại trên hệ thống.',
            'url'         => ':attribute phải là đường dẫn hợp lệ.',
            'max'         => ':attribute không được vượt quá :max.',
            'min'         => ':attribute không được nhỏ hơn :min.',
            'between'     => ':attribute phải nằm trong khoảng :min đến :max.',
            'date_format' => ':attribute không đúng định dạng giờ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ten_dia_diem'         => 'Tên địa điểm',
            'ma_danh_muc'          => 'Danh mục',
            'ma_huyen_cu'          => 'Quận/huyện',
            'ma_xa'                => 'Phường/xã',
            'dia_chi'              => 'Địa chỉ',
            'vi_do'                => 'Vĩ độ',
            'kinh_do'              => 'Kinh độ',
            'hinh_anh'             => 'Đường dẫn ảnh',
            'mo_ta'                => 'Mô tả',
            'gio_mo_cua'           => 'Giờ mở cửa',
            'gio_dong_cua'         => 'Giờ đóng cửa',
            'gia_tham_khao'        => 'Giá tham khảo',
            'thoi_luong_tham_quan' => 'Thời lượng tham quan',
            'tags'                 => 'Thẻ sở thích',
            'tags.*'               => 'Thẻ sở thích',
        ];
    }
}
