<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TimKiemTrangChuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tu_khoa'     => 'nullable|string|max:255',
            'ma_danh_muc' => 'nullable|integer|exists:danh_muc_dia_diems,ma_danh_muc',
            'ngan_sach'   => 'nullable|string|max:100',
            'so_ngay'     => 'nullable|integer|min:1|max:30',
            'so_khach'    => 'nullable|integer|min:1|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'max'     => ':attribute không được vượt quá :max ký tự.',
            'integer' => ':attribute phải là số nguyên.',
            'exists'  => ':attribute không tồn tại trong hệ thống.',
            'min'     => ':attribute phải có giá trị ít nhất là :min.',
        ];
    }

    public function attributes(): array
    {
        return [
            'tu_khoa'     => 'Từ khóa tìm kiếm',
            'ma_danh_muc' => 'Mã danh mục',
            'ngan_sach'   => 'Ngân sách',
            'so_ngay'     => 'Số ngày',
            'so_khach'    => 'Số khách',
        ];
    }
}
